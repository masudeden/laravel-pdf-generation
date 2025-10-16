<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CityCorporation;
use App\Models\CityCorporationToThana;
use App\Models\CityCorporationToWardSetup;
use App\Models\ContactInfo;
use App\Models\Content;
use App\Models\District;
use App\Models\Division;
use App\Models\ImportantLink;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\MemberAcademicInformation;
use App\Models\MemberNidInfo;
use App\Models\MemberPermanentAddressInfo;
use App\Models\MemberPersonalInfo;
use App\Models\MemberPresentAddressInfo;
use App\Models\MemberQuotaSetup;
use App\Models\MemberTrainingInfo;
use App\Models\Menu;
use App\Models\Message;
use App\Models\OtpLimit;
use App\Models\OtpSendLog;
use App\Models\Pourashava;
use App\Models\PourashavaToWardSetup;
use App\Models\RegistrationCompliance;
use App\Models\RegistrationInstruction;
use App\Models\Slide;
use App\Models\Training;
use App\Models\Union;
use App\Models\UnionToWardSetup;
use App\Models\Upazila;
use App\Models\WelcomeInfo;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Helper;
use Illuminate\Support\Facades\Log;

class MembersApiController extends Controller
{

    public function __construct()
    {
        // custom validation rule
        Validator::extend('complex_password', function ($attribute, $value, $parameters, $validator) {
            // Regex for at least one uppercase, one lowercase, one number, and one special character
            return preg_match('/^\S*(?=\S{8,})(?=\S*[A-Z])(?=\S*[a-z])(?=\S*[0-9])(?=\S*[`~!?@#$%^&*()\-_=+{}|;:,<.>])(?=\S*[\d])\S*$/', $value);
        });
    }

