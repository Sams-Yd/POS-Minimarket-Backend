<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ApiFoundationTest extends TestCase
{
    // Menguji akses dari origin Frontend yang diizinkan
    public function test_allowed_origin(): void
    {
        config([
            'cors.allowed_origins' => [
                'http://127.0.0.1:5173',
            ],
        ]);

        $this->withHeader('Origin', 'http://127.0.0.1:5173')
            ->getJson('/api/v1/health')
            ->assertOk()
            ->assertHeader(
                'Access-Control-Allow-Origin',
                'http://127.0.0.1:5173'
            );
    }

    // Memastikan origin yang tidak diizinkan tidak mendapat izin CORS
    public function test_disallowed_origin(): void
    {
        config([
            'cors.allowed_origins' => [
                'http://127.0.0.1:5173',
            ],
        ]);

        $this->withHeader('Origin', 'https://example.invalid')
            ->getJson('/api/v1/health')
            ->assertHeaderMissing('Access-Control-Allow-Origin');
    }

    // Menguji preflight request dari browser
    public function test_cors_preflight_request(): void
    {
        config([
            'cors.allowed_origins' => [
                'http://127.0.0.1:5173',
            ],
        ]);

        $this->options('/api/v1/health', [], [
            'Origin' => 'http://127.0.0.1:5173',
            'Access-Control-Request-Method' => 'GET',
            'Access-Control-Request-Headers' => 'authorization',
        ])
            ->assertSuccessful()
            ->assertHeader(
                'Access-Control-Allow-Origin',
                'http://127.0.0.1:5173'
            );
    }

    // Memastikan request logger tidak mencatat header atau body
    public function test_api_request_logging(): void
    {
        Log::spy();

        $this->withHeader('Authorization', 'Bearer dummy-test-token')
            ->getJson('/api/v1/health')
            ->assertOk();

        Log::shouldHaveReceived('info')
            ->with(
                'api.request',
                \Mockery::on(function (array $context): bool {
                    return $context['method'] === 'GET'
                        && $context['route'] === 'api.v1.health'
                        && $context['status'] === 200
                        && isset($context['duration_ms'])
                        && count($context) === 4;
                })
            )
            ->once();
    }
}