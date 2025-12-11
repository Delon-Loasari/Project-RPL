@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Panel Administrator</h1>
    <p class="text-md text-gray-500 mb-8">Selamat datang, <span class="font-semibold text-indigo-600">{{ Auth::user()->name }}</span>.</p>

    <!-- Card Statistik -->
    <!-- PERHATIAN: Grid diubah dari 3 kolom menjadi 4 kolom untuk menampung kartu baru yang relevan, menghilangkan kartu "Pending Approval" -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

        <!-- Kartu 1: Total Jadwal -->
        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-indigo-600 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase">Total Jadwal</p>
                    <p class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2">{{ $totalSchedules }}</p>
                </div>
                <div class="p-3 bg-indigo-100 rounded-full text-indigo-600">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 12h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
            </div>
            <a href="{{ route('admin.schedules.index') }}" class="text-indigo-600 text-sm mt-4 inline-flex items-center hover:underline font-medium">
                Kelola Jadwal <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
        
        <!-- Kartu 2: Total Anggota -->
        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-green-600 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase">Total Anggota</p>
                    <p class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2">{{ $totalMembers }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full text-green-600">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M12 10a5 5 0 00-9.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-green-600 text-sm mt-4 inline-flex items-center hover:underline font-medium">
                Kelola Anggota <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        <!-- Kartu 3 (PENGGANTI: Fokus pada Kehadiran) -->
        <!-- Asumsi $averageAttendance tersedia dari controller -->
        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-blue-600 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase">Rata-rata Hadir</p>
                    <!-- Menggunakan persentase. Harap pastikan variabel $averageAttendance ada di Controller. -->
                    <p class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2">{{ $averageAttendance ?? 'N/A' }}%</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full text-blue-600">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0h6"/></svg>
                </div>
            </div>
            <span class="text-blue-600 text-sm mt-4 inline-flex font-medium">Laporan 30 hari terakhir</span>
        </div>

        <!-- Kartu 4 (PENGGANTI: Akses Cepat ke Laporan) -->
        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-red-600 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase">Akses Cepat</p>
                    <p class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2">Laporan</p>
                </div>
                <div class="p-3 bg-red-100 rounded-full text-red-600">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-4m0 0V7m0 6h6m-6 0h.01M17 21v-4m0 0V7m0 6h6m-6 0h.01M17 21h-6m6 0H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="text-red-600 text-sm mt-4 inline-flex items-center hover:underline font-medium">
                Cetak & Filter Data <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

    </div>

    <!-- Layout 2 Kolom untuk Tabel -->
    <!-- ... bagian tabel di bawah ini tidak berubah ... -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Tabel 1: Jadwal Latihan Mendatang -->
        <div class="bg-white shadow-xl rounded-xl border border-gray-100 flex flex-col">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Jadwal Mendatang
                </h2>
                <a href="{{ route('admin.schedules.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Lihat Semua</a>
            </div>
            
            <div class="flex-1 p-0 overflow-hidden">
                @if(isset($upcomingSchedules) && $upcomingSchedules->count() > 0)
                    <table class="min-w-full divide-y divide-gray-200">
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($upcomingSchedules as $schedule)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $schedule->title }}</div>
                                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('l, d M Y') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <a href="{{ route('admin.schedules.show', $schedule->id) }}" class="inline-flex items-center px-2.5 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="p-6 text-center text-gray-500 text-sm">
                        Belum ada jadwal mendatang.
                    </div>
                @endif
            </div>
        </div>

        <!-- Tabel 2: Aktivitas Absensi Terbaru (FITUR BARU) -->
        <div class="bg-white shadow-xl rounded-xl border border-gray-100 flex flex-col">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-4m0 0V7m0 6h6m-6 0h.01M17 21v-4m0 0V7m0 6h6m-6 0h.01M17 21h-6m6 0H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2z"/></svg>
                    Absensi Terbaru
                </h2>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-green-600 hover:text-green-800">Lihat Laporan</a>
            </div>

            <div class="flex-1 p-0 overflow-hidden">
                @if(isset($recentAttendances) && $recentAttendances->count() > 0)
                    <table class="min-w-full divide-y divide-gray-200">
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentAttendances as $attendance)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-700 uppercase border border-indigo-200">
                                                {{ substr($attendance->user->name, 0, 2) }}
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $attendance->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $attendance->updated_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($attendance->status === 'Hadir') bg-green-100 text-green-800 border border-green-200
                                            @elseif($attendance->status === 'Tidak Hadir') bg-red-100 text-red-800 border border-red-200
                                            @else bg-blue-100 text-blue-800 border border-blue-200 @endif">
                                            {{ $attendance->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="p-6 text-center text-gray-500 text-sm">
                        Belum ada aktivitas absensi.
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection