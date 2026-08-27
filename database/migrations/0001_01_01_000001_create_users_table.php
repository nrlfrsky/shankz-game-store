<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION USERS TABLE
//
// Fungsi:
// - Membuat tabel users
// - Membuat tabel password_reset_tokens
// - Membuat tabel sessions
// - Mendukung autentikasi Laravel
// - Mendukung reset password
// - Mendukung session management
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Membuat seluruh tabel yang dibutuhkan
     * =================================================
     */
    public function up(): void
    {
        // =================================================
        // TABEL USERS
        // Menyimpan data akun pengguna
        // =================================================

        Schema::create('users', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Username unik
            $table->string('username')->unique();

            // Email unik
            $table->string('email')->unique();

            // Status verifikasi email
            $table->timestamp('email_verified_at')->nullable();

            // Password yang sudah di-hash
            $table->string('password');

            // =================================================
            // FOREIGN KEY ROLE
            // Default role = User (ID = 1)
            // Jika role dihapus maka user ikut terhapus
            // =================================================

            $table->foreignId('role_id')
                ->default(1)
                ->constrained('roles')
                ->onDelete('cascade');

            // Token remember me Laravel
            $table->rememberToken();

            // Soft Delete (Recycle Bin)
            $table->softDeletes();

            // created_at & updated_at
            $table->timestamps();
        });

        // =================================================
        // TABEL PASSWORD RESET TOKENS
        // Digunakan untuk fitur lupa password
        // =================================================

        Schema::create('password_reset_tokens', function (Blueprint $table) {

            // Email sebagai primary key
            $table->string('email')->primary();

            // Token reset password
            $table->string('token');

            // Waktu token dibuat
            $table->timestamp('created_at')->nullable();
        });

        // =================================================
        // TABEL SESSIONS
        // Digunakan untuk menyimpan session login
        // =================================================

        Schema::create('sessions', function (Blueprint $table) {

            // Session ID
            $table->string('id')->primary();

            // User yang sedang login
            $table->foreignId('user_id')
                ->nullable()
                ->index();

            // Alamat IP pengguna
            $table->string('ip_address', 45)
                ->nullable();

            // Informasi browser/device
            $table->text('user_agent')
                ->nullable();

            // Data session Laravel
            $table->longText('payload');

            // Waktu aktivitas terakhir
            $table->integer('last_activity')
                ->index();
        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus seluruh tabel
     * =================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('users');

        Schema::dropIfExists('password_reset_tokens');

        Schema::dropIfExists('sessions');
    }
};