<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;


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
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
            URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();
        \Carbon\Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        Gate::define('finance', function ($user) {
            return $user->role === 'finance';
        });

        Gate::define('warehouse', function ($user) {
            return $user->role === 'warehouse';
        });

        Gate::define('tenant', function ($user) {
            return $user->role === 'tenant';
        });
    }
}
