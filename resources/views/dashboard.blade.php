<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 flex items-center gap-2">
                <span class="bg-gradient-to-r from-[#B8860B] to-[#D4AF37] bg-clip-text text-transparent">
                    DASHBOARD
                </span>
                <span class="text-sm font-normal text-gray-400 px-3 py-1 bg-gray-100 rounded-full">
                    {{ now()->format('d F Y') }}
                </span>
            </h2>
        </div>
    </x-slot>

    <div class="py-8">

        <!-- HEADER BUTTON -->
        <div class="flex justify-end gap-3 mb-8">
            <a href="{{ route('admin.products.create') }}"
               class="px-6 py-2.5 bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-white text-sm font-bold rounded-full shadow-lg hover:scale-105 transition-all">
                + TAMBAH PRODUK
            </a>

            <a href="{{ route('orders.index') }}"
               class="px-6 py-2.5 bg-white border-2 border-[#D4AF37] text-[#B8860B] text-sm font-bold rounded-full hover:bg-[#FFF9E6] transition-all">
                PESANAN
            </a>
        </div>

        <!-- HARGA EMAS -->
        <div class="bg-gradient-to-r from-[#1C1C1C] to-[#2A2A2A] rounded-2xl shadow-xl mb-8 p-6">

            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-300 text-xs uppercase tracking-wider">
                        Harga Emas Hari Ini
                    </p>

                    <p class="text-white text-3xl font-bold">
                        Rp {{ number_format($goldPrice,0,',','.') }}
                    </p>
                </div>

                <div class="text-gray-300 text-sm text-right">
                    <span class="block text-xs">Update</span>
                    <span class="font-semibold">
                        {{ now()->format('H:i') }} WIB
                    </span>
                </div>
            </div>

            @if(auth()->user()->role === 'admin')

                @if(session('success'))
                    <div class="mt-4 p-3 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.update.gold') }}"
                      method="POST"
                      class="mt-4 flex gap-3">
                    @csrf

                    <input type="number"
                           name="gold_price"
                           step="0.01"
                           value="{{ $goldPrice ?? '' }}"
                           class="px-4 py-2 rounded-lg border w-64"
                           placeholder="Masukkan harga emas">

                    <button type="submit"
                            class="px-5 py-2 bg-[#D4AF37] text-white rounded-lg hover:bg-[#B8860B] transition">
                        Update
                    </button>
                </form>

            @endif
        </div>

        <!-- STAT CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

            <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-[#D4AF37]">
                <p class="text-sm text-gray-500">Total Produk</p>
                <p class="text-3xl font-black">{{ $totalProducts ?? 0 }}</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-[#D4AF37]">
                <p class="text-sm text-gray-500">Total Pesanan</p>
                <p class="text-3xl font-black">{{ $totalOrders ?? 0 }}</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-[#D4AF37]">
                <p class="text-sm text-gray-500">Jumlah Pembeli</p>
                <p class="text-3xl font-black">{{ $totalUsers ?? 0 }}</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-[#D4AF37]">
                <p class="text-sm text-gray-500">Pendapatan</p>
                <p class="text-2xl font-black text-[#B8860B]">
                    Rp {{ number_format($totalIncome ?? 0,0,',','.') }}
                </p>
            </div>

        </div>

        <!-- PESANAN TERBARU -->
        <div class="bg-white rounded-2xl shadow-lg mb-8">
            <div class="px-6 py-4 border-b bg-gray-50 flex justify-between">
                <h3 class="font-bold">Pesanan Terbaru</h3>
                <a href="{{ route('orders.index') }}"
                   class="text-xs text-[#B8860B] font-bold">
                    Lihat Semua →
                </a>
            </div>

            <div class="p-6 space-y-4">
                @forelse($latestOrders ?? [] as $order)
                    <div class="flex justify-between items-center bg-gray-50 p-4 rounded-xl">
                        <div>
                            <p class="font-semibold">#{{ $order->id }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $order->user->name ?? 'Guest' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-[#B8860B]">
                                Rp {{ number_format($order->total ?? 0,0,',','.') }}
                            </p>
                            <span class="text-xs px-3 py-1 bg-gray-200 rounded-full">
                                {{ strtoupper($order->status ?? 'PENDING') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-400 py-6">
                        Belum ada pesanan.
                    </p>
                @endforelse
            </div>
        </div>

    </div>

</x-app-layout>