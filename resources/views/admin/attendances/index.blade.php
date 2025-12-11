<!--
    Halaman ini menampilkan daftar jadwal yang sudah diterbitkan
    kepada Anggota dan memungkinkan mereka untuk mengkonfirmasi kehadiran mereka (FR004).
-->
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Dashboard Anggota</h1>
        <p class="mb-8 text-gray-600">Jadwal Latihan yang Tersedia untuk Konfirmasi Kehadiran.</p>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="space-y-6">
            @forelse ($schedules as $schedule)
                <div class="bg-white shadow-lg sm:rounded-lg p-6 border-l-4 @if($schedule->attendances->first()?->status === 'Hadir') border-green-500 @elseif($schedule->attendances->first()?->status === 'Tidak Hadir') border-red-500 @else border-yellow-500 @endif">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-900">{{ $schedule->title }}</h2>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0 text-right">
                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium 
                                @if($schedule->attendances->first()?->status === 'Hadir') bg-green-100 text-green-800
                                @elseif($schedule->attendances->first()?->status === 'Tidak Hadir') bg-red-100 text-red-800
                                @elseif($schedule->attendances->first()?->status === 'Izin') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                Status Anda: {{ $schedule->attendances->first() ? $schedule->attendances->first()->status : 'Belum Konfirmasi' }}
                            </span>
                            @if ($schedule->attendances->first() && $schedule->attendances->first()->confirmation_time)
                                <p class="text-xs text-gray-500 mt-1">
                                    Konfirmasi: {{ $schedule->attendances->first()->confirmation_time->diffForHumans() }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 border-t border-gray-200 pt-4">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-2 sm:grid-cols-3 text-sm">
                            <div class="sm:col-span-1">
                                <dt class="font-medium text-gray-500">Waktu</dt>
                                <dd class="text-gray-900">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="font-medium text-gray-50