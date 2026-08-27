<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION ROLES TABLE
//
// Fungsi:
// - Membuat tabel roles
// - Menyimpan daftar role pengguna
// - Digunakan untuk sistem hak akses
//
// Contoh data:
// 1 = User
// 2 = Admin
// 3 = Super Admin
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Membuat tabel roles
     * =================================================
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Nama role
            // Contoh:
            // user
            // admin
            // super_admin
            $table->string('name')->unique();

            // created_at & updated_at
            $table->timestamps();
        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus tabel roles
     * =================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};