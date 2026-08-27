<?php

namespace App\Http\Controllers;

// =====================================================
// IMPORT CLASS YANG DIGUNAKAN
// =====================================================

use App\Helpers\ActivityHelper;
use App\Models\User;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

// =====================================================
// CONTROLLER ADMIN
// Fungsi:
// - Menampilkan dashboard admin
// - Mengelola data user
// - Menampilkan data transaksi
// - Menampilkan activity log
// =====================================================

class AdminController extends Controller
{
    // =====================================================
    // DASHBOARD ADMIN
    // Menampilkan seluruh informasi dashboard
    // =====================================================

    public function dashboard()
    {
        // =================================================
        // VALIDASI HAK AKSES
        // Hanya role admin (role_id = 2)
        // yang dapat mengakses dashboard
        // =================================================

        if(auth()->user()->role_id != 2)
        {
            // Mencatat aktivitas percobaan akses ilegal
            ActivityHelper::log(
                'Percobaan akses dashboard admin tanpa hak akses',
                'UNAUTHORIZED'
            );

            // Menghentikan akses
            abort(403, 'Akses ditolak');
        }

        // Mencatat aktivitas admin masuk dashboard
        ActivityHelper::log('Mengakses dashboard admin');

        // =================================================
        // TOTAL DATA
        // =================================================

        // Menghitung jumlah seluruh user
        $totalUsers = User::count();

        // Menghitung jumlah seluruh transaksi
        $totalOrders = Order::count();

        // Menghitung jumlah log aktivitas
        // hanya User dan Admin
        $totalLogs = ActivityLog::whereIn(
            'role',
            ['User', 'Admin']
        )->count();

        // =================================================
        // DATA LOG AKTIVITAS
        // =================================================

        $logs = ActivityLog::whereIn(
            'role',
            ['User', 'Admin']
        )
        ->latest()
        ->get();

        // =================================================
        // DATA TRANSAKSI
        // Mengambil data order beserta user
        // =================================================

        $orders = Order::with('user')->get();

        // =================================================
        // DATA USER
        // Mengambil data user beserta role
        // dan jumlah transaksi masing-masing
        // =================================================

        $users = User::with('role')
                    ->withCount('orders')
                    ->get();

        // =================================================
        // MENAMPILKAN VIEW DASHBOARD ADMIN
        // =================================================

        return view(
            'dashboardadmin',
            compact(
                'totalUsers',
                'totalOrders',
                'totalLogs',
                'users',
                'orders',
                'logs'
            )
        );
    }

    // =====================================================
    // UPDATE USER
    // Digunakan admin untuk mengubah data user
    // =====================================================

    public function updateUser(Request $request)
    {
        // =================================================
        // MENCARI USER BERDASARKAN ID
        // Jika tidak ditemukan akan menampilkan 404
        // =================================================

        $user = User::findOrFail($request->user_id);

        // =================================================
        // MENYIMPAN DATA LAMA
        // Untuk kebutuhan audit log
        // =================================================

        $oldUsername = $user->username;
        $oldEmail = $user->email;

        // =================================================
        // UPDATE DATA USER
        // =================================================

        $user->username = $request->username;
        $user->email = $request->email;

        // Menyimpan perubahan ke database
        $user->save();

        // =================================================
        // MENYIMPAN AKTIVITAS PERUBAHAN USER
        // =================================================

        ActivityHelper::log(
            "Mengubah User ID {$user->id} | ".
            "Username: {$oldUsername} -> {$user->username} | ".
            "Email: {$oldEmail} -> {$user->email}"
        );

        // =================================================
        // KEMBALI KE HALAMAN SEBELUMNYA
        // DENGAN PESAN BERHASIL
        // =================================================

        return back()->with(
            'success',
            'User berhasil diupdate'
        );
    }
}