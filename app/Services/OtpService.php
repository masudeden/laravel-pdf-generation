<?php

namespace App\Services;

use App\Models\OtpLimit;
use App\Models\OtpSendLog;
use Carbon\Carbon;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class OtpService
{
    // Send OTP function
    public static function sendOtp(Request $request, array $smsData)
    {
        return self::handleOtp($request, $smsData, 1);
    }

    // Resend OTP function
    public static function resendOtp(Request $request, array $smsData)
    {
        return self::handleOtp($request, $smsData, 2);
    }

    // Handle OTP sending and resending logic
    private static function handleOtp(Request $request, array $smsData, int $category)
    {
        $mobileNumber = isset($smsData['mobile_no']) ? $smsData['mobile_no'] : null;
        $bn = isset($smsData['bn']) ? $smsData['bn'] : null;

        // Get OTP limit configuration
        $otpLimitConfig = OtpLimit::first();

        if (!$otpLimitConfig) {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => $bn == 'yes' ? __('bangla.OTP_LIMIT_CONFIG_NOT_FOUND') : __('english.OTP_LIMIT_CONFIG_NOT_FOUND')
            ], 401);
        }

        // OTP send log
        $otpSendLog = OtpSendLog::where('ip', $request->ip())
            ->where('mobile_no', $mobileNumber)
            ->where('category', $category)
            ->orderBy('send_time', 'desc')
            ->first();

        $attemptCount = $otpSendLog->attempt ?? 0;
        Log::info(isset($smsData['message']) ? $smsData['message'] : 'Not Found');
        // Current datetime
        $currentDateTime = Carbon::now();
        $lastOtpTime = Carbon::parse($otpSendLog->send_time ?? $currentDateTime);
        $diffInMinutes = $currentDateTime->diffInMinutes($lastOtpTime);

        // Check OTP attempt limit
        if ($otpSendLog && $diffInMinutes <= $otpLimitConfig->time_limit && $attemptCount >= $otpLimitConfig->otp_limit) {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => $bn == 'yes' ? __('bangla.YOU_TRIED_MANY_TIMES_PLEASE_TRY_AGAIN_AFTER_SOME_TIMES') : __('english.YOU_TRIED_MANY_TIMES_PLEASE_TRY_AGAIN_AFTER_SOME_TIMES')
            ], 401);
        }

        // Send or resend OTP
        $responseArr = Helper::sendSms($smsData);

        try {
            if (!empty($responseArr) && $responseArr['status'] === 'success') {
                // Update or create OTP send log
                if ($otpSendLog) {
                    $otpSendLog->attempt = ($diffInMinutes > $otpLimitConfig->time_limit) ? 1 : $otpSendLog->attempt + 1;
                    $otpSendLog->send_time = $currentDateTime;
                    $otpSendLog->save();
                } else {
                    OtpSendLog::create([
                        'ip'        => $request->ip(),
                        'mobile_no' => $mobileNumber,
                        'attempt'   => 1,
                        'category'  => $category,
                        'send_time' => $currentDateTime,
                    ]);
                }
                if ($request->admin_panel_otp == 'yes') {
                    $view = view('users.otpVerifyAdmin', compact('mobileNumber'))->render();
                } elseif ($request->login_panel_otp == 'yes') {
                    $view = view('auth.otpVerifyLogin', compact('mobileNumber'))->render();
                } elseif ($request->login_panel_otp_mob == 'yes') {
                    $view = view('auth.otpVerifyLoginM', compact('mobileNumber'))->render();
                }
                 else {
                    $view = view('website.frontend.template.members.otpVerify', compact('mobileNumber'))->render();
                }

                // Customize the success message for OTP resend
                if ($category == 2) {
                    $message = $bn == 'yes' ? __('bangla.OTP_RESEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER') : __('english.OTP_RESEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER');
                } else {
                    $message = $bn == 'yes' ? __('bangla.OTP_SEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER') : __('english.OTP_SEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER');
                }

                return Response::json([
                    'success' => true,
                    'heading' => 'Success',
                    'message' => $message,
                    'html'    => $view
                ], 201);
            }

            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => $bn == 'yes' ? __('bangla.OTP_NOT_SEND') : __('english.OTP_NOT_SEND') . ', ' . ($responseArr['message'] ?? '')
            ], 401);
        } catch (\Exception $e) {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => $bn == 'yes' ? __('bangla.OTP_NOT_SEND') : __('english.OTP_NOT_SEND')
            ], 401);
        }
    }
}
