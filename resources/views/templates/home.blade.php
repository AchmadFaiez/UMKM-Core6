<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di {{ $shop->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .hover-scale { transform: scale(1); transition: transform 0.3s ease-in-out; }
        .hover-scale:hover { transform: scale(1.05); }
    </style>
</head>
<body class="antialiased text-gray-800 flex flex-col min-h-screen bg-gray-100" style="background-color: {{ $shop->bg_color }};">

    <!-- Konten Utama di Tengah Layar -->
    <main class="flex-grow flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        
        <!-- Kotak Kaca (Glassmorphism) biar kelihatan modern -->
        <div class="max-w-2xl w-full text-center space-y-8 bg-white/80 backdrop-blur-md p-10 rounded-3xl shadow-xl border border-white/40">
            
            <!-- Inisial Nama Toko -->
            <div class="mx-auto w-24 h-24 bg-gradient-to-br from-gray-800 to-black text-white rounded-full flex items-center justify-center font-bold text-4xl shadow-lg">
                {{ substr($shop->name, 0, 1) }}
            </div>

            <!-- Info Toko -->
            <div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
                    {{ $shop->name }}
                </h1>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed max-w-xl mx-auto">
                    {{ $shop->description ?? 'Selamat datang di toko resmi kami. Temukan berbagai produk dan layanan terbaik yang kami tawarkan khusus untuk Anda.' }}
                </p>
            </div>

            <!-- Tombol CTA ala HokBen -->
            <div class="pt-4 pb-2">
                <a href="{{ route('shop.catalog', $shop->slug) }}" class="inline-flex items-center justify-center bg-gray-900 hover:bg-black text-white font-bold text-base sm:text-lg px-8 py-4 rounded-full shadow-lg hover:shadow-2xl hover-scale w-full sm:w-auto">
                    <span>🛒 Lihat Daftar Menu & Katalog</span>
                </a>
            </div>

            <!-- Info Kontak -->
            <div class="pt-6 border-t border-gray-200/50 text-sm text-gray-500 font-medium">
                <p>Butuh bantuan? 
                    <a href="https://wa.me/{{ $shop->phone_number }}" target="_blank" class="text-green-600 hover:text-green-700 hover:underline font-bold">
                        Chat Admin via WhatsApp
                    </a>
                </p>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-sm font-medium text-gray-900/60 pb-8">
        © 2026 {{ $shop->name }}. Sistem oleh <span class="font-bold">UMKM-Core</span>.
    </footer>

</body>
</html>