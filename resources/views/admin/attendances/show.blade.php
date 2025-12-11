<!--
    Halaman ini digunakan oleh Admin (FR007) untuk melihat detail satu jadwal
    dan menampilkan rekapitulasi status kehadiran semua anggota untuk jadwal ini.
-->
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Detail Jadwal & Rekap Kehadiran</h1>
        
        <!-- Breadcrumb atau Tombol Kembali -->
        <div class="mb-4">
            <a href="{{ route('admin.schedules.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                &larr; Kembali ke Daftar Jadwal
            </a>
        </div>

        <!-- Detail Jadwal -->
        <div class="bg-white shadow-xl sm:rounded-lg p-6 mb-8">
            <h2 class="text-2xl font-semibold text-indigo-700 border-b pb-2 mb-4">{{ $schedule->title }}</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                <div>
                    <p class="font-medium text-gray-500">Tanggal:</p>
                    <p class="text-lg font-bold">{{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-500">Waktu:</p>
                    <p class="text-lg">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="font-medium text-gray-500">Lokasi:</p>
                    <p class="text-lg">{{ $schedule->location }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="font-medium text-gray-500">Deskripsi:</p>
                    <p class="italic text-gray-800">{{ $schedule->description ?? 'Tidak ada deskripsi.' }}</p>
                </div>
                <div class="md:col-span-2 pt-4 border-t mt-4">
                    <p class="font-medium text-gray-500">Status Publikasi:</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium @if($schedule->is_published) bg-green-100 text-green-800 @else bg-gray-100 text-gray-800 @endif">
                        {{ $schedule->is_published ? 'Diterbitkan' : 'Draft' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Rekapitulasi Kehadiran (FR007) -->
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Rekapitulasi Kehadiran Anggota</h2>

        @php
            // Hitung ringkasan status kehadiran
            $attendancesCount = $schedule->attendances->groupBy('status')->map->count();
            $totalConfirmed = $schedule->attendances->count();
        @endphp

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-green-500 text-white rounded-lg shadow-md p-5">
                <p class="text-sm font-semibold">Hadir</p>
                <p class="text-3xl font-extrabold">{{ $attendancesCount['Hadir'] ?? 0 }}</p>
            </div>
            <div class="bg-red-500 text-white rounded-lg shadow-md p-5">
                <p class="text-sm font-semibold">Tidak Hadir</p>
                <p class="text-3xl font-extrabold">{{ $attendancesCount['Tidak Hadir'] ?? 0 }}</p>
            </div>
            <div class="bg-yellow-500 text-white rounded-lg shadow-md p-5">
                <p class="text-sm font-semibold">Izin/Belum Konfirmasi</p>
                <p class="text-3xl font-extrabold">{{ ($attendancesCount['Izin'] ?? 0) + ($attendancesCount['Belum Konfirmasi'] ?? 0) }}</p>
            </div>
        </div>

        <!-- Daftar Detail Kehadiran -->
        <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Anggota
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Email
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Waktu Konfirmasi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($schedule->attendances as $attendance)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $attendance->user->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $attendance->user->email }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($attendance->status === 'Hadir') bg-green-100 text-green-800
                                    @elseif($attendance->status === 'Tidak Hadir') bg-red-100 text-red-800
                                    @elseif($attendance->status === 'Izin') bg-blue-100 text-blue-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ $attendance->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $attendance->confirmation_time ? $attendance->confirmation_time->format('H:i:s, d M Y') : 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                Belum ada anggota yang mengkonfirmasi kehadiran untuk jadwal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection