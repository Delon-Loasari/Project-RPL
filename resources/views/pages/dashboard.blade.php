@extends ('layouts.app')<!-- 
    Halaman Dashboard Utama. Tampilannya menyesuaikan peran pengguna (Admin/Anggota) (FR008).
-->
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h1>

        <!-- Pengecekan Peran Pengguna (Admin vs. Anggota) -->
        @if (Auth::user()->role_id == 1) {{-- ASUMSI: role_id 1 = Admin --}}
            @include('pages.admin-dashboard')
        @else {{-- ASUMSI: role_id 2 = Anggota / Default --}}
            @include('pages.member-dashboard')
        @endif

    </div>
</div>
@endsection