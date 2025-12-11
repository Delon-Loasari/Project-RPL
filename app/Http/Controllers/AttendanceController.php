<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Schedule;
use App\Models\Attendance;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Menyimpan atau memperbarui konfirmasi kehadiran (Hadir, Tidak Hadir, Izin)
     * untuk jadwal tertentu.
     * * CATATAN: Nama metode diubah kembali menjadi 'confirmAttendance' untuk 
     * menyesuaikan dengan route yang memanggil AttendanceController::confirmAttendance().
     * * @param Request $request
     * @param Schedule $schedule Jadwal yang dikonfirmasi.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function confirmAttendance(Request $request, Schedule $schedule) // Nama metode diubah menjadi confirmAttendance
    {
        $user = Auth::user();

        // 1. Validasi Input (memastikan status yang dikirim valid dan mengambil reason jika ada)
        $validatedData = $request->validate([
            // Status harus sesuai dengan nilai tombol di dashboard.blade.php
            'status' => ['required', Rule::in(['Hadir', 'Tidak Hadir', 'Izin'])], 
            'reason' => ['nullable', 'string', 'max:500'], // Alasan opsional
        ]);

        $status = $validatedData['status'];
        $reason = null;

        // Ambil alasan hanya jika statusnya adalah Tidak Hadir atau Izin
        if ($status !== 'Hadir') {
            $reason = $validatedData['reason'];
        }

        // 2. Cari atau Perbarui Catatan Kehadiran
        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'schedule_id' => $schedule->id,
            ],
            [
                'attendance_status' => $status, // Gunakan nama kolom yang sesuai di DB
                'is_confirmed' => true,         // Tandai sebagai sudah dikonfirmasi
                'reason' => $reason,
                // Kolom lain seperti check_in_time mungkin ditambahkan di sini jika statusnya 'Hadir'
            ]
        );
        
        Log::info("ATTENDANCE CONFIRMED: User ID {$user->id} mengkonfirmasi status '{$status}' untuk Schedule ID {$schedule->id}. Alasan: {$reason}");

        // 3. Berikan Respon kepada Pengguna
        $dateFormatted = Carbon::parse($schedule->date)->translatedFormat('l, d F Y');
        
        $message = '';
        switch ($status) {
            case 'Hadir':
                $message = "Konfirmasi HADIR Anda untuk latihan pada {$dateFormatted} berhasil disimpan! Sampai jumpa di lokasi.";
                break;
            case 'Izin':
                $message = "Permintaan IZIN Anda untuk latihan pada {$dateFormatted} telah dicatat.";
                break;
            case 'Tidak Hadir':
                $message = "Konfirmasi TIDAK HADIR Anda untuk latihan pada {$dateFormatted} telah dicatat.";
                break;
        }
        
        // Redirect kembali ke dashboard dengan pesan sukses
        return redirect()->route('dashboard')->with('success', $message);
    }
    
    /**
     * Method store() yang tidak terpakai (dihapus untuk merapikan).
     */
}