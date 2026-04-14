<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-[#B8860B] tracking-tight uppercase">
                Koleksi Perhiasan Eksklusif
            </h2>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('admin.products.create') }}"
                   class="bg-[#B8860B] hover:bg-[#9A7009] text-white px-6 py-2 rounded-full text-xs font-bold transition">
                    + TAMBAH PRODUK
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-[#FAF9F6]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($products as $item)

                <div class="group bg-white rounded-[2rem] shadow-sm border border-[#D4AF37]/10 overflow-hidden hover:shadow-xl transition-all duration-500">

                    {{-- Foto Produk --}}
                    <div class="relative aspect-square overflow-hidden bg-gray-100">
                        @if($item->gambar)
                            <img src="{{ asset('storage/products/' . $item->gambar) }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400 italic text-xs">
                                No Image
                            </div>
                        @endif

                        {{-- Badge --}}
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            @if($item->is_new)
                                <span class="bg-black/70 text-white text-[10px] px-3 py-1 rounded-full font-bold uppercase tracking-widest">
                                    New Arrival
                                </span>
                            @endif

                            @if($item->stok <= 0)
                                <span class="bg-red-500 text-white text-[10px] px-3 py-1 rounded-full font-bold uppercase tracking-widest">
                                    Sold Out
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Info Produk --}}
                    <div class="p-6">
                        <p class="text-[10px] text-[#B8860B] font-bold uppercase tracking-[0.2em] mb-1">
                            {{ $item->category->name ?? 'Fine Jewelry' }}
                        </p>

                        <h3 class="font-bold text-gray-800 text-lg mb-2 truncate">
                            {{ $item->nama }}
                        </h3>

                        <div class="flex justify-between items-baseline mb-4">
                            <span class="text-[#B8860B] font-extrabold text-xl">
                                Rp {{ number_format($item->harga_final,0,',','.') }}
                            </span>

                            <span class="text-[10px] text-gray-400 font-medium">
                                {{ $item->berat }}gr / {{ $item->karat }}K
                            </span>
                        </div>

                        <a href="{{ route('products.show', $item->id) }}"
                           class="block w-full text-center py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all
                           {{ $item->stok > 0 
                                ? 'bg-[#B8860B] text-white hover:bg-[#9A7009] shadow-lg shadow-[#B8860B]/20' 
                                : 'bg-gray-100 text-gray-400 cursor-not-allowed' }}">
                            {{ $item->stok > 0 ? 'Lihat Detail' : 'Stok Habis' }}
                        </a>
                    </div>

                </div>

                @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-gray-400 italic uppercase tracking-widest">
                        Belum ada koleksi yang tersedia.
                    </p>
                </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>

        </div>
    </div>
</x-app-layout>