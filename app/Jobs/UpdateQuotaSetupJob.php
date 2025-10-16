<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\MemberQuotaSetup;
use App\Models\PlatoonPerWard;
use App\Models\UnionToWardSetup;
use App\Models\PourashavaToWardSetup;
use App\Models\CityCorporationToWardSetup;
use App\Models\Platoon;
use App\Models\Member;
use Illuminate\Foundation\Bus\Dispatchable;

class UpdateQuotaSetupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 10;  // Number of retry attempts before the job is marked as failed, 0 for infinity
    public $timeout = 120;  // Timeout for the job in seconds
    public $backoff = 30;  // Delay between each retry in seconds

    public function __construct()
    {
        $this->onQueue('update_quota_setup');
    }
    public function handle()
    {
        // Fetch data
        $previousDataArr = MemberQuotaSetup::select('id', 'application_open', 'multiple_by', 'total_quota', 'vacancy', 'application_open_date')->first();
        $totalPlatoon = PlatoonPerWard::select('total_platoon')->first()->total_platoon ?? 0;

        $unionToWardCount = UnionToWardSetup::count('ward_id');
        $pourashovaToWardCount = PourashavaToWardSetup::count('ward_id');
        $cityCorporationToWardCount = CityCorporationToWardSetup::count('ward_id');

        $totalWard = $unionToWardCount + $pourashovaToWardCount + $cityCorporationToWardCount;

        $totalMember = Platoon::where('status', '1')->sum('total_member');
        $platoonCount = Platoon::where('status', '1')->count();
        $averagePlatoonMembers = $platoonCount > 0 ? $totalMember / $platoonCount : 0;

        $totalWardQuota = $totalPlatoon * round($averagePlatoonMembers) * $totalWard;

        $totalMember = Member::whereIn('member_status_id', [4, 5, 6])->count();
        // $eliminatedBlacklistedAlumniMember = Member::whereIn('member_status_id', [10, 11, 12])->count();

        $totalCapacity = $totalWardQuota;
        $vacancy = $totalCapacity - $totalMember;
        // $vacancy = $totalCapacity - $totalMember + $eliminatedBlacklistedAlumniMember;

        $totalQuota = is_numeric($previousDataArr->multiple_by) ? (int) ($previousDataArr->multiple_by * $totalWardQuota) : 0;

        // Update quota_setup table
        MemberQuotaSetup::updateOrCreate(
            ['id' => $previousDataArr->id],
            [
                'total_quota' => $totalQuota,
                'vacancy' => $vacancy,
            ]
        );
    }
}
