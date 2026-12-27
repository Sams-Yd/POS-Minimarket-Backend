<?php

namespace Tests\Feature;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Tests\TestCase;

class ApiExceptionHandlerTest extends TestCase
{
    // Menguji request tanpa autentikasi
    public function test_unauthenticated_response(): void
    {
        Route::get('/api/v1/__test/unauthenticated', function () {
            throw new AuthenticationException();
        });

        $this->getJson('/api/v1/__test/unauthenticated')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message']);
    }

    // Menguji penolakan hak akses
    public function test_forbidden_response(): void
    {
        Route::get('/api/v1/__test/forbidden', function () {
            abort(403);
        });

        $this->getJson('/api/v1/__test/forbidden')
            ->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message']);
    }

    // Menguji endpoint yang tidak ditemukan
    public function test_not_found_response(): void
    {
        $this->getJson('/api/v1/__test/not-found')
            ->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message']);
    }

    // Menguji konflik aturan bisnis
    public function test_conflict_response(): void
    {
        Route::get('/api/v1/__test/conflict', function () {
            abort(409, 'Terjadi konflik transaksi.');
        });

        $this->getJson('/api/v1/__test/conflict')
            ->assertStatus(409)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message']);
    }

    // Menguji kesalahan validasi input
    public function test_validation_error_response(): void
    {
        Route::post('/api/v1/__test/validation', function () {
            throw ValidationException::withMessages([
                'username' => ['Username wajib diisi.'],
            ]);
        });

        $this->postJson('/api/v1/__test/validation', [])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonStructure([
                'success',
                'message',
                'errors',
            ])
            ->assertJsonValidationErrors(['username']);
    }

    // Menguji response rate limiting
    public function test_too_many_requests_response(): void
    {
        Route::get('/api/v1/__test/rate-limit', function () {
            abort(429);
        });

        $this->getJson('/api/v1/__test/rate-limit')
            ->assertStatus(429)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message']);
    }

    // Memastikan error server tidak membocorkan informasi sensitif
    public function test_internal_server_error_response(): void
    {
        config(['app.debug' => false]);

        Route::get('/api/v1/__test/server-error', function () {
            throw new RuntimeException('internal-test-secret');
        });

        $this->getJson('/api/v1/__test/server-error')
            ->assertStatus(500)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message'])
            ->assertDontSee('internal-test-secret');
    }
}