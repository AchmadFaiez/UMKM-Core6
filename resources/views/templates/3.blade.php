<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan {{ $shop->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased font-sans flex flex-col min-h-screen text-slate-800" style="background-color: {{ $shop->bg_color }};">

    @php
        $nomorHp = preg_replace('/^0/', '62', $shop->phone_number);
    @endphp

    <header class="bg-blue-600 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold">{{ $shop->name }}</h1>
                <p class="text-blue-100 text-xs sm:text-sm mt-1">{{ $shop->description ?? 'Pusat Layanan & Servis Profesional' }}</p>
            </div>
            
            <a href="https://wa.me/{{ $nomorHp }}" target="_blank" class="bg-white text-blue-600 hover:bg-blue-50 px-4 py-2 rounded-full font-bold text-sm shadow transition flex items-center gap-2">
                <span>📞</span> <span class="hidden sm:inline">Konsultasi</span>
            </a>
        </div>
    </header>

    <main class="flex-grow max-w-5xl mx-auto px-4 py-8 sm:px-6 w-full">
        
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-slate-200 text-center">
            <h2 class="text-2xl font-bold text-slate-800 mb-2">Daftar Layanan & Harga</h2>
            <p class="text-slate-500 text-sm">Pilih layanan yang Anda butuhkan, dan hubungi kami untuk estimasi perbaikan atau konsultasi lebih lanjut.</p>
        </div>

        @if($shop->products->count() > 0)
            
            @php
                // Pisahkan 8 layanan utama (dengan foto) dan sisanya (tanpa foto)
                $topProducts = $shop->products->take(8);
                $otherProducts = $shop->products->skip(8);
            @endphp

            <div class="mb-10">
                <h3 class="text-lg font-bold text-slate-800 mb-4 border-l-4 border-blue-600 pl-3">
                    Layanan Unggulan
                </h3>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($topProducts as $product)
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                            
                            <div class="h-32 sm:h-40 bg-slate-100 relative overflow-hidden flex items-center justify-center border-b border-slate-200">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-5xl opacity-50">🔧</span>
                                @endif
                            </div>

                            <div class="p-4 flex flex-col flex-grow justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm sm:text-base line-clamp-2">{{ $product->name }}</h4>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $product->description }}</p>
                                </div>
                                
                                <div class="mt-4">
                                    <div class="text-blue-600 font-extrabold text-sm sm:text-base mb-3">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>
                                    
                                    @php
                                        $waText = "Halo kak, saya mau tanya soal layanan ini:%0A%0A*Layanan:* " . $product->name . "%0A*Estimasi Harga:* Rp " . number_format($product->price, 0, ',', '.') . "%0A%0A[Tulis keluhan / merk HP / kendaraan Anda di sini...]";
                                    @endphp
                                    
                                    <a href="https://wa.me/{{ $nomorHp }}?text={{ $waText }}" target="_blank" class="block w-full bg-slate-800 hover:bg-slate-900 text-white text-center py-2 sm:py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition">
                                        Tanya WA
                                    </a>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>

            @if($otherProducts->count() > 0)
                <div>
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-l-4 border-slate-400 pl-3">
                        Daftar Layanan Lainnya
                    </h3>
                    
                    <div class="space-y-2.5">
                        @foreach($otherProducts as $product)
                            <div class="bg-white rounded-lg border border-slate-200 p-3 sm:p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 hover:bg-slate-50 transition">
                                
                                <div class="flex-grow w-full">
                                    <h4 class="font-bold text-slate-800 text-sm sm:text-base">{{ $product->name }}</h4>
                                    @if($product->description)
                                        <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $product->description }}</p>
                                    @endif
                                </div>

                                <div class="w-full sm:w-auto flex items-center justify-between sm:justify-end gap-4 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                    <span class="font-bold text-blue-600 whitespace-nowrap text-sm sm:text-base">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    
                                    @php
                                        $waText = "Halo kak, saya mau tanya soal layanan ini:%0A%0A*Layanan:* " . $product->name . "%0A*Estimasi Harga:* Rp " . number_format($product->price, 0, ',', '.') . "%0A%0A[Tulis keluhan Anda di sini...]";
                                    @endphp
                                    
                                    <a href="https://wa.me/{{ $nomorHp }}?text={{ $waText }}" target="_blank" class="bg-blue-100 text-blue-700 hover:bg-blue-600 hover:text-white px-4 py-1.5 rounded-md text-xs sm:text-sm font-bold transition whitespace-nowrap">
                                        Tanya
                                    </a>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        @else
            <div class="text-center py-20 bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="text-5xl mb-4">🛠️</div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Belum Ada Layanan</h3>
                <p class="text-slate-500">Daftar jasa dan layanan belum ditambahkan oleh pemilik.</p>
            </div>
        @endif

    </main>

    <footer class="bg-slate-900 text-slate-400 py-6 text-center text-sm mt-auto">
        <p>© 2026 {{ $shop->name }}. Sistem oleh <span class="text-white font-bold">UMKM-Core</span>.</p>
    </footer>

</body>
</html>