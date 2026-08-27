<?php

namespace App\Http\Controllers;

// =====================================================
// IMPORT CLASS
// =====================================================

use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;
use App\Models\Order;

// =====================================================
// ORDER CONTROLLER
// Fungsi:
// - Menyimpan transaksi top up
// - Mengelola data order pengguna
// - Mencatat aktivitas transaksi
// =====================================================

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SIMPAN ORDER
    |--------------------------------------------------------------------------
    | Digunakan untuk menyimpan transaksi top up
    | yang dilakukan oleh pengguna
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        // =================================================
        // MENYIMPAN DATA TRANSAKSI KE DATABASE
        // =================================================

        $order = Order::create([

            // ID user yang sedang login
            'user_id' => auth()->id(),

            // Nama game yang dipilih
            'game_name' => $request->game,

            // ID akun game pemain
            'game_id' => $request->game_id,

            // ID server game
            'server_id' => $request->server_id,

            // Paket diamond yang dipilih
            'diamond' => $request->diamond,

            // Metode pembayaran yang dipilih
            'payment_method' => $request->payment,

            // Kode promo yang digunakan
            'promo_code' => $request->promo,

            // Total pembayaran
            'total' => $request->total,

            // Status awal transaksi
            'status' => 'pending'

        ]);

        // =================================================
        // MENYIMPAN LOG AKTIVITAS TRANSAKSI
        // =================================================

        ActivityHelper::log(

            'Melakukan transaksi '.

            $request->game.

            ' menggunakan '.

            $request->payment

        );

        // =================================================
        // REDIRECT KEMBALI KE HALAMAN SEBELUMNYA
        // DENGAN PESAN BERHASIL
        // =================================================

        return redirect()->back()

        ->with(

            'success',

            'Order berhasil dibuat'

        );
    }
}