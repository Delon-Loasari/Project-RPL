<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Role; // Pastikan Model Role di-import

class DashboardController extends Controller
{
    /**
     * Metode utama untuk menampilkan dashboard, disesuaikan berdasarkan peran.
     */
    public function index()
    {
        $user = Auth::user();
        
        // 1. Cek Persetujuan
        if (!$user->is_approved) {
            return view('approval-pending');
        }

        // Ambil Nama Peran. Jika relasi gagal ($user->role null), $roleName akan null.
        $roleName = $user->role ? strtolower($user->role->name) : null;
        
        Log::info("DASHBOARD: User ID {$user->id} ({$user->email}) mengakses. Role ID: {$user->role_id}. Role Name Terdeteksi: {$roleName}");

        // Logika Pemeriksaan Peran
        // Kita menggunakan $roleName untuk kejelasan, tetapi menambahkan fallback role_id === 1

        $isAdmin = ($roleName === 'admin') || ($user->role_id === 1 && $roleName === null);
        $isMember = ($roleName === 'member') || ($user->role_id === 2 && $roleName === null);

        if ($isAdmin) {
            // ==========================================================
            // --- LOGIKA ADMIN ---
            // ==========================================================
            
            Log::info("DASHBOARD: Mengarahkan User ID {$user->id} ke Admin Dashboard.");

            $totalSchedules = Schedule::count();
            
            // Cari role ID untuk 'member'
            $memberRole = Role::where('name', 'member')->first();
            $memberRoleId = $memberRole ? $memberRole->id : 2; // Fallback ke ID 2

            $totalMembers = User::where('role_id', $memberRoleId)
                                 ->where('is_approved', true) 
                                 ->count();
            
            $pendingApprovals = User::where('role_id', $memberRoleId)
                                     ->where('is_approved', false)
                                     ->count();

            $upcomingSchedules = Schedule::where('date', '>=', now()->toDateString())
                                         ->orderBy('date', 'asc')
                                         ->limit(5)
                                         ->get();

            // Ambil 10 aktivitas absensi terakhir
            $recentAttendances = Attendance::with(['user', 'schedule'])
                                        ->orderBy('updated_at', 'desc')
                                        ->limit(10)
                                        ->get();

            return view('admin.dashboard', compact(
                'totalSchedules', 
                'totalMembers', 
                'pendingApprovals',
                'upcomingSchedules',
                'recentAttendances'
            ));
        } 
        
        if ($isMember) {
            // ==========================================================
            // --- LOGIKA MEMBER ---
            // ==========================================================
            Log::info("DASHBOARD: Mengarahkan User ID {$user->id} ke Member Dashboard.");
            return $this->memberIndex();
        }

        // ==========================================================
        // --- LOGIKA FALLBACK (Jika peran tidak terdefinisi dan bukan Admin/Member) ---
        // ==========================================================
        Log::warning("DASHBOARD: Peran User ID {$user->id} tidak dikenali ({$user->role_id}). Mengarahkan ke dashboard generik.");
        
        $nextSchedule = Schedule::where('date', '>=', now()->toDateString())
                                ->orderBy('date', 'asc')
                                ->with('attendances') 
                                ->first();
        
        // Jika peran tidak dikenali, arahkan ke view dashboard generik (resources/views/dashboard.blade.php)
        return view('dashboard', compact('nextSchedule'));
    }

    /**
     * Metode khusus untuk memproses dan menampilkan data dashboard Member.
     */
    public function memberIndex()
    {
        // ... (Logika memberIndex tidak berubah)
        $user = Auth::user();
        
        // 1. Ambil jadwal yang dipublikasikan dan belum terlewat
        $publishedSchedules = Schedule::where('is_published', true)
                                     ->where('date', '>=', now()->toDateString())
                                     ->orderBy('date', 'asc')
                                     ->get();

        // 2. Ambil ID jadwal yang sudah dikonfirmasi kehadirannya oleh user ini
        $confirmedScheduleIds = Attendance::where('user_id', $user->id)
                                             ->pluck('schedule_id')
                                             ->toArray();

        // 3. Gabungkan status konfirmasi ke setiap jadwal
        $schedules = $publishedSchedules->map(function ($schedule) use ($confirmedScheduleIds, $user) {
            $schedule->is_confirmed = in_array($schedule->id, $confirmedScheduleIds);
            
            if ($schedule->is_confirmed) {
                // Ambil detail kehadiran
                $attendance = Attendance::where('user_id', $user->id)
                                         ->where('schedule_id', $schedule->id)
                                         ->first();
                $schedule->attendance_status = $attendance ? $attendance->status : null;
            } else {
                $schedule->attendance_status = null; // Belum dikonfirmasi
            }
            return $schedule;
        });

        // Tampilkan view khusus member
        return view('member.dashboard', compact('schedules'));
    }
}