<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Schedule; // Untuk Jadwal
use App\Models\Attendance; // Untuk Konfirmasi Kehadiran

class DashboardController extends Controller
{
    /**
     * Menangani rute utama '/dashboard'.
     * Mengarahkan pengguna ke tampilan dashboard yang sesuai berdasarkan peran.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            // Jika pengguna adalah Admin, arahkan ke tampilan Admin Dashboard
            return $this->adminIndex();
        } else {
            // Jika pengguna adalah Anggota, arahkan ke tampilan Member Dashboard
            return $this->memberIndex();
        }
    }

    /**
     * Menampilkan Dashboard Khusus Admin.
     * Data yang ditampilkan: Statistik singkat dan daftar jadwal yang akan datang.
     */
    public function adminIndex()
    {
        // Mendapatkan statistik dasar
        $totalSchedules = Schedule::count();
        $totalMembers = \App\Models\User::where('role_id', 2)->count(); // Menghitung anggota saja
        $upcomingSchedules = Schedule::where('date', '>=', now()->toDateString())
                                      ->orderBy('date', 'asc')
                                      ->limit(5)
                                      ->get();

        return view('admin.dashboard', compact('totalSchedules', 'totalMembers', 'upcomingSchedules'));
    }

    /**
     * Menampilkan Dashboard Khusus Anggota (FR004).
     * Data yang ditampilkan: Daftar jadwal yang sudah diterbitkan yang perlu dikonfirmasi.
     */
    public function memberIndex()
    {
        $user = Auth::user();
        
        // 1. Dapatkan semua jadwal yang sudah diterbitkan (is_published = true)
        $publishedSchedules = Schedule::where('is_published', true)
                                      ->where('date', '>=', now()->toDateString()) // Hanya jadwal yang akan datang
                                      ->orderBy('date', 'asc')
                                      ->get();

        // 2. Dapatkan ID jadwal yang sudah dikonfirmasi oleh user ini
        $confirmedScheduleIds = Attendance::where('user_id', $user->id)
                                           ->pluck('schedule_id')
                                           ->toArray();

        // 3. Gabungkan data: Beri tanda pada setiap jadwal apakah sudah dikonfirmasi
        $schedules = $publishedSchedules->map(function ($schedule) use ($confirmedScheduleIds, $user) {
            $schedule->is_confirmed = in_array($schedule->id, $confirmedScheduleIds);
            
            // Jika sudah dikonfirmasi, ambil statusnya
            if ($schedule->is_confirmed) {
                $attendance = Attendance::where('user_id', $user->id)
                                        ->where('schedule_id', $schedule->id)
                                        ->first();
                $schedule->attendance_status = $attendance->status;
            } else {
                $schedule->attendance_status = null;
            }
            return $schedule;
        });

        return view('member.dashboard', compact('schedules'));
    }
}