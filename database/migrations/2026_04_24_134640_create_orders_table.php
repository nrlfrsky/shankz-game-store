<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION ORDERS TABLE
//
// Fungsi:
// - Membuat tabel orders
// - Menyimpan data transaksi top up
// - Menyimpan data akun game
// - Menyimpan metode pembayaran
// - Menyimpan status transaksi
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Membuat tabel orders
     * =================================================
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // =================================================
            // USER PEMILIK TRANSAKSI
            // Nullable untuk mengantisipasi transaksi
            // tanpa akun atau akun telah dihapus
            // =================================================

            $table->foreignId('user_id')
                ->nullable();

            // Nama game
            // Contoh:
            // Mobile Legends
            // Free Fire
            // PUBG
            // Roblox
            $table->string('game_name');

            // ID akun game pemain
            $table->string('game_id');

            // ID server game pemain
            $table->string('server_id');

            // Paket diamond/item yang dibeli
            $table->string('diamond');

            // Metode pembayaran
            // Contoh:
            // Dana
            // QRIS
            // ShopeePay
            // Gopay
            $table->string('payment_method');

            // Kode promo yang digunakan
            // Bersifat opsional
            $table->string('promo_code')
                ->nullable();

            // Total pembayaran setelah promo
            $table->string('total');

            // =================================================
            // STATUS TRANSAKSI
            //
            // pending  = menunggu proses
            // success  = berhasil
            // failed   = gagal
            // cancelled = dibatalkan
            // =================================================

            $table->string('status')
                ->default('pending');

            // created_at & updated_at
            $table->timestamps();

        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus tabel orders
     * =================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};