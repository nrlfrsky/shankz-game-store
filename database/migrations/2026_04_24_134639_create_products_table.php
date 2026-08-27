<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION PRODUCTS TABLE
//
// Fungsi:
// - Membuat tabel products
// - Menyimpan daftar produk top up game
// - Menyimpan harga produk
// - Menyimpan jumlah diamond/item
// - Menghubungkan produk dengan game
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Membuat tabel products
     * =================================================
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // =================================================
            // FOREIGN KEY GAME
            // Relasi ke tabel games
            //
            // Jika game dihapus,
            // seluruh produk game ikut terhapus
            // =================================================

            $table->foreignId('game_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Nama produk
            // Contoh:
            // 86 Diamond
            // 172 Diamond
            // Weekly Pass
            // Royal Pass
            $table->string('name');

            // Harga produk
            // Disimpan dalam bentuk integer
            // Contoh:
            // 20000
            // 50000
            // 100000
            $table->integer('price');

            // Jumlah diamond/item
            // Contoh:
            // 86
            // 172
            // 500
            $table->integer('amount');

            // Status produk
            //
            // true  = Produk aktif
            // false = Produk tidak aktif
            //
            // Berguna untuk menyembunyikan produk
            // tanpa menghapus data
            $table->boolean('is_active')
                  ->default(true);

            // created_at & updated_at
            $table->timestamps();
        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus tabel products
     * =================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};