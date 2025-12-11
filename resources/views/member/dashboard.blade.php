@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 border-b pb-4 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">Area Anggota</h1>
                <p class="text-gray-600 mt-2">Halo, <span class="font-semibold text-teal-600">{{ Auth::user()->name }}</span>! Siap untuk latihan?</p>
            </div>
            <div class="hidden md:block">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-teal-100 text-teal-800">
                    Anggota Aktif
                </span>
            </div>
        </div>

        <!-- Notifikasi Sukses/Gagal -->
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm flex items-center" role="alert">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <div>
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                <p class="font-bold">Error!</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <!-- Daftar Jadwal (FR004) -->
        <div class="flex items-center mb-6">
            <div class="p-2 bg-indigo-100 rounded-lg mr-3">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Jadwal Latihan Aktif</h2>
        </div>

        @if($schedules->isEmpty())
            <div class="bg-white shadow rounded-xl p-10 text-center border border-gray-200">
                <div class="bg-gray-100 p-4 rounded-full inline-block mb-4">
                    <svg class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak ada jadwal aktif</h3>
                <p class="mt-1 text-sm text-gray-500 max-w-sm mx-auto">Belum ada jadwal latihan baru yang dipublikasikan oleh Admin untuk saat ini.</p>
            </div>
        @else
            <div class="grid gap-6">
                @foreach($schedules as $schedule)
                    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100 hover:shadow-lg transition-shadow duration-300 transform hover:-translate-y-1">
                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center">
                                <!-- Informasi Jadwal -->
                                <div class="mb-6 lg:mb-0 lg:flex-1">
                                    <div class="flex items-center flex-wrap gap-2 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ $schedule->title }}</h3>
                                        
                                        <!-- Badge Status Konfirmasi -->
                                        @if($schedule->is_confirmed)
                                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border
                                                {{ $schedule->attendance_status == 'Hadir' ? 'bg-green-50 text-green-700 border-green-200' : ($schedule->attendance_status == 'Tidak Hadir' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-blue-50 text-blue-700 border-blue-200') }}">
                                                {{ $schedule->attendance_status }}
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide bg-yellow-50 text-yellow-700 border border-yellow-200 flex items-center">
                                                <span class="w-2 h-2 bg-yellow-500 rounded-full mr-1 animate-pulse"></span>
                                                Perlu Konfirmasi
                                            </span>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 gap-x-4 text-sm text-gray-600 mt-3">
                                        <p class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                            <span class="font-medium">{{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('l, d F Y') }}</span>
                                        </p>
                                        <p class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ $schedule->end_time ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i') : 'Selesai' }}</span>
                                        </p>
                                        <p class="flex items-center sm:col-span-2">
                                            <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ $schedule->location }}
                                        </p>
                                    </div>
                                    
                                    @if($schedule->description)
                                        <div class="mt-4 text-sm text-gray-500 bg-gray-50 p-3 rounded-lg border border-gray-100">
                                            <p class="italic">"{{ $schedule->description }}"</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Form Konfirmasi -->
                                <div class="w-full lg:w-auto bg-gray-50 p-5 rounded-xl border border-gray-200 shadow-inner">
                                    <p class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Konfirmasi Kehadiran:</p>
                                    
                                    <!-- PERBAIKAN: Mengganti 'member.attendance.store' menjadi 'attendance.confirm' -->
                                    <form action="{{ route('attendance.confirm', $schedule) }}" method="POST">
                                        @csrf
                                        
                                        <div class="flex flex-col space-y-3">
                                            <!-- Tombol Hadir -->
                                            <button type="submit" name="status" value="Hadir" 
                                                class="w-full lg:w-48 px-4 py-2 bg-green-600 text-white text-sm font-bold rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition transform active:scale-95 flex items-center justify-center
                                                {{ $schedule->attendance_status == 'Hadir' ? 'ring-2 ring-offset-2 ring-green-500 bg-green-700 shadow-inner' : 'shadow-md' }}">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                SAYA HADIR
                                            </button>
                                            
                                            <!-- Tombol Opsi Lain -->
                                            <button type="button" onclick="document.getElementById('reason-box-{{ $schedule->id }}').classList.toggle('hidden')"
                                                class="w-full lg:w-48 px-4 py-2 bg-white text-gray-700 border border-gray-300 text-sm font-semibold rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 transition flex items-center justify-center">
                                                <span>Tidak Hadir / Izin</span>
                                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </button>

                                            <!-- Form Alasan (Hidden by Default) -->
                                            <div id="reason-box-{{ $schedule->id }}" class="hidden pt-2 space-y-2 animate-fade-in-down">
                                                <textarea name="reason" placeholder="Tulis alasan izin/tidak hadir..." class="w-full text-sm border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" rows="2"></textarea>
                                                <div class="flex space-x-2">
                                                    <button type="submit" name="status" value="Izin" class="flex-1 px-3 py-2 bg-blue-500 text-white text-xs font-bold rounded hover:bg-blue-600 transition">
                                                        Kirim Izin
                                                    </button>
                                                    <button type="submit" name="status" value="Tidak Hadir" class="flex-1 px-3 py-2 bg-red-500 text-white text-xs font-bold rounded hover:bg-red-600 transition">
                                                        Tidak Hadir
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
    @keyframes fade-in-down {
        0% { opacity: 0; transform: translateY(-10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down {
        animation: fade-in-down 0.3s ease-out;
    }
</style>
@endsection