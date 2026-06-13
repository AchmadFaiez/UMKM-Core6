<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buka Toko Baru - UMKM Core</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen bg-gray-50 font-sans antialiased">

    <div class="hidden lg:flex lg:w-1/2 bg-blue-600 items-center justify-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-700 to-blue-500 opacity-90"></div>
        <div class="relative z-10 text-center px-12">
            <h1 class="text-5xl font-extrabold text-white mb-6 tracking-tight">UMKM-Core.</h1>
            <p class="text-xl text-blue-100 leading-relaxed">
                Langkah pertama menuju kesuksesan digital. <br> Daftarkan toko Anda dalam hitungan detik, 100% Gratis.
            </p>
        </div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-blue-500 opacity-50 blur-3xl"></div>
        <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-blue-400 opacity-50 blur-3xl"></div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 overflow-y-auto">
        <div class="w-full max-w-md bg-white p-10 rounded-3xl shadow-xl border border-gray-100 my-auto">
            
            <div class="text-center mb-8">
                <a href="/" class="lg:hidden text-3xl font-extrabold text-blue-600 block mb-6">UMKM-Core.</a>
                <h2 class="text-3xl font-bold text-gray-900">Buka Toko Baru 🏪</h2>
                <p class="text-gray-500 mt-2 text-sm">Lengkapi data di bawah untuk memulai.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap Pemilik</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-1 block w-full px-4 py-3 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Aktif</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="mt-1 block w-full px-4 py-3 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="mt-1 block w-full px-4 py-3 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="mt-1 block w-full px-4 py-3 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-500 transition">Masuk di sini</a>
            </p>
        </div>
    </div>

</body>
</html>