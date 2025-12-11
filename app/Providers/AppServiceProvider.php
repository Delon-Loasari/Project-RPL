<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Daftarkan layanan aplikasi apa pun.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap layanan aplikasi apa pun.
     */
    public function boot(): void
    {
        // Pastikan migration sudah berjalan sebelum mencoba akses tabel
        if (Schema::hasTable('roles')) {
            $this->defineGates();
        }

        // Global Eager Loading: Secara otomatis memuat relasi 'role' saat User di-load
        User::with('role');
    }

    /**
     * Mendefinisikan Authorization Gates (Gerbang Otorisasi).
     * Ini adalah inti dari sistem RBAC kita.
     */
    protected function defineGates(): void
    {
        // 1. Gate untuk Admin: Mengelola Jadwal dan Pengguna
        // Gate ini akan digunakan oleh ScheduleController dan UserController.
        Gate::define('manage-schedules', function (User $user) {
            // Cek apakah user memiliki Role dengan nama 'Admin'
            return $user->isAdmin(); 
        });

        // 2. Gate untuk Anggota: Konfirmasi Kehadiran
        // Gate ini akan digunakan oleh AttendanceController.
        Gate::define('confirm-attendance', function (User $user) {
            // Cek apakah user memiliki Role dengan nama 'Anggota'
            return $user->role?->name === 'Anggota';
        });

        // 3. Gate Catch-All (Optional, tapi Berguna): Super Admin
        // Gate::before() memungkinkan super user melewati semua cek otorisasi.
        Gate::before(function (User $user, string $ability) {
            // Jika ada peran 'SuperAdmin' (atau ID tertentu), dia bisa melakukan apa saja.
            // Untuk kasus ini, kita hanya menggunakan 'Admin'
            if ($user->isAdmin()) {
                return true; 
            }
        });
    }
}