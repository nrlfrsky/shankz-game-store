<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION GAMES TABLE
//
// Fungsi:
// - Membuat tabel games
// - Menyimpan daftar game yang tersedia
// - Menyimpan informasi logo game
// - Menyimpan slug untuk URL game
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Membuat tabel games
     * =================================================
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Nama game
            // Contoh:
            // Mobile Legends
            // Free Fire
            // PUBG
            // Roblox
            $table->string('name')->unique();

            // Slug URL
            // Contoh:
            // mobile-legends
            // free-fire
            // pubg
            // roblox
            $table->string('slug')->unique();

            // Path atau nama file logo game
            // Bersifat opsional
            $table->string('image')->nullable();

            // created_at & updated_at
            $table->timestamps();
        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus tabel games
     * =================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};