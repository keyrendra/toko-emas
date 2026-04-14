<x-app-layout>
<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        Detail Order
    </h2>
</x-slot>
<div class="container mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row gap-10">
        <div class="md:w-1/2">
            <div class="rounded-xl overflow-hidden shadow-lg">
                <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama }}" class="w-full object-cover">
            </div>
        </div>

        <div class="md:w-1/2">
            @if($product->is_featured)
                <span class="text-indigo-600 font-semibold tracking-widest text-xs uppercase">Edisi Spesial</span>
            @endif
            <h1 class="text-4xl font-bold text-gray-900 mt-2 mb-4">{{ $product->nama }}</h1>
            
            <div class="flex items-center gap-4 mb-6">
                <span class="text-3xl font-bold text-indigo-600">Rp {{ number_format($product->harga_final, 0, ',', '.') }}</span>
                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-sm">Stok: {{ $product->stok }}</span>
            </div>

            <div class="border-t border-b border-gray-100 py-6 mb-6">
                <h3 class="text-sm font-medium text-gray-900 mb-4">Spesifikasi Produk:</h3>
                <ul class="grid grid-cols-2 gap-y-3 text-sm text-gray-600">
                    <li><span class="font-semibold text-gray-900">Karat:</span> {{ $product->karat }}K</li>
                    <li><span class="font-semibold text-gray-900">Berat:</span> {{ $product->berat }} Gram</li>
                    <li><span class="font-semibold text-gray-900">Kategori:</span> {{ $product->category->name ?? '-' }}</li>
                </ul>
            </div>

            <div class="mb-8">
                <h3 class="text-sm font-medium text-gray-900 mb-2">Deskripsi:</h3>
                <p class="text-gray-600 leading-relaxed italic">
                    {{ $product->deskripsi }}
                </p>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="flex gap-4">
                    <input type="number" name="qty" value="1" min="1" max="{{ $product->stok }}" 
                           class="w-20 border rounded-lg px-3 focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="submit" 
                            class="flex-1 bg-indigo-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                        Tambah ke Keranjang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</x-app-layout>
