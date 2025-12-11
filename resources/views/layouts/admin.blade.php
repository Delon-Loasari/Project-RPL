<!DOCTYPE html>

<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin UKM</title>

<!-- Load Tailwind CSS dari CDN (Asumsi: Anda menggunakan Tailwind tanpa build) -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Konfigurasi untuk font Inter -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f4f7f9;
    }
</style>


</head>
<body class="min-h-screen">
<!-- Header/Navigation Bar (Sederhana) -->
<nav class="bg-white shadow-md">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="flex justify-between h-16">
<div class="flex">
<div class="flex-shrink-0 flex items-center">
<span class="text-xl font-bold text-indigo-600">UKM Admin</span>
</div>
<!-- Tambahkan link navigasi di sini jika diperlukan -->
</div>
<!-- User Profile / Logout (Contoh Sederhana) -->
<div class="flex items-center">
<span class="text-sm font-medium text-gray-700 mr-4">
@auth
Halo, {{ Auth::user()->name }}
@endauth
</span>
<form action="{{ route('logout') }}" method="POST">
@csrf
<button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 transition duration-150">
Logout
</button>
</form>
</div>
</div>
</div>
</nav>

<!-- Notifikasi Global (Flash Messages) -->
@if (session('success'))
    <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    </div>
@endif

<!-- Main Content Area -->
<main class="py-6">
    @yield('content')
</main>


</body>
</html>