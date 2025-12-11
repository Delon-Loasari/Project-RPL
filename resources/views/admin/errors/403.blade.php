<!-- 
    Halaman ini ditampilkan ketika pengguna mencoba mengakses route 
    yang tidak diizinkan oleh Authorization Gate (Error 403 Forbidden).
-->
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-16">
    <divphp artisan migrate class="max-w-xl mx-auto text-center bg-white p-8 rounded-xl shadow-2xl border-t-4 border-red-600">
        
        <h1 class="text-9xl font-extrabold text-red-600 mb-4 tracking-wider">403</h1>
        
        <p class="text-3xl font-semibold text-gray-800 mb-3">AKSES DITOLAK</p>
        
        <p class="text-lg text-gray-600 mb-8">
            Maaf, Anda tidak memiliki izin (otorisasi) untuk mengakses sumber daya atau melakukan aksi ini.
        </p>

        <!-- Pesan error spesifik jika ada (biasanya dari Laravel) -->
        @if (isset($exception) && $exception->getMessage())
            <p class="text-sm text-red-500 italic mb-6 border-t pt-4">
                Pesan Sistem: "{{ $exception->getMessage() }}"
            </p>
        @endif
        
        <div class="space-y-4">
            <a href="{{ url('/') }}" class="inline-block px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md">
                Kembali ke Beranda
            </a>
            
            <!-- Jika pengguna mencoba login lagi (mungkin berganti akun) -->
            @auth
                <form method="POST" action="{{ route('logout') }}" class="inline-block">
                    @csrf
                    <button type="submit" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-100 transition duration-150 shadow-sm">
                        Keluar & Coba Akun Lain
                    </button>
                </form>
            @endauth
        </div>
        
    </div>
</div>
@endsection