<!-- 
    Halaman ini menampilkan laporan rekapitulasi kehadiran (FR007)
    untuk periode waktu tertentu atau secara keseluruhan.
-->
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-2 text-gray-800">Laporan Rekapitulasi Kehadiran</h1>
        
        <!-- Asumsi: Variabel $dateRange dilewatkan dari Controller -->
        <p class="text-lg text-indigo-600 mb-6 font-medium">
            Periode Laporan: {{ $dateRange ?? 'Semua Waktu' }}
        </p>

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Card Hadir -->
            <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg shadow-md">
                <p class="text-sm font-semibold uppercase">Total Hadir</p>
                <p class="text-3xl font-extrabold mt-1">{{ $summary['total_hadir'] ?? 0 }}</p>
            </div>
            
            <!-- Card Tidak Hadir -->
            <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg shadow-md">
                <p class="text-sm font-semibold uppercase">Total Tidak Hadir</p>
                <p class="text-3xl font-extrabold mt-1">{{ $summary['total_tidak_hadir'] ?? 0 }}</p>
            </div>

            <!-- Card Izin -->
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-800 p-4 rounded-lg shadow-md">
                <p class="text-sm font-semibold uppercase">Total Izin</p>
                <p class="text-3xl font-extrabold mt-1">{{ $summary['total_izin'] ?? 0 }}</p>
            </div>

            <!-- Card Total Jadwal -->
            <div class="bg-gray-100 border-l-4 border-gray-500 text-gray-800 p-4 rounded-lg shadow-md">
                <p class="text-sm font-semibold uppercase">Jadwal Terlibat</p>
                <p class="text-3xl font-extrabold mt-1">{{ $summary['total_schedules'] ?? 0 }}</p>
            </div>
        </div>
        
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Detail Semua Konfirmasi Kehadiran</h2>

        <!-- Tabel Detail Laporan -->
        <div class="bg-white shadow-xl sm:rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Anggota
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jadwal
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Konfirmasi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $attendance->user->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600 font-medium">
                                <a href="{{ route('admin.schedules.show', $attendance->schedule_id) }}">
                                    {{ Str::limit($attendance->schedule->title, 30) }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($attendance->schedule->date)->format('d/m/Y') }}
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
                                {{ $attendance->confirmation_time ? $attendance->confirmation_time->format('H:i') : 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 whitespace-nowrap text-sm text-gray-500 text-center">
                                Tidak ada data kehadiran yang tercatat untuk periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-8">
            {{ $attendances->links() }}
        </div>

    </div>
</div>
@endsection