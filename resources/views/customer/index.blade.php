<x-app-layout>
<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        Detail Order
    </h2>
</x-slot>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Koleksi Perhiasan Kami</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <a href="{{ route('products.show', $product->id) }}" class="relative block">
                <img src="{{ asset('storage/products/'.$product->gambar) }}" alt="{{ $product->nama }}" class="w-full h-64 object-cover">
                
                <div class="absolute top-2 left-2 flex flex-col gap-1">
                    @if($product->is_new)
                        <span class="bg-green-500 text-white text-xs px-2 py-1 rounded">Baru</span>
                    @endif
                    @if($product->is_best_seller)
                        <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded">Terlaris</span>
                    @endif
                </div>
            </a>

            <div class="p-4">
                <p class="text-sm text-gray-500 mb-1">{{ $product->category->nama ?? 'Tanpa Kategori' }}</p>
                <h2 class="text-lg font-semibold mb-2 truncate">{{ $product->nama }}</h2>
                <div class="flex justify-between items-center mb-4">
                                Rp {{ number_format($product->harga_final,0,',','.') }}
                    <span class="text-xl font-bold text-indigo-600"></span>
                    <span class="text-sm text-gray-400">{{ $product->berat }} gr / {{ $product->karat }}K</span>
                </div>
                
                <a href="{{ route('products.show', $product->id) }}" 
                   class="block w-full text-center bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition">
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>
</x-app-layout>
