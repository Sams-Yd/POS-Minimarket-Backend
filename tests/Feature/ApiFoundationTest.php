<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ApiFoundationTest extends TestCase
{
    // Menguji kedua origin Frontend yang diizinkan
    public function test_allowed_origin(): void
    {
        config([
            'cors.allowed_origins' => [
                'http://localhost:5173',
                'http://127.0.0.1:5173',
            ],
        ]);

        foreach (config('cors.allowed_origins') as $origin) {
            $this->withHeader('Origin', $origin)
                ->getJson('/api/v1/health')
                ->assertOk()
                ->assertHeader(
                    'Access-Control-Allow-Origin',
                    $origin
                );
        }
    }

    // Memastikan origin asing tidak memperoleh izin CORS
    public function test_disallowed_origin(): void
    {
        config([
            'cors.allowed_origins' => [
                'http://127.0.0.1:5173',
            ],
        ]);

        $response = $this
            ->withHeader('Origin', 'https://example.invalid')
            ->getJson('/api/v1/health');

        $allowedOrigin = $response->headers
            ->get('Access-Control-Allow-Origin');

        $this->assertContains(
            $allowedOrigin,
            [null, 'http://127.0.0.1:5173'],
            'Origin asing tidak boleh mendapatkan izin CORS.'
        );
    }

    // Menguji penolakan origin dengan beberapa origin yang diizinkan
    public function test_disallowed_origin_with_multiple_origins(): void
    {
        config([
            'cors.allowed_origins' => [
                'http://localhost:5173',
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
                'http://localhost:5173',
                'http://127.0.0.1:5173',
            ],
        ]);

        foreach (config('cors.allowed_origins') as $origin) {
            $this->options('/api/v1/health', [], [
                'Origin' => $origin,
                'Access-Control-Request-Method' => 'GET',
                'Access-Control-Request-Headers' => 'authorization',
            ])
                ->assertSuccessful()
                ->assertHeader(
                    'Access-Control-Allow-Origin',
                    $origin
                );
        }
    }

    // Memastikan request logger tidak mencatat token
    public function test_api_request_logging(): void
    {
        Log::spy();

        $this->withHeader(
            'Authorization',
            'Bearer dummy-test-token'
        )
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