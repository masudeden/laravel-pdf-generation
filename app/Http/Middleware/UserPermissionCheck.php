<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;

class UserPermissionCheck
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        if ($request->route() && $user->userPermission) {
            $permissionList = $user->userPermission->permission_list;

            // Ensure the permission list is decoded and processed correctly
            $permissions = json_decode($permissionList, true); // Assuming it's stored as a JSON string in the database
            $routeName = $request->route()->getName();

            // Check if the route name exists in the permissions
            $permissionExists = false;

            if (!empty($permissions)) {
                foreach ($permissions as $permission) {
                    // Check for direct matches or comma-separated matches
                    $permissionArray = is_array($permission) ? $permission : explode(",", $permission);
                    if (in_array($routeName, $permissionArray)) {
                        $permissionExists = true;
                        break;
                    }
                }
            }

            if (!$permissionExists) {
                if ($request->is('api/*') || $request->is('*/api/*')) {
                    return Response::json(['success' => false, 'message' => "Access denied! You don't have permission to use this module."], 401);
                } elseif ($request->ajax()) {
                    return Response::json(['success' => false, 'message' => "Access denied! You don't have permission to use this module."], 401);
                } else {
                    // return abort(401);
                    Session::flash('error', "Access denied! You don't have permission to use this module.");
                    return redirect()->route('dashboard');
                }
            }
        }

        return $next($request);
    }
}
