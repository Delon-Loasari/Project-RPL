<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Role;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Pagination\LengthAwarePaginator; 
use Illuminate\Support\Collection; 

class ReportController extends Controller
{
    /**
     * Menampilkan daftar semua jadwal untuk dipilih dalam pembuatan laporan (Rekapitulasi).
     */
    public function index()
    {
        // Ambil semua jadwal yang pernah diterbitkan
        $schedules = Schedule::where('is_published', true)
                             ->orderBy('date', 'desc')
                             ->paginate(10); 

        // Hitung total kehadiran berdasarkan status untuk setiap jadwal
        $schedules->getCollection()->transform(function ($schedule) {
            
            // Menggunakan 'attendance_status' (sudah benar)
            $hadir = $schedule->attendances()->where('attendance_status', 'Hadir')->count();
            $tidakHadir = $schedule->attendances()->where('attendance_status', 'Tidak Hadir')->count();
            $izin = $schedule->attendances()->where('attendance_status', 'Izin')->count();
            $totalAttendances = $hadir + $tidakHadir + $izin;

            $schedule->stats = [
                // Menggunakan kunci 'total' agar kompatibel dengan view index.blade.php
                'total' => $totalAttendances, 
                'hadir' => $hadir,
                'tidak_hadir' => $tidakHadir,
                'izin' => $izin,
            ];
            return $schedule;
        });

        // Memanggil View: resources/views/admin/reports/index.blade.php
        return view('admin.reports.index', compact('schedules'));
    }

