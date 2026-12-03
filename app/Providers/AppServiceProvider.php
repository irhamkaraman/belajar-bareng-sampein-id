<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        RateLimiter::for('submit-attempt', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip() ?: 'global');
        });

        RateLimiter::for('affiliate-go', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip() ?: 'global');
        });
    }
}
