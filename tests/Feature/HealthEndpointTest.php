<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthEndpointTest extends TestCase
{
    // Memastikan endpoint health dapat diakses tanpa autentikasi
    public function test_health_endpoint_returns_success(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertExactJson([
                'success' => true,
                'message' => 'API berjalan dengan baik.',
                'data' => [
                    'status' => 'ok',
                ],
            ]);
    }
}