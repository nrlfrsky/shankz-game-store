<?php

namespace App\Helpers;

use App\Models\ActivityLog;

class ActivityHelper
{
    /*
    |--------------------------------------------------------------------------
    | SIMPAN ACTIVITY LOG
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk mencatat seluruh aktivitas pengguna seperti:
    | - Login
    | - Logout
    | - Register
    | - Akses halaman
    | - Update data
    | - Delete data
    | - Unauthorized access
    |
    */

    public static function log(
        $activity,
        $actionType = null,
        $oldValue = null,
        $newValue = null
    )
    {
        // Ambil data user yang sedang login
        $user = auth()->user();

        // Simpan log ke tabel activity_logs
        ActivityLog::create([

            // ID user
            'user_id' => $user?->id,

            // Username user
            'username' => $user?->username,

            // Role user
            'role' => self::getRole($user?->role_id),

            // Deskripsi aktivitas
            'activity' => $activity,

            // Jenis aktivitas
            // Contoh:
            // LOGIN
            // LOGOUT
            // REGISTER
            // UPDATE
            // DELETE
            // VIEW
            // UNAUTHORIZED
            'action_type' => $actionType,

            // Data sebelum diubah
            'old_value' => $oldValue,

            // Data sesudah diubah
            'new_value' => $newValue,

            // Alamat IP pengguna
            'ip_address' => request()->ip(),

            // Informasi browser / device
            'user_agent' => request()->userAgent(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GET ROLE USER
    |--------------------------------------------------------------------------
    |
    | Mengubah role_id menjadi nama role
    |
    | 1 = User
    | 2 = Admin
    | 3 = Super Admin
    |
    */

    public static function getRole($roleId)
    {
        return match ($roleId) {

            // User biasa
            1 => 'User',

            // Admin
            2 => 'Admin',

            // Super Admin
            3 => 'Super Admin',

            // Jika role tidak ditemukan
            default => 'Unknown',
        };
    }
}