<?php

namespace Database\Seeders;

// =====================================================
// IMPORT CLASS
// =====================================================

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Database\Seeders\RoleSeeder;

// =====================================================
// ROLE SEEDER
//
// Fungsi:
// - Mengisi data awal (default data)
//   pada tabel roles
// - Membuat role standar sistem
// - Digunakan saat proses seeding database
//
// Role yang dibuat:
// 1 = User
// 2 = Admin
// 3 = Super Admin
// =====================================================

class RoleSeeder extends Seeder
{
    /**
     * =================================================
     * MENJALANKAN SEEDER
     * Mengisi tabel roles dengan data awal
     * =================================================
     */
    public function run(): void
    {
        DB::table('roles')->insert([

            // =================================================
            // ROLE USER
            // Digunakan untuk pengguna biasa
            // =================================================
            [
                'id' => 1,
                'name' => 'user'
            ],

            // =================================================
            // ROLE ADMIN
            // Digunakan untuk pengelola sistem
            // =================================================
            [
                'id' => 2,
                'name' => 'admin'
            ],

            // =================================================
            // ROLE SUPER ADMIN
            // Memiliki akses penuh ke sistem
            // =================================================
            [
                'id' => 3,
                'name' => 'super_admin'
            ],

        ]);
    }
}