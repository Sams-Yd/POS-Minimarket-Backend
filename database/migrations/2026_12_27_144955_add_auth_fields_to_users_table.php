<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mencegah perubahan skema tanpa penanganan akun yang sudah ada
        if (DB::table('users')->exists()) {
            throw new RuntimeException(
                'Tabel users harus kosong atau memerlukan migrasi data akun terlebih dahulu.'
            );
        }

        Schema::table('users', function (Blueprint $table) {
            // Identitas login yang unik
            $table->string('username', 64)->unique();

            // Role pengguna dengan hak akses minimum sebagai default
            $table->enum('role', ['admin', 'kasir'])
                ->default('kasir');

            // Akun baru harus diaktifkan secara eksplisit
            $table->boolean('is_active')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);

            $table->dropColumn([
                'username',
                'role',
                'is_active',
            ]);
        });
    }
};