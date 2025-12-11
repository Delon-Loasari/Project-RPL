<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Engineering Basketball</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 to-blue-900 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
        
        <div class="w-full md:w-1/2 bg-black flex flex-col items-center justify-center p-8 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
            
            <div class="relative z-10 transform transition hover:scale-105 duration-500">
                <img src="{{ asset('assets/img/login-logo.jpg') }}" alt="Engineering Basketball Logo" class="w-64 md:w-80 object-contain drop-shadow-2xl">
            </div>
            
            <div class="relative z-10 mt-6 text-center">
                <h2 class="text-2xl font-bold text-white tracking-wider">ENGINEERING</h2>
                <p class="text-blue-400 font-semibold tracking-widest text-sm">BASKETBALL TEAM</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12 bg-white flex flex-col justify-center">
            
            <div class="text-center mb-8">
                <h3 class="text-3xl font-bold text-gray-800">Selamat Datang</h3>
                <p class="text-gray-500 mt-2">Silakan login untuk mengakses jadwal</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 text-sm">
                    <strong>Oops!</strong> Periksa kembali inputan Anda.
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" id="email" required autofocus
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 outline-none"
                        placeholder="admin@example.com" value="{{ old('email') }}">
                    @error('email')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 outline-none"
                        placeholder="••••••••">
                    @error('password')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2">Ingat Saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-blue-600 hover:text-blue-800 font-medium transition">
                            Lupa Password?
                        </a>
                    @endif
                </div>

                <button type="submit" 
                    class="w-full bg-gradient-to-r from-blue-700 to-blue-900 hover:from-blue-800 hover:to-black text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-xl transform transition hover:-translate-y-0.5 duration-200">
                    MASUK SEKARANG
                </button>
            </form>

            <div class="mt-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} Engineering Basketball System
            </div>
        </div>
    </div>

</body>
</html>