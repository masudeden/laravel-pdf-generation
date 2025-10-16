<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avmis\Member;
use App\Models\Avmis\Range;
use Illuminate\Http\Request;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        //Get Current date time
        $nowDateObj = new DateTime();
        $currentDateTime = $nowDateObj->format('Y-m-d H:i:s');
        $currentDate = $nowDateObj->format('Y-m-d');

        $userInfoArr = User::where('id', Auth::user()->id)->first();
        $data['userInfoArr'] = $userInfoArr;

        $countingArr = DB::selectOne("
        SELECT
            (SELECT COUNT(*) FROM users WHERE status = 1) as totalUser,
            (SELECT COUNT(*) FROM centers WHERE status = 1) as center,
            (SELECT COUNT(*) FROM trainings WHERE status = 1) as training
    ");

        // Convert object to an array
        $countingArr = (array) $countingArr;

        $data['totalUser'] = $countingArr['totalUser'];
        $data['center'] = $countingArr['center'];
        $data['training'] = $countingArr['training'];

        $adminRangeId = null;
        $adminDistrictId = null;
        $adminUpazilaOrThanaId = null;
        $ansarType = [];

        $upazilaIdm = Auth::user()->upazila_id;
        $districtIdm = Auth::user()->district_id;
        $rangeIdm = Auth::user()->range_id;

        if (in_array(Auth::user()->user_group_id, [3, 13])) {
            $adminRangeId = $rangeIdm;
        } else if (in_array(Auth::user()->user_group_id, [4, 12])) {
            $adminDistrictId = $districtIdm;
        } else if (in_array(Auth::user()->user_group_id, [5, 14])) {
            $adminUpazilaOrThanaId = $upazilaIdm;
        }

        $vdpMemberCountingArr = [
            'pendingMember' => Self::countMembers([1], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'underScrutinyMember' => Self::countMembers([2], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'underInterVerificationMember' => Self::countMembers([3], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'underExternalVerificationMember' => Self::countMembers([5], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),

            'confirmed_member' => Self::countMembers([4, 5, 6, 7, 8], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'trained_member' => Self::countMembers([4, 5, 6, 7, 8], 'training_status', '1', $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'untrained_member' => Self::countMembers([4, 5, 6, 7, 8], 'training_status', '2', $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'police_verified_member' => Self::countMembers([6, 7, 8], 'police_verified', '1', $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'alumni_member' => Self::countMembers([10], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'blacklisted_member' => Self::countMembers([11], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
            'eliminated_member' => Self::countMembers([12], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $ansarType, 'vdp'),
        ];

        $data['vdpMemberCountingArr'] = $vdpMemberCountingArr;


        $ansarMemberCountingArr = [
            'totalAnsar' => Self::countMembers([15], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, [1, 2, 3], 'ansar'),
            'upazilaAnsar' => Self::countMembers([15], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, [1], 'ansar'),
            'unionAnsar' => Self::countMembers([15], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, [2], 'ansar'),
            'wardAnsar' => Self::countMembers([15], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, [3], 'ansar'),
        ];

        $data['ansarMemberCountingArr'] = $ansarMemberCountingArr;


        $today = date('Y-m-d');
        $lastSevenDays = date('Y-m-d', strtotime('-7 days'));
        $lastFifteenDays = date('Y-m-d', strtotime('-15 days'));
        $lastThirtyDays = date('Y-m-d', strtotime('-30 days'));

        $dateWiseMemberApplicationCountingArr = [
            'today' => Self::countMembersApplicationDateWise([1, 2, 3], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $today),
            'lastSevenDays' => Self::countMembersApplicationDateWise([1, 2, 3], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $lastSevenDays),
            'lastFifteenDays' => Self::countMembersApplicationDateWise([1, 2, 3], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $lastFifteenDays),
            'lastThirtyDays' => Self::countMembersApplicationDateWise([1, 2, 3], null, null, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $lastThirtyDays),
        ];

        $data['dateWiseMemberApplicationCountingArr'] = $dateWiseMemberApplicationCountingArr;



        $shouldApplyAdminFilter = $adminRangeId || $adminDistrictId || $adminUpazilaOrThanaId;

        $ranges = Range::where('status', '1')->select('id', 'name')->get();
        $rangeWiseVDPMemberCountArr = [];

        if ($ranges->isNotEmpty()) {
            foreach ($ranges as $rangeData) {
                $rangeId = $rangeData->id;

                $query = Member::whereIn('member_status_id', [4, 5, 6, 7, 8]);

                // Apply admin filter if necessary
                $query->when($shouldApplyAdminFilter, function ($query) use ($adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId) {
                    return $query->adminWiseMemberShow($adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, 'vdp');
                });

                // Apply range filter
                // $query->when($rangeId, function ($query) use ($rangeId) {
                //     return $query->rangeWise($rangeId);
                // });

                // Execute count query
                $count = $query->count();

                // Collect data for each range
                $rangeWiseVDPMemberCountArr[] = [
                    'range_name' => $rangeData->name,
                    'count' => $count,
                ];
            }
        }

        $data['rangeWiseVDPMemberCountArr'] = $rangeWiseVDPMemberCountArr;

        return view('dashboard.dashboard-view', $data);
    }



    function countMembers(array $statuses, $additionalField = null, $additionalValue = null, $adminRangeId = null, $adminDistrictId = null, $adminUpazilaOrThanaId = null, array $ansarType, $memberType = null)
    {
        $query = Member::whereIn('member_status_id', $statuses);

        if ($additionalField && $additionalValue) {
            $query->where($additionalField, $additionalValue);
        }

        $shouldApplyAdminFilter = $adminRangeId || $adminDistrictId || $adminUpazilaOrThanaId;

        // $query->when($shouldApplyAdminFilter, function ($query) use ($adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $memberType) {
        //     return $query->adminWiseMemberShow($adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $memberType);
        // });

        // $query->when($ansarType, function ($query) use ($ansarType) {
        //     return $query->ansarTypeWiseMemberShow($ansarType);
        // });

        return $query->count();
    }

    function countMembersApplicationDateWise(array $statuses, $additionalField = null, $additionalValue = null, $adminRangeId = null, $adminDistrictId = null, $adminUpazilaOrThanaId = null, $dateWise)
    {
        $query = Member::whereIn('member_status_id', $statuses);

        if ($additionalField && $additionalValue) {
            $query->where($additionalField, $additionalValue);
        }

        $shouldApplyAdminFilter = $adminRangeId || $adminDistrictId || $adminUpazilaOrThanaId;

        $query->when($shouldApplyAdminFilter, function ($query) use ($adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId) {
            return $query->adminWiseMemberShow($adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, 'vdp');
        });

        if ($dateWise) {
            $query->whereBetween('created_at', [$dateWise . ' 00:00:00', date('Y-m-d') . ' 23:59:59']);
        }
        return $query->count();
    }
}
