<!-- Ringkasan Dashboard untuk Peran Anggota (FR008, FR004) -->
<div class="space-y-8">
    <h2 class="text-2xl font-semibold text-teal-700">Area Anggota: Jadwal Latihan</h2>
    <p class="text-gray-600">Anda dapat melihat jadwal latihan terbaru dan segera melakukan konfirmasi kehadiran Anda.</p>

    <!-- Kartu Aksi Utama: Konfirmasi Kehadiran -->
    <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-teal-500">
        <h3 class="text-xl font-semibold mb-3 text-gray-800 flex items-center">
            <svg class="w-6 h-6 text-teal-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            Jadwal Latihan Mendatang
        </h3>
        
        <p class="text-gray-600 mb-6">
            Lihat daftar lengkap jadwal yang telah dipublikasikan dan catat status kehadiran Anda (Hadir, Tidak Hadir, atau Izin).
        </p>

        <div class="mt-4">
            <a href="{{ route('member.dashboard') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition duration-150 ease-in-out">
                Lihat Jadwal & Konfirmasi Sekarang (FR004)
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>

    </div>

    <!-- Informasi Tambahan / Statistik Pribadi (Placeholder) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
        
        <!-- Kartu 1: Tingkat Kehadiran -->
        <div class="bg-white rounded-xl shadow-md p-6 border-r-4 border-blue-500">
            <h3 class="text-lg font-semibold mb-2 text-gray-800">Tingkat Kehadiran Anda</h3>
            <p class="text-3xl font-bold text-blue-600">85%</p>
            <p class="text-xs text-gray-500 mt-1">Berdasarkan 20 jadwal terakhir</p>
        </div>

        <!-- Kartu 2: Pengumuman Terbaru -->
        <div class="bg-white rounded-xl shadow-md p-6 border-r-4 border-red-500">
            <h3 class="text-lg font-semibold mb-2 text-gray-800">Pengumuman Penting</h3>
            <p class="text-sm text-red-600">Tidak ada pengumuman terbaru saat ini.</p>
            <p class="text-xs text-gray-500 mt-1">Cek secara berkala untuk update.</p>
        </div>
    </div>
</div>