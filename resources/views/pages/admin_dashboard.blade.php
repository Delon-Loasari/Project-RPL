<!-- Ringkasan Dashboard untuk Peran Admin (FR008) -->
<div class="space-y-8">
    <h2 class="text-2xl font-semibold text-indigo-700">Ringkasan Operasional Admin</h2>
    <p class="text-gray-600">Anda dapat mengelola seluruh aspek sistem kehadiran, termasuk jadwal, pengguna, dan laporan rekapitulasi.</p>

    <!-- Kartu Statistik Cepat (Placeholder, akan diisi data dari Controller) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Kartu 1: Total Jadwal Mendatang -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-indigo-500">
            <p class="text-sm font-medium text-gray-500">Jadwal Mendatang</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">12</p>
            <p class="text-xs text-gray-400 mt-1">Total jadwal yang diterbitkan</p>
        </div>

        <!-- Kartu 2: Total Anggota Aktif -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <p class="text-sm font-medium text-gray-500">Anggota Aktif</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">45</p>
            <p class="text-xs text-gray-400 mt-1">Total pengguna dengan peran Anggota</p>
        </div>

        <!-- Kartu 3: Jadwal Belum Terkonfirmasi -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
            <p class="text-sm font-medium text-gray-500">Perlu Konfirmasi</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">3</p>
            <p class="text-xs text-gray-400 mt-1">Jadwal terbaru yang belum final</p>
        </div>
    </div>
    
    <!-- Bagian Aksi Cepat / Navigasi Utama -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        
        <!-- Aksi 1: Manajemen Jadwal (FR001, FR002, FR003) -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 border border-gray-100">
            <h3 class="text-xl font-semibold mb-2 text-gray-800 flex items-center">
                <svg class="w-6 h-6 text-indigo-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Jadwal Latihan
            </h3>
            <p class="text-gray-600 mb-4 text-sm">Buat, edit, terbitkan, atau hapus jadwal latihan mingguan.</p>
            <a href="{{ route('admin.schedules.index') }}" class="text-indigo-600 font-medium hover:text-indigo-800 flex items-center text-sm">
                Kelola Jadwal &rarr;
            </a>
        </div>

        <!-- Aksi 2: Manajemen Pengguna (FR005) -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 border border-gray-100">
            <h3 class="text-xl font-semibold mb-2 text-gray-800 flex items-center">
                <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20v-2c0-.656-.126-1.283-.356-1.857M17 20h-2c-.44 0-.87-.063-1.292-.172M15 8a4 4 0 10-8 0 4 4 0 008 0zm-8 4h10v-2a3 3 0 00-5.356-1.857M12 12h-2c-.44 0-.87-.063-1.292-.172M5 20h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v11a2 2 0 002 2z"></path></svg>
                Pengelolaan Anggota
            </h3>
            <p class="text-gray-600 mb-4 text-sm">Tambahkan, ubah peran, atau hapus anggota dan admin dari sistem.</p>
            <a href="{{ route('admin.users.index') }}" class="text-green-600 font-medium hover:text-green-800 flex items-center text-sm">
                Kelola Pengguna &rarr;
            </a>
        </div>

        <!-- Aksi 3: Laporan Kehadiran (FR007) -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 border border-gray-100">
            <h3 class="text-xl font-semibold mb-2 text-gray-800 flex items-center">
                <svg class="w-6 h-6 text-yellow-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-8m-3 8v-8m12 0v8m-6 4a2 2 0 11-4 0 2 2 0 014 0zm0 0h.01M5 20h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v11a2 2 0 002 2z"></path></svg>
                Laporan & Rekapitulasi
            </h3>
            <p class="text-gray-600 mb-4 text-sm">Akses rekapitulasi kehadiran per jadwal dan laporan statistik.</p>
            <a href="{{ route('admin.reports.index') }}" class="text-yellow-600 font-medium hover:text-yellow-800 flex items-center text-sm">
                Lihat Laporan &rarr;
            </a>
        </div>
    </div>

</div>