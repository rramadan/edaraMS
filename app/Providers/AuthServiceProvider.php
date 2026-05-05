<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('hr-view', function ($user) {
            return method_exists($user, 'canViewHR') ? $user->canViewHR() : false;
        });

        Gate::define('hr-manage', function ($user) {
            return method_exists($user, 'canManageHR') ? $user->canManageHR() : false;
        });

        Gate::define('hr-create', function ($user) {
            // creation generally requires manage rights
            return method_exists($user, 'canManageHR') ? $user->canManageHR() : false;
        });
    }
}
