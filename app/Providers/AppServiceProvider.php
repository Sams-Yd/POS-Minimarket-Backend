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
        // Membatasi percobaan login
        RateLimiter::for('auth-login', function (Request $request) {
            $input = $request->input('username');

            $username = is_string($input)
                ? Str::lower(trim($input))
                : '';

            $ip = $this->resolveLoginIp($request);

            return [
                // Membatasi total request per IP
                Limit::perMinute(30)->by('ip:'.$ip),

                // Membatasi request per username dan IP
                Limit::perMinute(5)->by(
                    'login:'.hash('sha256', $username.'|'.$ip)
                ),
            ];
        });
    }

    // Menentukan IP berdasarkan konfigurasi deployment
    private function resolveLoginIp(Request $request): string
    {
        if (config('login_security.trust_railway_edge') === true) {
            $realIp = $request->header('X-Real-IP');

            if (
                is_string($realIp) &&
                filter_var($realIp, FILTER_VALIDATE_IP) !== false
            ) {
                return $realIp;
            }
        }

        // Menggunakan alamat koneksi langsung sebagai fallback
        $remoteIp = $request->server('REMOTE_ADDR');

        if (
            is_string($remoteIp) &&
            filter_var($remoteIp, FILTER_VALIDATE_IP) !== false
        ) {
            return $remoteIp;
        }

        return 'unknown';
    }
}