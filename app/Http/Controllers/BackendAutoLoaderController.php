<?php

namespace App\Http\Controllers;

use App\Models\Avmis\Member;
use App\Models\BrowsingHistory;
use App\Models\ContactInfo;
use App\Models\SmsLog;
use Helper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class BackendAutoLoaderController extends Controller
{
    public static function browsingHistorySave()
    {
        //start Browsing_history update
        $currentControllerFunction = Route::currentRouteAction();
        $currentCont = preg_match('/([a-z]*)@/i', request()->route()->getActionName(), $currentControllerFunction);
        $controllerName = "";
        if (isset($currentControllerFunction[1])) {
            $controllerName = str_replace('Controller', '', $currentControllerFunction[1]);
        }
        $methodName = Route::getCurrentRoute()->getActionMethod();

        $target = BrowsingHistory::where('user_id', Auth::user()->id)->orderBy('login_at', 'desc')->first();
        $pageList = [];
        if (!empty($target->pages)) {
            $pageList = json_decode($target->pages, true);
        }
        // $pageName = __('traffic.' . strtoupper($controllerName . '_' . $methodName));
        $pageName = $controllerName . ' ' . ucfirst(strtolower($methodName));

        if (!empty($pageList)) {
            if (!empty($pageList['pages'])) {
                if (!in_array($pageName, $pageList['pages'])) {
                    array_push($pageList['pages'], $pageName);
                }
                $pages = $pageList;
            }
        } else {
            $pages['pages'][1] = $pageName;
        }
        $pageJson = json_encode($pages);
        if (!empty($target)) {
            BrowsingHistory::where('id', $target->id)->update(['pages' => $pageJson]);
        }
        //end Browsing_history update
    }
    public static function getOthersInfo()
    {
        $nidVerificationQueueCount = $sendSmsQueueCount = 0;

        $failedSmsCount = SmsLog::where('status', 'Failed');
        if (in_array(Auth::user()->user_group_id, [1, 10])) {
            $failedSmsCount = $failedSmsCount->where('created_by', Auth::user()->id);

            $queueCounts = DB::table('jobs')
                ->whereIn('queue', ['nid_verification', 'send_sms'])
                ->select('queue', DB::raw('count(*) as count'))
                ->groupBy('queue')
                ->get();

            $nidVerificationQueueCount = $queueCounts->where('queue', 'nid_verification')->first()->count ?? 0;
            $sendSmsQueueCount = $queueCounts->where('queue', 'send_sms')->first()->count ?? 0;
        }
        $failedSmsCount = $failedSmsCount->count();

        $contactInfo = '';

        $pendingVdpForConfirmation = 0;
        $districtIdm = Auth::user()->district_id;
        if (Helper::isPermissionExists('member.completeInternalVerification')) {
            if (in_array(Auth::user()->user_group_id, [4, 12])) {
                $pendingVdpForConfirmation = Member::where('send_to_dca', '1')
                    ->adminWiseMemberShow($adminRangeId = null, $adminDistrictId = $districtIdm, $adminUpazilaOrThanaId = null, 'vdp')
                    ->count();
            }
        }

        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $device = null;

        if (strpos($userAgent, 'com.example.avmis_admin') !== false) {
            $device = "Mobile App";
        } elseif (strpos($userAgent, 'Android') !== false || strpos($userAgent, 'iPhone') !== false) {
            $device = "Mobile device";
        } else {
            $device = "Web browser";
        }

        return [
            'failedSmsCount' => $failedSmsCount,
            'contactInfo' => $contactInfo,
            'nidVerificationQueueCount' => $nidVerificationQueueCount,
            'sendSmsQueueCount' => $sendSmsQueueCount,
            'pendingVdpForConfirmation' => $pendingVdpForConfirmation,
            'device' => $device,
            'userAgent' => $userAgent,
        ];
    }
}
