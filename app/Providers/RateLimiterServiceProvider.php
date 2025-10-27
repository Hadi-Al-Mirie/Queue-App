<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

class RateLimiterServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('verify-codes', function (Request $request) {
            $key = $request->session()->get('registration_intent_user_id')
                ?? $request->session()->get('login_intent_user_id')
                ?? $request->ip();

            return Limit::perMinute(10)->by($key);
        });

        RateLimiter::for('resend-codes', function (Request $request) {
            $key = $request->session()->get('registration_intent_user_id')
                ?? $request->session()->get('login_intent_user_id')
                ?? $request->ip();

            return Limit::perMinute(3)->by($key);
        });

        RateLimiter::for('messages', function (Request $request) {
            $key = optional($request->user())->id ?: $request->ip();
            return Limit::perMinute(30)->by($key);
        });
    }
}
