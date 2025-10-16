<?php

namespace App\Jobs;

use App\Models\CityCorporation;
use App\Models\District;
use App\Models\Division;
use App\Models\Member;
use App\Models\MemberNidInfo;
use App\Models\MemberPermanentAddressInfo;
use App\Models\MemberPersonalInfo;
use App\Models\MemberPresentAddressInfo;
use App\Models\NidVerificationLog;
use App\Models\Pourashava;
use App\Models\Union;
use App\Models\Upazila;
use App\Models\Ward;
use Helper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class NidVerificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 10;  // Number of retry attempts before the job is marked as failed, 0 for infinity
    public $timeout = 120;  // Timeout for the job in seconds
    public $backoff = 30;  // Delay between each retry in seconds

    public $member;
    protected $module;
    protected $createdBy;

    public function __construct($member = null, $module = null, $createdBy = null)
    {
        $this->onQueue('nid_verification');
        $this->member = $member;
        $this->module = $module;
        $this->createdBy = $createdBy;
    }


    public function handle()
    {
        $logDetails = [];
        $status = "Failed";

        $logMsg = 'NID verification job failed';
        // Check if a member is provided
        if ($this->member) {
            if (!empty($this->member->memberNidInfo->nid_no) && !empty($this->member->memberNidInfo->date_of_birth)) {
                $nidNumber = $this->member->memberNidInfo->nid_no;
                $dateOfBirth = $this->member->memberNidInfo->date_of_birth;

                $nidVerificationDataExistingCheck = NidVerificationLog::where('member_id', $this->member->id)->first();
                if (!empty($nidVerificationDataExistingCheck) && $nidVerificationDataExistingCheck->status == "Success") {
                    // Log::info('Step:1-Member ID:' . $this->member->id . ' & Already NID verification job done for nid no: ' . $this->member->memberNidInfo->nid_no);
                    $logDetails[1] = 'Already NID verification job done for nid no: ' . $this->member->memberNidInfo->nid_no;
                } elseif ((!empty($nidVerificationDataExistingCheck) && $nidVerificationDataExistingCheck->status == "Failed") || empty($nidVerificationDataExistingCheck)) {

                    $logDetails[2] = 'NID verification job started for nid no: ' . $this->member->memberNidInfo->nid_no . ' & Date of Birth: ' . $this->member->memberNidInfo->date_of_birth;
                    // Log::info('Step:2-Member ID:' . $this->member->id . ' & NID verification job started for nid no: ' . $this->member->memberNidInfo->nid_no);

                    // START Send request to ERP and get NID data

                    // Load secret key from .env
                    $secretKey = env('ERP_SECRET_KEY_FOR_NID');
                    $erpLink = env('ERP_LINK_FOR_NID_VERIFICATION');

                    // Prepare request payload
                    $payloadTemp = [
                        'nid_no' => $nidNumber,
                        'dob' => $dateOfBirth,
                    ];

                    //nid info matching with our database
                    DB::beginTransaction();
                    try {
                        // Send request to ERP API
                        $nidInfoResponseDetails = Http::withHeaders([
                            'Accept' => 'application/json',
                            'Content-Type' => 'application/json',
                            'Secret-Key' => $secretKey,
                        ])
                            ->post($erpLink, $payloadTemp);

                        // Check response status
                        if ($nidInfoResponseDetails->successful()) {

                            if ($nidInfoResponseDetails['status'] == 'OK') {


                                $nidInfoResponseJson = $nidInfoResponseDetails->json();
                                $nidInfoResponse = $nidInfoResponseJson['success']['data'];

                                $status = "Success";
                                $logMsg = "Successfully fetched NID data";

                                // Log::info('Step:3-Member ID:' . $this->member->id . ' & ' . $status . ' : ' . $logMsg);
                                $logDetails[3] = $logMsg;

                                $matchingDataArr = [];
                                if (!empty($nidInfoResponse)) {

                                    // Log::info('Step:4-Member ID:' . $this->member->id . ' & start matching NID data');
                                    $logDetails[4] = 'Start matching with NID data';

                                    $fields = [
                                        'name' => 'nameEn',
                                        'name_bn' => 'name',
                                        'fathers_name' => 'father',
                                        'mothers_name' => 'mother'
                                    ];

                                    foreach ($fields as $key => $field) {
                                        if (!empty($nidInfoResponse[$field])) {
                                            $matchingDataArr[$key] = $nidInfoResponse[$field];
                                        }
                                    }

                                    if (isset($nidInfoResponse['permanentAddress']) && is_array($nidInfoResponse['permanentAddress'])) {
                                        $address = $nidInfoResponse['permanentAddress'];

                                        $villageOrRoad = $address['villageOrRoad'] ?? '';
                                        $additionalVillageOrRoad = $address['additionalVillageOrRoad'] ?? '';

                                        $mouzaOrMoholla = $address['mouzaOrMoholla'] ?? '';
                                        $additionalMouzaOrMoholla = $address['additionalMouzaOrMoholla'] ?? '';

                                        $homeOrHoldingNo = $address['homeOrHoldingNo'] ?? '';

                                        $postOffice = $address['postOffice'] ?? '';
                                        $postalCode = $address['postalCode'] ?? '';
                                        $unionOrWard = $address['unionOrWard'] ?? '';
                                        $cityCorporationOrMunicipality = $address['cityCorporationOrMunicipality'] ?? '';
                                        $upazila = $address['upozila'] ?? '';
                                        $ward = $address['wardForUnionPorishod'] ?? '';
                                        $district = $address['district'] ?? '';
                                        $division = $address['division'] ?? '';

                                        if ($upazila === 'চট্টগ্রাম পোর্ট') {
                                            $upazila = 'বন্দর';
                                        }

                                        $villageParts = array_filter([
                                            !empty($villageOrRoad) && $villageOrRoad !== '0' && $villageOrRoad !== '-' ? $villageOrRoad : null,
                                            !empty($additionalVillageOrRoad) && $additionalVillageOrRoad !== '0' && $additionalVillageOrRoad !== '-' ? $additionalVillageOrRoad : null,
                                            !empty($mouzaOrMoholla) && $mouzaOrMoholla !== '0' && $mouzaOrMoholla !== '-' ? $mouzaOrMoholla : null,
                                            !empty($additionalMouzaOrMoholla) && $additionalMouzaOrMoholla !== '0' && $additionalMouzaOrMoholla !== '-' ? $additionalMouzaOrMoholla : null,
                                            !empty($homeOrHoldingNo) && $homeOrHoldingNo !== '0' && $homeOrHoldingNo !== '-' ? "বাসা/হোল্ডিং নং: $homeOrHoldingNo" : null
                                        ]);

                                        $matchingDataArr['village'] = !empty($villageParts) ? implode(', ', $villageParts) : null;

                                        if (!empty($postOffice)) {
                                            $matchingDataArr['post_office'] = $postOffice . (!empty($postalCode) ? " - $postalCode" : '');
                                        }


                                        //default not matched
                                        $matchingDataArr['division_matched'] = $matchingDataArr['pourashava_matched']
                                            = $matchingDataArr['district_matched'] = $matchingDataArr['upazila_matched']
                                            = $matchingDataArr['union_matched'] = $matchingDataArr['city_corporation_matched']
                                            = $matchingDataArr['ward_matched'] = $matchingDataArr['division_id'] = $matchingDataArr['district_id']
                                            = $matchingDataArr['union_id'] = $matchingDataArr['city_corporation_id'] = $matchingDataArr['upazila_id']
                                            = $matchingDataArr['pourashava_id']  = $matchingDataArr['ward_id'] = null;


                                        $locationFields = [
                                            'union_id'   => ['model' => Union::class, 'field' => $unionOrWard, 'matchField' => 'union_matched'],
                                            'upazila_id' => ['model' => Upazila::class, 'field' => $upazila, 'matchField' => 'upazila_matched'],
                                            'district_id' => ['model' => District::class, 'field' => $district, 'matchField' => 'district_matched'],
                                            'division_id' => ['model' => Division::class, 'field' => $division, 'matchField' => 'division_matched']
                                        ];

                                        foreach ($locationFields as $key => $data) {
                                            if (!empty($data['field']) && $data['field'] !== '-' && $data['field'] !== '0') {
                                                $normalizedField = $this->normalizeText($data['field']);

                                                $matchingDataArr[$key] = $data['model']::whereRaw('LOWER(TRIM(name_bn)) = ?', [$normalizedField])
                                                    ->orWhereRaw('LOWER(TRIM(name)) = ?', [$normalizedField])
                                                    ->value('id');

                                                $matchingDataArr[$data['matchField']] = !empty($matchingDataArr[$key]) ? '1' : '2'; // 1 = Matched, 2 = Not Matched
                                            }
                                        }

                                        if (empty($cityCorporationOrMunicipality)) {
                                            $matchingDataArr['permanent_address_type'] = 1; // Default to Generic (1)
                                        }

                                        // Matching City Corporation or Pourashava
                                        if (!empty($cityCorporationOrMunicipality) && $cityCorporationOrMunicipality !== '-' && $cityCorporationOrMunicipality !== '0') {
                                            $normalizedCity = $this->normalizeText($cityCorporationOrMunicipality);

                                            $matchingDataArr['city_corporation_id'] = CityCorporation::whereRaw('LOWER(TRIM(name_bn)) = ?', [$normalizedCity])
                                                ->orWhereRaw('LOWER(TRIM(name)) = ?', [$normalizedCity])
                                                ->value('id');

                                            $matchingDataArr['pourashava_id'] = Pourashava::whereRaw('LOWER(TRIM(name_bn)) = ?', [$normalizedCity])
                                                ->orWhereRaw('LOWER(TRIM(name)) = ?', [$normalizedCity])
                                                ->value('id');

                                            $matchingDataArr['city_corporation_matched'] = !empty($matchingDataArr['city_corporation_id']) ? '1' : '2';
                                            $matchingDataArr['pourashava_matched'] = !empty($matchingDataArr['pourashava_id']) ? '1' : '2';


                                            $demoCityCorpText = "সিটি কর্পোরেশন";

                                            $cityCorpTextMatch = false;
                                            if (strpos($cityCorporationOrMunicipality, $demoCityCorpText) !== false) {
                                                $cityCorpTextMatch = true;
                                            }

                                            $demoPourashavaText = "পৌরসভা";

                                            $pourashavaTextMatch = false;
                                            if (strpos($cityCorporationOrMunicipality, $demoPourashavaText) !== false) {
                                                $pourashavaTextMatch = true;
                                            }

                                            // Set address type
                                            if ((!empty($matchingDataArr['city_corporation_id'])) && $cityCorpTextMatch) {
                                                $matchingDataArr['permanent_address_type'] = 2; // City Corporation
                                            }

                                            if (!empty($matchingDataArr['pourashava_id']) || $pourashavaTextMatch) {
                                                $matchingDataArr['permanent_address_type'] = 3; // Pourashava
                                            }
                                        }

                                        if ($matchingDataArr['permanent_address_type'] == 1) {
                                            $ward = $ward;
                                        } else {
                                            $ward = $unionOrWard;
                                        }

                                        // Matching Ward
                                        if (!empty($ward) && $ward !== '-' && $ward !== '0') {
                                            $normalizedWard = $this->normalizeText($ward);

                                            $matchingDataArr['ward_id'] = Ward::where('id', $normalizedWard)
                                                ->orWhereRaw('LOWER(TRIM(name_bn)) = ?', [$normalizedWard])
                                                ->orWhereRaw('LOWER(TRIM(name)) = ?', [$normalizedWard])
                                                ->value('id');
                                            $matchingDataArr['ward_matched'] = !empty($matchingDataArr['ward_id']) ? '1' : '2';
                                        }

                                        //address parts update here

                                        $permanentAddressArr = [
                                            'address_type' => $matchingDataArr['permanent_address_type'] ?? null,
                                            'division_id' => $matchingDataArr['division_id'] ?? null,
                                            'district_id' => $matchingDataArr['district_id'] ?? null,
                                            'upazila_id' => $matchingDataArr['upazila_id'] ?? null,
                                            'union_id' => $matchingDataArr['union_id'] ?? null,
                                            'city_corporation_id' => $matchingDataArr['city_corporation_id'] ?? null,
                                            'pourashava_id' => $matchingDataArr['pourashava_id'] ?? null,
                                            'ward_id' => $matchingDataArr['ward_id'] ?? null,
                                            'village' => $matchingDataArr['village'] ?? null,
                                            'post_office' => $matchingDataArr['post_office'] ?? null,

                                            'division_matched' => $matchingDataArr['division_matched'] ?? null,
                                            'district_matched' => $matchingDataArr['district_matched'] ?? null,
                                            'upazila_matched' => $matchingDataArr['upazila_matched'] ?? null,
                                            'pourashava_matched' => $matchingDataArr['pourashava_matched'] ?? null,
                                            'city_corporation_matched' => $matchingDataArr['city_corporation_matched'] ?? null,
                                            'union_matched' => $matchingDataArr['union_matched'] ?? null,
                                            'ward_matched' => $matchingDataArr['ward_matched'] ?? null,

                                            'village_nid' => $matchingDataArr['village'] ?? null,
                                            'post_office_nid' => $matchingDataArr['post_office'] ?? null,

                                            'union_or_ward_nid' => $nidInfoResponse['permanentAddress']['unionOrWard'] ?? null,
                                            'ward_for_union_porishod_nid' => $nidInfoResponse['permanentAddress']['wardForUnionPorishod'] ?? null,
                                            'upazila_nid' => $nidInfoResponse['permanentAddress']['upozila'] ?? null,
                                            'city_corporation_or_pourashava_nid' => $nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality'] ?? null,
                                            'district_nid' => $nidInfoResponse['permanentAddress']['district'] ?? null,
                                            'division_nid' => $nidInfoResponse['permanentAddress']['division'] ?? null,

                                            'region_nid' => $nidInfoResponse['permanentAddress']['region'] ?? null,
                                            'rmo_nid' => $nidInfoResponse['permanentAddress']['rmo'] ?? null,
                                            'photo_nid' => $nidInfoResponse['photo'] ?? null,
                                        ];

                                        // Update existing record if `member_id` exists, otherwise create a new record
                                        MemberPermanentAddressInfo::updateOrCreate(
                                            ['member_id' => $this->member->id], // Condition to check
                                            $permanentAddressArr
                                        );

                                        $permanentAddressArr = [
                                            'address_type' => $matchingDataArr['permanent_address_type'] ?? null,
                                            'division_id' => $matchingDataArr['division_id'] ?? null,
                                            'district_id' => $matchingDataArr['district_id'] ?? null,
                                            'upazila_id' => $matchingDataArr['upazila_id'] ?? null,
                                            'union_id' => $matchingDataArr['union_id'] ?? null,
                                            'city_corporation_id' => $matchingDataArr['city_corporation_id'] ?? null,
                                            'pourashava_id' => $matchingDataArr['pourashava_id'] ?? null,
                                            'ward_id' => $matchingDataArr['ward_id'] ?? null,
                                            'village' => $matchingDataArr['village'] ?? null,
                                            'post_office' => $matchingDataArr['post_office'] ?? null,
                                        ];

                                        // Update if member_id exists, otherwise create a new record
                                        MemberPresentAddressInfo::updateOrCreate(
                                            ['member_id' => $this->member->id], // Condition to check
                                            $permanentAddressArr
                                        );
                                    }

                                    //Member Personal information saved/update here
                                    if (isset($nidInfoResponse['bloodGroup'])) {
                                        $bloodGroup = collect(Helper::getBloodGroup());
                                        $reversedBloodGroup = $bloodGroup->flip();
                                        $bloodGroupId = $reversedBloodGroup->get($nidInfoResponse['bloodGroup']);

                                        MemberPersonalInfo::updateOrCreate(
                                            ['member_id' => $this->member->id], // Check if exists
                                            [
                                                'blood_group' => !empty($bloodGroupId) ? $bloodGroupId : null,
                                                'blood_group_nid' => $nidInfoResponse['bloodGroup'] ?? null,
                                            ]
                                        );
                                    }


                                    //Basic info matching here Start
                                    $memberBasicInfo = MemberNidInfo::where('member_id', $this->member->id)->first();

                                    if ($memberBasicInfo) {

                                        // Normalize & Compare English Name
                                        if (!empty($nidInfoResponse['nameEn']) && !empty($memberBasicInfo->name_from_excel)) {
                                            if ($this->normalizeText($nidInfoResponse['nameEn']) === $this->normalizeText($memberBasicInfo->name_from_excel)) {
                                                $matchingDataArr['name_matched'] = 1;
                                            } else {
                                                $matchingDataArr['name_matched'] = 2;
                                            }
                                        }

                                        // Normalize & Compare Bangla Name
                                        if (!empty($nidInfoResponse['name']) && !empty($memberBasicInfo->name_bn_from_excel)) {
                                            if ($this->normalizeText($nidInfoResponse['name']) === $this->normalizeText($memberBasicInfo->name_bn_from_excel)) {
                                                $matchingDataArr['name_bn_matched'] = 1;
                                            } else {
                                                $matchingDataArr['name_bn_matched'] = 2;
                                            }
                                        }

                                        // Normalize & Compare Father's Name
                                        if (!empty($nidInfoResponse['father']) && !empty($memberBasicInfo->fathers_name_from_excel)) {
                                            if ($this->normalizeText($nidInfoResponse['father']) === $this->normalizeText($memberBasicInfo->fathers_name_from_excel)) {
                                                $matchingDataArr['fathers_name_matched'] = 1;
                                            } else {
                                                $matchingDataArr['fathers_name_matched'] = 2;
                                            }
                                        }

                                        // Normalize & Compare Mother's Name
                                        if (!empty($nidInfoResponse['mother']) && !empty($memberBasicInfo->mothers_name_from_excel)) {
                                            if ($this->normalizeText($nidInfoResponse['mother']) === $this->normalizeText($memberBasicInfo->mothers_name_from_excel)) {
                                                $matchingDataArr['mothers_name_matched'] = 1;
                                            } else {
                                                $matchingDataArr['mothers_name_matched'] = 2;
                                            }
                                        }

                                        // Update member info
                                        MemberNidInfo::where('member_id', $this->member->id)->update([
                                            'name' => $matchingDataArr['name'] ?? null,
                                            'name_matched' => $matchingDataArr['name_matched'] ?? null,
                                            'name_bn' => $matchingDataArr['name_bn'] ?? null,
                                            'name_bn_matched' => $matchingDataArr['name_bn_matched'] ?? null,
                                            'fathers_name' => $matchingDataArr['fathers_name'] ?? null,
                                            'fathers_name_matched' => $matchingDataArr['fathers_name_matched'] ?? null,
                                            'mothers_name' => $matchingDataArr['mothers_name'] ?? null,
                                            'mothers_name_matched' => $matchingDataArr['mothers_name_matched'] ?? null,
                                        ]);
                                    }
                                    //Basic info matching here End


                                    // Log::info('Step:5-Member ID:' . $this->member->id . ' & completed matching with NID data');
                                    $logDetails[5] = 'Matching completed with NID data';
                                }
                            } else if ($nidInfoResponseDetails['status'] == 'BAD_REQUEST') {
                                $errorResponse = $nidInfoResponseDetails->json(); // Get JSON response
                                $logMsg = "NID authentication failed. Please verify NID or Date Of Birth and try again.";
                                // Log::info('Step:6-Member ID:' . $this->member->id . ' & ' . $status . ': ' . $logMsg);
                                $logDetails[6] = "NID authentication failed. Please verify NID or Date Of Birth. Error: " . $errorResponse['error']['message'] ?? '';
                            } else {
                                $logMsg = "Failed to fetch NID data. Please try again later.";
                                // Log::info('Step:7-Member ID:' . $this->member->id . ' & ' . $status . ': ' . $logMsg);
                                $logDetails[7] = $logMsg;
                            }
                        } elseif ($nidInfoResponseDetails->failed()) {
                            // Request failed (status code 400-599)
                            // Handle failure
                            $errorMessage = $nidInfoResponseDetails->body(); // Get error response

                            $logMsg = 'NID API Request Failed: ' . $errorMessage;
                            // Log::info('Step:8-Member ID:' . $this->member->id . ' & ' . $status . ': ' . $logMsg);
                            $logDetails[8] = $logMsg;
                        } else {
                            $logMsg = "Failed to fetch NID data. Please try again later.";
                            // Log::info('Step:9-Member ID:' . $this->member->id . ' & ' . $status . ': ' . $logMsg);
                            $logDetails[9] = $logMsg;
                        }

                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollback();
                        $logMsg = "Problem while matching NID data. Exception: " . $e->getMessage();
                        // dd($e->getMessage());
                        // Log::info('Step:10-Member ID:' . $this->member->id . ' & ' . $status . ' : ' . $logMsg);
                        $logDetails[10] = $logMsg;
                    }
                }
            } else {
                $logMsg = 'NID or Date of birth not found';
                // Log::info('Step:11-Member ID:' . $this->member->id . ' & ' . $status . ' : ' . $logMsg);
                $logDetails[11] = $logMsg;
            }

            if ($status == "Success") {
                Member::where('id', $this->member->id)->update(['nid_verified' => 1]);
                $logMsg = 'NID verification complete and data updated in all required tables';
                // Log::info('Step:12-Member ID:' . $this->member->id . ' & ' . $status . ' : ' . $logMsg);
                $logDetails[12] = $logMsg;
            }

            // Log::info('Step:13-Member ID:' . $this->member->id . ' & ' . $status . ' : ' . 'Data inserted into NID verification log');
            $logDetails[13] = 'Data inserted into NID verification log';

            NidVerificationLog::updateOrInsert(
                [
                    'member_id' => $this->member->id, // Condition to check if record exists
                    'module' => $this->module,
                ],
                [
                    'nid' => $this->member->memberNidInfo->nid_no ?? null,
                    'status' => $status,
                    'message' => $logMsg,
                    'log_details' => json_encode($logDetails),
                    'created_by' => $this->createdBy,
                    'created_at' => now(),
                    'updated_by' => $this->createdBy,
                    'updated_at' => now(),
                ]
            );
        }
    }

    /**
     * Normalize Text: Converts to lowercase, trims spaces, and removes extra spaces
     */
    public function normalizeText($text)
    {
        return preg_replace('/\s+/', ' ', trim(mb_strtolower($text, 'UTF-8')));
    }
}
