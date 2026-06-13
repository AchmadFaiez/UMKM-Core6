<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shop->name }} - Official Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased font-sans flex flex-col min-h-screen text-gray-800" style="background-color: {{ $shop->bg_color }};">

    @php
        $nomorHp = preg_replace('/^0/', '62', $shop->phone_number);
    @endphp

    <nav class="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-4 py-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-xl shadow-md">
                    {{ substr($shop->name, 0, 1) }}
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-bold tracking-wide text-gray-900">{{ $shop->name }}</h1>
                    <p class="text-xs text-gray-500">{{ $shop->description ?? 'Official Store' }}</p>
                </div>
            </div>
            <div>
                <a href="https://wa.me/{{ $nomorHp }}" target="_blank" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded text-xs sm:text-sm font-semibold transition shadow-sm">
                    💬 Chat Admin
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-6xl mx-auto px-4 py-8 sm:px-6 lg:px-8 w-full">
        
        @if($shop->products->count() > 0)
            
            @php
                // Pisahkan 8 teratas untuk grid foto, sisanya untuk list
                $topProducts = $shop->products->take(8);
                $otherProducts = $shop->products->skip(8);
            @endphp

            <!-- BAGIAN 1: NEW ARRIVALS (8 PRODUK TERATAS DENGAN FOTO) -->
            <div class="mb-12">
                <div class="flex justify-between items-end mb-6 border-b border-gray-200/60 pb-2">
                    <h2 class="text-xl sm:text-2xl font-serif font-bold text-gray-800">New Arrivals</h2>
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-widest">{{ $topProducts->count() }} Featured</span>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($topProducts as $product)
                        <div class="bg-white group rounded border border-gray-100 hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">
                            
                            <div class="relative w-full pt-[125%] bg-gray-50 overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                @else
                                    <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-300">
                                        <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-[10px] uppercase tracking-wider">No Image</span>
                                    </div>
                                @endif
                                
                                @php
                                    $waText = "Halo kak, saya mau order produk ini:%0A%0A*Nama Produk:* " . $product->name . "%0A*Harga:* Rp " . number_format($product->price, 0, ',', '.') . "%0A%0AApakah masih tersedia?";
                                @endphp

                                <a href="https://wa.me/{{ $nomorHp }}?text={{ $waText }}" target="_blank" class="absolute bottom-0 left-0 right-0 bg-gray-900/90 backdrop-blur-sm text-white text-center py-3 font-semibold text-xs sm:text-sm translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                    + Beli Sekarang
                                </a>
                            </div>

                            <div class="p-4 flex flex-col flex-grow justify-between">
                                <div>
                                    <h3 class="font-medium text-gray-900 text-sm sm:text-base line-clamp-2 leading-tight">{{ $product->name }}</h3>
                                    <p class="text-xs text-gray-500 mt-2 line-clamp-1">{{ $product->description }}</p>
                                </div>
                                <div class="mt-4 font-bold text-gray-900 text-base sm:text-lg">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- BAGIAN 2: MORE COLLECTION (PRODUK KE-9 DST TANPA FOTO) -->
            @if($otherProducts->count() > 0)
                <div class="mb-8">
                    <div class="flex justify-between items-end mb-6 border-b border-gray-200/60 pb-2">
                        <h2 class="text-lg sm:text-xl font-serif font-bold text-gray-800">More Collection</h2>
                        <span class="text-xs font-medium text-gray-500 uppercase tracking-widest">{{ $otherProducts->count() }} Items</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($otherProducts as $product)
                            <div class="bg-white/80 backdrop-blur-sm border border-gray-200 p-4 rounded hover:border-gray-900 transition-colors flex justify-between items-center gap-4 group">
                                <div class="flex-grow">
                                    <h3 class="font-medium text-gray-900 text-sm sm:text-base">{{ $product->name }}</h3>
                                    <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ $product->description }}</p>
                                </div>
                                
                                <div class="flex items-center gap-4 shrink-0 border-l border-gray-100 pl-4">
                                    <span class="font-bold text-gray-900 whitespace-nowrap">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    
                                    @php
                                        $waText = "Halo kak, saya mau order produk ini:%0A%0A*Nama Produk:* " . $product->name . "%0A*Harga:* Rp " . number_format($product->price, 0, ',', '.') . "%0A%0AApakah masih tersedia?";
                                    @endphp
                                    
                                    <a href="https://wa.me/{{ $nomorHp }}?text={{ $waText }}" target="_blank" class="w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-600 rounded hover:bg-gray-900 hover:text-white transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        @else
            <div class="text-center py-24 bg-white/50 backdrop-blur-sm rounded-lg border border-dashed border-gray-300 mt-8">
                <p class="text-gray-400 text-lg font-serif">Koleksi produk belum tersedia.</p>
            </div>
        @endif

    </main>

    <footer class="mt-auto py-6 border-t border-gray-200/50 text-center">
        <p class="text-xs text-gray-500">© 2026 {{ $shop->name }}. Diberdayakan oleh <span class="font-bold text-gray-900">UMKM-Core</span>.</p>
    </footer>

</body>
</html>