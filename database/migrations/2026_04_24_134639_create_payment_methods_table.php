<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION PAYMENT METHODS TABLE
//
// Fungsi:
// - Membuat tabel payment_methods
// - Menyimpan daftar metode pembayaran
// - Menyimpan kode internal pembayaran
// - Menyimpan logo metode pembayaran
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Membuat tabel payment_methods
     * =================================================
     */
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Nama metode pembayaran
            // Contoh:
            // Dana
            // OVO
            // GoPay
            // ShopeePay
            // QRIS
            $table->string('name');

            // Kode internal pembayaran
            // Digunakan sebagai identifier unik
            // Contoh:
            // DANA
            // OVO
            // GOPAY
            // SHOPEEPAY
            // QRIS
            $table->string('code')->unique();

            // Logo metode pembayaran
            // Bersifat opsional (nullable)
            $table->string('logo')->nullable();

            // created_at & updated_at
            $table->timestamps();
        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus tabel payment_methods
     * =================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};