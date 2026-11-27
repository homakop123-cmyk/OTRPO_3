<?php

namespace App\Providers;

use App\Models\Locomotive;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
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
        Gate::define('update-locomotive', function (User $user, Locomotive $locomotive) {
            return $user->is_admin || $user->id === $locomotive->user_id;
        });

        Gate::define('delete-locomotive', function (User $user, Locomotive $locomotive) {
            return $user->is_admin || $user->id === $locomotive->user_id;
        });

        Gate::define('restore-locomotive', function (User $user) {
            return $user->is_admin;
        });

        Gate::define('force-delete-locomotive', function (User $user) {
            return $user->is_admin;
        });
    }
}
