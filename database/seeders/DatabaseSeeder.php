<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Hapus 'use App\Models\User;' karena tidak diperlukan di sini

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // HAPUS SEMUA LOGIKA PEMBUATAN USER DI SINI.
        // Cukup panggil Seeder kustom Anda.
        
        $this->call([
            // 1. RoleSeeder harus dijalankan pertama kali untuk membuat roles 'admin' dan 'member'.
            RoleSeeder::class, 
            
            // 2. RoleAndAdminSeeder dijalankan kedua untuk membuat user (admin@ukm.test)
            //    dan menetapkan peran yang sudah dibuat di langkah 1.
            RoleAndAdminSeeder::class, // Pastikan nama kelas ini sesuai dengan nama file Anda yang lengkap
        ]);
    }
}