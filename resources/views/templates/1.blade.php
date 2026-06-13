<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shop->name }} - Katalog UMKM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased font-sans flex flex-col min-h-screen" style="background-color: {{ $shop->bg_color }};">

    <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 py-6 sm:px-6 lg:px-8 flex justify-between items-center">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">{{ $shop->name }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $shop->description }}</p>
            </div>
            <div class="hidden sm:block">
                <span class="bg-green-100 text-green-700 font-bold px-4 py-2 rounded-full text-xs flex items-center shadow-sm">
                    <span class="w-2.5 h-2.5 bg-green-500 rounded-full mr-2 animate-pulse"></span> Toko Buka
                </span>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8 w-full">
        <div class="mb-6 flex justify-between items-end border-b border-gray-200 pb-4">
            <h2 class="text-xl font-bold text-gray-800">Katalog Produk</h2>
            <span class="text-sm font-semibold text-gray-500 bg-gray-200 px-3 py-1 rounded-full">{{ $shop->products->count() }} Item</span>
        </div>

        @if($shop->products->count() > 0)
            
            @php
                // SIHIR LARAVEL: Pisahkan 8 teratas dan sisanya
                $topProducts = $shop->products->take(8);
                $otherProducts = $shop->products->skip(8);
            @endphp

            <!-- BAGIAN 1: 8 PRODUK REKOMENDASI (PAKAI FOTO & GRID) -->
            <div class="mb-10">
                <h3 class="text-lg font-extrabold text-gray-800 mb-4 flex items-center gap-2">
                    <span>🌟</span> Rekomendasi Pilihan
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($topProducts as $product)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300 flex flex-col group">
                            <div class="relative overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-40 sm:h-56 object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-40 sm:h-56 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">Tanpa Foto</div>
                                @endif
                            </div>
                            
                            <div class="p-4 sm:p-5 flex-grow flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-gray-900 mb-1 line-clamp-2 text-sm sm:text-base">{{ $product->name }}</h3>
                                    <p class="text-gray-500 text-xs line-clamp-2 mb-3">{{ $product->description }}</p>
                                </div>
                                <div>
                                    <p class="text-blue-600 font-extrabold mb-4 text-base sm:text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    
                                    @php
                                        $nomorHp = preg_replace('/^0/', '62', $shop->phone_number);
                                        $waText = "Halo kak, saya mau pesan produk ini:%0A%0A*Nama Produk:* " . $product->name . "%0A*Harga:* Rp " . number_format($product->price, 0, ',', '.') . "%0A%0AApakah masih tersedia?";
                                    @endphp
                                    
                                    <a href="https://wa.me/{{ $nomorHp }}?text={{ $waText }}" target="_blank" class="block w-full bg-green-500 hover:bg-green-600 text-white text-center font-bold py-2 sm:py-3 px-4 rounded-xl text-xs sm:text-sm shadow-md transition transform hover:-translate-y-1">
                                        🛒 Pesan via WA
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- BAGIAN 2: SISA PRODUK (LIST TANPA FOTO) -->
            @if($otherProducts->count() > 0)
                <div>
                    <h3 class="text-lg font-extrabold text-gray-800 mb-4 flex items-center gap-2">
                        <span>📋</span> Menu Lainnya
                    </h3>
                    <div class="space-y-3">
                        @foreach($otherProducts as $product)
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 hover:border-blue-300 transition">
                                
                                <!-- Nama & Deskripsi Kiri -->
                                <div class="flex-grow w-full">
                                    <h4 class="font-bold text-gray-900 text-base">{{ $product->name }}</h4>
                                    <p class="text-sm text-gray-500 line-clamp-1 mt-1">{{ $product->description }}</p>
                                </div>

                                <!-- Harga & Tombol Kanan -->
                                <div class="w-full sm:w-auto flex justify-between sm:justify-end items-center gap-4 shrink-0 mt-2 sm:mt-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                                    <p class="text-blue-600 font-extrabold whitespace-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    
                                    @php
                                        $nomorHp = preg_replace('/^0/', '62', $shop->phone_number);
                                        $waText = "Halo kak, saya mau pesan produk ini:%0A%0A*Nama Produk:* " . $product->name . "%0A*Harga:* Rp " . number_format($product->price, 0, ',', '.') . "%0A%0AApakah masih tersedia?";
                                    @endphp
                                    
                                    <a href="https://wa.me/{{ $nomorHp }}?text={{ $waText }}" target="_blank" class="bg-green-50 text-green-600 border border-green-200 hover:bg-green-500 hover:text-white px-4 py-2 rounded-lg text-sm font-bold transition shadow-sm whitespace-nowrap">
                                        Pesan
                                    </a>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        @else
            <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm mt-10">
                <div class="text-6xl mb-4">🏪</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Toko Masih Kosong</h3>
                <p class="text-gray-500">Penjual belum menambahkan produk apa pun ke dalam katalog.</p>
            </div>
        @endif
    </main>

    <footer class="py-8 text-center text-gray-400 text-sm bg-white border-t border-gray-100 mt-auto">
        <p>Katalog digital ini diberdayakan oleh <a href="/" class="font-extrabold text-blue-600 hover:underline">UMKM-Core.</a></p>
    </footer>

</body>
</html>