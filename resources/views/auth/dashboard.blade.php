<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Toko Emas
        </h2>
    </x-slot>

    <div class="py-6 px-6">

        {{-- KARTU RINGKASAN --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-500">Total Produk</h3>
                <p class="text-3xl font-bold">{{ $totalProducts }}</p>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-500">Total Order</h3>
                <p class="text-3xl font-bold">{{ $totalOrders }}</p>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-500">Total Pendapatan</h3>
                <p class="text-3xl font-bold text-green-600">
                    Rp {{ number_format($totalIncome,0,',','.') }}
                </p>
            </div>
        </div>

        {{-- ORDER TERBARU --}}
        <div class="bg-white p-6 rounded shadow mb-6">
            <h3 class="text-lg font-semibold mb-4">Order Terbaru</h3>
            <table class="w-full text-left border">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-2">ID</th>
                        <th class="p-2">User</th>
                        <th class="p-2">Total</th>
                        <th class="p-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestOrders as $order)
                    <tr class="border-b">
                        <td class="p-2">#{{ $order->id }}</td>
                        <td class="p-2">{{ $order->user->name ?? '-' }}</td>
                        <td class="p-2">Rp {{ number_format($order->total,0,',','.') }}</td>
                        <td class="p-2">{{ $order->status }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-2 text-center text-gray-500">Belum ada order</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PRODUK TERBARU --}}
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold mb-4">Produk Terbaru</h3>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                @forelse($latestProducts as $product)
                <div class="border p-3 rounded text-center">
                    @if($product->gambar)
                        <img src="{{ asset('storage/products/'.$product->gambar) }}" class="h-24 mx-auto mb-2">
                    @endif
                    <p class="font-semibold">{{ $product->nama }}</p>
                    <p class="text-sm text-gray-500">
                        Rp {{ number_format($product->harga,0,',','.') }}
                    </p>
                </div>
                @empty
                <p class="text-gray-500">Belum ada produk</p>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
