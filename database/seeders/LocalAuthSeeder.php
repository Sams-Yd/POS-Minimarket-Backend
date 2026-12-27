<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LocalAuthSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder hanya boleh dijalankan pada database lokal proyek
        if (
            ! app()->isLocal()
            || DB::connection()->getDatabaseName() !== 'pos_minimarket_v2'
        ) {
            throw new \RuntimeException(
                'Seeder akun dummy hanya boleh digunakan pada database lokal.'
            );
        }

        // Memastikan migration autentikasi sudah dijalankan
        if (
            ! Schema::hasColumns('users', [
                'username',
                'role',
                'is_active',
            ])
            || ! Schema::hasTable('personal_access_tokens')
        ) {
            throw new \RuntimeException(
                'Jalankan migration autentikasi terlebih dahulu.'
            );
        }

        // Menyiapkan akun pengujian Admin dan Kasir
        $accounts = [
            [
                'name' => 'Administrator Demo',
                'username' => 'admin_demo',
                'email' => 'admin@example.test',
                'role' => UserRole::ADMIN,
            ],
            [
                'name' => 'Kasir Demo',
                'username' => 'kasir_demo',
                'email' => 'kasir@example.test',
                'role' => UserRole::KASIR,
            ],
        ];

        foreach ($accounts as $account) {
            // Mempertahankan akun yang sudah tersedia
            if (User::where('username', $account['username'])->exists()) {
                $this->command->warn(
                    "Akun {$account['username']} sudah tersedia."
                );

                continue;
            }

            // Meminta password tanpa menampilkannya di terminal
            $password = $this->command->secret(
                "Masukkan password untuk {$account['username']}"
            );

            if (! is_string($password) || strlen($password) < 12) {
                throw new \RuntimeException(
                    'Password akun pengujian minimal 12 karakter.'
                );
            }

            // Menyimpan akun dengan role dan status yang ditentukan seeder
            $user = new User();

            $user->forceFill([
                ...$account,
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ])->save();

            $this->command->info(
                "Akun {$account['username']} berhasil dibuat."
            );
        }
    }
}