    public function applyInstruction(Request $request)
    {
        try {
            $applicationOpenDate = MemberQuotaSetup::value('application_open_date');

            // Fetch age limits for trained members
            $trainedMemberAgeInfo = RegistrationCompliance::where('is_trained', '1')->first();
            if ($trainedMemberAgeInfo) {
                $trainedMemberMinAgeLimit = $trainedMemberAgeInfo->min_age;
                $trainedMemberMaxAgeLimit = $trainedMemberAgeInfo->max_age;
            }
            $applicationOpenFormatDate = Helper::convertDateToBengali(Helper::formatDateFull($applicationOpenDate));

            $ageRange = Helper::convertEnglishToBangla($trainedMemberMinAgeLimit) . "-"
                . Helper::convertEnglishToBangla($trainedMemberMaxAgeLimit);


            //registration instructions
            $topInstructions = $bottomInstructions = null;
            $topInstructionsList = RegistrationInstruction::where('status', '1')->orderBy('order', 'asc')->select('id', 'title')->first();
            if (!empty($topInstructionsList)) {
                $topInstructions = $topInstructionsList->title ?? null; // Retrieve the title field
                $bottomInstructions = RegistrationInstruction::where('status', '1')->where('id', '!=', $topInstructionsList->id)->orderBy('order', 'asc')->pluck('title')->toArray();
            }

            $applicationOpen = MemberQuotaSetup::value('application_open');

            return response()->json([
                'status' => true,
                'message' => 'বয়সসংক্রান্ত নির্দেশনা সফলভাবে পাওয়া গেছে।',
                'data' => [
                    'applicationOpenStatus' => $applicationOpen ?? '2',
                    'topInstructions' => $topInstructions,
                    'fromDate' =>  $applicationOpenFormatDate,
                    'dateRange' =>  $ageRange,
                    'bottomInstructions' =>  $bottomInstructions
                ]
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('bangla.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function sendOtp(Request $request)
    {
        try {
            $rules = [
                'mobile_no' => 'required|unique:members|regex:/^\d{11}$/', // Ensures mobile number is 11 digits
                'nid_no' => [
                    'required',
                    'numeric',
                    'digits_between:10,17',
                    function ($attribute, $value, $fail) {
                        if (MemberNidInfo::where('nid_no', $value)->exists()) {
                            $fail(__('bangla.YOUR_NID_NO_HAS_ALREADY_BEEN_REGISTERED'));
                        }

                        $validLengths = [10, 13, 17];
                        if (!in_array(strlen($value), $validLengths)) {
                            return $fail(__('bangla.INVALID_NID_NO_PLZ_CHECK_YOUR_NID'));
                        }
                    },
                ],

                'date_of_birth' => [
                    'required',
                    'date',
                    function ($attribute, $value, $fail) {

                        $trainedMemberMinAgeLimit = $unTrainedMemberMinAgeLimit = 18;
                        $trainedMemberMaxAgeLimit = $unTrainedMemberMaxAgeLimit = 55;

                        // Fetch age limits for trained members
                        $trainedMemberAgeInfo = RegistrationCompliance::where('is_trained', '1')->first();
                        if ($trainedMemberAgeInfo) {
                            $trainedMemberMinAgeLimit = $trainedMemberAgeInfo->min_age;
                            $trainedMemberMaxAgeLimit = $trainedMemberAgeInfo->max_age;
                        }

                        // Fetch age limits for untrained members
                        $unTrainedMemberAgeInfo = RegistrationCompliance::where('is_trained', '2')->first();
                        if ($unTrainedMemberAgeInfo) {
                            $unTrainedMemberMinAgeLimit = $unTrainedMemberAgeInfo->min_age;
                            $unTrainedMemberMaxAgeLimit = $unTrainedMemberAgeInfo->max_age;
                        }

                        // Calculate the overall minimum and maximum age limits
                        $minAgeLimit = min($trainedMemberMinAgeLimit, $unTrainedMemberMinAgeLimit);
                        $maxAgeLimit = max($trainedMemberMaxAgeLimit, $unTrainedMemberMaxAgeLimit);


                        // Set default age limits if not available
                        $minAgeLimit = !empty($minAgeLimit) ? $minAgeLimit : 18; // Minimum age limit
                        $maxAgeLimit = !empty($maxAgeLimit) ? $maxAgeLimit : 55; // Maximum age limit

                        $applicationOpenDate = MemberQuotaSetup::value('application_open_date');

                        if ($applicationOpenDate != null) {
                            $minDate = Carbon::parse($applicationOpenDate)->subYears($minAgeLimit)->format('Y-m-d'); // Earliest valid date
                            $maxDate = Carbon::parse($applicationOpenDate)->subYears($maxAgeLimit + 1)->format('Y-m-d'); // Latest valid date
                        } else {
                            $minDate = now()->subYears($minAgeLimit)->format('Y-m-d'); // Earliest valid date
                            $maxDate = now()->subYears($maxAgeLimit + 1)->format('Y-m-d'); // Latest valid date
                        }

                        // Validate minimum age
                        if ($value > $minDate) {
                            $fail(__('bangla.APPLICANT_AGE_NOT_ELIGIBLE', ['age' => Helper::convertEnglishToBangla($minAgeLimit)]));
                        }

                        // Validate maximum age
                        if ($value < $maxDate) {
                            $fail(__('bangla.APPLICANT_AGE_NOT_ELIGIBLE_LESS_THAN', ['ageLessThan' => Helper::convertEnglishToBangla($maxAgeLimit + 1)]));
                        }
                    },
                ],
            ];

            $messages = [
                'mobile_no.required' => __('bangla.PLEASE_ENTER_A_VALID_MOBILE_NO'),
                'mobile_no.unique' => __('bangla.YOUR_MOBILE_NO_HAS_ALREADY_BEEN_REGISTERED'),
                'mobile_no.regex' => __('bangla.YOUR_MOBILE_NO_MUST_BE_ELEVEN_DIGITS'),
                'nid_no.required' => __('bangla.PLEASE_ENTER_YOUR_NID_NO'),
                'nid_no.unique' => __('bangla.YOUR_NID_NO_HAS_ALREADY_BEEN_REGISTERED'),
                'nid_no.digits_between' => __('bangla.NID_NO_DIGITS_BETWEEN_ELEVEN_TO_SEVENTEEN'),
                'nid_no.numeric' => __('bangla.THE_NID_NUMBER_MUST_BE_NUMBER'),
                'date_of_birth.required' => __('bangla.DATE_OF_BIRTH_MUST_BE_SELECTED'),
                'date_of_birth.date' => __('bangla.INVALID_DATE_OF_BIRTH'),
            ];

            $attributes = [
                'mobile_no' => 'Mobile Number',
                'nid_no' => 'NID Number',
                'date_of_birth' => 'Date of Birth',
            ];

            $validator = Validator::make($request->all(), $rules, $messages, $attributes);

            if ($validator->fails()) {
                // Prioritize which field to show error for first
                $message = 'ত্রুটি ঘটেছে, অনুগ্রহ করে আবার চেষ্টা করুন।';
                if ($validator->errors()->has('mobile_no')) {
                    $message = $validator->errors()->first('mobile_no');
                }
                if ($validator->errors()->has('date_of_birth')) {
                    $message = $validator->errors()->first('date_of_birth');
                }
                if ($validator->errors()->has('nid_no')) {
                    $message = $validator->errors()->first('nid_no');
                }

                return response()->json([
                    'success' => false,
                    'heading' => 'Validation Error',
                    'message' => $message
                ], 422);
            }

            // Store the validated data
            $validatedData = $validator->validated(); // Get the validated data

            // Merge all request data (validated data + unvalidated fields)

            //otp send process start
            $otp = rand(123456, 999999);

            $mobileNumber = $validatedData['mobile_no'];
            $nidNumber = $validatedData['nid_no'];


            // Get OTP limit configuration
            $otpLimitConfig = OtpLimit::first();

            if (!$otpLimitConfig) {
                return Response::json([
                    'success' => false,
                    'heading' => 'Error',
                    'message' => __('bangla.OTP_LIMIT_CONFIG_NOT_FOUND')
                ], 401);
            }

            // OTP send log
            $otpSendLog = OtpSendLog::where('ip', $request->ip())
                ->where('mobile_no', $mobileNumber)
                ->where('category', $request->category == "resend" ? 2 : 1)
                ->orderBy('send_time', 'desc')
                ->first();

            $attemptCount = $otpSendLog->attempt ?? 0;

            // Current datetime
            $currentDateTime = Carbon::now();
            $lastOtpTime = Carbon::parse($otpSendLog->send_time ?? $currentDateTime);
            $diffInMinutes = $currentDateTime->diffInMinutes($lastOtpTime);

            // Check OTP attempt limit
            if ($otpSendLog && $diffInMinutes <= $otpLimitConfig->time_limit && $attemptCount >= $otpLimitConfig->otp_limit) {
                return Response::json([
                    'success' => false,
                    'heading' => 'Error',
                    'message' => __('bangla.YOU_TRIED_MANY_TIMES_PLEASE_TRY_AGAIN_AFTER_SOME_TIMES')
                ], 401);
            }

            $otpMessage = __('bangla.OTP_MESSAGE', ['otp' => $otp]);
            $smsData = [
                'mobile_no' => $mobileNumber,
                'message' => $otpMessage,
                'bn' => 'yes',
            ];

            $otpResponse = Helper::sendSms($smsData);

            if (!empty($otpResponse) && $otpResponse['status'] === 'success') {
                Log::info($otpMessage ? $mobileNumber . ':->>' . $otpMessage : 'Not Found');
                DB::table('saved_otps')->upsert([
                    [
                        'nid'    => $nidNumber,
                        'mobile' => $mobileNumber,
                        'otp'    => $otp,
                        'created_at' => now(),
                    ]
                ], ['nid', 'mobile'], ['otp', 'created_at']);

                $savedOtp = DB::table('saved_otps')->where([
                    'mobile' => $mobileNumber,
                    'nid'    => $nidNumber,
                ])->value('otp');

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
                        'category'  => $request->category == "resend" ? 2 : 1,
                        'send_time' => $currentDateTime,
                    ]);
                }

                return response()->json(['status' => true, 'message' => __('bangla.OTP_SEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER'), 'data' => ['otp' => $savedOtp]], 200);
            } else {
                return Response::json([
                    'success' => false,
                    'heading' => 'Error',
                    'message' => __('bangla.OTP_NOT_SEND') . ', ' . ($responseArr['message'] ?? '')
                ], 401);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('bangla.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function otpVerificationAndGetNidInfo(Request $request)
    {
        $rules = $message = [];
        $otp = $request->otp;

        $rules = [
            'otp' => 'required',
        ];

        $message = [
            'otp.required' => __('bangla.PLEASE_ENTER_VALID_OTP'),
        ];

        $validator = Validator::make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 422);
        }

        $savedOtp = DB::table('saved_otps')->where(['nid' => $request->nid_no, 'mobile' => $request->mobile_no,])->first();

        $serverOtp = $savedOtp->otp ?? null;
        // Check if otp_created_at exists and is older than 5 minutes
        if (isset($savedOtp->created_at) && now()->diffInMinutes($savedOtp->created_at) > 5) {
            $otp = null; // Nullify the OTP
            DB::table('saved_otps')->where(['nid' => $request->nid_no, 'mobile' => $request->mobile_no,])->delete();
        }

        if ($serverOtp == $otp) {

            $nidNumber = $request->nid_no;
            $dateOfBirth = $request->date_of_birth;

            $payload = [
                'nid_no' => $nidNumber,
                'dob' => $dateOfBirth,
                'mobile_no' => $request->mobile_no,
            ];
            return response()->json([
                'status' => true,
                'message' => 'আপনার ওটিপি ভেরিফিকেশন সফল হয়েছে',
                'data' => [
                    'payload' => $payload,
                ],
            ], 200);
        } else {
            return Response::json(array('heading' => 'Error', 'message' => __('bangla.YOUR_OTP_IS_NOT_MATCHED')), 401);
        }
    }

    public function saveAllInfo(Request $request)
    {
        $fromNidPage = $request->is_from_nid_info_page;
        $basicInfoPage = $request->is_from_basic_info_page;
        $trainingInfoPage = $request->is_from_training_info_page;

        $request->merge(['email' => trim($request->email)]);

        // Validation for NID Info Page
        if ($fromNidPage == "true") {
            $rules = [
                'name' => 'required|max:40',
                'name_bn' => 'required|max:40',
                'fathers_name' => 'required|max:40',
                'mothers_name' => 'required|max:40',
                'permanent_address_type' => 'required',
                'permanent_division_id' => 'required',
                'permanent_district_id' => 'required',

                'permanent_upazila_id' => Rule::requiredIf(in_array($request->permanent_address_type, [1, 3])),
                'permanent_thana_id' => Rule::requiredIf($request->permanent_address_type == 2),
                'permanent_union_id' => Rule::requiredIf(function () use ($request) {
                    return empty($request->permanent_written_union_text) && $request->permanent_address_type == 1;
                }),
                'permanent_city_corporation_id' => Rule::requiredIf($request->permanent_address_type == 2),
                'permanent_pourashava_id' => Rule::requiredIf($request->permanent_address_type == 3),

                'permanent_post_office' => 'required',
                'permanent_ward_id' => Rule::requiredIf(function () use ($request) {
                    return empty($request->permanent_written_ward_text);
                }),
                'permanent_village' => 'required',
            ];

            $messages = [
                'name.required' => __('bangla.ENTER_YOUR_NAME_IN_ENGLISH'),
                'name.max' => __('bangla.NAME_EN_MAX_LENGTH'),
                'name_bn.required' => __('bangla.ENTER_YOUR_NAME_IN_BANGLA'),
                'name_bn.max' => __('bangla.NAME_BN_MAX_LENGTH'),
                'fathers_name.required' => __('bangla.ENTER_YOUR_FATHERS_NAME'),
                'fathers_name.max' => __('bangla.FATHERS_NAME_BN_MAX_LENGTH'),
                'mothers_name.required' => __('bangla.ENTER_YOUR_MOTHERS_NAME'),
                'mothers_name.max' => __('bangla.MOTHERS_NAME_BN_MAX_LENGTH'),

                'permanent_address_type.required_if' => __('bangla.ADDRESS_TYPE_MUST_BE_SELECTED'),
                'permanent_division_id.required' => __('bangla.DIVISION_MUST_BE_SELECTED'),
                'permanent_district_id.required' => __('bangla.DISTRICT_MUST_BE_SELECTED'),
                'permanent_upazila_id.required' => __('bangla.UPAZILA_MUST_BE_SELECTED'),
                'permanent_union_id.required' => __('bangla.UNION_MUST_BE_SELECTED'),
                'permanent_city_corporation_id.required' => __('bangla.CITY_CORPORATION_MUST_BE_SELECTED'),
                'permanent_thana_id.required' => __('bangla.THANA_MUST_BE_SELECTED'),
                'permanent_pourashava_id.required' => __('bangla.POURASHAVA_MUST_BE_SELECTED'),
                'permanent_post_office.required' => __('bangla.PLEASE_ENTER_POST_OFFICE'),
                'permanent_ward_id.required' => __('bangla.WARD_MUST_BE_SELECTED'),
                'permanent_village.required' => __('bangla.PLEASE_ENTER_VILLAGE_NAME'),
            ];

            $attributes = [
                'name' => 'Name',
                'name_bn' => 'Name(Bangla)',
                'fathers_name' => 'Fathers Name',
                'fathers_name' => 'Mothers Name',

                'permanent_address_type' => 'Address Type',
                'permanent_division_id' => 'Division',
                'permanent_district_id' => 'District',
                'permanent_upazila_id' => 'Upazila',
                'permanent_union_id' => 'Union',
                'permanent_city_corporation_id' => 'City Corporation',
                'permanent_thana_id' => 'Thana',
                'permanent_pourashava_id' => 'Pourashava',
                'permanent_post_office' => 'Post Office',
                'permanent_ward_id' => 'Ward',
                'permanent_village' => 'Village/Area/Holding No',
            ];

            $validator = Validator::make($request->all(), $rules, $messages, $attributes);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors(),
                ], 422);
            }

            return response()->json([
                'status' => true,
                'message' => 'আপনার প্রথম ধাপের যাচাইকরণ সফল হয়েছে',
            ], 200);
        }

        // Validation for Basic Info Page
        if ($basicInfoPage == "true") {
            $rules =  [
                'gender' => 'required',
                'email' => 'nullable|email',
                'password' => 'required|min:8|confirmed|complex_password|required_with:password_confirmation', // Use complex password rule
                'password_confirmation' => 'required|required_with:password',

                'same_as_permanent_address' => 'required|in:1,2',
                'present_address_type' => 'required_if:same_as_permanent_address,2',
                'present_division_id' => Rule::requiredIf($request->same_as_permanent_address == 2),
                'present_district_id' => Rule::requiredIf($request->same_as_permanent_address == 2),
                'present_upazila_id' => Rule::requiredIf($request->same_as_permanent_address == 2 && in_array($request->present_address_type, [1, 3])),
                'present_thana_id' => Rule::requiredIf($request->same_as_permanent_address == 2 && $request->present_address_type == 2),
                'present_city_corporation_id' => Rule::requiredIf($request->same_as_permanent_address == 2 && $request->present_address_type == 2),
                'present_pourashava_id' => Rule::requiredIf($request->same_as_permanent_address == 2 && $request->present_address_type == 3),
                'present_union_id' => Rule::requiredIf(function () use ($request) {
                    return empty($request->present_written_union_text) &&
                        request('same_as_permanent_address') == 2 &&
                        request('present_address_type') == 1;
                }),

                'present_ward_id' => Rule::requiredIf(function () use ($request) {
                    return empty($request->present_written_ward_text) && request('same_as_permanent_address') == 2;
                }),

                'present_post_office' => Rule::requiredIf($request->same_as_permanent_address == 2),
                'present_village' => Rule::requiredIf($request->same_as_permanent_address == 2),
                'ansar_id' => 'nullable|max:16',
                'blood_group' => 'nullable',
            ];

            $messages = [
                'email.email' => __('bangla.EMAIL_MUST_BE_VALID'),
                'gender.required' => __('bangla.GENDER_MUST_BE_SELECTED'),
                'password.complex_password' => __('bangla.COMPLEX_PASSWORD_INSTRUCTION'),
                'password.required_with' => __('bangla.THE_CONFIRMATION_PASSWORD_IS_REQUIRED_WHEN_PASSWORD_IS_PROVIDED'),
                'password_confirmation.required_with' => __('bangla.THE_PASSWORD_IS_REQUIRED_WHEN_CONFIRMATION_PASSWORD_IS_PROVIDED'),
                'password.confirmed' => __('bangla.THE_PASSWORD_AND_CONFIRMATION_PASSWORD_DO_NOT_MATCH'),
                'password.required' => __('bangla.PAASWORD_IS_REQUIRED'),
                'password.min' => __('bangla.PAASWORD_MUST_BE_AT_LEAST_EIGHT_CHAR'),
                'password_confirmation.required' => __('bangla.PAASWORD_CONFIRMATION_IS_REQUIRED'),

                'present_address_type.required_if' => __('bangla.ADDRESS_TYPE_MUST_BE_SELECTED'),
                'present_division_id.required' => __('bangla.DIVISION_MUST_BE_SELECTED'),
                'present_district_id.required' => __('bangla.DISTRICT_MUST_BE_SELECTED'),
                'present_upazila_id.required' => __('bangla.UPAZILA_MUST_BE_SELECTED'),
                'present_thana_id.required' => __('bangla.THANA_MUST_BE_SELECTED'),
                'present_union_id.required' => __('bangla.UNION_MUST_BE_SELECTED'),
                'present_city_corporation_id.required' => __('bangla.CITY_CORPORATION_MUST_BE_SELECTED'),
                'present_pourashava_id.required' => __('bangla.POURASHAVA_MUST_BE_SELECTED'),
                'present_ward_id.required' => __('bangla.WARD_MUST_BE_SELECTED'),
                'present_village.required' => __('bangla.PLEASE_ENTER_VILLAGE_NAME'),
                'present_post_office.required' => __('bangla.PLEASE_ENTER_POST_OFFICE'),
                'ansar_id.max' => __('bangla.ANSAR_ID_RANGE'),
            ];

            $attributes = [
                'gender' => 'Gender',
                'email' => 'Email',
                'password' => 'Password',
                'password_confirmation' => 'Confirm Password',

                'present_address_type' => 'Address Type',
                'present_division_id' => 'Division',
                'present_district_id' => 'District',
                'present_upazila_id' => 'Upazila',
                'present_thana_id' => 'Thana',
                'present_union_id' => 'Union',
                'present_city_corporation_id' => 'City Corporation',
                'present_pourashava_id' => 'Pourashava',
                'present_post_office' => 'Post Office',
                'present_ward_id' => 'Ward',
                'present_village' => 'Village/Area/Holding No',
                'ansar_id' => 'Ansar Id',
                'blood_group' => 'Blood Group',
            ];

            $validator = Validator::make($request->all(), $rules, $messages, $attributes);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()
                ], 422);
            }
            if ($request->training_status == 1) {
                return response()->json([
                    'status' => true,
                    'message' => 'আপনার দ্বিতীয় ধাপের যাচাইকরণ সফল হয়েছে'
                ], 200);
            }
        }

        // Validation for Training Info Page
        if ($trainingInfoPage == "true") {
            $rules =  [
                'center' => 'required_if:training_status,1',
                'training_id' => 'required_if:training_status,1',
                'training_start_date' => 'required_if:training_status,1',
                'training_end_date' => 'required_if:training_status,1',
                'certificate_no' => 'required_if:training_status,1|max:16',
            ];

            // Attachment validation
            if ($request->hasFile('attachment')) {
                $rules['attachment'] = 'max:2048|mimes:pdf';
            }

            $messages = [
                'training_id.required_if' => __('bangla.TRAINING_MUST_BE_SELECTED'),
                'training_start_date.required_if' => __('bangla.PLEASE_SELECT_TRAINING_START_DATE'),
                'training_end_date.required_if' => __('bangla.PLEASE_SELECT_TRAINING_END_DATE'),
                'center.required_if' => __('bangla.ENTER_CENTER_NAME'),
                'certificate_no.required_if' => __('bangla.PLEASE_ENTER_ISSUED_CERTIFICATE_NO'),
                'certificate_no.max' => __('bangla.CERTIFICATE_NUMBER_RANGE'),
                'attachment.required_if' => __('bangla.PLEASE_UPLOAD_TRAINING_ATTACHMENT'),
            ];

            $attributes = [
                'training_id' => 'Training',
                'training_start_date' => 'Training Start Date',
                'training_end_date' => 'Training End Date',
                'center' => 'Center',
                'certificate_no' => 'Certificate no',
            ];

            $validator = Validator::make($request->all(), $rules, $messages, $attributes);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()
                ], 422);
            }
        }

        $mobileNumber = $request->mobile_no;

        if (!DB::table('saved_otps')->where('mobile', $mobileNumber)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'ওটিপি পাওয়া যায়নি!',
            ], 404); // Not Found
        }

        try {
            DB::beginTransaction();
            DB::table('saved_otps')->where('mobile', $mobileNumber)->delete();

            // Create the member
            $member = Member::create([
                'mobile_no' => $mobileNumber,
                'gender' => $request->gender,
                'training_status' => $request->training_status ?? '2', // 1 = Trained, 2 = Untrained
                'member_status_id' => 1, // 1 = Pending
                'member_from' => 3, // 3 = API
                'nid_verified' => 2, // 2 = No
                'email' => !empty($request->email) ? $request->email : null,
                'ansar_id' => $request->ansar_id,
                'password' => bcrypt($request->password),
            ]);


            // Create NID information
            MemberNidInfo::insert([
                'member_id' => $member->id,
                'nid_no' => $request->nid_no ?? null,
                'date_of_birth' => $request->date_of_birth ?? null,
                'name' => $request->name ?? null,
                'name_bn' => $request->name_bn ?? null,
                'fathers_name' => $request->fathers_name ?? null,
                'mothers_name' => $request->mothers_name ?? null,
            ]);

            $permanentAddressType = $request->permanent_address_type;

            if ($permanentAddressType == 2) {
                $upazilaId = $request->permanent_thana_id;
                $upazilaText = $request->permanent_thana_text;
            } else {
                $upazilaId = $request->permanent_upazila_id;
                $upazilaText = $request->permanent_upazila_text;
            }

            $permanentCityCorporationId = $request->permanent_city_corporation_id;
            $permanentPourashavaId = $request->permanent_pourashava_id;
            $permanentUnionId = $request->permanent_union_id;
            $permanentWardId = $request->permanent_ward_id;

            $permanentUnionText = $request->permanent_union_text;
            $permanentWardText = $request->permanent_ward_text;

            $permanentAddressArr = [
                'member_id' => $member->id,
                'address_type' => $permanentAddressType ?? null,
                'division_id' => $request->permanent_division_id ?? null,
                'district_id' => $request->permanent_district_id ?? null,
                'upazila_id' => $upazilaId ?? null,
                'union_id' =>  $permanentUnionId ?? null,
                'city_corporation_id' => $permanentCityCorporationId ?? null,
                'pourashava_id' => $permanentPourashavaId ?? null,
                'post_office' => $request->permanent_post_office ?? null,
                'ward_id' => $permanentWardId ?? null,
                'village' => $request->permanent_village ?? null,

                'division_matched' => $request->permanent_division_id ? 1 : null,
                'district_matched' => $request->permanent_district_id ? 1 : null,
                'upazila_matched' => $upazilaId ? 1 : null,
                'pourashava_matched' => $request->permanent_pourashava_id ? 1 : null,
                'city_corporation_matched' => $request->permanent_city_corporation_id ? 1 :  null,
                'union_matched' => $request->permanent_union_id ? 1 : null,
                'ward_matched' => $request->permanent_ward_id ? 1 : null,

                'division_nid' => $request->permanent_division_text ?? null,
                'district_nid' => $request->permanent_district_text ?? null,
                'upazila_nid' => $upazilaText ?? null,
                'city_corporation_or_pourashava_nid' => $permanentAddressType == 2 ? $request->permanent_city_corporation_text : ($permanentAddressType == 3 ? $request->permanent_pourashava_text : null),
                'union_or_ward_nid' => $permanentAddressType == 1
                    ? ($permanentUnionText ?? $request->permanent_written_union_text)
                    : (
                        in_array($permanentAddressType, [2, 3])
                        ? ($permanentWardText ?? $request->permanent_written_ward_text)
                        : null
                    ),

                'ward_for_union_porishod_nid' => $permanentAddressType == 1 ? ($permanentWardText ?? $request->permanent_written_ward_text)  : null,
                'post_office_nid' => $request->permanent_post_office ?? null,
                'village_nid' => $request->permanent_village ?? null,
            ];

            $presentAddressType = $request->present_address_type;
            $presentUnionId = $request->present_union_id;
            $presentWardId = $request->present_ward_id;

            $presentAddressArr = [
                'member_id' => $member->id,
                'address_type' => $request->present_address_type ?? null,
                'division_id' => $request->present_division_id ?? null,
                'district_id' => $request->present_district_id ?? null,
                'upazila_id' => $request->present_address_type == 2 ? $request->present_thana_id : $request->present_upazila_id,
                'union_id' => $presentUnionId ?? null,
                'city_corporation_id' => $request->present_city_corporation_id ?? null,
                'pourashava_id' => $request->present_pourashava_id ?? null,
                'ward_id' => $presentWardId ?? null,
                'village' => $request->present_village ?? null,
                'post_office' => $request->present_post_office ?? null,

                'union_or_ward_nid' => $presentAddressType == 1 ? $request->present_written_union_text : null,
                'ward_nid' => $request->present_written_ward_text  ?? null,
            ];

            MemberPermanentAddressInfo::insert($permanentAddressArr);

            if ($request->same_as_permanent_address == '1') {
                $isSameAddress = [
                    'member_id' => $member->id,
                    'address_type' => $permanentAddressType ?? null,
                    'same_as_permanent' => 1,
                    'division_id' => $request->permanent_division_id ?? null,
                    'district_id' => $request->permanent_district_id ?? null,
                    'upazila_id' => $upazilaId ?? null,
                    'union_id' => $request->permanent_union_id ?? null,
                    'city_corporation_id' => $request->permanent_city_corporation_id ?? null,
                    'pourashava_id' => $request->permanent_pourashava_id ?? null,
                    'post_office' => $request->permanent_post_office ?? null,
                    'ward_id' => $request->permanent_ward_id ?? null,
                    'village' => $request->permanent_village ?? null,

                    'union_or_ward_nid' => $permanentAddressType == 1 ? $request->permanent_written_union_text : null,
                    'ward_nid' =>  $request->permanent_written_ward_text ??  null,
                ];
                MemberPresentAddressInfo::create($isSameAddress);
            } else {
                MemberPresentAddressInfo::create($presentAddressArr);
            }


            // Save Training Info if Trained
            if ($request->training_status == 1) {

                $attachment = $request->file('attachment');
                $path = null;
                if (!empty($attachment)) {
                    $attachmentName = $mobileNumber . "_" . uniqid() . "." . $attachment->getClientOriginalExtension();
                    $path = $attachment->storeAs('uploads/training', $attachmentName, 'public');
                }

                MemberTrainingInfo::insert([
                    'member_id' => $member->id,
                    'training_id' => $request->training_id,
                    'training_start_date' => Helper::dateFormatConvert($request->training_start_date),
                    'training_end_date' => Helper::dateFormatConvert($request->training_end_date),
                    'center' => $request->center,
                    'certificate_no' => $request->certificate_no,
                    'attachment' => $path,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Save Personal Info
            if (isset($request->blood_group)) {
                $bloodGroupId = $request->blood_group;
                MemberPersonalInfo::insert([
                    'member_id' => $member->id,
                    'blood_group' => !empty($bloodGroupId) ? $bloodGroupId : null,
                ]);
            }

            DB::commit();

            $loginRequest = new Request([
                'mobile_no' => $member->mobile_no,
                'password' => $request->password,
            ]);

            return $this->signin($loginRequest);
        } catch (\Exception $e) {
            DB::rollback();
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => __('bangla.APPLICATION_NOT_SUBMITTED')), 401);
        }
    }

    public function signin(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'mobile_no' => 'required',
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $member = Member::where('mobile_no', $request->mobile_no)->first();

            if (!$member || !Hash::check($request->password, $member->password)) {
                return response()->json([
                    'status' => false,
                    'message' => __('bangla.THE_PROVIDED_CREDENTIALS_DO_NOT_MATCH_OUR_RECORDS')
                ], 401);
            }

            $token = $member->createToken('member_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'সাইন ইন সফলভাবে সম্পন্ন হয়েছে',
                'token' => $token,
                'data' => [
                    'member' => [
                        'id' => $member['id'],
                        'ansar_id' => $member['ansar_id'],
                        'name' => $member->memberNidInfo['name'],
                        'name_bn' => $member->memberNidInfo['name_bn'],
                        'mobile_no' => $member['mobile_no'],
                        'photo' => $member['photo'],
                    ],
                ],
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('bangla.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'status' => true,
                'message' => 'সফলভাবে লগ আউট হয়েছে'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('bangla.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function getBasicInfo(Request $request)
    {
        $genderList = collect(Helper::getGenderListBn())
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })->values()->toArray();

        $addressTypeList = collect(Helper::addressTypeListBn())
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })->values()->toArray();

        $pourashavaTypeList = collect(Helper::pourashavaTypeArrBn())
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })->values()->toArray();

        $bloodGroupList = collect(Helper::getBloodGroup())
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })->values()->toArray();

        $divisionList = Division::status('1')
            ->orderBy('order', 'asc')
            ->status('1')
            ->where('hide_from_frontend', '!=', '1')
            ->get(['id', 'name_bn'])
            ->map(function ($division) {
                return [
                    'id' => $division->id,
                    'name' => $division->name_bn,
                ];
            })->toArray();

        return response()->json([
            'status' => true,
            'message' => 'মৌলিক তথ্য সফলভাবে পাচ্ছেন',
            'data' => [
                'genderList' => $genderList,
                'bloodGroupList' => $bloodGroupList,
                'addressTypeList' => $addressTypeList,
                'divisionList' => $divisionList,
                'pourashavaTypeList' => $pourashavaTypeList
            ],
        ], 200);
    }
    public function memberProfile(Request $request)
    {
        try {
            $userId = $request->user()->id;
            $member = Member::where('id', $userId)->first();

            if (empty($member)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Member not found'
                ], 404);
            }

            $memberAcademicInfo = MemberAcademicInformation::join('academic_level', 'academic_level.id', 'member_academic_information.academic_level_id')
                ->where('member_academic_information.member_id',  $member['id'])
                ->select(
                    'academic_level.education_deg_bng as academic_level',
                    'member_academic_information.institute_name',
                    'member_academic_information.department',
                    'member_academic_information.result',
                    'member_academic_information.year',
                    'member_academic_information.remarks'
                )
                ->get();

            $memberTrainingInfo = MemberTrainingInfo::join('trainings', 'trainings.id', 'member_training_information.training_id')
                ->leftJoin('designations', 'designations.id', 'member_training_information.designation_id')
                ->where('member_training_information.member_id', $member['id'])
                ->select(
                    'trainings.training_title',
                    'member_training_information.center',
                    'designations.name as designation',
                    'member_training_information.training_start_date',
                    'member_training_information.training_end_date',
                    'member_training_information.attachment',
                    'member_training_information.certificate_no',
                )
                ->get();

            $permanentUnionName = $permanentWardName = $permanentWardText = null;

            if ($member->memberPermanentAddressInfo->union?->name_bn) {
                $permanentUnionName = $member->memberPermanentAddressInfo->union?->name_bn;
            } else {
                $permanentUnionText = $member->memberPermanentAddressInfo['address_type'] == 1 ? $member->memberPermanentAddressInfo['union_or_ward_nid'] : null;
            }

            if ($member->memberPermanentAddressInfo->ward?->name_bn) {
                $permanentWardName = $member->memberPermanentAddressInfo->ward?->name_bn;
            } else {
                $permanentWardText = $member->memberPermanentAddressInfo['address_type'] == 1 ? $member->memberPermanentAddressInfo['ward_for_union_porishod_nid'] : $member->memberPermanentAddressInfo['union_or_ward_nid'];
            }

            $bloodGroupId =  $member->memberPersonalInfo['blood_group'];
            $bloodGroup =  Helper::getBloodGroup($bloodGroupId);

            return response()->json([
                'status' => true,
                'message' => 'সদস্য প্রোফাইল',
                'data' => [
                    'basic_info' => [
                        'id' => $member['id'],
                        'ansar_id' => $member['ansar_id'],
                        'vdp_id' => $member['vdp_id'],
                        'mobile_no' => $member['mobile_no'],
                        'email' => $member['email'],
                        'gender' => $member['gender'],
                        'certificate_no' => $member['certificate_no'],
                        'photo' => $member['photo'],
                        'nid_no' => $member->memberNidInfo['nid_no'],
                        'date_of_birth' => $member->memberNidInfo['date_of_birth'],
                        'name' => $member->memberNidInfo['name'],
                        'name_bn' => $member->memberNidInfo['name_bn'],
                        'fathers_name' => $member->memberNidInfo['fathers_name'],
                        'mothers_name' => $member->memberNidInfo['mothers_name'],
                        'signature' => $member['signature'],
                        'thumb_image' => $member['thumb_image'],
                        'training_status' => $member['training_status'],
                        'nid_verified' => $member['nid_verified'],
                        'blood_group' => $bloodGroup,
                    ],
                    'member_present_address' => [
                        'member_id' => $member->memberPresentAddressInfo['member_id'],
                        'address_type' => $member->memberPresentAddressInfo['address_type'],
                        'same_as_permanent' => $member->memberPresentAddressInfo['same_as_permanent'],

                        'division' => $member->memberPresentAddressInfo->division?->name_bn,
                        'district' => $member->memberPresentAddressInfo->district?->name_bn,
                        'city_corporation' => $member->memberPresentAddressInfo->cityCorporation?->name_bn,
                        'pourashava' => $member->memberPresentAddressInfo->pourashava?->name_bn,
                        'upazila' => $member->memberPresentAddressInfo->upazila?->name_bn,
                        'union' => $member->memberPresentAddressInfo->union?->name_bn ? $member->memberPresentAddressInfo->union?->name_bn : ($member->memberPresentAddressInfo['address_type'] == 1 ? $member->memberPresentAddressInfo['union_or_ward_nid'] : null),
                        'ward' => ($member->memberPresentAddressInfo->ward?->name_bn ? $member->memberPresentAddressInfo->ward?->name_bn : $member->memberPresentAddressInfo['ward_nid']) ?? null,

                        'village' => $member->memberPresentAddressInfo['village'],
                        'post_office' => $member->memberPresentAddressInfo['post_office'],
                    ],
                    'member_permanent_address' => [
                        'member_id' => $member->memberPermanentAddressInfo['member_id'],
                        'address_type' => $member->memberPermanentAddressInfo['address_type'],

                        'division' => $member->memberPermanentAddressInfo->division?->name_bn,
                        'district' => $member->memberPermanentAddressInfo->district?->name_bn,
                        'city_corporation' => $member->memberPermanentAddressInfo->cityCorporation?->name_bn,
                        'pourashava' => $member->memberPermanentAddressInfo->pourashava?->name_bn,
                        'upazila' => $member->memberPermanentAddressInfo->upazila?->name_bn,
                        'union' => $permanentUnionName ? $permanentUnionName : $permanentUnionText,
                        'ward' => $permanentWardName ? $permanentWardName : $permanentWardText,

                        'village' => $member->memberPermanentAddressInfo['village'],
                        'post_office' => $member->memberPermanentAddressInfo['post_office'],
                    ],
                    'academic_info' => $memberAcademicInfo ?? null,
                    'training_info' => $memberTrainingInfo ?? null,
                ],
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('bangla.SOMETHING_WENT_WRONG'),
            ], 500);
        }
    }

    public function memberProfileEdit(Request $request)
    {
        $user = $request->user();
        $data['member'] = $user->only([
            'id',
            'ansar_id',
            'vdp_id',
            'mobile_no',
            'email',
            'photo',
            'signature',
            'thumb_image',
        ]);

        $memberNidInfo = $user->memberNidInfo;
        $data['memberNidInfo'] = $memberNidInfo->only([
            'name',
            'name_bn'
        ]);


        $memberPresentAddressInfo = $user->memberPresentAddressInfo;
        $data['memberPresentAddressInfo'] = $memberPresentAddressInfo->only([
            'id',
            'member_id',
            'address_type',
            'same_as_permanent',
            'division_id',
            'district_id',
            'city_corporation_id',
            'pourashava_id',
            'upazila_id',
            'union_id',
            'ward_id',
            'village',
            'post_office',
            'union_or_ward_nid',
            'ward_nid',
        ]);

        $addressTypeList = collect(Helper::addressTypeListBn())
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })->values()->toArray();


        $addressType = $memberPresentAddressInfo->address_type;
        $data['addressTypeList'] = $addressTypeList;

        $divisionList = Division::status('1')
            ->orderBy('order', 'asc')
            ->status('1')
            ->where('hide_from_frontend', '!=', '1')
            ->get(['id', 'name_bn'])
            ->map(function ($division) {
                return [
                    'id' => $division->id,
                    'name' => $division->name_bn,
                ];
            })->toArray();

        $data['divisionList'] = $divisionList;


        $districtList =  District::status('1')->where('division_id', $memberPresentAddressInfo->division_id)
            ->orderBy('order', 'asc')
            ->get(['id', 'name_bn'])
            ->map(function ($district) {
                return [
                    'id' => $district->id,
                    'name' => $district->name_bn,
                ];
            })->toArray();


        $data['districtList'] = $districtList;

        $upazilaList =  Upazila::status('1')
            ->where('district_id', $memberPresentAddressInfo->district_id)
            ->orderBy('order', 'asc')
            ->get(['id', 'name_bn'])
            ->map(function ($upazila) {
                return [
                    'id' => $upazila->id,
                    'name' => $upazila->name_bn,
                ];
            })
            ->prepend(['id' => '', 'name' => __('bangla.SELECT_UPAZILA_OPT')])
            ->toArray();

        $data['upazilaList'] = $upazilaList;

        $thanaList = CityCorporationToThana::join('upazilas', 'upazilas.id', '=', 'city_corporation_to_thana_setup.thana_id')
            ->where('city_corporation_to_thana_setup.city_corporation_id', $memberPresentAddressInfo->city_corporation_id)
            ->orderBy('upazilas.order', 'asc')
            ->select('upazilas.id as upazila_id', 'upazilas.name_bn as name')
            ->get()
            ->map(function ($thana) {
                return [
                    'id' => $thana->upazila_id,
                    'name' => $thana->name,
                ];
            })
            ->prepend(['id' => '', 'name' => __('bangla.SELECT_THANA_OPT')])
            ->toArray();

        $data['thanaList'] = $thanaList;

        $unionList =  Union::status('1')->where('upazila_id', $memberPresentAddressInfo->upazila_id)
            ->orderBy('order', 'asc')
            ->get(['id', 'name_bn'])
            ->map(function ($union) {
                return [
                    'id' => $union->id,
                    'name' => $union->name_bn,
                ];
            })
            ->prepend(['id' => '', 'name' => __('bangla.SELECT_UNION_OPT')])
            ->toArray();

        $data['unionList'] = $unionList;
        $pourashavaList = $cityCorporationList = [];
        if ($addressType == 1) {
            $wardList = UnionToWardSetup::with('ward')
                ->where('union_to_ward_setup.union_id', $memberPresentAddressInfo->union_id)
                ->join('wards', 'wards.id', '=', 'union_to_ward_setup.ward_id')
                ->orderBy('wards.order', 'asc')
                ->select('union_to_ward_setup.ward_id as id', 'wards.name_bn as name')
                ->get()
                ->map(function ($ward) {
                    return [
                        'id' => $ward->id,
                        'name' => $ward->name,
                    ];
                })
                ->prepend(['id' => '', 'name' => __('bangla.SELECT_WARD_OPT')])
                ->toArray();
        } else if ($addressType == 2) {

            $wardList = CityCorporationToWardSetup::join('city_corporation_to_thana_setup', 'city_corporation_to_thana_setup.thana_id', '=', 'city_corporation_to_ward_setup.thana_id')
                ->join('wards', 'wards.id', '=', 'city_corporation_to_ward_setup.ward_id')
                ->where('city_corporation_to_thana_setup.city_corporation_id', $memberPresentAddressInfo->city_corporation_id)
                ->where('city_corporation_to_ward_setup.thana_id', $memberPresentAddressInfo->upazila_id)
                ->orderBy('wards.order', 'asc')
                ->select('city_corporation_to_ward_setup.ward_id as id', 'wards.name_bn as name')
                ->get()
                ->map(function ($ward) {
                    return [
                        'id' => $ward->id,
                        'name' => $ward->name,
                    ];
                })
                ->prepend(['id' => '', 'name' => __('bangla.SELECT_WARD_OPT')])
                ->toArray();

            $cityCorporationList =  CityCorporation::status('1')
                ->where('district_id', $memberPresentAddressInfo->district_id)
                ->orderBy('order', 'asc')
                ->get(['id', 'name_bn'])
                ->map(function ($cityCorporation) {
                    return [
                        'id' => $cityCorporation->id,
                        'name' => $cityCorporation->name_bn,
                    ];
                })
                ->prepend(['id' => '', 'name' => __('bangla.SELECT_CITY_CORPORATION_OPT')])
                ->toArray();
        } else if ($addressType == 3) {
            $wardList = PourashavaToWardSetup::with('ward')
                ->where('pourashava_to_ward_setup.pourashava_id', $memberPresentAddressInfo->pourashava_id)
                ->join('wards', 'wards.id', '=', 'pourashava_to_ward_setup.ward_id')
                ->orderBy('wards.order', 'asc')
                ->select('pourashava_to_ward_setup.ward_id as id', 'wards.name_bn as name')
                ->get()
                ->map(function ($ward) {
                    return [
                        'id' => $ward->id,
                        'name' => $ward->name,
                    ];
                })
                ->prepend(['id' => '', 'name' => __('bangla.SELECT_WARD_OPT')])
                ->toArray();

            $pourashavaList =  Pourashava::status('1')
                ->where('district_id', $memberPresentAddressInfo->district_id)
                ->orWhere('upazila_id', $memberPresentAddressInfo->upazila_id)
                ->orderBy('order', 'asc')
                ->get(['id', 'name_bn'])
                ->map(function ($pourashava) {
                    return [
                        'id' => $pourashava->id,
                        'name' => $pourashava->name_bn,
                    ];
                })
                ->prepend(['id' => '', 'name' => __('bangla.SELECT_POURASHAVA_OPT')])
                ->toArray();
        }

        $data['cityCorporationList'] = $cityCorporationList;
        $data['pourashavaList'] = $pourashavaList;
        $data['wardList'] = $wardList;

        return response()->json([
            'status' => true,
            'message' => 'Members Edit Profile data has been loaded successfully',
            'data' => $data,
        ], 200);
    }

    public function updateMembersProfile(Request $request)
    {
        if ($request->same_as_permanent_address == 1) {
            $sameAsPermanent = 1;
        } else {
            $sameAsPermanent = 2;
        }

        $rules = [
            // Address validation based on conditions
            'present_address_type' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2),
            'division_id' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2),
            'district_id' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2),

            'upazila_id' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2 && in_array(request('present_address_type'), [1, 3])),
            'thana_id' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2 && request('present_address_type') == 2),
            'union_id' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2 && request('present_address_type') == 1),
            'city_corporation_id' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2 && request('present_address_type') == 2),
            'pourashava_id' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2 && request('present_address_type') == 3),

            'ward_id' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2),
            'village' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2),
            'post_office' => Rule::requiredIf(fn() => request('same_as_permanent_address') == 2),

        ];

        // If there's a photo, apply file validation rules
        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,jpg';
        }
        // If there's a signature, apply file validation rules
        if ($request->file('signature')) {
            $rules['signature'] = 'max:2048|mimes:jpeg,png,jpg';
        }

        $messages = [
            'present_address_type.required' => 'Address Type must be selected!',
            'division_id.required_if' => 'Division must be selected!',
            'district_id.required_if' => 'District must be selected!',
            'upazila_id.required_if' => 'Upazila/Thana must be selected!',
            'thana_id.required_if' => 'Thana must be selected!',
            'union_id.required_if' => 'Union must be selected!',
            'city_corporation_id.required_if' => 'City Corporation must be selected!',
            'pourashava_id.required_if' => 'Pourashava must be selected!',
            'ward_id.required_if' => 'Ward must be selected!',
            'village.required_if' => 'Please enter Village/Area!',
            'post_office.required_if' => 'Please enter Post Office!',
        ];

        $attributes = [
            'present_address_type' => 'Address Type',
            'division_id' => 'Division',
            'district_id' => 'District',
            'upazila_id' => 'Upazila/Thana',
            'union_id' => 'Union',
            'city_corporation_id' => 'City Corporation',
            'pourashava_id' => 'Pourashava',
            'ward_id' => 'Ward',
            'village' => 'Village/Area',
            'post_office' => 'Post Office',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'status' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        DB::beginTransaction();
        try {

            $member = $request->user();

            /* update photo */
            $photo = $request->file('photo');
            $prevImgName = $request->previous_photo;

            if ($photo) {
                // Upload new photo
                $attachmentName = $member->mobile_no . '_' . uniqid() . "." . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('uploads/members/photo', $attachmentName, 'public');

                // Delete old photo if it exists
                if (!empty($member->photo) && Storage::disk('public')->exists($member->photo)) {
                    Storage::disk('public')->delete($member->photo);
                }

                $mainTable['photo'] = $path;
            } else {
                // Keep existing photo
                $mainTable['photo'] = $prevImgName;
            }


            /* update signature */
            $signature = $request->file('signature');
            $prevSignatureName = $request->previous_signature;

            if ($signature) {
                // Generate a unique name and store the new signature
                $signatureName = $member->mobile_no . '_' . uniqid() . "." . $signature->getClientOriginalExtension();
                $signaturePath = $signature->storeAs('uploads/members/signature', $signatureName, 'public');

                // Delete old signature if it exists
                if (!empty($member->signature) && Storage::disk('public')->exists($member->signature)) {
                    Storage::disk('public')->delete($member->signature);
                }

                $mainTable['signature'] = $signaturePath;
            } elseif ($request->has('remove_signature') && $request->remove_signature == '1') {
                // Explicitly remove signature if requested
                if (!empty($prevSignatureName) && Storage::disk('public')->exists($prevSignatureName)) {
                    Storage::disk('public')->delete($prevSignatureName);
                }
                $mainTable['signature'] = null;
            } else {
                // Keep existing signature
                $mainTable['signature'] = $prevSignatureName;
            }

            // Save changes
            $member->update($mainTable);

            // Retrieve member permanent address information
            $memberPermanentAddress = MemberPermanentAddressInfo::where('member_id', $member->id)->first();

            if (!$memberPermanentAddress) {
                return Response::json(array('success' => false, 'heading' => 'Error', 'message' =>  __('bangla.MEMBER_NOT_FOUND')), 401);
            }

            // Prepare the base present address array with common values
            $presentAddressArr = [
                'member_id' => $member->id,
                'same_as_permanent' => $sameAsPermanent ?? null,
            ];

            // Common logic for determining address fields based on condition
            $addressFields = [
                'address_type' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->address_type : $request->present_address_type ?? null,
                'division_id' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->division_id : $request->division_id ?? null,
                'district_id' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->district_id : $request->district_id ?? null,
                'upazila_id' => $request->same_as_permanent_address == '1'
                    ? $memberPermanentAddress->upazila_id
                    : ($request->present_address_type == 2 ? $request->thana_id : $request->upazila_id ?? null),
                'union_id' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->union_id : $request->union_id ?? null,
                'city_corporation_id' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->city_corporation_id : $request->city_corporation_id ?? null,
                'pourashava_id' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->pourashava_id : $request->pourashava_id ?? null,
                'ward_id' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->ward_id : ($request->ward_id === 'null' ? null : $request->ward_id),
                'village' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->village : $request->village ?? null,
                'post_office' => $request->same_as_permanent_address == '1' ? $memberPermanentAddress->post_office : $request->post_office ?? null,

                'union_or_ward_nid' => $request->written_union_text ?? null,
                'ward_nid' => $request->written_ward_text ?? null,
            ];

            // Merge arrays (common + dynamic address fields)
            $presentAddressArr = array_merge($presentAddressArr, $addressFields);

            // Update the database
            MemberPresentAddressInfo::where('member_id', $member->id)->update($presentAddressArr);

            DB::commit();
            return Response::json(array('success' => true, 'heading' => 'Success', 'message' =>  __('bangla.PROFILE_HAS_BEEN_UPDATED_SUCCESSFULLY')), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' =>  __('bangla.PROFILE_COULD_NOT_BE_UPDATED_SUCCESSFULLY')), 401);
        }
    }
    public function updateMembersLoginCredential(Request $request)
    {
        $member = $request->user();
        $rules = [
            'email' => 'nullable|email|unique:members,email,' . $member->id,
            'password' => 'required|min:8|confirmed|complex_password|required_with:password_confirmation', // Use complex password rule
            'password_confirmation' => 'required|required_with:password',
        ];

        $messages = [
            'password.complex_password' => 'The password must include an uppercase letter, a lowercase letter, a number, and a special character!',
            'password.required_with' => 'The confirmation password is required when password is provided!',
            'password_confirmation.required_with' => 'The password is required when confirmation password is provided!',
            'email.required' => 'Please enter a valid Email Address!',
        ];

        $attributes = [
            'email' => 'Email',
            'password' => 'Password',
            'password_confirmation' => 'Confirm Password',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {

            // Save changes
            $member->update(
                [
                    'email' => !empty($request->email) ? $request->email : $member->email,
                    'password' => !empty($request->password) ? bcrypt($request->password) : $member->password,
                ]
            );

            DB::commit();
            return Response::json(array('success' => true, 'heading' => 'Success', 'message' =>  __('bangla.PROFILE_HAS_BEEN_UPDATED_SUCCESSFULLY')), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' =>  __('bangla.PROFILE_COULD_NOT_BE_UPDATED_SUCCESSFULLY')), 401);
        }
    }

    public function getDistrict(Request $request)
    {
        $divisionId = $request->division_id;

        $districtList = District::status('1')
            ->where('division_id', $divisionId)
            ->orderBy('order', 'asc')
            ->get(['id', 'name_bn']) // select specific columns
            ->map(function ($district) {
                return [
                    'id' => $district->id,
                    'name' => $district->name_bn,
                ];
            })->toArray();

        return response()->json([
            'status' => true,
            'message' => 'District has been loaded successfully',
            'data' => [
                'districtList' => $districtList,
            ],
        ], 200);
    }

    public function getCityCorporation(Request $request)
    {
        $districtId = $request->district_id;
        $cityCorporationList = CityCorporation::status('1')
            ->where('district_id', $districtId)
            ->orderBy('order', 'asc')
            ->get(['id', 'name_bn']) // select specific columns
            ->map(function ($cityCorporation) {
                return [
                    'id' => $cityCorporation->id,
                    'name' => $cityCorporation->name_bn,
                ];
            })
            ->prepend(['id' => '', 'name' => __('bangla.SELECT_CITY_CORPORATION_OPT')])
            ->toArray();

        return response()->json([
            'status' => true,
            'message' => 'City Corporation has been loaded successfully',
            'data' => [
                'cityCorporationList' => $cityCorporationList,
            ],
        ], 200);
    }

    public function getUpazila(Request $request)
    {
        $districtId = $request->district_id;
        $upazilaList = Upazila::status('1')
            ->where('district_id', $districtId)
            ->orderBy('order', 'asc')
            ->get(['id', 'name_bn']) // select specific columns
            ->map(function ($upazila) {
                return [
                    'id' => $upazila->id,
                    'name' => $upazila->name_bn,
                ];
            })
            ->prepend(['id' => '', 'name' => __('bangla.SELECT_UPAZILA_OPT')])
            ->toArray();

        return response()->json([
            'status' => true,
            'message' => 'Upazila has been loaded successfully',
            'data' => [
                'upazilaList' => $upazilaList,
            ],

        ], 200);
    }

    public function getThana(Request $request)
    {
        $cityCorporationId = $request->city_corporation_id;
        $thanaList = CityCorporationToThana::join('upazilas', 'upazilas.id', 'city_corporation_to_thana_setup.thana_id')
            ->where('city_corporation_to_thana_setup.city_corporation_id', $cityCorporationId)
            ->orderBy('upazilas.order', 'asc')
            ->get(['thana_id', 'name_bn']) // select specific columns
            ->map(function ($thana) {
                return [
                    'id' => $thana->thana_id,
                    'name' => $thana->name_bn,
                ];
            })
            ->prepend(['id' => '', 'name' => __('bangla.SELECT_THANA_OPT')])
            ->toArray();

        return response()->json([
            'status' => true,
            'message' => 'Thana data has been loaded successfully',
            'data' => [
                'thanaList' => $thanaList,
            ],
        ], 200);
    }

    public function getPourashava(Request $request)
    {
        $pourashavaList = Pourashava::status('1')
            ->when($request->pourashava_type == 1, fn($query) => $query->where('district_id', $request->district_id))
            ->when($request->pourashava_type == 2, fn($query) => $query->where('upazila_id', $request->upazila_id));
        if ($request->from == "edit") {
            $pourashavaList = $pourashavaList->where('district_id', $request->district_id)
                ->orWhere('upazila_id', $request->upazila_id);
        }
        $pourashavaList = $pourashavaList->orderBy('order', 'asc')
            ->get(['id', 'name_bn']) // select specific columns
            ->map(function ($pourashava) {
                return [
                    'id' => $pourashava->id,
                    'name' => $pourashava->name_bn,
                ];
            })
            ->prepend(['id' => '', 'name' => __('bangla.SELECT_POURASHAVA_OPT')])
            ->toArray();

        return response()->json([
            'status' => true,
            'message' => 'Pourashava data has been loaded successfully',
            'data' => [
                'pourashavaList' => $pourashavaList,
            ],
        ], 200);
    }

    public function getUnion(Request $request)
    {
        $upazilaId = $request->upazila_id;
        $unionList = Union::status('1')
            ->where('upazila_id', $upazilaId)
            ->orderBy('order', 'asc')
            ->get(['id', 'name_bn'])
            ->map(function ($union) {
                return [
                    'id' => $union->id,
                    'name' => $union->name_bn,
                ];
            })
            ->prepend(['id' => '', 'name' => __('bangla.SELECT_UNION_OPT')])
            ->toArray();


        return response()->json([
            'status' => true,
            'message' => 'Union has been loaded successfully',
            'data' => [
                'unionList' => $unionList,
            ],
        ], 200);
    }

    public function getWard(Request $request)
    {
        $wardList = [];
        $addressType = $request->address_type;
        $unionId = $request->union_id;
        $thanaId = $request->thana_id;
        $pourashavaId = $request->pourashava_id;

        if ($addressType == 1) {
            $wardList = UnionToWardSetup::with('ward')
                ->where('union_to_ward_setup.union_id', $unionId)
                ->join('wards', 'wards.id', '=', 'union_to_ward_setup.ward_id')
                ->orderBy('wards.order', 'asc')
                ->get(['ward_id', 'name_bn']) // select specific columns
                ->map(function ($ward) {
                    return [
                        'id' => $ward->ward_id,
                        'name' => $ward->name_bn,
                    ];
                })
                ->prepend(['id' => '', 'name' => __('bangla.SELECT_WARD_OPT')])
                ->toArray();
        } else if ($addressType == 2) {
            $wardList = CityCorporationToWardSetup::join('wards', 'wards.id', '=', 'city_corporation_to_ward_setup.ward_id')
                ->where('city_corporation_to_ward_setup.thana_id', $thanaId)
                ->orderBy('wards.order', 'asc')
                ->get(['ward_id', 'name_bn']) // select specific columns
                ->map(function ($ward) {
                    return [
                        'id' => $ward->ward_id,
                        'name' => $ward->name_bn,
                    ];
                })
                ->prepend(['id' => '', 'name' => __('bangla.SELECT_WARD_OPT')])
                ->toArray();
        } else if ($addressType == 3) {
            $wardList = PourashavaToWardSetup::with('ward')
                ->where('pourashava_to_ward_setup.pourashava_id', $pourashavaId)
                ->join('wards', 'wards.id', '=', 'pourashava_to_ward_setup.ward_id')
                ->orderBy('wards.order', 'asc')
                ->get(['ward_id', 'name_bn']) // select specific columns
                ->map(function ($ward) {
                    return [
                        'id' => $ward->ward_id,
                        'name' => $ward->name_bn,
                    ];
                })
                ->prepend(['id' => '', 'name' => __('bangla.SELECT_WARD_OPT')])
                ->toArray();
        }

        return response()->json([
            'status' => true,
            'message' => 'ward has been loaded successfully',
            'data' => [
                'wardList' => $wardList,
            ],
        ], 200);
    }

    public function getTrainingList(Request $request)
    {
        $trainingList = Training::with('trainingCategory')
            ->where('training_type_id', '1') // basic training
            ->status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->map(function ($training) {
                $trainingCatCode = $training->trainingCategory ? $training->trainingCategory->code : '';
                $code = '';
                if (!empty($trainingCatCode) && !empty($training->code)) {
                    $code = ' (' . $trainingCatCode . '.' . $training->code . ')';
                }
                return [
                    'id' => $training->id,
                    'name' => $training->training_title_bn . $code,
                ];
            })
            ->values();

        return response()->json([
            'status' => true,
            'message' => 'Training List data loaded successfully',
            'data' => [
                'trainingList' => $trainingList,
            ],
        ], 200);
    }

    public function otpSendForgotPassword(Request $request)
    {
        $rules = [
            'mobile_no' => 'required|regex:/^\d{11}$/',
        ];

        $messages = [
            'mobile_no.required' => __('bangla.PLEASE_ENTER_A_VALID_MOBILE_NO'),
            'mobile_no.regex' => __('bangla.YOUR_MOBILE_NO_MUST_BE_ELEVEN_DIGITS'),
        ];

        $attributes = [
            'mobile_no' => 'Mobile Number',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()->first('mobile_no'),
            ], 422);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        $member = Member::where('mobile_no', $validatedData['mobile_no'])->first();
        if (empty($member)) {
            return Response::json([
                'success' => false,
                'message' => __('bangla.MOBILE_NO_NOT_FOUND'),
            ], 401);
        }

        //otp send process start
        $otp = rand(123456, 999999);

        $mobileNumber = $member->mobile_no;

        // Get OTP limit configuration
        $otpLimitConfig = OtpLimit::first();

        if (!$otpLimitConfig) {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => __('bangla.OTP_LIMIT_CONFIG_NOT_FOUND')
            ], 401);
        }

        // OTP send log
        $otpSendLog = OtpSendLog::where('ip', $request->ip())
            ->where('mobile_no', $mobileNumber)
            ->where('category', $request->category == "resend" ? 2 : 1)
            ->orderBy('send_time', 'desc')
            ->first();

        $attemptCount = $otpSendLog->attempt ?? 0;

        // Current datetime
        $currentDateTime = Carbon::now();
        $lastOtpTime = Carbon::parse($otpSendLog->send_time ?? $currentDateTime);
        $diffInMinutes = $currentDateTime->diffInMinutes($lastOtpTime);

        // Check OTP attempt limit
        if ($otpSendLog && $diffInMinutes <= $otpLimitConfig->time_limit && $attemptCount >= $otpLimitConfig->otp_limit) {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => __('bangla.YOU_TRIED_MANY_TIMES_PLEASE_TRY_AGAIN_AFTER_SOME_TIMES')
            ], 401);
        }

        $otpMessage = __('bangla.OTP_MESSAGE', ['otp' => $otp]);
        $smsData = [
            'mobile_no' => $mobileNumber,
            'message' => $otpMessage,
            'bn' => 'yes',
        ];

        $otpResponse = Helper::sendSms($smsData);

        if (!empty($otpResponse) && $otpResponse['status'] === 'success') {

            DB::table('saved_otps')->upsert([
                [
                    'mobile' => $mobileNumber,
                    'otp'    => $otp,
                    'nid'    => $request->ip(),
                    'created_at' => now(),
                ]
            ], ['nid', 'mobile'], ['otp', 'created_at']);

            $savedOtp = DB::table('saved_otps')->where([
                'mobile' => $mobileNumber,
                'nid' => $request->ip(),
            ])->value('otp');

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
                    'category'  => $request->category == "resend" ? 2 : 1,
                    'send_time' => $currentDateTime,
                ]);
            }

            return response()->json(['status' => true, 'message' => __('bangla.OTP_SEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER'), 'data' => ['otp' => $savedOtp]], 200);
        } else {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => __('bangla.OTP_NOT_SEND') . ', ' . ($responseArr['message'] ?? '')
            ], 401);
        }
    }

    public function resetPasswordOtpVerify(Request $request)
    {
        $otp = $request->otp;

        $rules = [
            'otp' => 'required',
            'mobile_no' => 'required|regex:/^\d{11}$/',
        ];

        $messages = [
            'otp.required' => __('bangla.PLEASE_ENTER_VALID_OTP'),
            'mobile_no.required' => __('bangla.PLEASE_ENTER_A_VALID_MOBILE_NO'),
            'mobile_no.regex' => __('bangla.YOUR_MOBILE_NO_MUST_BE_ELEVEN_DIGITS'),
        ];

        $attributes = [
            'mobile_no' => 'Mobile Number',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 422);
        }

        $savedOtp = DB::table('saved_otps')->where(['mobile' => $request->mobile_no])->first();

        $serverOtp = $savedOtp->otp ?? null;
        // Check if otp_created_at exists and is older than 5 minutes
        if (isset($savedOtp->created_at) && now()->diffInMinutes($savedOtp->created_at) > 5) {
            $otp = null; // Nullify the OTP
            DB::table('saved_otps')->where(['mobile' => $request->mobile_no])->delete();
        }

        if ($serverOtp == $otp) {
            return response()->json([
                'status' => true,
                'message' => 'আপনার ওটিপি ভেরিফিকেশন সফল হয়েছে',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'আপনার ওটিপি ভেরিফিকেশন সফল হয়নি',
            ], 401);
        }
    }

    public function resetPassword(Request $request)
    {
        $rules = [
            'password' => 'required|min:8|confirmed|complex_password|required_with:password_confirmation', // Use complex password rule
            'password_confirmation' => 'required|required_with:password',
            'mobile_no' => 'required|regex:/^\d{11}$/',
        ];

        $messages = [
            'mobile_no.required' => __('bangla.PLEASE_ENTER_A_VALID_MOBILE_NO'),
            'mobile_no.regex' => __('bangla.YOUR_MOBILE_NO_MUST_BE_ELEVEN_DIGITS'),
            'password.required' => __('bangla.PASSWORD_FIELD_IS_REQUIRED'),
            'password.complex_password' => __('bangla.COMPLEX_PASSWORD_INSTRUCTION'),
            'password.required_with' => __('bangla.THE_CONFIRMATION_PASSWORD_IS_REQUIRED_WHEN_PASSWORD_IS_PROVIDED'),
            'password_confirmation.required_with' => __('bangla.THE_PASSWORD_IS_REQUIRED_WHEN_CONFIRMATION_PASSWORD_IS_PROVIDED'),
            'password_confirmation.required' => __('bangla.PAASWORD_CONFIRMATION_IS_REQUIRED'),
            'password.confirmed' => __('bangla.THE_PASSWORD_AND_CONFIRMATION_PASSWORD_DO_NOT_MATCH'),
            'password.min' => __('bangla.THE_PASSWORD_MUST_BE_AT_LEAST_EIGHT_DIGITS'),
        ];

        $attributes = [
            'password' => 'Password',
            'password_confirmation' => 'Confirm Password',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 422);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        $otpExists = DB::table('saved_otps')
            ->where('mobile', $validatedData['mobile_no'])
            ->exists();

        if ($otpExists) {
            $member = Member::where('mobile_no', $validatedData['mobile_no'])->first();

            if ($member) {
                // Update password
                $member->update([
                    'password' => bcrypt($validatedData['password']),
                ]);

                DB::table('saved_otps')->where('mobile', $validatedData['mobile_no'])->delete();

                return response()->json([
                    'status' => true,
                    'message' => 'পাসওয়ার্ড সফলভাবে হালনাগাদ হয়েছে !!',
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'সদস্য পাওয়া যায়নি!',
                ], 404); // Not Found
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => 'ওটিপি পাওয়া যায়নি!',
            ], 401); // Unauthorized
        }
    }

    public function normalizeText($text)
    {
        return preg_replace('/\s+/', ' ', trim(mb_strtolower($text, 'UTF-8')));
    }


    public function scrollMessage(Request $request)
    {
        //Get Current date time
        $nowDateObj = new DateTime();
        $currentDateTime = $nowDateObj->format('Y-m-d H:i:s');
        $currentDate = $nowDateObj->format('Y-m-d');

        $scrollmessageList = Message::where('from_date', '<=', DB::raw("'" . $currentDate . "'"))
            ->where('to_date', '>=', DB::raw("'" . $currentDate . "'"))
            ->where('status', '1')
            ->orderBy('from_date', 'DESC')
            ->select(
                'id',
                'message',
            )
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Scroll message list has been loaded successfully',
            'data' => [
                'scrollmessageList' => $scrollmessageList,
            ],
        ], 200);
    }

    public function home(Request $request)
    {
        $userId = $request->user()->id;
        $member = Member::where('id', $userId)->select('id', 'photo')->first();

        if (empty($member)) {
            return response()->json([
                'status' => false,
                'message' => 'Member not found'
            ], 404);
        }

        $bannerImage = Slide::where('status_id', 1)->select('img_d_x')->get()
            ->pluck('img_d_x')
            ->toArray();

        $welcomeInfo = WelcomeInfo::select('title', 'content')->first();
        $contactInfo = ContactInfo::select('email', 'website', 'phone', 'address')->first();

        if ($welcomeInfo) {
            $decodedContent = html_entity_decode($welcomeInfo->content);
            $cleanedContent = trim(strip_tags($decodedContent)); // Remove all HTML tags

            // If content is just <p><br></p> or equivalent, treat as null
            $welcomeInfo->content = $cleanedContent === '' ? null : $cleanedContent;
        }

        $ImportantLink = ImportantLink::status('1')
            ->orderBy('order', 'asc')
            ->get(['title', 'url'])
            ->map(function ($importantLink) {
                return [
                    'title' => $importantLink->title,
                    'url' => $importantLink->url,
                ];
            })->toArray();

        // You should return JSON data here, not views
        return response()->json([
            'status' => true,
            'message' => 'সাইন ইন করেছেন। আপনার ড্যাশবোর্ডের ডেটা এখানে',
            'data' => [
                'profile' => [
                    'id' => $member['id'],
                    'name' => $member->memberNidInfo['name_bn'],
                    'image' => $member['photo']
                ],
                'welcome_info' => [
                    'title' => $welcomeInfo->title ?? null,
                    'content' => $welcomeInfo->content ?? null,
                ],
                'banner' => $bannerImage,
                'contact_us' =>
                $contactInfo,
                'address' => $contactInfo->address,
                'important_links' => $ImportantLink,
            ],
        ], 200);
    }

    public static function getMenu()
    {
        $menuArr = self::getChildren(0);

        $parentsMenu = Menu::join('ks_menu_type', 'ks_menu.type_id', '=', 'ks_menu_type.id')
            ->where('ks_menu.status_id', '1')
            ->where('ks_menu.parent_id', '0')
            ->select(
                'ks_menu.id',
                'ks_menu_type.route',
                'ks_menu.title',
                'ks_menu.icon',
                'ks_menu.parent_id',
                'ks_menu.type_id',
                'ks_menu.url',
                'ks_menu.status_id',
                'ks_menu.top_bar',
                'ks_menu.menu_bar',
                'ks_menu.center_menu',
                'ks_menu.icon_image'
            )
            ->get();

        $parentMenuIds = $parentsMenu->pluck('id')->toArray();

        $childMenuIds = DB::table('ks_menu')
            ->whereIn('parent_id', $parentMenuIds)
            ->where('status_id', 1)
            ->pluck('parent_id')
            ->toArray();

        $withOutChild = $parentsMenu->reject(function ($menu) use ($childMenuIds) {
            return in_array($menu->id, $childMenuIds);
        })->toArray();

        $withChild = collect($menuArr)->filter(function ($menu) use ($childMenuIds) {
            return in_array($menu['id'], $childMenuIds);
        })->toArray();

        return response()->json([
            'status' => true,
            'message' => 'All menu has been loaded successfully',
            'data' => [
                'menuList' => $menuArr,
            ],
        ], 200);
    }

    public static function getChildren($parent)
    {
        static $menusArr = null;

        if ($menusArr === null) {
            $menusArr = Menu::join('ks_menu_type', 'ks_menu.type_id', '=', 'ks_menu_type.id', 'inner')
                ->where('ks_menu.status_id', '1')
                ->select(
                    'ks_menu.id',
                    'ks_menu.type_id',
                    'ks_menu.content_id',
                    'ks_menu.title',
                    'ks_menu.icon',
                    'ks_menu.url',
                    'ks_menu.parent_id',
                    'ks_menu_type.route',
                    'ks_menu.open_new_tab',
                    'ks_menu.top_bar',
                    'ks_menu.menu_bar',
                    'ks_menu.center_menu',
                    'ks_menu.icon_image',
                    'ks_menu.order'
                )
                ->orderByRaw('ks_menu.order = 0')
                ->orderBy('ks_menu.order', 'asc')
                ->orderBy('ks_menu.title', 'asc')
                ->get()
                ->toArray();
        }

        $finalArr = [];

        foreach ($menusArr as $row) {
            if ($row['parent_id'] == $parent) {
                // Set target_url
                if ($row['type_id'] == 2) {
                    $row['target_url'] = $row['url'];
                } elseif ($row['type_id'] == 5) {
                    $row['target_url'] = $row['route'] . '/' . $row['content_id'] . '/' . str_replace(' ', '-', $row['title']);
                } else {
                    $row['target_url'] = $row['route'];
                }

                // Recursively add indexed children
                $row['child'] = array_values(self::getChildren($row['id'])); // ensure child is indexed

                $finalArr[] = $row; // push to indexed array
            }
        }

        return $finalArr;
    }

    public function contactInfo(Request $request)
    {
        $contactInfo = ContactInfo::select('email', 'website', 'phone', 'hotline', 'address', 'photo', 'latitude', 'longitude')
            ->first();
        return response()->json([
            'status' => true,
            'message' => 'Contact Info has been loaded successfully',
            'data' => [
                'contactInfo' => $contactInfo,
            ],
        ], 200);
    }
    public function history(Request $request)
    {
        $historyInfo = Content::where(
            [
                ['id', 1],
                ['status_id', 1]
            ]
        )->select('title', 'short_info', 'upload_file', 'upload_original', 'featured_image', 'description')
            ->first();

        return response()->json([
            'status' => true,
            'message' => 'History Info has been loaded successfully',
            'data' => [
                'historyInfo' => $historyInfo,
            ],
        ], 200);
    }
}
