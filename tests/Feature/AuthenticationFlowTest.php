<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class AuthenticationFlowTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'PasswordForTest123!';

    // Melindungi database asli dari proses refresh testing
    protected function beforeRefreshingDatabase(): void
    {
        if (
            ! app()->environment('testing') ||
            DB::connection()->getDriverName() !== 'sqlite' ||
            DB::connection()->getDatabaseName() !== ':memory:'
        ) {
            throw new RuntimeException(
                'Pengujian wajib menggunakan SQLite in-memory.'
            );
        }
    }

    // Menguji login Admin
    public function test_admin_can_login(): void
    {
        $user = User::factory()->admin()->create([
            'password' => self::PASSWORD,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'username' => $user->username,
            'password' => self::PASSWORD,
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.role', 'admin')
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonStructure([
                'data' => [
                    'user',
                    'token',
                    'token_type',
                    'expires_at',
                ],
            ])
            ->assertJsonMissingPath('data.user.password');
    }

    // Menguji login Kasir
    public function test_kasir_can_login(): void
    {
        $user = User::factory()->kasir()->create([
            'password' => self::PASSWORD,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'username' => $user->username,
            'password' => self::PASSWORD,
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.role', 'kasir')
            ->assertJsonPath('data.token_type', 'Bearer');
    }

    // Menolak password yang salah
    public function test_invalid_password_is_rejected(): void
    {
        $user = User::factory()->admin()->create([
            'password' => self::PASSWORD,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'username' => $user->username,
            'password' => 'wrong-test-password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    // Menolak username yang tidak terdaftar
    public function test_unknown_username_is_rejected(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'username' => 'unknown_test_user',
            'password' => self::PASSWORD,
        ])
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    // Memvalidasi field login yang wajib diisi
    public function test_login_requires_credentials(): void
    {
        $this->postJson('/api/v1/auth/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'username',
                'password',
            ]);
    }

    // Menolak akses profile tanpa token
    public function test_profile_requires_authentication(): void
    {
        $this->getJson('/api/v1/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    // Menguji profile menggunakan token Sanctum
    public function test_authenticated_user_can_access_profile(): void
    {
        $user = User::factory()->admin()->create();

        $token = $user->createToken('test-token')
            ->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.username', $user->username)
            ->assertJsonPath('data.role', 'admin')
            ->assertJsonMissingPath('data.password');
    }

    // Memastikan logout mencabut token yang digunakan
    public function test_logout_revokes_token(): void
    {
        $user = User::factory()->kasir()->create();

        $token = $user->createToken('test-token');

        $this->withToken($token->plainTextToken)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $token->accessToken->id,
        ]);

        // Mereset guard sebelum menguji ulang token lama
        app('auth')->forgetGuards();

        $this->withToken($token->plainTextToken)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    // Menolak token yang sudah kedaluwarsa
    public function test_expired_token_is_rejected(): void
    {
        $user = User::factory()->admin()->create();

        $token = $user->createToken(
            'expired-test-token',
            ['*'],
            now()->subMinute()
        )->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }
}