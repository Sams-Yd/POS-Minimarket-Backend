<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    // Memproses autentikasi pengguna
    public function login(
        string $username,
        string $password
    ): array {
        $user = User::where('username', $username)->first();

        // Mengurangi perbedaan waktu respons username tidak ditemukan
        if (! $user) {
            Hash::make(Str::random(32));

            throw new AuthenticationException(
                'Username atau password salah.'
            );
        }

        // Memeriksa kredensial dan status akun
        $validPassword = Hash::check(
            $password,
            $user->password
        );

        if (! $validPassword || ! $user->isActive()) {
            throw new AuthenticationException(
                'Username atau password salah.'
            );
        }

        // Menentukan masa berlaku token
        $expirationMinutes = (int) (
            config('sanctum.expiration') ?? 480
        );

        $expiresAt = now()->addMinutes($expirationMinutes);

        // Membuat Bearer Token
        $token = $user->createToken(
            'pos-minimarket',
            ['*'],
            $expiresAt
        );

        return [
            'user' => $user,
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt,
        ];
    }

    // Mencabut token yang digunakan pada request logout
    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();

        if (! ($token instanceof PersonalAccessToken)) {
            throw new AuthenticationException(
                'Token autentikasi tidak valid.'
            );
        }

        $token->delete();
    }
}