<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Helper;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;

class UserPermissionController extends Controller
{

    public function __construct() {}

    public function index(Request $request)
    {
        $data['qpArr'] = $request->all();
        $data['targetArr'] = [];


        if ($request->ajax()) {
            // Get pagination and search parameters
            $start = $request->input('start', 0);
            $length = $request->input('length', 10);
            $search = $request->input('search.value');
            $order_column = $request->input('order')[0]['column'] ?? "id";
            $order_dir = $request->input('order')[0]['dir'] ?? "ASC";

            // Define sortable columns
            $columns = ["id", "name", "nid_no", "date_of_birth"];
            $order_column = $columns[$order_column] ?? "id";

            // Fetch users with relationships
            $query = User::with(['userGroupType', 'userGroup', 'rank'])
                ->join('user_groups', 'user_groups.id', 'users.user_group_id')
                ->join('user_group_types', 'user_group_types.id', 'users.user_group_type_id')
                ->orderBy('user_group_types.order', 'asc')
                ->orderBy('user_groups.order', 'asc')
                ->orderBy('users.full_name', 'asc')
                ->select('users.*');


            $totalRecords = $query->count();

            // Apply search filter
            if ($search) {
                $query = $query->when($search, function ($query, $search) {
                    return $query->search($search); // Apply the 'search' scope for name and nid_no
                });
            }

            // Get total count before filtering

            $filteredRecords = $query->count();

            // Fetch paginated results
            $users = $query->orderBy($order_column, $order_dir)
                ->offset($start)
                ->limit($length)
                ->get();

            // Format data for DataTables
            $data = $users->map(function ($user, $index) use ($start) {
                // Status column
                $status = $user->status == '1'
                    ? '<span class="label label-success">' . __('english.ACTIVE') . '</span>'
                    : '<span class="label label-warning">' . __('english.INACTIVE') . '</span>';

                // Action buttons
                $action = '<div class="text-center user-action">';

                // Check permission for user info
                if (Helper::isPermissionExists('users.getUserInfo')) {
                    $action .= '<a class="tooltips get-user-info mb-1" data-toggle="modal" data-target="#userModal"
                                    data-id="' . $user->id . '" href="#userModal" title="' . __('english.USER_DETAILS') . '"
                                    data-container="body" data-trigger="hover" data-placement="top">
                                    <span class="btn btn-success btn-xs">
                                        <i class="fa fa-user"></i>&nbsp;
                                    </span>
                                </a>';
                }

                // Check permission for role permission
                if ($user->user_group_id != 1 || Auth::user()->user_group_id == 1) {
                    if (Helper::isPermissionExists('user-permission.show')) {
                        $action .= '<a class="btn btn-primary btn-xs tooltips" href="' . URL::to('user-permission/' . $user->id) . '"
                                        title="Update User Role Permission" data-container="body" data-trigger="hover"
                                        data-placement="top">
                                        <i class="fa fa-lock"></i>
                                    </a>';

                        $action .= '<a class="tooltips get-permission-info mb-1" data-toggle="modal"
                                        data-target="#permissionDetailsModal" data-id="' . $user->id . '"
                                        href="#permissionDetailsModal" title="' . __('english.PERMISSION_DETAILS') . '"
                                        data-container="body" data-trigger="hover" data-placement="top">
                                        <span class="btn btn-success btn-xs">
                                            <i class="fa fa-eye"></i>&nbsp;
                                        </span>
                                    </a>';
                    }
                }

                $action .= '</div>';

                return [
                    'serial' => $start + $index + 1,
                    'user_group' => $user->userGroup->name ?? 'N/A',
                    'name' => (!empty($user->rank->code) ? $user->rank->code . ' ' : '') . ($user->full_name ?? 'N/A'),
                    'user_name' => $user->username ?? 'N/A',
                    'photo' => '<img src="' . asset($user->photo ? $user->photo : 'public/img/unknown.png') . '" width="45" height="45">',
                    'phone_no' => $user->phone_no ?? 'N/A',
                    'status' => $status,
                    'action' => $action,
                ];
            })->toArray();

            // Return JSON response
            return response()->json([
                "draw" => intval($request->input('draw')),
                "recordsTotal" => $totalRecords,
                "recordsFiltered" => $filteredRecords,
                "data" => $data
            ]);
        }

        if ($request->type == "multi-user-role") {
            $data['permissionList'] = Helper::getPermissionList();

            $data['userList'] = User::with(['userGroupType', 'userGroup', 'rank'])
                // ->whereNotIn('users.user_group_id', [1])
                ->where('users.status', '1')
                ->where('users.id', '!=', Auth::id())
                ->select(
                    'users.user_group_id',
                    'users.id as user_id',
                    'users.full_name',
                    DB::raw("
                    CASE
                        WHEN ranks.code IS NOT NULL THEN CONCAT(ranks.code, ' ', users.full_name, ' (', (users.username), ')')
                        ELSE CONCAT(users.full_name, ' (', users.username, ')')
                    END AS display_name
                "),
                    'user_groups.name as group_name'
                )
                ->join('user_groups', 'user_groups.id', '=', 'users.user_group_id')
                ->join('user_group_types', 'user_group_types.id', 'users.user_group_type_id')
                ->leftJoin('ranks', 'ranks.id', '=', 'users.rank_id')
                ->orderBy('user_group_types.order', 'asc')
                ->orderBy('user_groups.order', 'asc')
                ->orderBy('users.full_name', 'asc')
                ->get()
                ->groupBy('group_name')
                ->map(fn($group) => $group->pluck('display_name', 'user_id'))
                ->toArray();

            return view('userPermission.createMultiUserPermission', $data);
        }

        return view('userPermission.index', $data);
    }

    public function showPermission(Request $request, $userId)
    {
        $userInfo = User::with('userPermission')->findOrFail($userId);
        $rawPermissions = json_decode($userInfo->userPermission?->permission_list, true);

        if ($request->ajax()) {

            // Get the full permission list
            $permissionList = Helper::getPermissionList();

            // Expand and flatten permissions
            $assignedPermissions = collect($rawPermissions)
                ->flatten()
                ->flatMap(function ($permission) {
                    return explode(',', $permission);
                })
                ->map(fn($permission) => trim($permission))
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            // Filter the permission list to only show assigned permissions with their names
            $assignedWithNames = $this->getAssignedPermissionsWithNames($permissionList, $assignedPermissions);

            $view = view('userPermission.permissionDetailsModal', [
                'userInfo' => $userInfo,
                'assignedWithNames' => $assignedWithNames,
                'assignedPermissions' => $assignedPermissions
            ])->render();

            return response()->json(['html' => $view]);
        }

        $data['userInfo'] = $userInfo;

        // Flatten permissions
        $data['assignedPermissions'] = collect($rawPermissions)
            ->flatten()
            ->map(fn($permission) => trim($permission)) // Trim whitespace
            ->toArray();

        $data['permissionList'] = Helper::getPermissionList();

        return view('userPermission.showPermission', $data);
    }

    /**
     * Recursively find assigned permissions with their names
     */
    private function getAssignedPermissionsWithNames($permissionList, $assignedPermissions)
    {
        $result = [];

        foreach ($permissionList as $item) {
            // Handle root items with children
            if (isset($item['children'])) {
                $childPermissions = $this->getAssignedPermissionsWithNames($item['children'], $assignedPermissions);

                if (!empty($childPermissions)) {
                    $result[] = [
                        'root' => $item['root'] ?? null,
                        'children' => $childPermissions
                    ];
                }
            }
            // Handle items with actions (like Configure sections)
            elseif (isset($item['actions'])) {
                $filteredActions = array_filter($item['actions'], function ($action) use ($assignedPermissions) {
                    $actionPermissions = explode(',', $action['value']);
                    return !empty(array_intersect($actionPermissions, $assignedPermissions));
                });

                if (!empty($filteredActions)) {
                    $result[] = [
                        'text' => $item['text'],
                        'actions' => array_values($filteredActions)
                    ];
                }
            }
            // Handle simple permission items
            else {
                $permissions = explode(',', $item['value']);
                $matchedPermissions = array_intersect($permissions, $assignedPermissions);

                if (!empty($matchedPermissions)) {
                    $result[] = [
                        'value' => $item['value'],
                        'name' => $item['name']
                    ];
                }
            }
        }

        return $result;
    }

    public function savePermission(Request $request)
    {

        if ($request->store_type == "multi-user") {
            $rules = [
                'users' => 'required',
            ];

            $attributes = [
                'users' => 'Users',
            ];

            $message = [
                'users.required' => 'Users must be selected!',
            ];

            $validator = Validator::make($request->all(), $rules, $message, $attributes);

            if ($validator->fails()) {
                return Response::json([
                    'success' => false,
                    'heading' => 'Validation Error',
                    'message' => $validator->errors()
                ], 400);
            }

            try {
                if (!empty($request->users)) {
                    // Break the user IDs into chunks of 100
                    collect($request->users)->chunk(100)->each(function ($chunkedUserIds) use ($request) {
                        foreach ($chunkedUserIds as $userId) {

                            $userPermission = UserPermission::where('user_id', $userId);

                            $updateData = [
                                'permission_list' => $request->input('permissions') ?? null,
                                'created_by'      => Auth::user()->id ?? null,
                                'updated_by'      => Auth::user()->id ?? null,
                                'updated_at'      => now(),
                            ];

                            $userPermission->update($updateData);

                            // Log report
                            Helper::getLogInfo(Auth::user()->id, $userId, 2, "Role Permission Updated");
                        }
                    });
                }

                Session::flash('success', trans('english.USER') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));

                return Response::json(array('success' => true, 'heading' => 'Success', 'message' => trans('english.USER') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
            } catch (\Exception $e) {
                DB::rollback();
                // dd($e->getMessage());
                Session::flash('success', trans('english.USER') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.COULD_NOT_BE_UPDATED'));
                return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.USER') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.COULD_NOT_BE_UPDATED')), 401);
            }
        }

        DB::beginTransaction();
        try {


            $updateData['user_id'] = $request->user_id;
            $updateData['permission_list'] = $request->input('permissions') ?? null;
            $updateData['created_by'] = Auth::user()->id;
            $updateData['updated_by'] = Auth::user()->id;
            $updateData['created_at'] = now();
            $updateData['updated_at'] = now();

            UserPermission::upsert($updateData,['user_id'],['permission_list','updated_by']);
           
            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $request->user_id, $type = 2, $action = "Role Permission Updated");
            // For Log Report End

           DB::commit();
           
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.USER') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.COULD_NOT_BE_UPDATED')), 401);
        }

          return Response::json(array('success' => true, 'heading' => 'Success', 'message' => trans('english.USER') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
         
    }
}
