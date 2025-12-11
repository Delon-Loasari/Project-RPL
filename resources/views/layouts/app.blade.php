<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- JUDUL APLIKASI: Mengubah fallback ke Engineering Basketball -->
    <title>{{ config('app.name', 'Engineering Basketball') }} - @yield('title', 'Dashboard')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        /* Transisi halus untuk sidebar */
        .sidebar-transition { transition: width 0.3s ease-in-out, transform 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">
    
    <!-- Wrapper Utama dengan State Alpine.js -->
    <div x-data="{ sidebarOpen: false, sidebarMinimized: false }" class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR NAVIGASI (KIRI) -->
        <aside class="fixed inset-y-0 left-0 z-50 bg-white border-r border-gray-200 sidebar-transition flex flex-col transform md:relative md:translate-x-0"
                :class="{
                    'translate-x-0': sidebarOpen, 
                    '-translate-x-full': !sidebarOpen,
                    'w-64': !sidebarMinimized,
                    'w-20': sidebarMinimized
                }"
                x-cloak>
            
            <!-- Logo Area (ENGINEERING BASKETBALL / EB) -->
            <!-- Kami menggunakan padding-x: px-4 pada div wrapper untuk memastikan jarak yang sama -->
            <div class="flex items-center h-16 flex-shrink-0 px-4 bg-blue-900 shadow-md">
                
                <!-- 1. Logo Image (Hanya Tampil saat TIDAK Minimized) -->
                <img x-show="!sidebarMinimized" x-cloak 
                    src="{{ asset('assets/img/login-logo.jpg') }}" 
                    alt="Engineering Basketball Logo" 
                    class="h-10 w-10 rounded-full object-cover transition-all duration-300 mr-3">

                <!-- 2. Full Name (Hanya Tampil saat TIDAK Minimized) -->
                <div x-show="!sidebarMinimized" x-cloak class="flex flex-col">
                    <span class="text-white font-bold uppercase text-sm tracking-wider leading-none">
                        ENGINEERING
                    </span>
                    <span class="text-blue-200 font-semibold uppercase text-xs tracking-widest leading-none mt-0.5">
                        BASKETBALL
                    </span>
                </div>
                
                <!-- 3. Short Name 'EB' (Hanya Tampil saat Minimized) -->
                <!-- Menggunakan w-full dan justify-center untuk menengahkan 'EB' saat foto hilang -->
                <div x-show="sidebarMinimized" x-cloak class="flex items-center justify-center w-full transition-opacity duration-300">
                    <span class="text-white font-bold uppercase text-lg">EB</span>
                </div>
            </div>

            <!-- Menu Links -->
            <nav class="flex-1 overflow-y-auto py-4 space-y-1" :class="sidebarMinimized ? 'px-2' : 'px-3'">
                
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" 
                    class="flex items-center py-2.5 rounded-lg transition-colors duration-200 group relative"
                    :class="[
                        request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900',
                        sidebarMinimized ? 'justify-center px-2' : 'px-4'
                    ]"
                    title="Dashboard"> <!-- Tooltip native browser -->
                    
                    <svg class="w-6 h-6 flex-shrink-0 transition-colors duration-200" :class="request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    
                    <span x-show="!sidebarMinimized" class="ml-3 font-medium whitespace-nowrap transition-opacity duration-200">Dashboard</span>
                </a>

                @auth
                    <!-- MENU ADMIN -->
                    @can('access-admin-panel')
                        <div x-show="!sidebarMinimized" class="mt-6 mb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider transition-opacity duration-200 whitespace-nowrap">
                            Administrator
                        </div>
                        <!-- Divider saat minimized -->
                        <div x-show="sidebarMinimized" class="my-4 border-t border-gray-200 mx-2"></div>

                        <!-- Jadwal -->
                        <a href="{{ route('admin.schedules.index') }}" 
                            class="flex items-center py-2.5 rounded-lg transition-colors duration-200 group"
                            :class="[
                                request()->routeIs('admin.schedules.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900',
                                sidebarMinimized ? 'justify-center px-2' : 'px-4'
                            ]" title="Kelola Jadwal">
                            <svg class="w-6 h-6 flex-shrink-0 transition-colors duration-200" :class="request()->routeIs('admin.schedules.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span x-show="!sidebarMinimized" class="ml-3 font-medium whitespace-nowrap transition-opacity duration-200">Kelola Jadwal</span>
                        </a>

                        <!-- Anggota -->
                        <a href="{{ route('admin.users.index') }}" 
                            class="flex items-center py-2.5 rounded-lg transition-colors duration-200 group"
                            :class="[
                                request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900',
                                sidebarMinimized ? 'justify-center px-2' : 'px-4'
                            ]" title="Kelola Anggota">
                            <svg class="w-6 h-6 flex-shrink-0 transition-colors duration-200" :class="request()->routeIs('admin.users.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            <span x-show="!sidebarMinimized" class="ml-3 font-medium whitespace-nowrap transition-opacity duration-200">Kelola Anggota</span>
                        </a>

                        <!-- Laporan -->
                        <a href="{{ route('admin.reports.index') }}" 
                            class="flex items-center py-2.5 rounded-lg transition-colors duration-200 group"
                            :class="[
                                request()->routeIs('admin.reports.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900',
                                sidebarMinimized ? 'justify-center px-2' : 'px-4'
                            ]" title="Laporan Kehadiran">
                            <svg class="w-6 h-6 flex-shrink-0 transition-colors duration-200" :class="request()->routeIs('admin.reports.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-8m-3 8v-8m12 0v8m-6 4a2 2 0 11-4 0 2 2 0 014 0zm0 0h.01M5 20h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v11a2 2 0 002 2z"></path></svg>
                            <span x-show="!sidebarMinimized" class="ml-3 font-medium whitespace-nowrap transition-opacity duration-200">Laporan</span>
                        </a>
                    @endcan

                    <!-- MENU ANGGOTA -->
                    @can('access-member-panel')
                        <div x-show="!sidebarMinimized" class="mt-6 mb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider transition-opacity duration-200 whitespace-nowrap">
                            Anggota
                        </div>
                        <div x-show="sidebarMinimized" class="my-4 border-t border-gray-200 mx-2"></div>

                        <a href="{{ route('dashboard') }}" 
                            class="flex items-center py-2.5 rounded-lg transition-colors duration-200 group"
                            :class="[
                                request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900',
                                sidebarMinimized ? 'justify-center px-2' : 'px-4'
                            ]" title="Jadwal & Konfirmasi">
                            <svg class="w-6 h-6 flex-shrink-0 transition-colors duration-200" :class="request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            <span x-show="!sidebarMinimized" class="ml-3 font-medium whitespace-nowrap transition-opacity duration-200">Jadwal & Konfirmasi</span>
                        </a>
                    @endcan
                @endauth
            </nav>

            <!-- Sidebar Footer (Logout) -->
            <div class="p-4 border-t border-gray-200 bg-gray-50 flex" :class="sidebarMinimized ? 'justify-center' : 'justify-start'">
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" 
                            class="flex items-center w-full py-2 text-sm font-medium text-red-600 bg-white border border-red-200 rounded-md hover:bg-red-50 hover:border-red-300 transition shadow-sm"
                            :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA (KANAN) -->
        <div class="flex-1 flex flex-col overflow-hidden relative">
            
            <!-- Topbar Header -->
            <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
                <div class="flex items-center">
                    
                    <!-- Tombol Burger Mobile (Hanya tampil di Mobile) -->
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none md:hidden p-2 rounded-md hover:bg-gray-100 mr-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>

                    <!-- Tombol Toggle Sidebar Desktop (Hanya tampil di Desktop) -->
                    <button @click="sidebarMinimized = !sidebarMinimized" class="hidden md:flex text-gray-500 focus:outline-none p-2 rounded-md hover:bg-gray-100 mr-4" title="Toggle Sidebar">
                        <!-- Icon saat expanded (panah kiri) -->
                        <svg x-show="!sidebarMinimized" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>
                        <!-- Icon saat minimized (hamburger/menu) -->
                        <svg x-show="sidebarMinimized" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    
                    <h2 class="text-lg font-semibold text-gray-800">
                        @yield('title', 'Dashboard')
                    </h2>
                </div>

                <!-- User Info Topbar -->
                <div class="flex items-center">
                    @auth
                        <div class="text-right mr-3 hidden sm:block">
                            <div class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-gray-500 uppercase">{{ Auth::user()->role->display_name ?? 'User' }}</div>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold border border-indigo-200">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endauth
                </div>
            </header>

            <!-- Area Konten Utama (Scrollable) -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <!-- Flash Messages Area -->
                <div class="max-w-7xl mx-auto">
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm relative animate-pulse" role="alert">
                            <strong class="font-bold">Sukses!</strong>
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm relative" role="alert">
                            <strong class="font-bold">Error!</strong>
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif
                </div>

                @yield('content')
            </main>
        </div>

        <!-- Overlay Gelap untuk Mobile saat Sidebar Terbuka -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden transition-opacity" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0"></div>
    </div>
</body>
</html>