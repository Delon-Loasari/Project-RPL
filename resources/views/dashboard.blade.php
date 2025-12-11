@extends('layouts.app')

@section('title', 'Dashboard Anggota')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Selamat Datang, {{ Auth::user()->name }}</h1>
        
        <div class="mb-8">
            <p class="text-lg text-gray-600">Anda masuk sebagai **{{ Auth::user()->role->display_name ?? 'Anggota' }}**.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Card Jadwal Mendatang -->
            <div class="bg-indigo-50 border-t-4 border-indigo-500 rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-indigo-800">Jadwal Latihan Berikutnya</h2>
                    <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                
                @if ($nextSchedule)
                    <p class="text-sm font-medium text-gray-700">Tanggal:</p>
                    <p class="text-2xl font-bold text-indigo-900 mb-2">{{ \Carbon\Carbon::parse($nextSchedule->date)->translatedFormat('l, d F Y') }}</p>
                    
                    <p class="text-sm font-medium text-gray-700">Waktu & Tempat:</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $nextSchedule->time }} di {{ $nextSchedule->location }}</p>
                    
                    <p class="text-sm font-medium text-gray-700 mt-4">Status Konfirmasi Anda:</p>
                    
                    @php
                        // Asumsi model Schedule memiliki relasi 'attendances'
                        $attendance = $nextSchedule->attendances->firstWhere('user_id', Auth::id());
                    @endphp

                    @if ($attendance)
                        @if ($attendance->status == 'hadir')
                            <span class="inline-flex items-center px-3 py-1 mt-2 text-sm font-medium text-green-800 bg-green-100 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Sudah Konfirmasi Hadir
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 mt-2 text-sm font-medium text-red-800 bg-red-100 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Konfirmasi: Tidak Hadir
                            </span>
                        @endif
                        
                    @else
                        <!-- FORMULIR KONFIRMASI (PERHATIAN: TAMBAH @csrf DI SINI) -->
                        <div class="mt-4 flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                            <form action="{{ route('attendance.confirm', $nextSchedule->id) }}" method="POST">
                                @csrf <!-- PENTING: Menambah token CSRF untuk mencegah 403 -->
                                <input type="hidden" name="status" value="hadir">
                                <button type="submit" class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700 transition duration-150 shadow-md">
                                    Saya Hadir
                                </button>
                            </form>
                            
                            <form action="{{ route('attendance.confirm', $nextSchedule->id) }}" method="POST">
                                @csrf <!-- PENTING: Menambah token CSRF untuk mencegah 403 -->
                                <input type="hidden" name="status" value="tidak_hadir">
                                <button type="submit" class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition duration-150 shadow-sm">
                                    Tidak Hadir
                                </button>
                            </form>
                        </div>
                        
                    @endif
                @else
                    <p class="text-lg text-gray-700 font-medium">Tidak ada jadwal latihan mendatang yang tercatat.</p>
                @endif
            </div>

            <!-- Card Kehadiran Anda -->
            <div class="bg-white border-t-4 border-yellow-500 rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Statistik Kehadiran</h2>
                    <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-4v4m-4-4v4M5 12h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v5a2 2 0 002 2z"></path></svg>
                </div>
                <div class="text-4xl font-extrabold text-gray-900">{{ $totalAttendances ?? 0 }}</div>
                <p class="text-sm text-gray-600">Total Konfirmasi Kehadiran</p>
                
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="text-sm font-medium text-gray-700">Jadwal Selesai:</div>
                    <div class="text-xl font-bold text-gray-800">{{ $finishedSchedules ?? 0 }}</div>
                </div>
            </div>

            <!-- Card Profil Singkat -->
            <div class="bg-white border-t-4 border-purple-500 rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Profil Saya</h2>
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <p class="text-sm text-gray-600">Nama:</p>
                <p class="text-lg font-semibold text-gray-800 mb-2">{{ Auth::user()->name }}</p>
                
                <p class="text-sm text-gray-600">Email:</p>
                <p class="text-lg font-semibold text-gray-800 mb-2">{{ Auth::user()->email }}</p>

                <p class="text-sm text-gray-600">Peran:</p>
                <p class="text-lg font-semibold text-purple-600">{{ Auth::user()->role->display_name ?? 'Anggota' }}</p>
            </div>
            
        </div>
    </div>
</div>
@endsection