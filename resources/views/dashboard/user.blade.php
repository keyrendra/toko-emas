<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(Auth::user()->role === 'user')
                <div class="bg-gradient-to-r from-[#D4AF37] to-[#B8860B] rounded-2xl shadow-lg mb-8 p-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white rounded-full opacity-10 blur-2xl"></div>
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-center">
                        <div>
                            <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2">
                                Selamat datang, {{ Auth::user()->name }}! ✨
                            </h3>
                            <p class="text-white/80 max-w-xl">
                                Pantau terus pesanan emas Anda, kumpulkan koleksi terbaik, dan nikmati pelayanan memuaskan dari Golden System.
                            </p>
                        </div>
                        <div class="mt-6 md:mt-0 flex gap-4">
                            <a href="{{ route('shop.index') }}" class="px-6 py-3 bg-white text-[#B8860B] font-bold rounded-full shadow-md hover:shadow-lg transition">
                                Belanja Lagi
                            </a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 space-y-8">
                        
                        @if($latestActiveOrder)
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                                <div class="flex justify-between items-center mb-6">
                                    <h4 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Lacak Pesanan Terkini
                                    </h4>
                                    <span class="text-sm font-semibold text-[#B8860B]">Order #{{ $latestActiveOrder->id }}</span>
                                </div>

                                <div class="relative">
                                    <div class="overflow-hidden h-2 mb-4 text-xs flex rounded-full bg-gray-100">
                                        @php
                                            $progress = 25; // default pending
                                            if($latestActiveOrder->status == 'dibayar') $progress = 50;
                                            if($latestActiveOrder->status == 'diproses') $progress = 75;
                                            if($latestActiveOrder->status == 'dikirim') $progress = 100;
                                        @endphp
                                        <div style="width: {{ $progress }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-[#D4AF37] to-[#B8860B] transition-all duration-1000"></div>
                                    </div>
                                    <div class="flex justify-between text-xs font-medium text-gray-500">
                                        <span class="{{ $progress >= 25 ? 'text-[#B8860B]' : '' }}">Pending</span>
                                        <span class="{{ $progress >= 50 ? 'text-[#B8860B]' : '' }}">Dibayar</span>
                                        <span class="{{ $progress >= 75 ? 'text-[#B8860B]' : '' }}">Diproses</span>
                                        <span class="{{ $progress >= 100 ? 'text-[#B8860B]' : '' }}">Dikirim</span>
                                    </div>
                                </div>

                                @if($latestActiveOrder->status == 'dikirim' && $latestActiveOrder->resi)
                                    <div class="mt-6 p-4 bg-amber-50 border border-amber-100 rounded-xl flex items-center justify-between">
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase font-semibold">Nomor Resi Pengiriman</p>
                                            <p class="text-lg font-bold text-gray-800 tracking-wider">{{ $latestActiveOrder->resi }}</p>
                                        </div>
                                        <form action="{{ route('orders.confirm', $latestActiveOrder->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" onclick="return confirm('Apakah pesanan sudah benar-benar Anda terima?')" class="px-4 py-2 bg-[#D4AF37] hover:bg-[#B8860B] text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                                Pesanan Diterima
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="bg-amber-50/50 border border-[#D4AF37]/30 rounded-2xl p-6 text-center">
                                <p class="text-gray-600 mb-2">Saat ini Anda tidak memiliki pesanan yang sedang diproses.</p>
                                <a href="{{ route('shop.index') }}" class="text-[#B8860B] font-semibold hover:underline">Mulai belanja perhiasan impian Anda</a>
                            </div>
                        @endif

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                                <h4 class="font-bold text-gray-800">Riwayat Transaksi</h4>
                                <a href="{{ route('orders.index') }}" class="text-sm text-[#B8860B] hover:underline font-medium">Lihat Semua</a>
                            </div>
                            <div class="divide-y divide-gray-100">
                                @forelse($recentOrders as $order)
                                    <div class="p-6 hover:bg-gray-50 transition flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                        <div class="flex gap-4 items-center w-full sm:w-auto">
                                            <div class="h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center text-xl">
                                                🛍️
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800 text-sm">Order #{{ $order->id }}</p>
                                                <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                                @if($order->items->isNotEmpty())
                                                    <p class="text-xs text-gray-600 mt-1 truncate max-w-[200px]">
                                                        {{ $order->items->first()->product_name }} 
                                                        @if($order->items->count() > 1) <span class="text-gray-400">(+{{ $order->items->count() - 1 }} item lainnya)</span> @endif
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right w-full sm:w-auto flex flex-row sm:flex-col justify-between sm:justify-end items-center sm:items-end">
                                            <p class="font-bold text-gray-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                            <span class="inline-flex mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-medium tracking-wide
                                                {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $order->status == 'dibayar' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $order->status == 'diproses' ? 'bg-purple-100 text-purple-800' : '' }}
                                                {{ $order->status == 'dikirim' ? 'bg-indigo-100 text-indigo-800' : '' }}
                                                {{ $order->status == 'selesai' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->status == 'dibatalkan' ? 'bg-red-100 text-red-800' : '' }}">
                                                {{ strtoupper($order->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-8 text-center text-gray-500 text-sm">Belum ada riwayat transaksi.</div>
                                @endforelse
                            </div>
                        </div>

                    </div>

                    <div class="space-y-8">
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 text-center">
                                <div class="w-10 h-10 mx-auto bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mb-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <p class="text-2xl font-bold text-gray-800">{{ $activeOrdersCount }}</p>
                                <p class="text-xs text-gray-500 mt-1">Aktif</p>
                            </div>
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 text-center">
                                <div class="w-10 h-10 mx-auto bg-green-50 text-green-500 rounded-full flex items-center justify-center mb-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <p class="text-2xl font-bold text-gray-800">{{ $completedOrdersCount }}</p>
                                <p class="text-xs text-gray-500 mt-1">Selesai</p>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#D4AF37]/30">
                            <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Info Pasar Emas</h4>
                            <p class="text-2xl font-extrabold text-[#B8860B]">Rp {{ number_format($goldPrice ?? 0, 0, ',', '.') }}<span class="text-sm font-medium text-gray-500"> /gram</span></p>
                            <p class="text-xs text-gray-400 mt-2">*Harga patokan toko saat ini</p>
                        </div>

                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="font-bold text-gray-800 text-sm">Produk Terbaru</h4>
                            </div>
                            <div class="space-y-4">
                                @foreach($recommendedProducts as $prod)
                                    <a href="{{ route('shop.show', $prod->id) }}" class="flex gap-4 group">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                                            @if($prod->gambar)
                                                <img src="{{ asset('storage/products/'.$prod->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" alt="{{ $prod->nama }}">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-300"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path></svg></div>
                                            @endif
                                        </div>
                                        <div class="flex flex-col justify-center">
                                            <p class="text-sm font-bold text-gray-800 group-hover:text-[#B8860B] transition line-clamp-1">{{ $prod->nama }}</p>
                                            <p class="text-xs font-semibold text-[#D4AF37] mt-1">Rp {{ number_format($prod->harga_final, 0, ',', '.') }}</p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
                
                @endif

            </div>
    </div>
</x-app-layout>