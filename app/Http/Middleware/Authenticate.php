<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Auth;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        // if (!$request->expectsJson()) {
        //     // Debug route name and guard authentication
        //     dd($request->route()->getName(), Auth::guard('members')->check());
        // }
        if (!$request->expectsJson()) {
            // Check if the request route belongs to the 'members' guard
            if ($request->routeIs('members.*')) {
                // If the member is logged in, redirect to the dashboard
                if (Auth::guard('members')->check()) {
                    return route('members.dashboard');
                }
                // Otherwise, redirect to the sign-in page
                return route('members.sign-in');
            }

            // Default redirect for other guards
            return route('login');
        }
    }
}