    /**
     * Menampilkan detail laporan untuk satu jadwal spesifik (attendance_report).
     *
     * @param Schedule $schedule
     * @return \Illuminate\View\View
     */
    public function show(Schedule $schedule)
    {
        // 1. Ambil semua data kehadiran dengan Eager Loading untuk relasi 'user'
        $attendances = Attendance::where('schedule_id', $schedule->id)
                                 ->with('user')
                                 ->get();
                                 
        // 2. Tentukan role member dan semua anggotanya
        $memberRole = Role::where('name', 'member')->first();
        // Fallback ke ID 2 jika role 'member' tidak ditemukan (sesuaikan jika perlu)
        $memberRoleId = $memberRole ? $memberRole->id : 2; 
        
        $allMembers = User::where('role_id', $memberRoleId)->get();
        
        // 3. Tentukan user_id yang sudah ada di $attendances
        $confirmedUserIds = $attendances->pluck('user_id')->toArray();

        // 4. Ambil anggota yang belum konfirmasi, dibuat sebagai stdClass
        $unconfirmedMembers = $allMembers->whereNotIn('id', $confirmedUserIds)
                                         ->map(function ($member) use ($schedule) {
                                            return (object) [
                                                'user' => $member, 
                                                'schedule_id' => $schedule->id, 
                                                'schedule' => $schedule, 
                                                
                                                // MENGUBAH NAMA PROPERTI UNTUK MENGHINDARI ERROR DI VIEW
                                                'status' => 'Belum Konfirmasi', // <-- PROPERTI BARU
                                                'attendance_status' => 'Belum Konfirmasi', // <-- PROPERTI LAMA (DIPERTAHANKAN)
                                                
                                                'reason' => '-',
                                                // Properti ini tidak lagi digunakan, tapi biarkan untuk kompatibilitas jika ada di view
                                                'confirmation_time' => null, 
                                            ];
                                         });

        // 5. Ubah Model Attendance asli menjadi format stdClass agar konsisten 
        $confirmedData = $attendances->map(function ($attendance) use ($schedule) {
            return (object) [
                'user' => $attendance->user, 
                'schedule_id' => $attendance->schedule_id, 
                'schedule' => $schedule, 
                
                // MENGUBAH NAMA PROPERTI UNTUK MENGHINDARI ERROR DI VIEW
                'status' => $attendance->attendance_status, // <-- PROPERTI BARU
                'attendance_status' => $attendance->attendance_status, // <-- PROPERTI LAMA (DIPERTAHANKAN)

                'reason' => $attendance->reason,
                // Properti ini tidak lagi ada di DB/Model Attendance, gunakan updated_at jika perlu waktu konfirmasi
                'confirmation_time' => $attendance->updated_at,
            ];
        });

        // 6. Gabungkan kedua set data ke dalam array PHP murni
        $combinedArray = array_merge($confirmedData->all(), $unconfirmedMembers->all());

        // 7. Pengurutan data berdasarkan nama anggota (A-Z)
        usort($combinedArray, function ($a, $b) {
            return strcmp(strtolower($a->user->name), strtolower($b->user->name));
        });
        
        // 8. Konversi array yang sudah diurutkan kembali ke Collection Laravel
        $reportData = collect($combinedArray);
        
        // 9. Pagination manual
        $perPage = 15; // Jumlah item per halaman
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        // Menggunakan slice pada Collection
        $currentItems = $reportData->slice(($currentPage - 1) * $perPage, $perPage);

        $paginatedReportData = new LengthAwarePaginator(
            $currentItems,
            $reportData->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
        
        // 10. Data ringkasan untuk view
        $summary = [
            'total_hadir' => $reportData->where('attendance_status', 'Hadir')->count(), 
            'total_tidak_hadir' => $reportData->where('attendance_status', 'Tidak Hadir')->count(), 
            'total_izin' => $reportData->where('attendance_status', 'Izin')->count(), 
            'total_belum_konfirmasi' => $reportData->where('attendance_status', 'Belum Konfirmasi')->count(), 
            'total_anggota' => $allMembers->count(),
        ];
        
        // Memanggil view yang benar
        return view('admin.reports.attendance_report', [ 
            'attendances' => $paginatedReportData, 
            'schedule' => $schedule,
            'summary' => $summary,
            'dateRange' => \Carbon\Carbon::parse($schedule->date)->format('d M Y')
        ]);
    }

    /**
     * Mengekspor laporan kehadiran ke CSV (FR007).
     */
    public function export()
    {
        $memberRole = Role::where('name', 'member')->first();
        $memberRoleId = $memberRole ? $memberRole->id : 2;

        // Eager load relasi attendances saat mengambil members
        $allMembers = User::where('role_id', $memberRoleId)
                           ->with(['attendances' => function ($query) {
                               // Eager load hanya kehadiran untuk jadwal yang sudah dipublikasikan
                               $query->whereIn('schedule_id', Schedule::where('is_published', true)->pluck('id'));
                           }])
                           ->get();
                           
        $schedules = Schedule::where('is_published', true)->orderBy('date', 'asc')->get();
        
        $headers = [
            'Cache-Control'      => 'must-revalidate, post-check=0, pre-check=0',
            'Content-type'       => 'text/csv',
            'Content-Disposition'=> 'attachment; filename=laporan_kehadiran_ukm.csv',
            'Expires'            => '0',
            'Pragma'             => 'public',
        ];

        $callback = function() use ($allMembers, $schedules)
        {
            $file = fopen('php://output', 'w');
            
            // Header CSV: Nama, Email, lalu diikuti oleh Judul Setiap Jadwal
            $headerRow = ['Nama Anggota', 'Email'];
            foreach ($schedules as $s) {
                $headerRow[] = $s->title . ' (' . \Carbon\Carbon::parse($s->date)->format('d/m') . ')';
            }
            fputcsv($file, $headerRow);
            
            // Data CSV
            foreach ($allMembers as $member) {
                $row = [$member->name, $member->email];
                
                foreach ($schedules as $s) {
                    // Cari kehadiran dari relasi yang sudah di eager load
                    $attendance = $member->attendances->firstWhere('schedule_id', $s->id);
                    
                    // KOREKSI UTAMA: Menggunakan attendance_status
                    $row[] = $attendance ? $attendance->attendance_status : 'Belum Konfirmasi'; 
                }
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}