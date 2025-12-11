<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    /**
     * Menyimpan konfirmasi kehadiran baru dari anggota (FR004).
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Memastikan hanya anggota yang bisa melakukan konfirmasi
        if ($user->isAdmin()) {
            return back()->with('error', 'Administrator tidak perlu melakukan konfirmasi kehadiran.');
        }

        $request->validate([
            'schedule_id' => [
                'required',
                'exists:schedules,id',
                // Pastikan jadwal yang dikonfirmasi sudah dipublikasikan
                Rule::exists('schedules', 'id')->where(function ($query) {
                    return $query->where('is_published', true);
                }),
                // Pastikan user belum pernah mengkonfirmasi jadwal ini
                Rule::unique('attendances')->where(function ($query) use ($user, $request) {
                    return $query->where('user_id', $user->id)
                                 ->where('schedule_id', $request->schedule_id);
                }),
            ],
            // Status harus salah satu dari 3 opsi
            'status' => ['required', Rule::in(['Hadir', 'Tidak Hadir', 'Izin'])], 
            // Alasan wajib jika statusnya 'Tidak Hadir' atau 'Izin'
            'reason' => 'nullable|string|max:500', 
        ]);
        
        // Verifikasi Reason jika status bukan 'Hadir'
        if (in_array($request->status, ['Tidak Hadir', 'Izin']) && empty($request->reason)) {
            return back()->with('error', 'Alasan wajib diisi jika status kehadiran Izin atau Tidak Hadir.');
        }

        Attendance::create([
            'user_id' => $user->id,
            'schedule_id' => $request->schedule_id,
            'status' => $request->status,
            'reason' => $request->reason,
        ]);

        return redirect()->route('dashboard')->with('success', 'Konfirmasi kehadiran berhasil disimpan.');
    }

    /**
     * Memperbarui konfirmasi kehadiran yang sudah ada.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $user = Auth::user();
        
        // Pastikan user yang update adalah pemilik konfirmasi tersebut
        if ($attendance->user_id !== $user->id) {
            return abort(403, 'Anda tidak memiliki izin untuk mengubah konfirmasi ini.');
        }

        $request->validate([
            'status' => ['required', Rule::in(['Hadir', 'Tidak Hadir', 'Izin'])],
            'reason' => 'nullable|string|max:500', 
        ]);
        
        // Verifikasi Reason jika status bukan 'Hadir'
        if (in_array($request->status, ['Tidak Hadir', 'Izin']) && empty($request->reason)) {
            return back()->with('error', 'Alasan wajib diisi jika status kehadiran Izin atau Tidak Hadir.');
        }

        $attendance->update([
            'status' => $request->status,
            'reason' => $request->reason,
        ]);

        return redirect()->route('dashboard')->with('success', 'Konfirmasi kehadiran berhasil diperbarui.');
    }
}