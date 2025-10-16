<?php

namespace App\Providers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        /* Start User Roles */
        Gate::define('super-admin', function (User $user) {
            return $user->user_group_id == 1;
        });

        Gate::define('observer', function (User $user) {
            return $user->user_group_id == 2;
        });

        Gate::define('rc', function (User $user) {
            return $user->user_group_id == 3;
        });

        Gate::define('dca', function (User $user) {
            return $user->user_group_id == 4;
        });

        Gate::define('uavdo', function (User $user) {
            return $user->user_group_id == 5;
        });

        Gate::define('trainee', function (User $user) {
            return $user->user_group_id == 6;
        });

        Gate::define('comdt', function (User $user) {
            return $user->user_group_id == 7;
        });

        Gate::define('ci', function (User $user) {
            return $user->user_group_id == 8;
        });

        Gate::define('instructor', function (User $user) {
            return $user->user_group_id == 9;
        });
    }
}
