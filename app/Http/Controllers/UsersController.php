<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Avmis\CityCorporation;
use App\Models\Avmis\District;
use App\Models\Avmis\Pourashava;
use App\Models\Avmis\Range;
use App\Models\Avmis\Upazila;
use App\Models\Branch;
use App\Models\Center;
use App\Models\Designation;
use App\Models\Directorate;
use App\Models\Grade;
use App\Models\OtpMobileNoLog;
use Illuminate\Http\Request;
use Auth;
use DB;
use Redirect;
use Helper;
use Validator;
use Response;
use Session;
use App\Models\User;
use App\Models\UserGroup;
use App\Models\Rank;
use App\Models\UserGroupType;
use App\Models\UserPermission;
use App\Services\OtpService;
use File;
use Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class UsersController extends Controller
{

    public function __construct()
    {

        Validator::extend('complexPassword', function ($attribute, $value, $parameters) {

            $password = $parameters[1];
            if (preg_match('/^\S*(?=\S{8,})(?=\S*[A-Z])(?=\S*[a-z])(?=\S*[0-9])(?=\S*[`~!?@#$%^&*()\-_=+{}|;:,<.>])(?=\S*[\d])\S*$/', $password)) {
                return true;
            }

            return false;
        });

        //Get program from session
    }

    public function index(Request $request)
    {

        // Self::uavdoTavdoInsert($request);
        // Self::uavdoTavdoOperatorInsert($request);
        // Self::dcaInsert($request);
        // Self::dcaOperatorInsert($request);
        // Self::rcInsert($request);
        // Self::rcOperatorInsert($request);

        $qpArr = $request->all();
        $userGroupTypeId = $request->user_group_type_id;
        $userGroupId = $request->user_group_id;
        $appointmentId = $request->appointment_id;
        $centerId = $request->center_id;
        $branchId = $request->branch_id;
        $cityCorporationId = $request->city_corporation_id;
        $pourashavaId = $request->pourashava_id;
        $rangeId = $request->range_id;
        $districtId = $request->district_id;
        $upazilaId = $request->upazila_id;
        $status = $request->status;
        $searchText = $request->search_text;



        $user = auth()->user();

        $rangeId = null;
        $districtId = null;
        $upazilaId = null;

        if (in_array($user->user_group_id, [3, 13])) { // range wise
            $rangeId = $user->range_id;
        } elseif (in_array($user->user_group_id, [4, 12])) { // district wise
            $districtId = $user->district_id;
            $rangeId = District::where('id', $districtId)->value('range_id');
        } elseif (in_array($user->user_group_id, [5, 14])) { // upazila wise
            $upazilaId = $user->upazila_id;
            $districtId = Upazila::where('id', $upazilaId)->value('district_id');
            $rangeId = District::where('id', $districtId)->value('range_id');
        }


        // Get range list
        $rangeQuery = Range::orderBy('order', 'asc')->status('1');
        if ($rangeId) {
            $rangeQuery->where('id', $rangeId);
        }
        $rangeList = $rangeQuery->pluck('name', 'id')
            ->prepend(__('english.SELECT_RANGE_OPT'), '')
            ->toArray();

        // Get district list
        $districtQuery = District::status('1')->orderBy('order', 'asc');
        if ($rangeId) {
            $districtQuery->where('range_id', $rangeId);
        }
        if ($districtId) {
            $districtQuery->where('id', $districtId);
        }
        $districtList = $districtQuery->get()
            ->mapWithKeys(fn($district) => [$district->id => $district->name . ' (' . $district->geo_code . ')'])
            ->prepend(__('english.SELECT_DISTRICT_OPT'), '')
            ->toArray();

        // Get upazila list
        $upazilaQuery = Upazila::status('1')->orderBy('order', 'asc');
        if ($rangeId && !$districtId) {
            $districtIds = District::where('range_id', $rangeId)->pluck('id');
            $upazilaQuery->whereIn('district_id', $districtIds);
        } elseif ($districtId) {
            $upazilaQuery->where('district_id', $districtId);
        }
        if ($upazilaId) {
            $upazilaQuery->where('id', $upazilaId);
        }
        $upazilaList = $upazilaQuery->get()
            ->mapWithKeys(fn($upazila) => [$upazila->id => $upazila->name . ' (' . $upazila->geo_code . ')'])
            ->prepend(__('english.SELECT_UPAZILA_OPT'), '')
            ->toArray();

        $usersArr = User::with(['userGroupType', 'userGroup', 'rank'])
            ->join('user_groups', 'user_groups.id', 'users.user_group_id')
            ->join('user_group_types', 'user_group_types.id', 'users.user_group_type_id')
            ->orderBy('user_group_types.order', 'asc')
            ->orderBy('user_groups.order', 'asc')
            ->orderBy('users.full_name', 'asc')
            ->select('users.*')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($userGroupTypeId, function ($query, $userGroupTypeId) {
                return $query->searchUserGroupTypeWise($userGroupTypeId);
            })
            ->when($userGroupId, function ($query, $userGroupId) {
                return $query->searchUserGroupWise($userGroupId);
            })
            ->when($centerId, function ($query, $centerId) {
                return $query->searchCenterWise($centerId);
            })
            ->when($branchId, function ($query, $branchId) {
                return $query->searchBranchWise($branchId);
            })
            ->when($cityCorporationId, function ($query, $cityCorporationId) {
                return $query->searchCityCorporationWise($cityCorporationId);
            })
            ->when($pourashavaId, function ($query, $pourashavaId) {
                return $query->searchPourashavaWise($pourashavaId);
            })
            ->when($upazilaId, function ($query, $upazilaId) {
                return $query->searchUpazilaWise($upazilaId);
            })
            ->when($districtId, function ($query, $districtId) {
                return $query->searchDistrictWise($districtId);
            })
            ->when($rangeId, function ($query, $rangeId) {
                return $query->searchRangeWise($rangeId);
            })
            ->when($status, function ($query, $status) {
                return $query->status($status);
            });

        $targetArr = $usersArr->paginate(Session::get('paginatorCount'));

        $data['groupTypeList'] = UserGroupType::orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_USER_GROUP_TYPE_OPT'), '')->toArray();

        $data['groupList'] = UserGroup::orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_USER_GROUP_OPT'), '')->toArray();

        $data['pourashavaList'] = Pourashava::orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_POURASHAVA_OPT'), '')->toArray();

        $centerList = Center::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($center) {
                return [$center->id => $center->name . ' (' . $center->code . ')'];
            })
            ->prepend(__('english.SELECT_CENTER_OPT'), '')
            ->toArray();

        $cityCorporationList = CityCorporation::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($cityCorp) {
                return [$cityCorp->id => $cityCorp->name . ' (' . $cityCorp->code . ')'];
            })
            ->prepend(__('english.SELECT_CITY_CORPORATION_OPT'), '')
            ->toArray();

        $branchList = Branch::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($branch) {
                return [$branch->id => $branch->name . ' (' . $branch->code . ')'];
            })
            ->prepend(__('english.SELECT_BRANCH_OPT'), '')
            ->toArray();

        $data['centerList'] = $centerList;
        $data['upazilaList'] = $upazilaList;
        $data['districtList'] = $districtList;
        $data['rangeList'] = $rangeList;
        $data['branchList'] = $branchList;
        $data['cityCorporationList'] = $cityCorporationList;

        $data['targetArr'] = $targetArr;
        $data['qpArr'] = $qpArr;

        // load the view and pass the user index
        return view('users.index', $data);
    }

    public function create(Request $request)
    {
        $data['groupTypeList'] = UserGroupType::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_USER_GROUP_TYPE_OPT'), '')->toArray();
        $excludeGroups = [];

        if (Auth::user()->user_group_id != 1) {
            $excludeGroups[] = 1;
        }

        if (Auth::user()->user_group_id != 10 && Auth::user()->user_group_id != 1) {
            $excludeGroups[] = 10;
        }

        $data['userGroupList'] = UserGroup::whereNotIn('id', $excludeGroups)
            ->orderBy('order', 'asc')
            ->status('1')
            ->pluck('name', 'id')
            ->prepend(__('english.SELECT_USER_GROUP_OPT'), '')
            ->toArray();

        $data['rankList'] = Rank::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_RANK_OPT'), '')->toArray();
        $data['appointmentList'] = Appointment::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_APPOINTMENT_OPT'), '')->toArray();
        $data['designationList'] = Designation::orderBy('order', 'asc')->status('1')->where('training_designation', '1')->pluck('name', 'id')->prepend(__('english.SELECT_DESIGNATION_OPT'), '')->toArray();
        $data['gradeList'] = Grade::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_GRADE_OPT'), '')->toArray();


        $data['status'] = ['1' => 'Active', '2' => 'Inactive'];
        $data['qpArr'] = $request->all();

        return view('users.create', $data);
    }

    public function getUserGroupDependentData(Request $request)
    {
        $branch = $directorate = $center = $unitInfo = '';
        $userGroupId = $request->user_group_id;

        if ($request->user_group_type_id == 1) {
            $directorateList = Directorate::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_DIRECTORATE_OPT'), '')->toArray();
            $directorate = view('users.getDirectorate', compact('directorateList'))->render();

            $branchList = Branch::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->mapWithKeys(function ($branch) {
                    return [$branch->id => $branch->name . ' (' . $branch->code . ')'];
                })
                ->prepend(__('english.SELECT_BRANCH_OPT'), '')
                ->toArray();
            $branch = view('users.getBranch', compact('branchList'))->render();
        } else if ($request->user_group_type_id == 2) {

            $addressTypeList = ['' => __('english.SELECT_ADDRESS_TYPE_OPT')] + Helper::addressTypeList();

            $divisionList = Division::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->mapWithKeys(function ($division) {
                    return [$division->id => $division->name . ' (' . $division->geo_code . ')'];
                })
                ->prepend(__('english.SELECT_DIVISION_OPT'), '')
                ->toArray();

            if (in_array($userGroupId, [3, 13])) {
                $rangeList = Range::orderBy('order', 'asc')->status('1')
                    ->pluck('name', 'id')->prepend(__('english.SELECT_RANGE_OPT'), '')->toArray();
            } else {
                $rangeList = ['' => __('english.SELECT_RANGE_OPT')];
            }

            if (in_array($userGroupId, [4, 12])) {
                $districtList = District::status('1')
                    ->orderBy('order', 'asc')
                    ->get()
                    ->mapWithKeys(function ($district) {
                        return [$district->id => $district->name . ' (' . $district->geo_code . ')'];
                    })
                    ->prepend(__('english.SELECT_DISTRICT_OPT'), '')
                    ->toArray();
            } else {
                $districtList = ['' => __('english.SELECT_DISTRICT_OPT')];
            }

            $cityCorporationList = ['' => __('english.SELECT_CITY_CORPORATION_OPT')];
            $upazilaList = ['' => __('english.SELECT_UPAZILA_OPT')];
            $thanaList = ['' => __('english.SELECT_THANA_OPT')];
            $pourashavaTypeList =  ['' => __('english.SELECT_POURASHAVA_TYPE_OPT')] + Helper::pourashavaTypeArr();
            $pourashavaList = ['' => __('english.SELECT_POURASHAVA_OPT')];

            $unitInfo = view('users.getUnitInfo', compact('addressTypeList', 'divisionList', 'rangeList', 'districtList', 'cityCorporationList', 'upazilaList', 'thanaList', 'pourashavaList', 'pourashavaTypeList', 'userGroupId'))->render();
        } else if ($request->user_group_type_id == 3) {

            $centerList = Center::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->mapWithKeys(function ($center) {
                    return [$center->id => $center->name . ' (' . $center->code . ')'];
                })
                ->prepend(__('english.SELECT_CENTER_OPT'), '')
                ->toArray();
            $center = view('users.getCenter', compact('centerList'))->render();
        }

        // Return the HTML as a JSON response
        return response()->json(['directorate' => $directorate, 'branch' => $branch, 'center' => $center, 'unitInfo' => $unitInfo]);
    }

    // public function getRange(Request $request)
    // {
    //     $divisionId = $request->division_id;

    //     $rangeList = Range::orderBy('order', 'asc')->status('1')->where('division_id', $divisionId)
    //         ->pluck('name', 'id')->prepend(__('english.SELECT_RANGE_OPT'), '')->toArray();

    //     $html = view('users.getRange', compact('rangeList'))->render();
    //     return response()->json(['html' => $html]);
    // }

    // public function getDistrict(Request $request)
    // {
    //     $divisionId = $request->division_id;
    //     $rangeId = $request->range_id;

    //     $districtList = District::status('1')
    //         ->where('division_id', $divisionId)
    //         ->where('range_id', $rangeId)
    //         ->orderBy('order', 'asc')
    //         ->get()
    //         ->mapWithKeys(function ($district) {
    //             return [$district->id => $district->name . ' (' . $district->geo_code . ')'];
    //         })
    //         ->prepend(__('english.SELECT_DISTRICT_OPT'), '')
    //         ->toArray();

    //     $html = view('users.getDistrict', compact('districtList'))->render();
    //     return response()->json(['html' => $html]);
    // }

    // public function getCityCorporation(Request $request)
    // {
    //     $districtId = $request->district_id;

    //     $cityCorporationList = CityCorporation::status('1')
    //         ->where('district_id', $districtId)
    //         ->orderBy('order', 'asc')
    //         ->get()
    //         ->mapWithKeys(function ($cityCorp) {
    //             return [$cityCorp->id => $cityCorp->name . ' (' . $cityCorp->code . ')'];
    //         })
    //         ->prepend(__('english.SELECT_CITY_CORPORATION_OPT'), '')
    //         ->toArray();

    //     $html = view('users.getCityCorporation', compact('cityCorporationList'))->render();
    //     return response()->json(['html' => $html]);
    // }

    // public function getUpazila(Request $request)
    // {
    //     $districtId = $request->district_id;
    //     $addressType = $request->address_type;
    //     $pourashavaTypeId = $request->pourashava_type_id;

    //     $upazilaList = Upazila::status('1')
    //         ->where('district_id', $districtId);

    //     // if ($addressType == 3) {
    //     //     if ($pourashavaTypeId == 1) {
    //     //         $upazilaList = $upazilaList->where('is_sadar_thana', '1');
    //     //     } else if ($pourashavaTypeId == 2) {
    //     //         $upazilaList = $upazilaList->whereNot('is_sadar_thana', '1');
    //     //     }
    //     // }

    //     $upazilaList = $upazilaList->orderBy('order', 'asc')
    //         ->get()
    //         ->mapWithKeys(function ($upazila) {
    //             return [$upazila->id => $upazila->name . ' (' . $upazila->geo_code . ')'];
    //         })
    //         ->prepend(__('english.SELECT_UPAZILA_OPT'), '')
    //         ->toArray();

    //     $html = view('users.getUpazila', compact('upazilaList'))->render();
    //     return response()->json(['html' => $html]);
    // }

    // public function getThana(Request $request)
    // {
    //     $cityCorporationId = $request->city_corporation_id;

    //     $thanaList = CityCorporationToThana::join('upazilas', 'upazilas.id', 'city_corporation_to_thana_setup.thana_id')
    //         ->where('city_corporation_to_thana_setup.city_corporation_id', $cityCorporationId)
    //         ->orderBy('upazilas.order', 'asc')
    //         ->select('upazilas.id as upazila_id', 'upazilas.name as name', 'upazilas.geo_code as geo_code')
    //         ->get()
    //         ->mapWithKeys(function ($thana) {
    //             return [$thana->upazila_id => $thana->name . ' (' . $thana->geo_code . ')'];
    //         })
    //         ->prepend(__('english.SELECT_THANA_OPT'), '')
    //         ->toArray();

    //     $html = view('users.getThana', compact('thanaList'))->render();
    //     return response()->json(['html' => $html]);
    // }

    // public function getPourashava(Request $request)
    // {
    //     $upazilaId = $request->upazila_id;
    //     $districtId = $request->district_id;

    //     $pourashavaList = Pourashava::status('1')
    //         ->where('district_id', $districtId)
    //         ->orWhere('upazila_id', $upazilaId)
    //         ->orderBy('order', 'asc')
    //         ->pluck('name', 'id')->prepend(__('english.SELECT_POURASHAVA_OPT'), '')->toArray();

    //     $html = view('users.getPourashava', compact('pourashavaList'))->render();
    //     return response()->json(['html' => $html]);
    // }

    public function store(Request $request)
    {
        $rules = [];
        // Define base rules
        $rules1 = [
            'phone_no' => 'nullable',
            'rank_id' => 'nullable',
            'appointment_id' => 'nullable',
            'designation_id' => 'nullable',
            'grade_id' => 'nullable',
            'detail_address' => 'nullable',

            'user_group_type_id' => 'required',
            'user_group_id' => 'required',
            'full_name' => 'required',
            'password' => 'required|min:8|confirmed|complex_password:,' . $request->password,
            'password_confirmation' => 'required',
            'username' => [
                'required',
                'min:4',
                'max:45',
                'regex:/^[a-zA-Z0-9\-]+$/',
                'unique:users',
            ],
            'email' => 'required|email|unique:users',
        ];

        // Rules for HQ (type 1) or Unit (type 2)
        if ($request->user_group_type_id == 1 || $request->user_group_type_id == 3) {
            $rules2 = [
                'directorate_id' => 'nullable', //if 1 = AV HQ info
                'branch_id' => 'nullable', //if 1 = AV HQ info
                'center_id' => 'required_if:user_group_type_id,3', //if 3 = Center info
            ];
        }

        // Rules for type 3 (e.g., Address-based)
        if ($request->user_group_type_id == 2) {
            if (!in_array($request->user_group_id, [3, 4, 12, 13])) {
                $rules3 = [
                    'address_type' => 'required_if:user_group_type_id,2',
                    'division_id' => 'required_if:address_type,1,2,3',
                    'range_id' => 'required_if:address_type,1,2,3',
                    'district_id' => 'required_if:address_type,1,2,3',
                    'upazila_id' => 'required_if:address_type,1,3',
                    'thana_id' => 'required_if:address_type,2',
                    'city_corporation_id' => 'required_if:address_type,2',
                    'pourashava_id' => 'required_if:address_type,3',
                ];
            }

            // Additional rules for specific groups
            if (in_array($request->user_group_id, [3, 13])) {
                $rules4 = ['range_id' => 'required'];
            } elseif (in_array($request->user_group_id, [4, 12])) {
                $rules4 = ['district_id' => 'required'];
            }
        }

        $rules = array_merge($rules1, $rules2 ?? [], $rules3 ?? [], $rules4 ?? []);

        // If there's a photo, apply file validation rules
        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }
        if ($request->file('signature')) {
            $rules['signature'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $attributes = [
            'address_type' => 'Address Type',
            'division_id' => 'Division',
            'range_id' => 'Range',
            'district_id' => 'District',
            'upazila_id' => 'Upazila/Thana',
            'city_corporation_id' => 'City Corporation',
            'pourashava_id' => 'Pourashava',
            'directorate_id' => 'Directorate',
            'branch_id' => 'Branch',
            'center_id' => 'Center',
        ];

        $message = [
            'user_group_type_id.required' => 'User Group Type must be selected!',
            'user_group_id.required' => 'User Group must be selected!',
            'appointment_id.required' => 'Appointment must be selected!',
            'grade_id.required' => 'Grade must be selected!',
            'full_name.required' => 'Please give the full name',
            'email.required' => 'Please give the valid email',
            'username.required' => 'Please give the username',
            'username.unique' => 'That username is already taken',
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),

            'directorate_id.required_if' => 'Directorate must be selected!',
            'branch_id.required_if' => 'Branch must be selected!',
            'center_id.required_if' => 'Center must be selected!',

            'address_type.required_if' => 'Address Type must be selected!',
            'division_id.required_if' => 'Division must be selected!',
            'range_id.required_if' => 'Range must be selected!',
            'district_id.required_if' => 'District must be selected!',
            'range_id.required' => 'Range must be selected!',
            'district_id.required' => 'District must be selected!',
            'upazila_id.required_if' => 'Upazila/Thana must be selected!',
            'thana_id.required_if' => 'Thana must be selected!',
            'city_corporation_id.required_if' => 'City Corporation must be selected!',
            'pourashava_id.required_if' => 'Pourashava must be selected!',
        ];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 400);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        if ($request->address_type == '2') {
            $validatedData['upazila_id'] = $validatedData['thana_id'];
        }

        if (in_array($request->user_group_id, [3, 4, 12, 13])) {
            $validatedData['address_type'] = 1;
        }

        try {
            DB::beginTransaction();

            // Photo upload
            $photo = $request->file('photo');
            if (!empty($photo)) {
                // Generate a unique file name
                $photoName = uniqid() . "_" . Auth::user()->id . "." . $photo->getClientOriginalExtension();

                // Move the photo to the desired directory
                $photo->move('public/uploads/user/', $photoName);

                // Save the full path of the image
                $photoPath = 'public/uploads/user/' . $photoName;
            }

            //signature upload
            $signature = $request->file('signature');
            if (!empty($signature)) {
                $signatureName = uniqid() . "_" . Auth::user()->id . "." . $signature->getClientOriginalExtension();

                // Move the signature to the desired directory
                $signature->move('public/uploads/user/', $signatureName);

                // Save the full path of the image
                $signaturePath = 'public/uploads/user/' . $signatureName;
            }


            $validatedData['photo'] = $photoPath ?? null;
            $validatedData['signature'] = $signaturePath ?? null;
            $validatedData['unit_address_type'] = $validatedData['address_type'] ?? null;
            $validatedData['password'] = Hash::make($request->password);
            $validatedData['password_changed'] = 1;

            $user = User::create($validatedData);

            $data['user_id'] = $user->id;

            // Get a user ID from the same user group
            $existingUser = User::where('user_group_id', $request->user_group_id)->first();

            // If a user is found, get their permission list
            $permissionFromExistingData = null;
            if ($existingUser) {
                $permissionFromExistingData = UserPermission::where('user_id', $existingUser->id)->value('permission_list');
            }

            // Default to ["dashboard"] if no permission list found
            $data['permission_list'] = $permissionFromExistingData ?: '["dashboard"]';

            UserPermission::create($data);

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Create", $request);
            // For Log Report End

            DB::commit();
            Session::flash('success', trans('english.USER') . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Response::json(array('success' => true, 'heading' => 'Success', 'message' => trans('english.USER') . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY')), 201);
        } catch (\Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            Session::flash('error', trans('english.USER') . ' ' . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.USER') . ' ' . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY')), 401);
        }
    }

    public function edit(Request $request, User $user)
    {
        $division = null;
        $range =  null;
        $district =  null;

        $data['groupTypeList'] = UserGroupType::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_USER_GROUP_TYPE_OPT'), '')->toArray();

        $excludeGroups = [];

        if (Auth::user()->user_group_id != 1) {
            $excludeGroups[] = 1;
        }

        if (Auth::user()->user_group_id != 10 && Auth::user()->user_group_id != 1) {
            $excludeGroups[] = 10;
        }

        $data['userGroupList'] = UserGroup::whereNotIn('id', $excludeGroups)
            ->orderBy('order', 'asc')
            ->status('1')
            ->pluck('name', 'id')
            ->prepend(__('english.SELECT_USER_GROUP_OPT'), '')
            ->toArray();

        $data['rankList'] = Rank::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_RANK_OPT'), '')->toArray();
        $data['appointmentList'] = Appointment::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_APPOINTMENT_OPT'), '')->toArray();
        $data['designationList'] = Designation::orderBy('order', 'asc')->status('1')->where('training_designation', '1')->pluck('name', 'id')->prepend(__('english.SELECT_DESIGNATION_OPT'), '')->toArray();
        $data['gradeList'] = Grade::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_GRADE_OPT'), '')->toArray();


        $branchList = $directorateList = $addressTypeList = $divisionList = $rangeList = $districtList =
            $cityCorporationList = $upazilaList = $thanaList = $pourashavaList = $centerList = [];

        if ($user->user_group_type_id == 1) {
            $directorateList = Directorate::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_DIRECTORATE_OPT'), '')->toArray();

            $branchList = Branch::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->mapWithKeys(function ($branch) {
                    return [$branch->id => $branch->name . ' (' . $branch->code . ')'];
                })
                ->prepend(__('english.SELECT_BRANCH_OPT'), '')
                ->toArray();
        } else if ($user->user_group_type_id == 2) {

            $addressTypeList = ['' => __('english.SELECT_ADDRESS_TYPE_OPT')] + Helper::addressTypeList();

            $divisionList = Division::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->mapWithKeys(function ($division) {
                    return [$division->id => $division->name . ' (' . $division->geo_code . ')'];
                })
                ->prepend(__('english.SELECT_DIVISION_OPT'), '')
                ->toArray();

            $rangeList = Range::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_RANGE_OPT'), '')->toArray();

            if ($user->unit_address_type == 1) {
                $division = !empty($user->upazila->district->range->division)
                    ? $user->upazila->district->range->division->id
                    : null;

                if (in_array($user->user_group_id, [3, 13, 4, 12])) {
                    $range = $user->range_id ?? null;
                    $district = $user->district_id ?? null;
                } else {
                    $range = !empty($user->upazila->district->range)
                        ? $user->upazila->district->range->id
                        : null;
                    $district = !empty($user->upazila->district)
                        ? $user->upazila->district->id
                        : null;
                }
            } elseif ($user->unit_address_type == 2) {
                $division = !empty($user->cityCorporation->district->range->division)
                    ? $user->cityCorporation->district->range->division->id
                    : null;
                $range = !empty($user->cityCorporation->district->range)
                    ? $user->cityCorporation->district->range->id
                    : null;
                $district = !empty($user->cityCorporation->district)
                    ? $user->cityCorporation->district->id
                    : null;
            } elseif ($user->unit_address_type == 3) {
                $division = !empty($user->pourashava->upazila->district->range->division)
                    ? $user->pourashava->upazila->district->range->division->id
                    : null;
                $range = !empty($user->pourashava->upazila->district->range)
                    ? $user->pourashava->upazila->district->range->id
                    : null;
                $district = !empty($user->pourashava->upazila->district)
                    ? $user->pourashava->upazila->district->id
                    : null;
            }

            if (in_array($user->user_group_id, [3, 13, 4, 12])) {
                $districtList = District::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_DISTRICT_OPT'), '')->toArray();
            } else {
                $districtList = District::status('1')
                    ->where('division_id', $division)
                    ->where('range_id', $range)
                    ->orderBy('order', 'asc')
                    ->get()
                    ->mapWithKeys(function ($district) {
                        return [$district->id => $district->name . ' (' . $district->geo_code . ')'];
                    })
                    ->prepend(__('english.SELECT_DISTRICT_OPT'), '')
                    ->toArray();
            }


            if ($user->unit_address_type == 2) {
                $cityCorporationList = CityCorporation::status('1')
                    ->where('district_id', $district)
                    ->orderBy('order', 'asc')
                    ->get()
                    ->mapWithKeys(function ($cityCorp) {
                        return [$cityCorp->id => $cityCorp->name . ' (' . $cityCorp->code . ')'];
                    })
                    ->prepend(__('english.SELECT_CITY_CORPORATION_OPT'), '')
                    ->toArray();

                $thanaList = CityCorporationToThana::join('upazilas', 'upazilas.id', 'city_corporation_to_thana_setup.thana_id')
                    ->where('city_corporation_to_thana_setup.city_corporation_id', $user->city_corporation_id)
                    ->orderBy('upazilas.order', 'asc')
                    ->select('upazilas.id as upazila_id', 'upazilas.name as name', 'upazilas.geo_code as geo_code')
                    ->get()
                    ->mapWithKeys(function ($thana) {
                        return [$thana->upazila_id => $thana->name . ' (' . $thana->geo_code . ')'];
                    })
                    ->prepend(__('english.SELECT_THANA_OPT'), '')
                    ->toArray();
            } else if ($user->unit_address_type == 3) {
                $pourashavaList = Pourashava::status('1');
                if ($user->district_id) {
                    $pourashavaList = $pourashavaList->where('district_id', $user->district_id);
                }
                if ($user->upazila_id) {
                    $pourashavaList = $pourashavaList->where('upazila_id', $user->upazila_id);
                }
                $pourashavaList = $pourashavaList->orderBy('order', 'asc')
                    ->pluck('name', 'id')->prepend(__('english.SELECT_POURASHAVA_OPT'), '')->toArray();
            }

            $upazilaList = Upazila::status('1')
                ->where('district_id', $district)
                ->orderBy('order', 'asc')
                ->get()
                ->mapWithKeys(function ($upazila) {
                    return [$upazila->id => $upazila->name . ' (' . $upazila->geo_code . ')'];
                })
                ->prepend(__('english.SELECT_UPAZILA_OPT'), '')
                ->toArray();
        } else if ($user->user_group_type_id == 3) {

            $centerList = Center::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->mapWithKeys(function ($center) {
                    return [$center->id => $center->name . ' (' . $center->code . ')'];
                })
                ->prepend(__('english.SELECT_CENTER_OPT'), '')
                ->toArray();
        }

        $data['branchList'] = $branchList;
        $data['directorateList'] = $directorateList;
        $data['addressTypeList'] = $addressTypeList;
        $data['divisionList'] = $divisionList;
        $data['rangeList'] = $rangeList;
        $data['districtList'] = $districtList;
        $data['cityCorporationList'] = $cityCorporationList;
        $data['upazilaList'] = $upazilaList;
        $data['thanaList'] = $thanaList;
        $data['pourashavaList'] = $pourashavaList;
        $data['centerList'] = $centerList;
        $data['status'] = ['1' => 'Active', '2' => 'Inactive'];
        $data['user'] = $user;
        $data['qpArr'] = $request->all();

        return view('users.edit', $data);
    }

    public function updateUser(Request $request)
    {
        $qpArr = $request->all();

        $user = User::findOrFail($request->user_id);

        $rules = [];
        // Define base rules
        $rules1 = [
            'phone_no' => 'nullable',
            'rank_id' => 'nullable',
            'appointment_id' => 'nullable',
            'designation_id' => 'nullable',
            'grade_id' => 'nullable',
            'detail_address' => 'nullable',

            'user_group_type_id' => 'required',
            'user_group_id' => 'required',
            'full_name' => 'required',
            'username' => 'required|min:2|max:45|regex:/^[a-zA-Z0-9\-]+$/|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' .  $user->id,
        ];

        // Rules for HQ (type 1) or Unit (type 2)
        if ($request->user_group_type_id == 1 || $request->user_group_type_id == 3) {
            $rules2 = [
                'directorate_id' => 'nullable', //if 1 = AV HQ info
                'branch_id' => 'nullable', //if 1 = AV HQ info
                'center_id' => 'required_if:user_group_type_id,3', //if 3 = Center info
            ];
        }

        // Rules for type 3 (e.g., Address-based)
        if ($request->user_group_type_id == 2) {
            if (!in_array($request->user_group_id, [3, 4, 12, 13])) {
                $rules3 = [
                    'address_type' => 'required_if:user_group_type_id,2',
                    'division_id' => 'required_if:address_type,1,2,3',
                    'range_id' => 'required_if:address_type,1,2,3',
                    'district_id' => 'required_if:address_type,1,2,3',
                    'upazila_id' => 'required_if:address_type,1,3',
                    'thana_id' => 'required_if:address_type,2',
                    'city_corporation_id' => 'required_if:address_type,2',
                    'pourashava_id' => 'required_if:address_type,3',
                ];
            }

            // Additional rules for specific groups
            if (in_array($request->user_group_id, [3, 13])) {
                $rules4 = ['range_id' => 'required'];
            } elseif (in_array($request->user_group_id, [4, 12])) {
                $rules4 = ['district_id' => 'required'];
            }
        }

        $rules = array_merge($rules1, $rules2 ?? [], $rules3 ?? [], $rules4 ?? []);

        // If there's a photo, apply file validation rules
        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }
        //Signature
        if ($request->file('signature')) {
            $rules['signature'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }
        $attributes = [
            'address_type' => 'Address Type',
            'division_id' => 'Division',
            'range_id' => 'Range',
            'district_id' => 'District',
            'upazila_id' => 'Upazila/Thana',
            'city_corporation_id' => 'City Corporation',
            'pourashava_id' => 'Pourashava',
            'directorate_id' => 'Directorate',
            'branch_id' => 'Branch',
            'center_id' => 'Center',
        ];

        $message = [
            'user_group_type_id.required' => 'User Group Type must be selected!',
            'user_group_id.required' => 'User Group must be selected!',
            'appointment_id.required' => 'Appointment must be selected!',
            'grade_id.required' => 'Grade must be selected!',
            'full_name.required' => 'Please give the full name',
            'email.required' => 'Please give the valid email',
            'username.required' => 'Please give the username',
            'username.unique' => 'That username is already taken',
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),

            'directorate_id.required_if' => 'Directorate must be selected!',
            'branch_id.required_if' => 'Branch must be selected!',
            'center_id.required_if' => 'Center must be selected!',

            'address_type.required_if' => 'Address Type must be selected!',
            'division_id.required_if' => 'Division must be selected!',
            'range_id.required_if' => 'Range must be selected!',
            'district_id.required_if' => 'District must be selected!',
            'range_id.required' => 'Range must be selected!',
            'district_id.required' => 'District must be selected!',
            'upazila_id.required_if' => 'Upazila/Thana must be selected!',
            'city_corporation_id.required_if' => 'City Corporation must be selected!',
            'pourashava_id.required_if' => 'Pourashava must be selected!',
        ];


        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 400);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        if (in_array($request->user_group_id, [3, 4, 12, 13])) {
            $validatedData['address_type'] = 1;
            if (in_array($request->user_group_id, [3, 13])) {
                $validatedData['district_id'] = $request->district_id;
            } else if (in_array($request->user_group_id, [4, 12])) {
                $validatedData['range_id'] = $request->range_id;
            }
        }

        try {
            DB::beginTransaction();

            //photo upload
            $photo = $request->file('photo');
            $prevImgName = $user->photo;
            if (!empty($photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }

                $photoName = uniqid() . "_" . Auth::user()->id . "." . $photo->getClientOriginalExtension();
                $photo->move('public/uploads/user/', $photoName);

                // Save the full path of the image
                $photoPath = 'public/uploads/user/' . $photoName;
            }

            if (empty($request->photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }
            }

            // Signature upload
            $signature = $request->file('signature');
            $prevSignatureName = $user->signature;

            if (!empty($signature)) {
                // Delete previous Signature
                if (File::exists($prevSignatureName)) {
                    File::delete($prevSignatureName);
                }

                // Generate a new unique file name and upload
                $signatureName = uniqid() . "_" . Auth::user()->id . "." . $signature->getClientOriginalExtension();
                $signature->move('public/uploads/user/', $signatureName);

                // Update the user model with the new signature name
                $user->signature = $signatureName;
                $signaturePath = 'public/uploads/user/' . $signatureName;
            }

            if (empty($request->signature)) {
                // Delete previous Signature
                if (File::exists($prevSignatureName)) {
                    if (File::delete($prevSignatureName));
                }
            }

            $validatedData['photo'] = !empty($photoPath) ? $photoPath : $request->photo;
            $validatedData['signature'] = !empty($signaturePath) ? $signaturePath : $request->signature;
            $validatedData['unit_address_type'] = $validatedData['address_type'] ?? null;

            $user->update($validatedData);

            // Update the user permission

            // Get a user ID from the same user group
            $existingUser = User::where('user_group_id', $request->user_group_id)->first();

            // If a user is found, get their permission list
            $permissionFromExistingData = null;
            if ($existingUser) {
                $permissionFromExistingData = UserPermission::where('user_id', $existingUser->id)->value('permission_list');
            }

            // Default to ["dashboard"] if no permission list found
            $data['permission_list'] = $permissionFromExistingData ?: '["dashboard"]';

            // Update the user permission
            UserPermission::updateOrCreate(
                ['user_id' => $user->id],
                ['permission_list' => $data['permission_list']]
            );

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Edit");
            // For Log Report End

            DB::commit();
            Session::flash('success', trans('english.USER') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Response::json(array('success' => true, 'filter' => $validatedData['filter'] ?? '', 'heading' => 'Success', 'message' => trans('english.USER') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
        } catch (\Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            Session::flash('error', trans('english.USER') . trans('english.COULD_NOT_BE_UPDATED'));
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.USER') . trans('english.COULD_NOT_BE_UPDATED')), 401);
        }
    }

    //User Active/Inactive here
    public function active($id, $param = null)
    {
        if ($param !== null) {
            $url = 'users?' . $param;
        } else {
            $url = 'users';
        }
        $user = User::find($id);

        if ($user->status == '1') {
            $user->status = '2';
            $msgText = $user->full_name . trans('english.SUCCESSFULLY_INACTIVATE');
        } else {
            $user->status = '1';
            $msgText = $user->full_name . trans('english.SUCCESSFULLY_ACTIVATE');
        }

        $user->save();

        // For Log Report Start
        Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Changed Status");
        // For Log Report End

        Session::flash('success', $msgText);
        return Redirect::to($url);
    }

    public function destroy(Request $request, User $user)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [
            // 'BrowsingHistory' => 'user_id',
            // 'LogHistory' => 'user_id',
            // 'UserPermission' => 'user_id',
        ];


        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $user->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('users' . $pageNumber);
            }
        }

        if ($user->delete()) {

            $signatureName = $user->signature;
            if (!empty($signatureName)) {
                // Delete previous Signature
                if (File::exists($signatureName)) {
                    File::delete($signatureName);
                }
            }

            $photoName = $user->photo;
            if (!empty($photoName)) {
                // Delete previous photo
                if (File::exists($photoName)) {
                    File::delete($photoName);
                }
            }

            UserPermission::where('user_id', $user->id)->delete();
            OtpMobileNoLog::where('user_id', $user->id)->delete();

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Delete", $request);
            // For Log Report End

            Session::flash('success', $user->full_name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('users' . $pageNumber);
        } else {
            Session::flash('error', $user->full_name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('users' . $pageNumber);
        }
    }

    public function change_pass(Request $request, $id, $param = null)
    {
        if ($param !== null) {
            $url = 'users?' . $param;
        } else {
            $url = 'users';
        }

        $data['userInfo'] = User::find($id);

        $data['next_url'] = $url;
        $data['user_id'] = $id;
        $data['qpArr'] = $request->all();

        return view('users/change_password', $data);
    }

    public function pup(Request $request)
    {
        $next_url = $request->next_url;

        $rules = array(
            'password' => 'Required|min:8|Confirmed|complex_password:,' . $request->password,
            'password_confirmation' => 'Required',
        );

        $messages = array(
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
        );

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return Redirect::to('users/cp/' . $request->user_id)
                ->withErrors($validator)
                ->withInput($request->all());
        } else {
            $user = User::find($request->user_id);

            $user->password = Hash::make($request->password);
            if ($user->save()) {

                // For Log Report Start
                Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Changed Password", $request);
                // For Log Report End

                Session::flash('success', $user->username . ' ' . trans('english.PASSWORD_CHANGE_SUCCESSFUL'));
                return Redirect::to('users');
            } else {
                Session::flash('error', $user->username . ' ' . trans('english.PASSWORD_COULD_NOT_CHANGE'));
                return Redirect::to('users/cp/' . $request->user_id)->withInput($request->all());
            }
        }
    }

    public function cpself(Request $request)
    {

        $rules = array(
            'oldPassword' => 'Required',
            'password' => 'Required|min:8|Confirmed|complex_password:,' . $request->password,
            'password_confirmation' => 'Required',
        );

        $messages = array(
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
        );

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return Redirect::to('users/cpself')
                ->withErrors($validator)
                ->withInput($request->all());
        } else {

            $user = User::find(Auth::user()->id);
            if (Hash::check($request->oldPassword, $user->password)) {
                $user->password = Hash::make($request->password);
                $user->save();

                // For Log Report Start
                Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Cpself", $request);
                // For Log Report End

                Session::flash('success', $user->username . ' ' . trans('english.PASSWORD_CHANGE_SUCCESSFUL'));
                return Redirect::to('users/cpself');
            } else {
                Session::flash('error', trans('Your current password doesn\'t match'));
                return Redirect::to('users/cpself');
            }
        }
    }

    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::user()->id);

        $rules = array(
            'full_name' => 'required',
            'email' => 'email',
        );

        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $message = array(
            'full_name.required' => 'Please give the full name',
            'email.email' => 'Invalid Email Address',
        );

        $validator = Validator::make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return Redirect::to('users/profile')
                ->withErrors($validator)
                ->withInput($request->except('photo'));
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        try {
            DB::beginTransaction();

            //photo upload
            $photo = $request->file('photo');
            $prevImgName = $user->photo;
            if (!empty($photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }

                $photoName = uniqid() . "_" . Auth::user()->id . "." . $photo->getClientOriginalExtension();
                $uploadSuccessImg = $photo->move('public/uploads/user/', $photoName);

                // Save the full path of the image
                $photoPath = 'public/uploads/user/' . $photoName;
            }

            if (empty($request->photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }
            }

            $validatedData['photo'] = !empty($photoPath) ? $photoPath : $request->photo;

            $user->update($validatedData);

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Edit Profile", $request);
            // For Log Report End

            DB::commit();
            Session::flash('success', trans('english.PROFILE_UPDATED_SUCCESSFULLY'));
            return Redirect::to('users/profile');
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', trans('english.PROFILE_COULD_NOT_BE_UPDATED'));
            return Redirect::to('users/profile');
        }
    }

    public function getUserInfo(Request $request)
    {
        $id = $request->user_id;

        $data = User::find($id);
        $view = view('users.userDetailModal', compact('data'))->render();
        return response()->json(['html' => $view, 'data' => $data]);
    }

    public function userSelfProfile(Request $request)
    {
        $data['data'] = User::find(Auth::user()->id);

        return view('users.userSelfProfile', $data);
    }


    public function setRecordPerPage(Request $request)
    {
        $referrerArr = explode('?', URL::previous());
        $queryStr = '';
        if (!empty($referrerArr[1])) {
            $queryParam = explode('&', $referrerArr[1]);
            foreach ($queryParam as $item) {
                $valArr = explode('=', $item);
                if ($valArr[0] != 'page') {
                    $queryStr .= $item . '&';
                }
            }
        }

        $url = $referrerArr[0] . '?' . trim($queryStr, '&');

        if ($request->record_per_page > 999) {
            Session::flash('error', __('english.NO_OF_RECORD_MUST_BE_LESS_THAN_999'));
            return redirect($url);
        }

        if ($request->record_per_page < 1) {
            Session::flash('error', __('english.NO_OF_RECORD_MUST_BE_GREATER_THAN_1'));
            return redirect($url);
        }

        $request->session()->put('paginatorCount', $request->record_per_page);
        return redirect($url);
    }


    public function otpMobileNumberSetup(Request $request)
    {
        $id = $request->user_id;

        $data = User::find($id);
        $otpSetupLog = OtpMobileNoLog::where('user_id', $id)->orderBy('update_time', 'desc')->get();

        $view = view('users.userOtpSetupModal', compact('data', 'otpSetupLog'))->render();
        return response()->json(['html' => $view, 'data' => $data]);
    }

    public function otpSend(Request $request)
    {
        $rules = [
            'mobile_no' => 'required|regex:/^\d{11}$/', // Ensures mobile number is 11 digits
        ];

        $messages = [
            'mobile_no.required' => 'Please enter a valid Mobile number!',
            'mobile_no.unique' => 'This Mobile number is already registered!',
            'mobile_no.regex' => 'Mobile number must be 11 digits!',
        ];

        $attributes = [
            'mobile_no' => 'Mobile Number',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 400);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        //otp send process start
        $otp = rand(123456, 999999);

        $mobileNumber = $validatedData['mobile_no'];

        $stepOneInfo = [
            'mobile_no' => $mobileNumber,
            'otp' => $otp,
            'otp_created_at' => now(), // Store the current timestamp
            'otp_verification' => 'no'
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

        $request->merge(['admin_panel_otp' => 'yes']);

        return OtpService::sendOtp($request, $smsData);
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

        $request->merge(['admin_panel_otp' => 'yes']);

        return OtpService::resendOtp($request, $smsData);
    }

    public function otpVerifyAndSetupMobile(Request $request)
    {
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

            DB::beginTransaction();
            try {
                $updated = User::where('id', $request->user_id)->update(['otp_mobile_number' => $request->otp_mobile_number]);

                if ($updated) {
                    // Log Report
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $request->user_id,
                        'mobile_no' => $request->otp_mobile_number,
                        'update_time' => now(),
                    ]);
                }
                $request->session()->forget('step_one_info');
                DB::commit();
                Session::flash('success', trans('english.OTP_MOBILE_NO_HAS_BEEN_UPDATED_SUCCESSFULLY'));
                return Response::json(array('success' => true, 'heading' => 'Success', 'message' => __('english.OTP_MOBILE_NO_HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
            } catch (\Exception $e) {
                DB::rollBack();
                return Response::json(array('heading' => 'Error', 'message' => __('english.OTP_MOBILE_NO_HAS_NOT_BEEN_UPDATED')), 401);
            }
        } else {
            return Response::json(array('heading' => 'Error', 'message' => __('english.YOUR_OTP_IS_NOT_MATCHED')), 401);
        }
    }

    public function uavdoTavdoInsert(Request $request)
    {
        DB::beginTransaction(); // Start a database transaction

        try {
            $upazilaOrThanaList = Upazila::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($upazila) {
                    // Convert name to lowercase
                    $name = strtolower($upazila->name);

                    // Replace spaces with '-'
                    $name = str_replace(' ', '-', $name);

                    // Remove brackets and their contents
                    $name = preg_replace('/\([^)]*\)/', '', $name);

                    // Replace underscores with '-'
                    $name = str_replace('_', '-', $name);

                    // Remove 'nill' or 'na' values
                    if ($name === 'nill' || $name === 'na') {
                        return null;
                    }

                    return [
                        'user_group_type_id' => 2, // unit
                        'user_group_id' => 5, // uavdo or tavdo
                        'full_name' => $name,
                        'email' => null,
                        'username' => $name,
                        'upazila_id' => $upazila->id,
                        'thana' => null, // Placeholder, will be set later
                    ];
                })
                ->filter() // Remove null entries
                ->groupBy('full_name') // Group entries by full_name
                ->map(function ($group) {
                    // Check if any entry in the group has 'sadar', 'sodor', etc.
                    $isThana = $group->contains(function ($item) {
                        return strpos($item['full_name'], 'sadar') !== false ||
                            strpos($item['full_name'], 'sodor') !== false ||
                            strpos($item['full_name'], 'division') !== false ||
                            strpos($item['full_name'], 'thana') !== false ||
                            strpos($item['full_name'], 'devision') !== false;
                    });

                    // Check if any entry in the group exists in city_corporation_to_thana_setup table
                    $existsInThanaSetup = DB::table('city_corporation_to_thana_setup')
                        ->whereIn('thana_id', $group->pluck('upazila_id')->toArray())
                        ->exists();

                    // Set 'thana' field for all entries in the group
                    $thana = ($isThana || $existsInThanaSetup) ? 'yes' : 'no';

                    return $group->map(function ($item) use ($thana) {
                        // Modify the full_name based on the 'thana' value
                        $nameFormate = ($thana === 'yes') ? 'tavdo-' . $item['full_name'] : 'uavdo-' . $item['full_name'];

                        // Replace '-' with spaces
                        $fullNameTitleCase = str_replace('-', ' ', $nameFormate);

                        // Convert to Title Case (first letter of every word capitalized)
                        $fullNameTitleCase = Str::title($fullNameTitleCase);

                        // Update only the full_name field
                        $item['full_name'] = $fullNameTitleCase;

                        // Keep email and username unchanged (with hyphens)
                        $item['email'] = $nameFormate . '@example.com';
                        $item['username'] = $nameFormate;
                        $item['thana'] = $thana;
                        return $item;
                    });
                })
                ->flatten(1) // Flatten the grouped structure
                ->values() // Reset keys to numerical indices
                ->toArray();

            $otpMobileNo = '01234567890';
            $skippedEntries = []; // To store skipped entries

            if (!empty($upazilaOrThanaList)) {
                foreach ($upazilaOrThanaList as $upazilaOrThanaInfo) {
                    // Check if a user with the same username already exists
                    $existingUser = User::where('username', $upazilaOrThanaInfo['username'])->first();

                    if ($existingUser) {
                        // If user exists, skip and log the skipped entry
                        $skippedEntries[] = $upazilaOrThanaInfo;
                        continue;
                    }

                    // Create User
                    $user = User::create([
                        'user_group_type_id' => $upazilaOrThanaInfo['user_group_type_id'],
                        'user_group_id' => $upazilaOrThanaInfo['user_group_id'],
                        'full_name' => $upazilaOrThanaInfo['full_name'],
                        'unit_address_type' => '1',
                        'upazila_id' => $upazilaOrThanaInfo['upazila_id'],
                        'email' => $upazilaOrThanaInfo['email'],
                        'otp_mobile_number' => $otpMobileNo,
                        'username' => $upazilaOrThanaInfo['username'],
                        'password' => Hash::make('aA1!12345'),
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create User Permission
                    UserPermission::create([
                        'user_id' => $user->id,
                        'permission_list' => '["dashboard"]',
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create OTP Mobile No Log
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $user->id,
                        'mobile_no' => $otpMobileNo,
                        'update_time' => now(),
                    ]);
                }
            }

            DB::commit(); // Commit the transaction

            // Return success response with skipped entries (if any)
            return response()->json([
                'message' => 'Users created successfully',
                'skipped_entries' => $skippedEntries, // Include skipped entries in the response
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function uavdoTavdoOperatorInsert(Request $request)
    {
        DB::beginTransaction(); // Start a database transaction

        try {
            $upazilaOrThanaList = Upazila::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($upazila) {
                    // Convert name to lowercase
                    $name = strtolower($upazila->name);

                    // Replace spaces with '-'
                    $name = str_replace(' ', '-', $name);

                    // Remove brackets and their contents
                    $name = preg_replace('/\([^)]*\)/', '', $name);

                    // Replace underscores with '-'
                    $name = str_replace('_', '-', $name);

                    // Remove 'nill' or 'na' values
                    if ($name === 'nill' || $name === 'na') {
                        return null;
                    }

                    return [
                        'user_group_type_id' => 2, // unit
                        'user_group_id' => 14, // uavdo or tavdo operator
                        'full_name' => $name,
                        'email' => null,
                        'username' => $name,
                        'upazila_id' => $upazila->id,
                        'thana' => null, // Placeholder, will be set later
                    ];
                })
                ->filter() // Remove null entries
                ->groupBy('full_name') // Group entries by full_name
                ->map(function ($group) {
                    // Check if any entry in the group has 'sadar', 'sodor', etc.
                    $isThana = $group->contains(function ($item) {
                        return strpos($item['full_name'], 'sadar') !== false ||
                            strpos($item['full_name'], 'sodor') !== false ||
                            strpos($item['full_name'], 'division') !== false ||
                            strpos($item['full_name'], 'thana') !== false ||
                            strpos($item['full_name'], 'devision') !== false;
                    });

                    // Check if any entry in the group exists in city_corporation_to_thana_setup table
                    $existsInThanaSetup = DB::table('city_corporation_to_thana_setup')
                        ->whereIn('thana_id', $group->pluck('upazila_id')->toArray())
                        ->exists();

                    // Set 'thana' field for all entries in the group
                    $thana = ($isThana || $existsInThanaSetup) ? 'yes' : 'no';

                    return $group->map(function ($item) use ($thana) {
                        // Modify the full_name based on the 'thana' value
                        $nameFormate = ($thana === 'yes') ? 'tavdo-operator-' . $item['full_name'] : 'uavdo-operator-' . $item['full_name'];

                        // Replace '-' with spaces
                        $fullNameTitleCase = str_replace('-', ' ', $nameFormate);

                        // Convert to Title Case (first letter of every word capitalized)
                        $fullNameTitleCase = Str::title($fullNameTitleCase);

                        // Update only the full_name field
                        $item['full_name'] = $fullNameTitleCase;

                        // Keep email and username unchanged (with hyphens)
                        $item['email'] = $nameFormate . '@example.com';
                        $item['username'] = $nameFormate;
                        $item['thana'] = $thana;
                        return $item;
                    });
                })
                ->flatten(1) // Flatten the grouped structure
                ->values() // Reset keys to numerical indices
                ->toArray();

            $otpMobileNo = '01234567890';
            $skippedEntries = []; // To store skipped entries

            if (!empty($upazilaOrThanaList)) {
                foreach ($upazilaOrThanaList as $upazilaOrThanaInfo) {
                    // Check if a user with the same username already exists
                    $existingUser = User::where('username', $upazilaOrThanaInfo['username'])->first();

                    if ($existingUser) {
                        // If user exists, skip and log the skipped entry
                        $skippedEntries[] = $upazilaOrThanaInfo;
                        continue;
                    }

                    // Create User
                    $user = User::create([
                        'user_group_type_id' => $upazilaOrThanaInfo['user_group_type_id'],
                        'user_group_id' => $upazilaOrThanaInfo['user_group_id'],
                        'full_name' => $upazilaOrThanaInfo['full_name'],
                        'unit_address_type' => '1',
                        'upazila_id' => $upazilaOrThanaInfo['upazila_id'],
                        'email' => $upazilaOrThanaInfo['email'],
                        'otp_mobile_number' => $otpMobileNo,
                        'username' => $upazilaOrThanaInfo['username'],
                        'password' => Hash::make('aA1!12345'),
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create User Permission
                    UserPermission::create([
                        'user_id' => $user->id,
                        'permission_list' => '["dashboard"]',
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create OTP Mobile No Log
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $user->id,
                        'mobile_no' => $otpMobileNo,
                        'update_time' => now(),
                    ]);
                }
            }

            DB::commit(); // Commit the transaction

            // Return success response with skipped entries (if any)
            return response()->json([
                'message' => 'Users created successfully',
                'skipped_entries' => $skippedEntries, // Include skipped entries in the response
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function dcaInsert(Request $request)
    {
        DB::beginTransaction(); // Start a database transaction

        try {
            $districtList = District::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($district) {
                    // Convert name to lowercase
                    $name = strtolower($district->name);

                    // Replace spaces with '-'
                    $name = str_replace(' ', '-', $name);

                    // Remove brackets and their contents
                    $name = preg_replace('/\([^)]*\)/', '', $name);

                    // Replace underscores with '-'
                    $name = str_replace('_', '-', $name);

                    // Remove 'nill' or 'na' values
                    if ($name === 'nill' || $name === 'na') {
                        return null;
                    }

                    return [
                        'user_group_type_id' => 2, // unit
                        'user_group_id' => 4, // DCA
                        'full_name' => $name,
                        'email' => null,
                        'username' => $name,
                        'district_id' => $district->id,
                    ];
                })
                ->filter() // Remove null entries
                ->groupBy('full_name') // Group entries by full_name
                ->map(function ($group) {

                    return $group->map(function ($item) {

                        // Modify the full_name based on the 'thana' value
                        $nameFormate = 'dca-' . $item['full_name'];

                        // Replace '-' with spaces
                        $fullNameTitleCase = str_replace('-', ' ', $nameFormate);

                        // Convert to Title Case (first letter of every word capitalized)
                        $fullNameTitleCase = Str::title($fullNameTitleCase);

                        // Update only the full_name field
                        $item['full_name'] = $fullNameTitleCase;

                        // Keep email and username unchanged (with hyphens)
                        $item['email'] = $nameFormate . '@example.com';
                        $item['username'] = $nameFormate;

                        return $item;
                    });
                })
                ->flatten(1) // Flatten the grouped structure
                ->values() // Reset keys to numerical indices
                ->toArray();

            $otpMobileNo = '01234567890';
            $skippedEntries = []; // To store skipped entries

            if (!empty($districtList)) {
                foreach ($districtList as $districtListInfo) {
                    // Check if a user with the same username already exists
                    $existingUser = User::where('username', $districtListInfo['username'])->first();

                    if ($existingUser) {
                        // If user exists, skip and log the skipped entry
                        $skippedEntries[] = $districtListInfo;
                        continue;
                    }

                    // Create User
                    $user = User::create([
                        'user_group_type_id' => $districtListInfo['user_group_type_id'],
                        'user_group_id' => $districtListInfo['user_group_id'],
                        'full_name' => $districtListInfo['full_name'],
                        'unit_address_type' => '1',
                        'district_id' => $districtListInfo['district_id'] ?? null,
                        'email' => $districtListInfo['email'],
                        'otp_mobile_number' => $otpMobileNo,
                        'username' => $districtListInfo['username'],
                        'password' => Hash::make('aA1!12345'),
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create User Permission
                    UserPermission::create([
                        'user_id' => $user->id,
                        'permission_list' => '["dashboard"]',
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create OTP Mobile No Log
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $user->id,
                        'mobile_no' => $otpMobileNo,
                        'update_time' => now(),
                    ]);
                }
            }

            DB::commit(); // Commit the transaction

            // Return success response with skipped entries (if any)
            return response()->json([
                'message' => 'Users created successfully',
                'skipped_entries' => $skippedEntries, // Include skipped entries in the response
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function dcaOperatorInsert(Request $request)
    {
        DB::beginTransaction(); // Start a database transaction

        try {
            $districtList = District::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($district) {
                    // Convert name to lowercase
                    $name = strtolower($district->name);

                    // Replace spaces with '-'
                    $name = str_replace(' ', '-', $name);

                    // Remove brackets and their contents
                    $name = preg_replace('/\([^)]*\)/', '', $name);

                    // Replace underscores with '-'
                    $name = str_replace('_', '-', $name);

                    // Remove 'nill' or 'na' values
                    if ($name === 'nill' || $name === 'na') {
                        return null;
                    }

                    return [
                        'user_group_type_id' => 2, // unit
                        'user_group_id' => 12, // DCA Operator
                        'full_name' => $name,
                        'email' => null,
                        'username' => $name,
                        'district_id' => $district->id,
                    ];
                })
                ->filter() // Remove null entries
                ->groupBy('full_name') // Group entries by full_name
                ->map(function ($group) {

                    return $group->map(function ($item) {

                        // Modify the full_name based on the 'thana' value
                        $nameFormate = 'dca-operator-' . $item['full_name'];

                        // Replace '-' with spaces
                        $fullNameTitleCase = str_replace('-', ' ', $nameFormate);

                        // Convert to Title Case (first letter of every word capitalized)
                        $fullNameTitleCase = Str::title($fullNameTitleCase);

                        // Update only the full_name field
                        $item['full_name'] = $fullNameTitleCase;

                        // Keep email and username unchanged (with hyphens)
                        $item['email'] = $nameFormate . '@example.com';
                        $item['username'] = $nameFormate;

                        return $item;
                    });
                })
                ->flatten(1) // Flatten the grouped structure
                ->values() // Reset keys to numerical indices
                ->toArray();

            $otpMobileNo = '01234567890';
            $skippedEntries = []; // To store skipped entries

            if (!empty($districtList)) {
                foreach ($districtList as $districtListInfo) {
                    // Check if a user with the same username already exists
                    $existingUser = User::where('username', $districtListInfo['username'])->first();

                    if ($existingUser) {
                        // If user exists, skip and log the skipped entry
                        $skippedEntries[] = $districtListInfo;
                        continue;
                    }

                    // Create User
                    $user = User::create([
                        'user_group_type_id' => $districtListInfo['user_group_type_id'],
                        'user_group_id' => $districtListInfo['user_group_id'],
                        'full_name' => $districtListInfo['full_name'],
                        'unit_address_type' => '1',
                        'district_id' => $districtListInfo['district_id'] ?? null,
                        'email' => $districtListInfo['email'],
                        'otp_mobile_number' => $otpMobileNo,
                        'username' => $districtListInfo['username'],
                        'password' => Hash::make('aA1!12345'),
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create User Permission
                    UserPermission::create([
                        'user_id' => $user->id,
                        'permission_list' => '["dashboard"]',
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create OTP Mobile No Log
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $user->id,
                        'mobile_no' => $otpMobileNo,
                        'update_time' => now(),
                    ]);
                }
            }

            DB::commit(); // Commit the transaction

            // Return success response with skipped entries (if any)
            return response()->json([
                'message' => 'Users created successfully',
                'skipped_entries' => $skippedEntries, // Include skipped entries in the response
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function rcInsert(Request $request)
    {
        DB::beginTransaction(); // Start a database transaction

        try {
            $rangeList = Range::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($range) {
                    // Convert name to lowercase
                    $name = strtolower($range->name);

                    // Replace spaces with '-'
                    $name = str_replace(' ', '-', $name);

                    // Remove brackets and their contents
                    $name = preg_replace('/\([^)]*\)/', '', $name);

                    // Replace underscores with '-'
                    $name = str_replace('_', '-', $name);

                    // Remove 'nill' or 'na' values
                    if ($name === 'nill' || $name === 'na') {
                        return null;
                    }

                    return [
                        'user_group_type_id' => 2, // unit
                        'user_group_id' => 3, // RC
                        'full_name' => $name,
                        'email' => null,
                        'username' => $name,
                        'range_id' => $range->id,
                    ];
                })
                ->filter() // Remove null entries
                ->groupBy('full_name') // Group entries by full_name
                ->map(function ($group) {

                    return $group->map(function ($item) {

                        // Modify the full_name based on the 'thana' value
                        $nameFormate = 'rc-' . $item['full_name'];

                        // Replace '-' with spaces
                        $fullNameTitleCase = str_replace('-', ' ', $nameFormate);

                        // Convert to Title Case (first letter of every word capitalized)
                        $fullNameTitleCase = Str::title($fullNameTitleCase);

                        // Update only the full_name field
                        $item['full_name'] = $fullNameTitleCase;

                        // Keep email and username unchanged (with hyphens)
                        $item['email'] = $nameFormate . '@example.com';
                        $item['username'] = $nameFormate;

                        return $item;
                    });
                })
                ->flatten(1) // Flatten the grouped structure
                ->values() // Reset keys to numerical indices
                ->toArray();

            $otpMobileNo = '01234567890';
            $skippedEntries = []; // To store skipped entries

            if (!empty($rangeList)) {
                foreach ($rangeList as $rangeListInfo) {
                    // Check if a user with the same username already exists
                    $existingUser = User::where('username', $rangeListInfo['username'])->first();

                    if ($existingUser) {
                        // If user exists, skip and log the skipped entry
                        $skippedEntries[] = $rangeListInfo;
                        continue;
                    }

                    // Create User
                    $user = User::create([
                        'user_group_type_id' => $rangeListInfo['user_group_type_id'],
                        'user_group_id' => $rangeListInfo['user_group_id'],
                        'full_name' => $rangeListInfo['full_name'],
                        'unit_address_type' => '1',
                        'range_id' => $rangeListInfo['range_id'] ?? null,
                        'email' => $rangeListInfo['email'],
                        'otp_mobile_number' => $otpMobileNo,
                        'username' => $rangeListInfo['username'],
                        'password' => Hash::make('aA1!12345'),
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create User Permission
                    UserPermission::create([
                        'user_id' => $user->id,
                        'permission_list' => '["dashboard"]',
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create OTP Mobile No Log
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $user->id,
                        'mobile_no' => $otpMobileNo,
                        'update_time' => now(),
                    ]);
                }
            }

            DB::commit(); // Commit the transaction

            // Return success response with skipped entries (if any)
            return response()->json([
                'message' => 'Users created successfully',
                'skipped_entries' => $skippedEntries, // Include skipped entries in the response
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function rcOperatorInsert(Request $request)
    {
        DB::beginTransaction(); // Start a database transaction

        try {
            $rangeList = Range::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($range) {
                    // Convert name to lowercase
                    $name = strtolower($range->name);

                    // Replace spaces with '-'
                    $name = str_replace(' ', '-', $name);

                    // Remove brackets and their contents
                    $name = preg_replace('/\([^)]*\)/', '', $name);

                    // Replace underscores with '-'
                    $name = str_replace('_', '-', $name);

                    // Remove 'nill' or 'na' values
                    if ($name === 'nill' || $name === 'na') {
                        return null;
                    }

                    return [
                        'user_group_type_id' => 2, // unit
                        'user_group_id' => 13, // RC Operator
                        'full_name' => $name,
                        'email' => null,
                        'username' => $name,
                        'range_id' => $range->id,
                    ];
                })
                ->filter() // Remove null entries
                ->groupBy('full_name') // Group entries by full_name
                ->map(function ($group) {

                    return $group->map(function ($item) {

                        // Modify the full_name based on the 'thana' value
                        $nameFormate = 'rc-operator-' . $item['full_name'];

                        // Replace '-' with spaces
                        $fullNameTitleCase = str_replace('-', ' ', $nameFormate);

                        // Convert to Title Case (first letter of every word capitalized)
                        $fullNameTitleCase = Str::title($fullNameTitleCase);

                        // Update only the full_name field
                        $item['full_name'] = $fullNameTitleCase;

                        // Keep email and username unchanged (with hyphens)
                        $item['email'] = $nameFormate . '@example.com';
                        $item['username'] = $nameFormate;

                        return $item;
                    });
                })
                ->flatten(1) // Flatten the grouped structure
                ->values() // Reset keys to numerical indices
                ->toArray();

            $otpMobileNo = '01234567890';
            $skippedEntries = []; // To store skipped entries

            if (!empty($rangeList)) {
                foreach ($rangeList as $rangeListInfo) {
                    // Check if a user with the same username already exists
                    $existingUser = User::where('username', $rangeListInfo['username'])->first();

                    if ($existingUser) {
                        // If user exists, skip and log the skipped entry
                        $skippedEntries[] = $rangeListInfo;
                        continue;
                    }

                    // Create User
                    $user = User::create([
                        'user_group_type_id' => $rangeListInfo['user_group_type_id'],
                        'user_group_id' => $rangeListInfo['user_group_id'],
                        'full_name' => $rangeListInfo['full_name'],
                        'unit_address_type' => '1',
                        'range_id' => $rangeListInfo['range_id'] ?? null,
                        'email' => $rangeListInfo['email'],
                        'otp_mobile_number' => $otpMobileNo,
                        'username' => $rangeListInfo['username'],
                        'password' => Hash::make('aA1!12345'),
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create User Permission
                    UserPermission::create([
                        'user_id' => $user->id,
                        'permission_list' => '["dashboard"]',
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create OTP Mobile No Log
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $user->id,
                        'mobile_no' => $otpMobileNo,
                        'update_time' => now(),
                    ]);
                }
            }

            DB::commit(); // Commit the transaction

            // Return success response with skipped entries (if any)
            return response()->json([
                'message' => 'Users created successfully',
                'skipped_entries' => $skippedEntries, // Include skipped entries in the response
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
