<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        // Memastikan autentikasi menggunakan Bearer Token Sanctum
        if (
            ! $user
            || ! $request->bearerToken()
            || ! ($user->currentAccessToken() instanceof PersonalAccessToken)
        ) {
            throw new AuthenticationException(
                'Unauthenticated.'
            );
        }

        // Menolak akses akun yang sudah dinonaktifkan
        if (! $user->isActive()) {
            throw new AuthorizationException(
                'Akun tidak aktif.'
            );
        }

        return $next($request);
    }
}