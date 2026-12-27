<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        // Memastikan pengguna sudah terautentikasi
        if (! $user) {
            throw new AuthenticationException(
                'Unauthenticated.'
            );
        }

        // Memeriksa kesesuaian role dengan hak akses endpoint
        if (! in_array($user->role?->value, $roles, true)) {
            throw new AuthorizationException(
                'Anda tidak memiliki izin untuk mengakses resource ini.'
            );
        }

        return $next($request);
    }
}