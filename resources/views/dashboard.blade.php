<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard UMKM-Core') }}
        </h2>
    </x-slot>

    @if (auth()->user()->email === 'admin@umkm.com')

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">🏢 Mall UMKM-Core (Super Admin)</h3>
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">Mode
                            Admin</span>
                    </div>

                    @php
                        $allShops = \App\Models\Shop::all();
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($allShops as $toko)
                            <div class="border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition">
                                <h4 class="font-bold text-xl text-blue-600 mb-1">{{ $toko->name }}</h4>
                                <p class="text-sm text-gray-500 mb-2">📞 WA: {{ $toko->whatsapp ?? 'Belum diisi' }}</p>

                                @php
                                    $jumlahProduk = \App\Models\Product::where('shop_id', $toko->id)->count();
                                @endphp
                                <p class="text-sm text-gray-700 mb-4">📦 Total Produk: <span
                                        class="font-bold">{{ $jumlahProduk }} item</span></p>

                                <a href="/catalog/{{ $toko->id }}" target="_blank"
                                    class="bg-gray-50 text-blue-600 border border-blue-200 font-bold px-4 py-2 rounded-lg text-sm block text-center hover:bg-blue-600 hover:text-white transition">
                                    👁️ Buka Katalog Toko
                                </a>
                            </div>
                        @endforeach
                    </div>

                    @if ($allShops->count() == 0)
                        <div class="text-center py-10 bg-gray-50 rounded-lg mt-4">
                            <p class="text-gray-500">Belum ada toko UMKM yang mendaftar di sistem ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        @php
            $myShop = \App\Models\Shop::where('user_id', auth()->id())->first();
            $myProducts = $myShop ? \App\Models\Product::where('shop_id', $myShop->id)->get() : [];
        @endphp

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
                    @if (!$myShop)
                        <h3 class="text-xl font-bold mb-4 text-gray-800">Langkah 1: Bikin Tokomu Dulu 🚀</h3>
                        <form action="/shop" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Toko</label>
                                    <input type="text" name="name"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Misal: Warkop Siti" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">No WhatsApp (Mulai
                                        dengan 62)</label>
                                    <input type="text" name="whatsapp"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Misal: 62812345678" required>
                                </div>
                            </div>
                            <button type="submit"
                                class="bg-blue-600 text-white font-bold px-6 py-2 rounded-md hover:bg-blue-700 transition">Simpan
                                Toko</button>
                        </form>
                    @else
                        <div class="flex flex-col md:flex-row justify-between items-center">
                            <div class="mb-4 md:mb-0">
                                <h3 class="text-2xl font-bold text-gray-800">Toko: {{ $myShop->name }}</h3>
                                <p class="text-gray-600">📞 WhatsApp: {{ $myShop->whatsapp }}</p>
                            </div>
                            <a href="/catalog/{{ $myShop->slug }}" target="_blank"
                                class="bg-green-500 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-600 transition shadow-md">
                                🌐 Buka Katalog Publik
                            </a>
                        </div>
                    @endif
                </div>

                @if ($myShop)
                    <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
                        <h3 class="text-xl font-bold mb-4 text-gray-800">Tambah Produk Baru 📦</h3>
                        <form action="/product" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                                    <input type="text" name="name"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                    <input type="number" name="price"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat
                                    (Opsional)</label>
                                <textarea name="description" rows="2"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                            <button type="submit"
                                class="bg-gray-800 text-white font-bold px-6 py-2 rounded-md hover:bg-black transition">Tambah
                                Produk</button>
                        </form>
                    </div>

                    <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
                        <h3 class="text-xl font-bold mb-4 text-gray-800">Etalase Produkmu ({{ $myProducts->count() }}
                            item)</h3>

                        @if ($myProducts->count() == 0)
                            <div class="bg-yellow-50 text-yellow-700 p-4 rounded-md text-center">
                                Belum ada produk. Yuk tambah produk pertamamu di atas!
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @foreach ($myProducts as $p)
                                    <div class="border rounded-lg p-4 bg-gray-50 relative">
                                        <h4 class="font-bold text-gray-800 text-lg">{{ $p->name }}</h4>
                                        <p class="text-blue-600 font-extrabold mb-2">Rp
                                            {{ number_format($p->price, 0, ',', '.') }}</p>
                                        <p class="text-sm text-gray-500">{{ $p->description ?? 'Tidak ada deskripsi' }}
                                        </p>
                                        <div class="flex gap-2 mt-4 pt-3 border-t border-gray-200">
                                            <a href="{{ route('product.edit', $p->id) }}"
                                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm font-bold shadow-sm transition w-full text-center">
                                                ✏️ Edit
                                            </a>

                                            <form action="{{ route('product.destroy', $p->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini secara permanen?');"
                                                class="w-full">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm font-bold shadow-sm transition w-full">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

            </div>
        </div>
    @endif
</x-app-layout>
