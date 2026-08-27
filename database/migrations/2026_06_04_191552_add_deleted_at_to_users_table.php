<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION SOFT DELETE USERS
//
// Fungsi:
// - Menambahkan fitur Soft Delete pada tabel users
// - Mendukung Recycle Bin pengguna
// - Mencegah data user langsung terhapus permanen
// - Memungkinkan proses restore user
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Menambahkan kolom deleted_at
     * ke tabel users
     * =================================================
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Kolom deleted_at
            // Digunakan oleh fitur Soft Delete Laravel
            $table->softDeletes();

        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus kolom deleted_at
     * dari tabel users
     * =================================================
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Menghapus fitur Soft Delete
            $table->dropSoftDeletes();

        });
    }
};