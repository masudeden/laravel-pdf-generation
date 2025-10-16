<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\BrowsingHistory;
use App\Models\LogHistory;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use Redirect;
use App\Models\User;
use App\Services\OtpService;
use Firebase\JWT\JWT;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Agent\Agent;

class LoginController extends Controller
{
    public function loginForm(Request $request)
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $device =  null;
        if (strpos($userAgent, 'Android') !== false || strpos($userAgent, 'iPhone') !== false) {
            $device =  "Mobile device";
        } elseif (strpos($userAgent, 'AVMIS Admin') !== false) {
            $device =  "Mobile App";
        } else {
            $device =  "Web browser";
        }

        return view('auth.login', compact('device'));
    }
    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::validate($credentials)) {
            // User exists and password is correct
            $user = User::where('username', $request->username)->first();
            $mobileNumber = $user->otp_mobile_number;

            if (empty($mobileNumber)) {
                return response()->json(array('heading' => 'Error', 'message' => 'OTP Mobile number not found. Please contact with Admin'), 401);
            }

            //otp send process start
            $otp = rand(123456, 999999);


            $stepOneInfo = [
                'mobile_no' => $mobileNumber,
                'otp' => $otp,
                'otp_created_at' => now(), // Store the current timestamp
                'otp_verification' => 'no',
                'otp_user_id' => $user->id
            ];

            $otpMessage = __('english.OTP_MESSAGE', ['otp' => $otp]);
            $smsData = [
                'mobile_no' => $mobileNumber,
                'message' => $otpMessage,
            ];

            // Clear the existing step_one_info
            $request->session()->forget('step_one_info');

            // Save all step 1 info in the session
            $request->session()->put('step_one_info', $stepOneInfo);
            if (!$request->login_panel_otp_mob) {
                $request->merge(['login_panel_otp' => 'yes']);
            }

            return OtpService::sendOtp($request, $smsData);
        }
        return response()->json(array('heading' => 'Error', 'message' => 'Invalid credentials'), 401);
    }

    public function otpResend(Request $request)
    {
        //otp resend process start
        $otp = rand(123456, 999999);

        // Retrieve the current session data
        $stepOneInfo = $request->session()->get('step_one_info', []);

        // Check if 'mobile_no' exists in the session data
        $mobileNumber = $stepOneInfo['mobile_no'] ?? null;

        if (!$mobileNumber) {
            // Handle the case where 'mobile_no' is not set
            return Response::json(array('heading' => 'Error', 'message' => __('english.MOBILE_NUMBER_NOT_FOUND')), 401);
        }

        $otpMessage = __('english.OTP_MESSAGE', ['otp' => $otp]);
        $smsData = [
            'mobile_no' => $mobileNumber,
            'message' => $otpMessage,
        ];

        // Update only the 'otp' and 'otp_created_at' field
        $stepOneInfo['otp'] = $otp;
        $stepOneInfo['otp_created_at'] = now(); // Store the current timestamp

        // Save the updated array back to the session
        $request->session()->put('step_one_info', $stepOneInfo);

        if (!$request->login_panel_otp_mob) {
            $request->merge(['login_panel_otp' => 'yes']);
        }

        return OtpService::resendOtp($request, $smsData);
    }

    public function otpVerifyAndLogin(Request $request)
    {
        // dd($request->all());
        $rules = $message = [];

        $rules = [
            'otp' => 'required',
        ];

        $message = [
            'otp.required' => 'Please enter a valid OTP!',
        ];

        $validator = Validator::make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }

        $stepOneInfo = $request->session()->get('step_one_info', []);

        // Check if otp_created_at exists and is older than 5 minutes
        if (isset($stepOneInfo['otp_created_at']) && now()->diffInMinutes($stepOneInfo['otp_created_at']) > 5) {
            $stepOneInfo['otp'] = null; // Nullify the OTP
            $request->session()->put('step_one_info', $stepOneInfo); // Save back to session
        }

        $sessionOtp = $request->session()->get('step_one_info')['otp'];
        $otp = $request->otp;

        if ($sessionOtp == $otp) {

            $userId = $request->session()->get('step_one_info')['otp_user_id'];

            if (!$userId) {
                return Response::json(array('heading' => 'Error', 'message' => 'Session expired. Please log in again.'), 401);
            }

            // OTP matched, log in the user
            if (Auth::loginUsingId($userId)) {
                $request->session()->forget('step_one_info');

                // For Log Report Start
                $agent = new Agent();
                $platform = $agent->platform();
                $browser = $agent->browser();
                $browser_ip = $request->ip();

                $logInfo = [];
                $uniquid = uniqid();
                $request->session()->put('login_id', $uniquid);
                $logInfo[$uniquid]['operating_system'] = $platform;
                $logInfo[$uniquid]['browser'] = $browser;
                $logInfo[$uniquid]['browser_ip'] = $browser_ip;
                $logInfo[$uniquid]['login_datetime'] = date('Y-m-d H:i:s');
                $logInfo[$uniquid]['logout_datetime'] = '';
                $logInfoJson = json_encode($logInfo);


                $userLogInfo = LogHistory::where(['user_id' => Auth::user()->id, 'login_date' => date('Y-m-d')])
                    ->where('type_id', '1')->first();

                if (!empty($userLogInfo->login_info)) {
                    $preLogInfo = json_decode($userLogInfo->login_info, true);
                }

                if (!empty($preLogInfo)) {
                    $finalLogInfoJson = array_merge($preLogInfo, $logInfo);
                    $logInfoJson = json_encode($finalLogInfoJson);
                    $userLogInfo->login_info = $logInfoJson;
                    $userLogInfo->save();
                } else {
                    $logHistory = new LogHistory;
                    $logHistory->user_id = Auth::user()->id;
                    $logHistory->type_id = 1;
                    $logHistory->login_date = date('Y-m-d');
                    $logHistory->login_info = $logInfoJson;
                    $logHistory->save();
                }
                //save login history, when user logged in
                $logArr = new BrowsingHistory();
                $logArr->user_id = Auth::user()->id;
                $logArr->login_at = date('Y-m-d H:i:s');
                $logArr->login_ip = $request->ip();
                $logArr->save();
                // Log Report End

                if (!Session::has('paginatorCount')) {
                    Session::put('paginatorCount', __('english.PAGINATION_COUNT') ?? 10); // Default value
                }

                return response()->json(array('heading' => 'Success', 'message' => 'Login successful'), 200);
            } else {
                return Response::json(array('heading' => 'Error', 'message' => 'Invalid credentials'), 401);
            }
        } else {
            return Response::json(array('heading' => 'Error', 'message' => __('english.YOUR_OTP_IS_NOT_MATCHED')), 401);
        }
    }

    use AuthenticatesUsers;

    //only override this function for adding condition status wise user can login
    protected function credentials(Request $request)
    {
        $data = $request->only($this->username(), 'password');
        $data['status'] = '1';

        return $data;
    }


    //user mail change for username
    public function username()
    {
        return 'username';
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    // protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function authenticated(Request $request)
    {

        $request->session()->put('paginatorCount', __('english.PAGINATION_COUNT'));

        // For Log Report Start
        $agent = new Agent();
        $platform = $agent->platform();
        $browser = $agent->browser();
        $browser_ip = $request->ip();

        $logInfo = [];
        $uniquid = uniqid();
        $request->session()->put('login_id', $uniquid);
        $logInfo[$uniquid]['operating_system'] = $platform;
        $logInfo[$uniquid]['browser'] = $browser;
        $logInfo[$uniquid]['browser_ip'] = $browser_ip;
        $logInfo[$uniquid]['login_datetime'] = date('Y-m-d H:i:s');
        $logInfo[$uniquid]['logout_datetime'] = '';
        $logInfoJson = json_encode($logInfo);


        $userLogInfo = LogHistory::where(['user_id' => Auth::user()->id, 'login_date' => date('Y-m-d')])
            ->where('type_id', '1')->first();

        if (!empty($userLogInfo->login_info)) {
            $preLogInfo = json_decode($userLogInfo->login_info, true);
        }

        if (!empty($preLogInfo)) {
            $finalLogInfoJson = array_merge($preLogInfo, $logInfo);
            $logInfoJson = json_encode($finalLogInfoJson);
            $userLogInfo->login_info = $logInfoJson;
            $userLogInfo->save();
        } else {
            $logHistory = new LogHistory;
            $logHistory->user_id = Auth::user()->id;
            $logHistory->type_id = 1;
            $logHistory->login_date = date('Y-m-d');
            $logHistory->login_info = $logInfoJson;
            $logHistory->save();
        }
        //save login history, when user logged in
        $logArr = new BrowsingHistory();
        $logArr->user_id = Auth::user()->id;
        $logArr->login_at = date('Y-m-d H:i:s');
        $logArr->login_ip = $request->ip();
        $logArr->save();
        // Log Report End


    }

    protected function sendFailedLoginResponse(Request $request)
    {
        $errors = [$this->username() => trans('english.YOUR_USERNAME/PASSWORD_COMBINATION_WAS_INCORRECT')];
        if ($request->expectsJson()) {
            return response()->json($errors, 422);
        }
        return redirect()->back()
            ->withInput($request->only($this->username(), 'remember'))
            ->withErrors($errors);
    }


    public function logout(Request $request)
    {

        $userLogInfo = LogHistory::where(['user_id' => Auth::user()->id, 'login_date' => date('Y-m-d')])->where('type_id', '1')->first();
        $preLogInfo = !empty($userLogInfo->login_info) ? $userLogInfo->login_info : '';
        $preLogInfoArr = json_decode($preLogInfo, true);

        $logoutArr = [];
        if (!empty($preLogInfoArr)) {
            foreach ($preLogInfoArr as $key => $preLogInfo) {
                if ($key == Session::get('login_id')) {
                    $logoutArr[$key]['operating_system'] = $preLogInfo['operating_system'];
                    $logoutArr[$key]['browser'] = $preLogInfo['browser'];
                    $logoutArr[$key]['browser_ip'] = $preLogInfo['browser_ip'];
                    $logoutArr[$key]['login_datetime'] = $preLogInfo['login_datetime'];
                    $logoutArr[$key]['logout_datetime'] = date('Y-m-d H:i:s');
                } else {
                    $logoutArr[$key]['operating_system'] = $preLogInfo['operating_system'];
                    $logoutArr[$key]['browser'] = $preLogInfo['browser'];
                    $logoutArr[$key]['browser_ip'] = $preLogInfo['browser_ip'];
                    $logoutArr[$key]['login_datetime'] = $preLogInfo['login_datetime'];
                    $logoutArr[$key]['logout_datetime'] = $preLogInfo['logout_datetime'];
                }
            }
        }
        if (!empty($logoutArr)) {
            $finalData = json_encode($logoutArr);
            $userLogInfo->login_date = date('Y-m-d');
            $userLogInfo->login_info = $finalData;
            $userLogInfo->save();
        }


        // Start:: SSO Logout Process
        // try {
        //     if (env('SSO_URL') && env('SSO_SECRET')) {
        //         $jwtSecret = env('SSO_SECRET');

        //         $payload = [
        //             'iss' => URL::to('/'),
        //             'aud' => env('SSO_URL'),
        //             'iat' => now()->timestamp,
        //             'exp' => now()->addMinutes(2)->timestamp,
        //             'jti' => bin2hex(random_bytes(16)),
        //             'action' => 'logout-parent',
        //             'url' => URL::to('/'),
        //             'username' => Auth::user()->username,
        //         ];

        //         $token = JWT::encode($payload, $jwtSecret, 'HS256');

        //         Log::info('SSO Logout Payload: ' . json_encode($payload));

        //         $response = Http::withHeaders([
        //             'Accept' => 'application/json',
        //         ])->timeout(3)->post(rtrim(env('SSO_URL'), '/') . '/sso-logout', [
        //             'token' => $token, // send token in body
        //         ]);

        //         Log::info('SSO Logout response: ' . $response->body());
        //     }
        // } catch (\Throwable $e) {
        //     Log::error('SSO Logout failed: ' . $e->getMessage());
        // }
        // End:: SSO Logout Process


        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($response = $this->loggedOut($request)) {
            return $response;
        }

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/login');
    }
}
