<?php

namespace Tests\Feature;

use App\Helpers\ApiResponse;
use App\Http\Middleware\EnsureActiveUser;
use App\Http\Middleware\EnsureUserHasRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    // Melindungi database lokal dan Railway dari reset pengujian
    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        if (
            ! app()->environment('testing')
            || $connection->getDriverName() !== 'sqlite'
            || $connection->getDatabaseName() !== ':memory:'
        ) {
            throw new \RuntimeException(
                'Pengujian wajib menggunakan SQLite in-memory.'
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Route sementara khusus pengujian role Admin
        Route::middleware([
            'api',
            'auth:sanctum',
            EnsureActiveUser::class,
            EnsureUserHasRole::class . ':admin',
        ])->get('/api/v1/__test/role/admin', function () {
            return ApiResponse::success(
                message: 'Akses Admin diizinkan.'
            );
        });

        // Route sementara khusus pengujian role Kasir
        Route::middleware([
            'api',
            'auth:sanctum',
            EnsureActiveUser::class,
            EnsureUserHasRole::class . ':kasir',
        ])->get('/api/v1/__test/role/kasir', function () {
            return ApiResponse::success(
                message: 'Akses Kasir diizinkan.'
            );
        });

        // Route sementara untuk seluruh role
        Route::middleware([
            'api',
            'auth:sanctum',
            EnsureActiveUser::class,
            EnsureUserHasRole::class . ':admin,kasir',
        ])->get('/api/v1/__test/role/shared', function () {
            return ApiResponse::success(
                message: 'Akses pengguna diizinkan.'
            );
        });
    }

    // Membuat token autentikasi untuk pengguna testing
    private function createToken(User $user): string
    {
        return $user->createToken('testing')->plainTextToken;
    }

    // Admin dapat mengakses endpoint khusus Admin
    public function test_admin_can_access_admin_endpoint(): void
    {
        $user = User::factory()->admin()->create();

        $this->withToken($this->createToken($user))
            ->getJson('/api/v1/__test/role/admin')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    // Kasir dapat mengakses endpoint khusus Kasir
    public function test_kasir_can_access_kasir_endpoint(): void
    {
        $user = User::factory()->kasir()->create();

        $this->withToken($this->createToken($user))
            ->getJson('/api/v1/__test/role/kasir')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    // Kasir tidak dapat mengakses endpoint khusus Admin
    public function test_kasir_cannot_access_admin_endpoint(): void
    {
        $user = User::factory()->kasir()->create();

        $this->withToken($this->createToken($user))
            ->getJson('/api/v1/__test/role/admin')
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    // Menguji penolakan Admin pada route yang khusus Kasir
    public function test_admin_cannot_access_kasir_only_endpoint(): void
    {
        $user = User::factory()->admin()->create();

        $this->withToken($this->createToken($user))
            ->getJson('/api/v1/__test/role/kasir')
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    // Admin dapat mengakses endpoint bersama
    public function test_admin_can_access_shared_endpoint(): void
    {
        $user = User::factory()->admin()->create();

        $this->withToken($this->createToken($user))
            ->getJson('/api/v1/__test/role/shared')
            ->assertOk();
    }

    // Kasir dapat mengakses endpoint bersama
    public function test_kasir_can_access_shared_endpoint(): void
    {
        $user = User::factory()->kasir()->create();

        $this->withToken($this->createToken($user))
            ->getJson('/api/v1/__test/role/shared')
            ->assertOk();
    }

    // Pengguna tanpa token tidak dapat mengakses endpoint
    public function test_unauthenticated_user_is_rejected(): void
    {
        $this->getJson('/api/v1/__test/role/shared')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    // Akun nonaktif tetap ditolak walaupun memiliki token
    public function test_inactive_user_is_rejected(): void
    {
        $user = User::factory()
            ->kasir()
            ->inactive()
            ->create();

        $this->withToken($this->createToken($user))
            ->getJson('/api/v1/__test/role/shared')
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }
}