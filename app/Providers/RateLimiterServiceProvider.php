<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class RateLimiterServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        RateLimiter::for('oauth-token', function (Request $request) {
            $clientId = $request->input('client_id', 'unknown_client');
            $ip = $request->ip();

            return Limit::perMinute(30)->by($clientId.'|'.$ip);
        });
    }
}
