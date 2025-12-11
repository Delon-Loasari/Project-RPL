<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Gate; 
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua rute aplikasi utama, termasuk otentikasi Breeze, Admin, dan Anggota.
|
*/

// Landing Page
Route::get('/', function () {
    return redirect()->route('login');
});

// Force Logout (debug)
Route::get('/force-logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return "Berhasil Logout! Sekarang coba buka halaman utama lagi.";
});

// -------------------------------------------------------------------
// RUTE AUTHENTICATED (Membutuhkan Login)
// -------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    
    // 1. DASHBOARD KUSTOM
    // Rute ini menggantikan dashboard bawaan Breeze.
    // DashboardController akan mengarahkan user berdasarkan role.
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. PROFILE BREEZE (Edit Akun)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 3. FIX: RUTE KONFIRMASI KEHADIRAN
    // Route ini digunakan oleh dashboard.blade.php (terlepas dari role, 
    // karena role pengecekan ada di Controller/Middleware jika diperlukan)
    // Digunakan oleh form yang memicu error 'Route not defined'.
    Route::post('attendance/{schedule}', [AttendanceController::class, 'confirmAttendance'])
         ->name('attendance.confirm');
});

// -------------------------------------------------------------------
// RUTE ANGGOTA (MEMBER)
// Hanya bisa diakses jika role_id = 2 (Member)
// -------------------------------------------------------------------
// PERBAIKAN 1: Nama Gate disesuaikan dengan AuthServiceProvider ('isMember')
Route::middleware(['auth', 'can:isMember'])->group(function () {
    
    // Rute AttendanceController::store yang lama dihapus/dinonaktifkan
    // Route::post('attendance/{schedule}', [AttendanceController::class, 'store'])->name('member.attendance.store');
});

// -------------------------------------------------------------------
// RUTE ADMINISTRATOR (ADMIN)
// Hanya bisa diakses jika role_id = 1 (Admin)
// -------------------------------------------------------------------
// PERBAIKAN 3: Nama Gate disesuaikan dengan AuthServiceProvider ('isAdmin')
Route::middleware(['auth', 'can:isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    
    // FR001, FR002, FR003: Manajemen Jadwal
    Route::resource('schedules', ScheduleController::class)->except(['destroy']);
    Route::delete('schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

    // FR005: Manajemen Anggota
    Route::resource('users', UserController::class)->except(['show']);
    
    // FR007: Laporan Kehadiran
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/show/{schedule}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
});

// Masukkan rute otentikasi Breeze (Login, Register, dll)
require __DIR__.'/auth.php';

// -------------------------------------------------------------------
// RUTE DIAGNOSA (Untuk Cek Kenapa 403)
// Akses di browser: http://localhost:8000/cek-role
// -------------------------------------------------------------------
Route::get('/cek-role', function () {
    $user = Auth::user();
    
    if (!$user) {
        return "Anda belum login! Silakan login dulu.";
    }
    
    // Memuat relasi role jika ada
    // Pastikan model User punya method role()
    // $user->load('role'); 
    
    return [
        'Nama User' => $user->name,
        'Email' => $user->email,
        'Role ID (Database)' => $user->role_id,
        // Cek Gate sesuai nama baru
        'Status Gate Member (isMember)' => Gate::allows('isMember') ? 'LOLOS (TRUE)' : 'DITOLAK (FALSE)',
        'Status Gate Admin (isAdmin)' => Gate::allows('isAdmin') ? 'LOLOS (TRUE)' : 'DITOLAK (FALSE)',
    ];
});