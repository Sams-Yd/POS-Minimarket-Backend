<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Membatasi percobaan login berdasarkan username dan IP
        RateLimiter::for('auth-login', function (Request $request) {
            $input = $request->input('username');

            $username = is_string($input)
                ? Str::lower(trim($input))
                : '';

            $ip = $request->ip() ?? 'unknown';

            return [
                // Membatasi total percobaan dari satu IP
                Limit::perMinute(30)->by('ip:'.$ip),

                // Membatasi percobaan untuk username dan IP yang sama
                Limit::perMinute(5)->by(
                    'login:'.hash('sha256', $username.'|'.$ip)
                ),
            ];
        });
    }
}