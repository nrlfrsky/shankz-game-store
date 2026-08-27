<?php

namespace App\Models;

// =====================================================
// MODEL ACTIVITY LOG
//
// Fungsi:
// - Menyimpan riwayat aktivitas pengguna
// - Menyimpan aktivitas admin dan super admin
// - Digunakan sebagai audit trail sistem
// - Mendukung pelacakan perubahan data
// =====================================================

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    // =================================================
    // MASS ASSIGNMENT
    // Field yang diperbolehkan untuk diisi
    // menggunakan create() atau update()
    // =================================================

    protected $fillable = [

        // ID pengguna yang melakukan aktivitas
        'user_id',

        // Username pengguna
        'username',

        // Role pengguna
        // Contoh: User, Admin, Super Admin
        'role',

        // Deskripsi aktivitas
        // Contoh:
        // Login berhasil
        // Menghapus user
        // Melakukan transaksi
        'activity',

        // Jenis aksi
        // Contoh:
        // CREATE
        // UPDATE
        // DELETE
        // LOGIN
        // LOGOUT
        'action_type',

        // Data sebelum perubahan
        'old_value',

        // Data setelah perubahan
        'new_value',

        // Alamat IP pengguna
        'ip_address',

        // Informasi browser/perangkat pengguna
        'user_agent',
    ];

    // =================================================
    // CAST ATTRIBUTE
    // Mengubah data JSON menjadi array otomatis
    // saat diakses dari model
    // =================================================

    protected $casts = [

        // Data sebelum perubahan
        'old_value' => 'array',

        // Data setelah perubahan
        'new_value' => 'array',

    ];
}