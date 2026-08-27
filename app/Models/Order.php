<?php

namespace App\Models;

// =====================================================
// IMPORT MODEL USER
// Digunakan untuk relasi order dengan user
// =====================================================

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

// =====================================================
// MODEL ORDER
//
// Fungsi:
// - Menyimpan data transaksi top up game
// - Menyimpan informasi pembayaran
// - Menyimpan status transaksi
// - Menghubungkan transaksi dengan user
// =====================================================

class Order extends Model
{
    // =================================================
    // MASS ASSIGNMENT
    // Field yang dapat diisi menggunakan
    // create() dan update()
    // =================================================

    protected $fillable = [

        // ID pengguna yang melakukan transaksi
        'user_id',

        // Nama game
        // Contoh: Mobile Legends, Free Fire, PUBG
        'game_name',

        // ID akun game pemain
        'game_id',

        // ID server game
        'server_id',

        // Paket diamond/item yang dibeli
        'diamond',

        // Metode pembayaran
        // Contoh: Dana, QRIS, ShopeePay, Gopay
        'payment_method',

        // Kode promo yang digunakan
        'promo_code',

        // Total pembayaran
        'total',

        // Status transaksi
        // Contoh:
        // pending
        // success
        // failed
        'status'

    ];

    // =================================================
    // RELASI USER
    //
    // Satu transaksi dimiliki oleh satu user
    // (Many To One Relationship)
    // =================================================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}