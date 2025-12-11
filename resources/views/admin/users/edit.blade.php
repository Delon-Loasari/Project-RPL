<!-- 
    Halaman ini menyediakan formulir bagi Admin untuk mengedit data User yang sudah ada (FR005).
    Data akan dikirim ke UserController@update.
-->
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-2">Edit Pengguna: {{ $user->name }}</h1>
        
        <!-- Breadcrumb atau Tombol Kembali -->
        <div class="mb-4">
            <a href="{{ route('admin.users.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                &larr; Kembali ke Daftar Pengguna
            </a>
        </div>

        <div class="bg-white shadow-xl sm:rounded-lg p-8">

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Gagal menyimpan!</strong>
                    <span class="block sm:inline">Periksa kembali kesalahan input di bawah ini.</span>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulir menggunakan metode PUT untuk UPDATE -->
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required 
                           value="{{ old('name', $user->name) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" required 
                           value="{{ old('email', $user->email) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Peran (Role) -->
                <div class="mb-6">
                    <label for="role_id" class="block text-sm font-medium text-gray-700">Peran Pengguna (Role) <span class="text-red-500">*</span></label>
                    <select name="role_id" id="role_id" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('role_id') border-red-500 @enderror">
                        <option value="" disabled>Pilih Peran</option>
                        <!-- Asumsi: $roles dilewatkan dari Controller dan berisi objek Role -->
                        @foreach ($roles as $role)
                            <!-- Menentukan role yang sedang aktif berdasarkan user->role_id -->
                            <option value="{{ $role->id }}" 
                                {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ $role->display_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Reset Kata Sandi (Opsional) -->
                <div class="mb-6 pt-4 border-t border-gray-200">
                    <h3 class="text-md font-medium text-gray-700 mb-3">Reset Kata Sandi (Opsional)</h3>
                    <p class="text-sm text-gray-500 mb-3">Isi kolom di bawah hanya jika Anda ingin mengubah atau me-reset kata sandi pengguna ini.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi Baru</label>
                            <input type="password" name="password" id="password" 
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror">
                            @error('password')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                        Perbarui Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection