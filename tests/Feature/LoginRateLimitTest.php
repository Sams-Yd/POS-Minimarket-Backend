<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginRateLimitTest extends TestCase
{
    // Memastikan username yang sama dibatasi setelah lima percobaan
    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'username' => 'admin_demo',
            ])->assertStatus(422);
        }

        $this->postJson('/api/v1/auth/login', [
            'username' => 'admin_demo',
        ])
            ->assertStatus(429)
            ->assertJsonPath('success', false)
            ->assertHeader('Retry-After');
    }

    // Memastikan username lain memiliki batas percobaan tersendiri
    public function test_different_username_has_separate_limit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'username' => 'admin_demo',
            ])->assertStatus(422);
        }

        $this->postJson('/api/v1/auth/login', [
            'username' => 'admin_demo',
        ])->assertStatus(429);

        $this->postJson('/api/v1/auth/login', [
            'username' => 'kasir_demo',
        ])->assertStatus(422);
    }

    // Memastikan perbedaan huruf tidak melewati pembatasan
    public function test_username_limit_is_case_insensitive(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'username' => 'admin_demo',
            ])->assertStatus(422);
        }

        $this->postJson('/api/v1/auth/login', [
            'username' => 'ADMIN_DEMO',
        ])->assertStatus(429);
    }

    // Membatasi total percobaan dari satu alamat IP
    public function test_total_login_attempts_per_ip_are_limited(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'username' => 'user_'.$i,
            ])->assertStatus(422);
        }

        $this->postJson('/api/v1/auth/login', [
            'username' => 'another_user',
        ])->assertStatus(429);
    }
}