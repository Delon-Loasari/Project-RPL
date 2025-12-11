<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Schedule;
use App\Models\Attendance;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    /**
     * Menampilkan daftar semua jadwal (Draft dan Published).
     */
    public function index()
    {
        // Ambil semua jadwal, diurutkan berdasarkan tanggal
        $schedules = Schedule::orderBy('date', 'desc')->paginate(10);
        return view('admin.schedules.index', compact('schedules'));
    }

    /**
     * Menampilkan form untuk membuat jadwal baru.
     */
    public function create()
    {
        return view('admin.schedules.create');
    }

    /**
     * Menyimpan jadwal baru ke database (FR001).
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'is_published' => 'boolean',
        ]);

        Schedule::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'is_published' => $request->is_published ?? false,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dibuat.');
    }

    /**
     * Menampilkan jadwal spesifik (termasuk detail kehadiran).
     */
    public function show(Schedule $schedule)
    {
        // Load semua data kehadiran untuk jadwal ini
        $attendances = $schedule->attendances()->with('user')->get();
        return view('admin.schedules.show', compact('schedule', 'attendances'));
    }

    /**
     * Menampilkan form untuk mengedit jadwal (FR002).
     */
    public function edit(Schedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    /**
     * Memperbarui jadwal di database.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'is_published' => 'boolean', // Untuk fitur Publish/Unpublish (FR003)
        ]);
        
        // Cek apakah status published berubah dari false ke true (menerbitkan)
        $isPublishing = !$schedule->is_published && ($request->is_published ?? false);

        $schedule->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'is_published' => $request->is_published ?? false,
        ]);
        
        // Jika status berubah menjadi Published, kita bisa menambahkan logika notifikasi di sini.
        if ($isPublishing) {
             // Opsional: Logika notifikasi (misalnya, mengirim email ke semua anggota)
        }

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal dari database.
     */
    public function destroy(Schedule $schedule)
    {
        // Attendance yang terkait akan terhapus secara otomatis karena onDelete('cascade')
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}