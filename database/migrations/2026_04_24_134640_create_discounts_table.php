<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =====================================================
// MIGRATION DISCOUNTS TABLE
//
// Fungsi:
// - Membuat tabel discounts
// - Menyimpan data promo dan diskon
// - Mendukung diskon persentase
// - Mendukung diskon nominal tetap
// - Mengatur periode aktif promo
// =====================================================

return new class extends Migration
{
    /**
     * =================================================
     * MENJALANKAN MIGRATION
     * Membuat tabel discounts
     * =================================================
     */
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Nama promo atau diskon
            // Contoh:
            // Promo Ramadhan
            // Promo Tahun Baru
            // Flash Sale
            $table->string('name');

            // Nilai diskon
            // Contoh:
            // 10  = 10%
            // 5000 = Rp5.000
            $table->integer('value');

            // Jenis diskon
            //
            // percent = diskon persentase
            // fixed   = diskon nominal tetap
            //
            // Contoh:
            // percent = 10%
            // fixed   = Rp5.000
            $table->enum('type', [
                'percent',
                'fixed'
            ]);

            // Status promo
            //
            // true  = promo aktif
            // false = promo nonaktif
            $table->boolean('is_active')
                  ->default(true);

            // =================================================
            // PERIODE PROMO
            // =================================================

            // Tanggal mulai promo
            $table->timestamp('start_date')
                  ->nullable();

            // Tanggal berakhir promo
            $table->timestamp('end_date')
                  ->nullable();

            // created_at & updated_at
            $table->timestamps();
        });
    }

    /**
     * =================================================
     * ROLLBACK MIGRATION
     * Menghapus tabel discounts
     * =================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};