<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM-Core | Solusi Digital Usaha Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans flex flex-col min-h-screen">
    
    <nav class="p-6 flex justify-between items-center max-w-7xl mx-auto w-full">
        <div class="font-extrabold text-2xl text-blue-600 tracking-tighter">UMKM-Core.</div>
        <div class="space-x-4 font-semibold text-sm">
            @auth
                <a href="{{ url('/dashboard') }}" class="text-gray-600 hover:text-blue-600">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">Masuk</a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="flex-grow flex flex-col justify-center items-center text-center px-4 sm:px-6 mt-10 mb-20">
        <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 mb-6 tracking-tight">
            Digitalkan Toko Anda dalam <br class="hidden md:block"> <span class="text-blue-600">Hitungan Menit.</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-500 mb-10 max-w-2xl">
            Platform terbaik untuk membuat katalog toko online UMKM Anda. Gratis, cepat, dan terintegrasi langsung dengan pesanan WhatsApp.
        </p>
        
        <div class="space-x-0 space-y-4 sm:space-y-0 sm:space-x-4 flex flex-col sm:flex-row">
            @auth
                <a href="{{ url('/dashboard') }}" class="bg-blue-600 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1">
                    Kelola Toko Saya 🚀
                </a>
            @else
                <a href="{{ route('register') }}" class="bg-blue-600 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1">
                    Buka Toko Gratis Sekarang
                </a>
                <a href="#fitur" class="bg-white text-gray-700 border border-gray-200 font-bold py-3 px-8 rounded-full shadow-sm hover:bg-gray-50 transition">
                    Pelajari Fitur
                </a>
            @endauth
        </div>
    </main>

    <section id="fitur" class="py-20 bg-white w-full border-t border-gray-100 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-12">Kenapa Memilih UMKM-Core?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="p-8 bg-gray-50 rounded-2xl hover:shadow-lg transition duration-300">
                    <div class="text-5xl mb-6">⚡</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Toko Instan</h3>
                    <p class="text-gray-500">Tidak perlu paham coding. Cukup isi nama toko dan langsung jualan detik ini juga.</p>
                </div>
                <div class="p-8 bg-gray-50 rounded-2xl hover:shadow-lg transition duration-300">
                    <div class="text-5xl mb-6">📱</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Terhubung WhatsApp</h3>
                    <p class="text-gray-500">Pesanan dari pembeli akan langsung masuk ke nomor WhatsApp pribadi Anda.</p>
                </div>
                <div class="p-8 bg-gray-50 rounded-2xl hover:shadow-lg transition duration-300">
                    <div class="text-5xl mb-6">💰</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">100% Gratis</h3>
                    <p class="text-gray-500">Tanpa biaya langganan dan tanpa potongan transaksi. Keuntungan full milik Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white py-6 text-center text-gray-400 text-sm border-t border-gray-100">
        &copy; 2026 Kelompok MKWU - UMKM Core Platform.
    </footer>

</body>
</html>