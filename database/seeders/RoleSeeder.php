<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use Illuminate\Support\Facades\DB; // WAJIB: Impor DB

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // -----------------------------------------------------------
        // 1. Menonaktifkan Foreign Key Check (PENTING UNTUK TRUNCATE)
        // -----------------------------------------------------------
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }
        
        // Menghapus data lama jika ada
        Role::truncate();
        
        // -----------------------------------------------------------
        // 2. Mengaktifkan Foreign Key Check Kembali
        // -----------------------------------------------------------
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }


        // 3. Menambahkan Data Baru
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'member']);
        
        // Pastikan Anda hanya menggunakan Role::create atau Role::firstOrCreate di sini
    }
}