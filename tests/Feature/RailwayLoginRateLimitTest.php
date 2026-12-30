<?php

namespace Tests\Feature;

use Tests\TestCase;

class RailwayLoginRateLimitTest extends TestCase
{
    // Memastikan IP client tetap sama meskipun proxy berubah
    public function test_railway_proxy_rotation_does_not_bypass_limit(): void
    {
        config([
            'login_security.trust_railway_edge' => true,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $this->withServerVariables([
                'REMOTE_ADDR' => '100.64.0.'.$i,
            ])->withHeader('X-Real-IP', '203.0.113.10')
                ->postJson('/api/v1/auth/login', [
                    'username' => 'admin_test',
                ])
                ->assertStatus(422);
        }

        $this->withServerVariables([
            'REMOTE_ADDR' => '100.64.0.6',
        ])->withHeader('X-Real-IP', '203.0.113.10')
            ->postJson('/api/v1/auth/login', [
                'username' => 'admin_test',
            ])
            ->assertStatus(429)
            ->assertHeader('Retry-After');
    }

    // Mengabaikan header IP ketika konfigurasi tidak aktif
    public function test_untrusted_real_ip_header_is_ignored(): void
    {
        config([
            'login_security.trust_railway_edge' => false,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $this->withServerVariables([
                'REMOTE_ADDR' => '127.0.0.1',
            ])->withHeader('X-Real-IP', '203.0.113.'.$i)
                ->postJson('/api/v1/auth/login', [
                    'username' => 'admin_test',
                ])
                ->assertStatus(422);
        }

        $this->withHeader('X-Real-IP', '203.0.113.6')
            ->postJson('/api/v1/auth/login', [
                'username' => 'admin_test',
            ])
            ->assertStatus(429);
    }

    // Memastikan IP client berbeda memiliki limit terpisah
    public function test_different_client_ips_have_separate_limits(): void
    {
        config([
            'login_security.trust_railway_edge' => true,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->withHeader('X-Real-IP', '203.0.113.10')
                ->postJson('/api/v1/auth/login', [
                    'username' => 'admin_test',
                ])
                ->assertStatus(422);
        }

        $this->withHeader('X-Real-IP', '203.0.113.10')
            ->postJson('/api/v1/auth/login', [
                'username' => 'admin_test',
            ])
            ->assertStatus(429);

        $this->withHeader('X-Real-IP', '203.0.113.20')
            ->postJson('/api/v1/auth/login', [
                'username' => 'admin_test',
            ])
            ->assertStatus(422);
    }

    // Menggunakan IP koneksi jika header tidak valid
    public function test_invalid_real_ip_uses_remote_address(): void
    {
        config([
            'login_security.trust_railway_edge' => true,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $this->withServerVariables([
                'REMOTE_ADDR' => '127.0.0.1',
            ])->withHeader('X-Real-IP', 'invalid-ip-'.$i)
                ->postJson('/api/v1/auth/login', [
                    'username' => 'admin_test',
                ])
                ->assertStatus(422);
        }

        $this->withHeader('X-Real-IP', 'invalid-ip-6')
            ->postJson('/api/v1/auth/login', [
                'username' => 'admin_test',
            ])
            ->assertStatus(429);
    }
}