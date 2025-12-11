<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendScheduleNotificationJob;
use App\Models\Schedule;
use App\Models\Attendance; // <-- DITAMBAHKAN: Diperlukan untuk metode show()
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Gate; // Tidak perlu Gate di sini jika sudah di handle di Route/Blade

class ScheduleController extends Controller
{
    // -----------------------------------------------------------
    // BAGIAN INI DIHAPUS KARENA MENYEBABKAN ERROR
    // Keamanan sudah ditangani di routes/web.php
    // -----------------------------------------------------------
    // public function __construct()
    // {
    //    $this->middleware(['auth', 'can:manage-schedules']);
    // }
    // -----------------------------------------------------------

    /**
     * Menampilkan daftar semua jadwal (index.blade.php).
     */
    public function index()
    {
        $schedules = Schedule::orderBy('date', 'desc')->paginate(10);
        return view('admin.schedules.index', compact('schedules'));
    }

    /**
     * Menampilkan formulir untuk membuat jadwal baru (create.blade.php).
     */
    public function create()
    {
        return view('admin.schedules.create');
    }

    /**
     * Menyimpan jadwal baru dan memicu notifikasi (FR001 & FR006).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        $schedule = Schedule::create($validated);

        if ($schedule->is_published) {
            SendScheduleNotificationJob::dispatch($schedule);
        }

        return redirect()->route('admin.schedules.index')
                         ->with('success', 'Jadwal berhasil diterbitkan/disimpan.');
    }

    /**
     * Menampilkan detail jadwal tertentu (show.blade.php).
     * INI ADALAH METODE YANG HILANG DAN DITAMBAHKAN KEMBALI.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\View\View
     */
    public function show(Schedule $schedule)
    {
        // Ambil semua kehadiran untuk jadwal ini dengan relasi user (Eager Loading)
        $attendances = Attendance::where('schedule_id', $schedule->id)
                                 ->with('user')
                                 ->get();

        return view('admin.schedules.show', compact('schedule', 'attendances'));
    }

    /**
     * Menampilkan formulir untuk mengedit jadwal (edit.blade.php).
     */
    public function edit(Schedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    /**
     * Memperbarui jadwal (FR002).
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);
        
        $validated['is_published'] = $request->boolean('is_published');
        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
                         ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal (FR003).
     */
    public function destroy(Schedule $schedule)
    {
        // Pastikan Anda juga menghapus data kehadiran terkait di sini
        $schedule->attendances()->delete(); 
        
        $schedule->delete();
        return redirect()->route('admin.schedules.index')
                         ->with('success', 'Jadwal berhasil dihapus.');
    }
}