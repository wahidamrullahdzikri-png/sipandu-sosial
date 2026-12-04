<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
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
        Paginator::defaultView('vendor.pagination.custom');

        // Paksa skema HTTPS ketika diakses melalui reverse proxy / Ngrok
        if (
            request()->header('X-Forwarded-Proto') === 'https'
            || str_contains((string) request()->getHost(), 'ngrok')
        ) {
            URL::forceScheme('https');
        }
    }
}
