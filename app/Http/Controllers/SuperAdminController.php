<?php

namespace App\Http\Controllers;

// =====================================================
// IMPORT CLASS DAN MODEL
// =====================================================

use App\Helpers\ActivityHelper;
use App\Models\User;
use App\Models\Order;
use App\Models\Role;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

// =====================================================
// SUPER ADMIN CONTROLLER
//
// Fungsi:
// - Mengelola dashboard super admin
// - Mengelola user dan role
// - Mengelola transaksi
// - Melihat activity log
// - Mengelola recycle bin user
// - Restore user yang dihapus
// - Hapus permanen user
// =====================================================

class SuperAdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD SUPER ADMIN
    |--------------------------------------------------------------------------
    | Menampilkan seluruh data sistem
    | berdasarkan menu yang dipilih
    |--------------------------------------------------------------------------
    */

    public function dashboard(Request $request)
    {
        // =================================================
        // VALIDASI HAK AKSES
        // Hanya Super Admin (role_id = 3)
        // =================================================

        if(auth()->user()->role_id != 3)
        {
            ActivityHelper::log(
                'Percobaan akses dashboard super admin tanpa hak akses',
                'UNAUTHORIZED'
            );

            abort(403, 'Akses ditolak');
        }

        // =================================================
        // MENENTUKAN MENU YANG DIBUKA
        // =================================================

        $show = $request->show ?? 'users';

        switch ($show)
        {
            case 'users':

                ActivityHelper::log(
                    'Mengakses User Management',
                    'VIEW'
                );

                break;

            case 'orders':

                ActivityHelper::log(
                    'Mengakses Orders Management',
                    'VIEW'
                );

                break;

            case 'activity':

                ActivityHelper::log(
                    'Mengakses Activity Logs',
                    'VIEW'
                );

                break;

            case 'recyclebin':

                ActivityHelper::log(
                    'Mengakses Pembuangan Sementara',
                    'VIEW'
                );

                break;

            default:

                ActivityHelper::log(
                    'Mengakses Dashboard Super Admin',
                    'VIEW'
                );

                break;
        }

        // =================================================
        // STATISTIK DASHBOARD
        // =================================================

        // Total user
        $totalUsers = User::count();

        // Total transaksi
        $totalOrders = Order::count();

        // Total log aktivitas
        $totalLogs = ActivityLog::count();

        // Seluruh activity log
        $logs = ActivityLog::latest()->get();

        // =================================================
        // DATA USER
        // =================================================

        $users = User::with('role')->get();

        // =================================================
        // RECYCLE BIN USER
        // Mengambil user yang telah di-soft delete
        // =================================================

        $deletedUsers = User::onlyTrashed()
            ->with('role')
            ->get();

        // =================================================
        // DATA ORDER
        // =================================================

        $orders = Order::with('user')->get();

        // =================================================
        // DATA ROLE
        // =================================================

        $roles = Role::all();

        // =================================================
        // MENAMPILKAN DASHBOARD SUPER ADMIN
        // =================================================

        return view('dashboardsuperadmin', compact(
            'totalUsers',
            'totalOrders',
            'users',
            'deletedUsers',
            'orders',
            'roles',
            'show',
            'logs',
            'totalLogs'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE USER DAN ROLE
    |--------------------------------------------------------------------------
    | Digunakan untuk mengubah:
    | - Username
    | - Email
    | - Role User
    |--------------------------------------------------------------------------
    */

    public function changeRole(Request $request)
    {
        // =================================================
        // VALIDASI HAK AKSES SUPER ADMIN
        // =================================================

        if(auth()->user()->role_id != 3)
        {
            abort(403, 'Akses ditolak');
        }

        // =================================================
        // VALIDASI INPUT
        // =================================================

        $request->validate([

            'username' => [
                'required',
                'min:3',
                'max:20'
            ],

            'email' => [
                'required',
                'email'
            ],

            'role_id' => [
                'required'
            ]

        ]);

        // =================================================
        // MENCARI USER BERDASARKAN ID
        // =================================================

        $user = User::findOrFail($request->user_id);

        // =================================================
        // MENYIMPAN DATA LAMA UNTUK AUDIT LOG
        // =================================================

        $oldUsername = $user->username;
        $oldEmail = $user->email;
        $oldRole = $user->role_id;

        // =================================================
        // UPDATE DATA USER
        // =================================================

        $user->username = $request->username;
        $user->email = $request->email;
        $user->role_id = $request->role_id;

        // Simpan perubahan
        $user->save();

        // =================================================
        // MENYIMPAN LOG PERUBAHAN USER
        // =================================================

        ActivityHelper::log(
            'UPDATE USER ID '.$user->id.
            ' | Username: '.$oldUsername.' -> '.$user->username.
            ' | Email: '.$oldEmail.' -> '.$user->email.
            ' | Role: '.$oldRole.' -> '.$user->role_id
        );

        return back()->with(
            'success',
            'User berhasil diupdate'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SOFT DELETE USER
    |--------------------------------------------------------------------------
    | Memindahkan user ke recycle bin
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        // =================================================
        // VALIDASI SUPER ADMIN
        // =================================================

        if(auth()->user()->role_id != 3)
        {
            abort(403, 'Akses ditolak');
        }

        // =================================================
        // CARI USER
        // =================================================

        $user = User::findOrFail($id);

        // =================================================
        // MENCEGAH HAPUS AKUN SENDIRI
        // =================================================

        if($user->id == auth()->id())
        {
            return back()->with(
                'error',
                'Tidak bisa menghapus akun sendiri'
            );
        }

        // =================================================
        // MENYIMPAN LOG SOFT DELETE
        // =================================================

        ActivityHelper::log(
            'Menghapus user ID '.$user->id.
            ' ('.$user->username.') ke pembuangan sementara',
            'SOFT_DELETE'
        );

        // =================================================
        // SOFT DELETE USER
        // =================================================

        $user->delete();

        return back()->with(
            'success',
            'User berhasil dihapus'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESTORE USER
    |--------------------------------------------------------------------------
    | Mengembalikan user dari recycle bin
    |--------------------------------------------------------------------------
    */

    public function restore($id)
    {
        // Cari user yang sudah dihapus
        $user = User::withTrashed()
            ->findOrFail($id);

        // Restore user
        $user->restore();

        // Simpan log restore
        ActivityHelper::log(
            'Mengembalikan user ID '.$user->id.
            ' ('.$user->username.')',
            'RESTORE'
        );

        return back()->with(
            'success',
            'User berhasil dipulihkan'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORCE DELETE USER
    |--------------------------------------------------------------------------
    | Menghapus user secara permanen
    |--------------------------------------------------------------------------
    */

    public function forceDelete($id)
    {
        // Cari user yang sudah dihapus
        $user = User::withTrashed()
            ->findOrFail($id);

        // Simpan log force delete
        ActivityHelper::log(
            'Menghapus permanen user ID '.$user->id.
            ' ('.$user->username.')',
            'FORCE_DELETE'
        );

        // Hapus permanen dari database
        $user->forceDelete();

        return back()->with(
            'success',
            'User berhasil dihapus permanen'
        );
    }
}