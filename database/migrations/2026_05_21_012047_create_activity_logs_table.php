<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION ACTIVITY LOGS TABLE
//
// Fungsi:
// - Membuat tabel activity_logs
// - Menyimpan riwayat aktivitas pengguna
// - Menyimpan aktivitas admin dan super admin
// - Mendukung audit trail sistem
// - Mendukung monitoring keamanan aplikasi
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Membuat tabel activity_logs
     * =================================================
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // =================================================
            // USER YANG MELAKUKAN AKTIVITAS
            //
            // Nullable agar aktivitas tetap dapat dicatat
            // meskipun user sudah dihapus
            // =================================================

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade');

            // Username saat aktivitas dilakukan
            $table->string('username')
                ->nullable();

            // Role pengguna
            // Contoh:
            // User
            // Admin
            // Super Admin
            $table->string('role')
                ->nullable();

            // =================================================
            // DESKRIPSI AKTIVITAS
            //
            // Contoh:
            // Login berhasil
            // Logout
            // Register akun baru
            // Menghapus user
            // Melakukan transaksi
            // =================================================

            $table->string('activity');

            // =================================================
            // JENIS AKSI
            //
            // Contoh:
            // LOGIN
            // LOGOUT
            // CREATE
            // UPDATE
            // DELETE
            // VIEW
            // RESTORE
            // FORCE_DELETE
            // =================================================

            $table->string('action_type')
                ->nullable();

            // =================================================
            // DATA SEBELUM PERUBAHAN
            // Disimpan dalam format JSON
            // =================================================

            $table->json('old_value')
                ->nullable();

            // =================================================
            // DATA SETELAH PERUBAHAN
            // Disimpan dalam format JSON
            // =================================================

            $table->json('new_value')
                ->nullable();

            // =================================================
            // ALAMAT IP PENGGUNA
            // Digunakan untuk audit keamanan
            // =================================================

            $table->ipAddress('ip_address')
                ->nullable();

            // =================================================
            // INFORMASI BROWSER / DEVICE
            // =================================================

            $table->text('user_agent')
                ->nullable();

            // created_at & updated_at
            $table->timestamps();
        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus tabel activity_logs
     * =================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};