<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {
    }

    // Memproses login pengguna
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $result = $this->authService->login(
            $validated['username'],
            $validated['password']
        );

        return ApiResponse::success(
            data: [
                'user' => (new UserResource(
                    $result['user']
                ))->resolve($request),

                'token' => $result['token'],
                'token_type' => $result['token_type'],
                'expires_at' => $result['expires_at']
                    ->toIso8601String(),
            ],
            message: 'Login berhasil.'
        )->header('Cache-Control', 'no-store');
    }

    // Mengambil profil pengguna yang sedang login
    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(
            data: (new UserResource(
                $request->user()
            ))->resolve($request),
            message: 'Profil berhasil ditampilkan.'
        )->header('Cache-Control', 'no-store');
    }

    // Mengakhiri sesi autentikasi pengguna
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return ApiResponse::success(
            data: null,
            message: 'Logout berhasil.'
        )->header('Cache-Control', 'no-store');
    }
}