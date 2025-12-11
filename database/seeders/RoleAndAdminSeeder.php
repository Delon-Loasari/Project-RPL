<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash; 

class RoleAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ambil Role (Seharusnya sudah dibuat oleh RoleSeeder)
        $adminRole = Role::where('name', 'admin')->firstOrFail(); // Gunakan firstOrFail karena role wajib ada
        $memberRole = Role::where('name', 'member')->firstOrFail();
        
        // 2. Buat User Admin
        User::firstOrCreate(
            ['email' => 'admin@ukm.test'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password'), 
                'role_id' => $adminRole->id,
                'is_approved' => true,
            ]
        );
        
        // 3. Buat User Member
        User::firstOrCreate(
            ['email' => 'member@ukm.test'],
            [
                'name' => 'Member Aktif',
                'password' => Hash::make('password'),
                'role_id' => $memberRole->id,
                'is_approved' => true,
            ]
        );
        
        // ... Tambahkan kode seeder Anda yang lain di sini
    }
}