<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use Firebase\JWT\BeforeValidException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use UnexpectedValueException;

class SSOController extends Controller
{

    public function handleSSO(Request $request)
    {
        $defaultErrorUrl = URL::to('/');
        $errorMessage = 'স্বয়ংক্রিয় লগইন ব্যর্থ হয়েছে, অনুগ্রহ করে ম্যানুয়ালি লগইন করুন';
        $errorRedirectUrl = $defaultErrorUrl; // fallback default
        Log::info('S-1: Starting SSO handling');
        // Try to extract error_redirect_url from token payload
        if ($request->has('token') && !empty($request->token)) {
            Log::info('S-2: Request received with token: ' . $request->token);
            try {
                $tks = explode('.', $request->token);
                if (count($tks) === 3) {
                    $payload = JWT::jsonDecode(JWT::urlsafeB64Decode($tks[1]));
                    if (isset($payload->error_redirect_url)) {
                        $errorRedirectUrl = $payload->error_redirect_url;
                    }
                }
            } catch (\Exception $e) {
                Log::error('S-3: SSO Token Decoding Error: ' . $e->getMessage());
                return redirect($errorRedirectUrl);
            }
        } else {
            Log::error('S-4: Invalid request, token not provided');
            return redirect($errorRedirectUrl . '?error=' . urlencode('অবৈধ অনুরোধ, টোকেন প্রদান করা হয়নি!'));
        }

        Log::info('S-5: Proceeding with SSO token handling');
        try {
            $jwtSecret = (string) env('SSO_SECRET');
            Log::info('S-6: JWT Secret retrieved: ' . $jwtSecret);
            if (empty($jwtSecret)) {
                Log::error('S-7: SSO Secret not configured');
                return redirect($errorRedirectUrl . '?error=' . urlencode('SSO সিক্রেট কনফিগার করা হয়নি, অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন!'));
            }

            $decoded = JWT::decode($request->token, new Key($jwtSecret, 'HS256'));
            Log::info('S-8: Token decoded successfully. Decoded Token: ' . json_encode($decoded));

            // Overwrite redirect URL in case token was valid
            $errorRedirectUrl = $decoded->error_redirect_url ?? $defaultErrorUrl;
            Log::info('S-9: Error redirect URL set to: ' . $errorRedirectUrl);

            if (now()->timestamp > $decoded->exp) {
                Log::error('S-10: Token expired');
                return redirect($errorRedirectUrl . '?error=' . urlencode('টোকেনের মেয়াদ শেষ হয়েছে, অনুগ্রহ করে পুনরায় লগইন করুন!'));
            }

            $userQuery = DB::table($decoded->table_name)
                ->where($decoded->username_column, $decoded->username);

            if ($decoded->status_check === 'yes') {
                $userQuery->where($decoded->status_column, $decoded->status_value);
            }

            $user = $userQuery->first();
            Log::info('S-11: User query executed. User found: ' . json_encode($user));


            if (!$user) {
                Log::error('S-12: User not found');
                return redirect($errorRedirectUrl . '?error=' . urlencode('আপনাকে সিস্টেমে অ্যাক্সেস দেওয়া হয়নি, অ্যাডমিনের সাথে যোগাযোগ করুন!'));
            }

            Log::info('S-13: User found, proceeding with login');
            Auth::guard($decoded->guard)->loginUsingId($user->id);
            $request->session()->regenerate();

            Log::info('S-14: User logged in successfully, redirecting to success URL: ' . $decoded->success_redirect_url);

            return redirect($decoded->success_redirect_url);
        } catch (ExpiredException $e) {
            $errorMessage = 'টোকেনের মেয়াদ শেষ হয়েছে, অনুগ্রহ করে পুনরায় লগইন করুন!';
            Log::error('S-15: SSO Token Expired: ' . $e->getMessage());
        } catch (SignatureInvalidException $e) {
            $errorMessage = 'SSO সিক্রেট সঠিক নয়, অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন!';
            Log::error('S-15: SSO Signature Invalid: ' . $e->getMessage());
        } catch (BeforeValidException $e) {
            $errorMessage = 'টোকেনটি এখনও বৈধ নয়, পরে চেষ্টা করুন!';
            Log::error('S-15: SSO Token Before Valid: ' . $e->getMessage());
        } catch (UnexpectedValueException $e) {
            $errorMessage = 'টোকেনটি অবৈধ বা বিকৃত হয়েছে, অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন!';
            Log::error('S-15: SSO Unexpected Value: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('S-15: SSO হ্যান্ডলিং এরর: ' . $e->getMessage());
        }

        Log::error('S-16: এরর: ' . $errorMessage . ' - Redirecting to: ' . $errorRedirectUrl);
        // Redirect to error URL with error message
        return redirect($errorRedirectUrl . '?error=' . urlencode($errorMessage));
    }

    public function handleSSOLogout(Request $request)
    {
        Log::info('S-1: Starting SSO Logout handling');
        if (!$request->has('token') && empty($request->token)) {
            Log::error('S-2: Invalid request, token not provided');
            return response()->json(['error' => 'অবৈধ অনুরোধ, টোকেন প্রদান করা হয়নি!'], 400);
        }

        Log::info('S-3: Request received with token: ' . $request->token);
        try {
            $jwtSecret = (string) env('SSO_SECRET');
            Log::info('S-4: JWT Secret retrieved: ' . $jwtSecret);
            if (empty($jwtSecret)) {
                Log::error('S-5: SSO Secret not configured');
                return response()->json(['error' => 'SSO সিক্রেট কনফিগার করা হয়নি, অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন!'], 400);
            }

            Log::info('S-6: Decoding token');
            $decoded = JWT::decode($request->token, new Key($jwtSecret, 'HS256'));
            Log::info('S-7: Token decoded successfully. Decoded Token: ' . json_encode($decoded));

            if (now()->timestamp > $decoded->exp) {
                Log::error('S-8: Token expired');
                return response()->json(['error' => 'টোকেনের মেয়াদ শেষ হয়েছে, অনুগ্রহ করে পুনরায় লগইন করুন!'], 400);
            }

            Log::info('S-9: Action: ' . $decoded->action);

            if ($decoded->action === 'logout') {
                Log::info('S-10: Proceeding with logout for user: ' . $decoded->username);

                if ($decoded->logout_param == 'all-project-all-device') {
                    $userQuery = DB::table($decoded->table_name)
                        ->where($decoded->username_column, $decoded->username);

                    if ($decoded->status_check === 'yes') {
                        $userQuery->where($decoded->status_column, $decoded->status_value);
                    }

                    $user = $userQuery->first();
                    Log::info('S-11: User query executed. User found: ' . json_encode($user));


                    if ($user) {
                        DB::table('sessions')
                            ->where('user_id', $user->id)
                            ->delete();

                        Log::info('S-11: User logged out successfully from all devices');
                    } else {
                        Log::error('S-11: User not found');
                    }
                } elseif ($decoded->logout_param == 'all-project') {
                    $userQuery = DB::table($decoded->table_name)
                        ->where($decoded->username_column, $decoded->username);

                    if ($decoded->status_check === 'yes') {
                        $userQuery->where($decoded->status_column, $decoded->status_value);
                    }

                    $user = $userQuery->first();
                    Log::info('S-11: User query executed. User found: ' . json_encode($user));


                    if ($user) {
                        DB::table('sessions')
                            ->where('user_id', $user->id)
                            ->where('ip_address', $decoded->ip)
                            ->delete();

                        Log::info('S-11: User logged out successfully from all devices');
                    } else {
                        Log::error('S-11: User not found');
                    }
                } else {

                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    Log::info('S-11: User logged out successfully');
                }


                return response('<html><body>Logged out</body></html>')
                    ->header('Content-Type', 'text/html')
                    ->header('Access-Control-Allow-Origin', '*');
            }
        } catch (ExpiredException $e) {
            $errorMessage = 'টোকেনের মেয়াদ শেষ হয়েছে, অনুগ্রহ করে পুনরায় লগইন করুন!';
            Log::error('S-12: SSO Token Expired: ' . $e->getMessage());
        } catch (SignatureInvalidException $e) {
            $errorMessage = 'SSO সিক্রেট সঠিক নয়, অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন!';
            Log::error('S-12: SSO Signature Invalid: ' . $e->getMessage());
        } catch (BeforeValidException $e) {
            $errorMessage = 'টোকেনটি এখনও বৈধ নয়, পরে চেষ্টা করুন!';
            Log::error('S-12: SSO Token Before Valid: ' . $e->getMessage());
        } catch (UnexpectedValueException $e) {
            $errorMessage = 'টোকেনটি অবৈধ বা বিকৃত হয়েছে, অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন!';
            Log::error('S-12: SSO Unexpected Value: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('S-12: SSO হ্যান্ডলিং এরর: ' . $e->getMessage());
        }
        $errorMessage = $errorMessage ?? 'অজানা ত্রুটি ঘটেছে।';
        Log::error('S-13: SSO Error: ' . $errorMessage);
        return response()->json(['error' => 'এরর: ' . $errorMessage], 400);
    }
}
