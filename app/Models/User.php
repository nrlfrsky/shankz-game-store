<?php

namespace App\Models;

// =====================================================
// IMPORT MODEL DAN TRAIT
// =====================================================

use App\Models\Order;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

// =====================================================
// MODEL USER
//
// Fungsi:
// - Menyimpan data pengguna sistem
// - Digunakan untuk autentikasi login
// - Menyimpan role pengguna
// - Menyimpan relasi transaksi (orders)
// - Mendukung fitur soft delete
// =====================================================

class User extends Authenticatable
{
    // =================================================
    // TRAIT
    //
    // HasFactory  : Membuat data dummy/factory
    // Notifiable  : Mengirim notifikasi
    // SoftDeletes : Soft delete (Recycle Bin)
    // =================================================

    use HasFactory, Notifiable, SoftDeletes;

    // =================================================
    // MASS ASSIGNMENT
    // Field yang dapat diisi menggunakan
    // create() dan update()
    // =================================================

    protected $fillable = [

        // Username pengguna
        'username',

        // Email pengguna
        'email',

        // Password pengguna
        'password',

        // Role pengguna
        // Contoh:
        // 1 = User
        // 2 = Admin
        // 3 = Super Admin
        'role_id'

    ];

    // =================================================
    // HIDDEN ATTRIBUTE
    // Data yang tidak akan ditampilkan
    // ketika model dikonversi menjadi array/json
    // =================================================

    protected $hidden = [

        // Password disembunyikan
        'password',

        // Remember token disembunyikan
        'remember_token',

    ];

    // =================================================
    // ATTRIBUTE CASTING
    // Mengubah tipe data secara otomatis
    // =================================================

    protected function casts(): array
    {
        return [

            // Mengubah email_verified_at
            // menjadi tipe datetime
            'email_verified_at' => 'datetime',

            // Password otomatis di-hash
            'password' => 'hashed',

        ];
    }

    // =================================================
    // RELASI ORDER
    //
    // Satu user dapat memiliki banyak transaksi
    // (One To Many Relationship)
    // =================================================

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // =================================================
    // RELASI ROLE
    //
    // Satu user memiliki satu role
    // (Many To One Relationship)
    // =================================================

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}