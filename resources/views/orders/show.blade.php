<style>
@media print {
    body, html {
        background: white !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .min-h-screen {
        background: white !important;
        min-height: auto !important;
    }
    .bg-white\/80 {
        background: white !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        padding: 20px !important;
    }
    nav, header {
        display: none !important;
    }
    main {
        padding: 0 !important;
    }
    .max-w-7xl, .max-w-4xl {
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .bg-gradient-to-br {
        background: white !important;
    }
    .backdrop-blur-md {
        backdrop-filter: none !important;
    }
}
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center print:hidden">
            <h2 class="text-2xl font-bold text-gray-800">Invoice Pesanan</h2>
            <button onclick="window.print()" class="px-5 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition shadow-sm flex items-center gap-2 text-sm font-medium">
                🖨️ Cetak Invoice
            </button>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen print:py-0 print:bg-white">
        <div class="max-w-4xl mx-auto">
            
            <div class="bg-white shadow-xl rounded-2xl p-10 border border-gray-100 print:shadow-none print:border-none print:p-0">
                
                {{-- Header Invoice --}}
                <div class="flex justify-between items-start border-b border-gray-200 pb-8 mb-8">
                    <div>
                        <h1 class="text-3xl font-extrabold text-indigo-600 tracking-tight">{{ env('SHOP_NAME', 'Toko Emas Kokoh') }}</h1>
                        <p class="text-sm text-gray-500 mt-1">{{ env('SHOP_ADDRESS', 'Jl. Merdeka No. 123') }}<br>{{ env('SHOP_CITY', 'Jakarta') }}, {{ env('SHOP_PROVINCE', 'Indonesia') }} {{ env('SHOP_POSTAL_CODE', '12345') }}</p>
                    </div>
                    <div class="text-right">
                        <h2 class="text-2xl font-bold text-gray-800 uppercase tracking-widest">Invoice</h2>
                        <p class="text-gray-500 mt-1">#INV-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                {{-- Info Pelanggan & Pesanan --}}
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-semibold tracking-wider mb-2">Ditagihkan Kepada:</p>
                        <h3 class="text-lg font-bold text-gray-800">{{ $order->user->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $order->user->email }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400 uppercase font-semibold tracking-wider mb-2">Detail Pesanan:</p>
                        <table class="w-full text-sm text-right">
                            <tr>
                                <td class="text-gray-500 pr-3">Tanggal Order:</td>
                                <td class="font-medium text-gray-800">{{ $order->created_at->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-gray-500 pr-3">Status:</td>
                                <td class="font-medium text-gray-800 uppercase">{{ $order->status }}</td>
                            </tr>
                            @if($order->resi)
                            <tr>
                                <td class="text-gray-500 pr-3">No. Resi:</td>
                                <td class="font-medium text-gray-800">{{ $order->resi }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                {{-- Tabel Item --}}
                <div class="overflow-hidden border border-gray-200 rounded-xl mb-8">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 font-semibold border-b border-gray-200 uppercase text-xs">
                            <tr>
                                <th class="p-4">Deskripsi Produk</th>
                                <th class="p-4 text-center">Harga Satuan</th>
                                <th class="p-4 text-center">Qty</th>
                                <th class="p-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($order->items as $item)
                            <tr>
                                <td class="p-4 text-gray-800 font-medium">{{ $item->product_name }}</td>
                                <td class="p-4 text-center text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="p-4 text-center text-gray-800">{{ $item->qty }}</td>
                                <td class="p-4 text-right font-semibold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-400">Tidak ada item di dalam pesanan ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

{{-- Kalkulasi Total --}}
<div class="flex flex-col items-end mb-12">
    <div class="w-1/2 lg:w-1/3">
        <div class="flex justify-between py-2 border-b border-gray-100">
            <span class="text-gray-600">Subtotal Barang</span>
            <span class="font-medium text-gray-800">Rp {{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between py-2 border-b border-gray-100">
            <span class="text-gray-600">Ongkos Kirim</span>
            <span class="font-medium text-gray-800">Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between py-3 mt-2 border-t-2 border-gray-800">
            <span class="text-lg font-bold text-gray-800">Total Akhir</span>
            <span class="text-xl font-bold text-indigo-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- TOMBOL SELESAIKAN PESANAN (Tampil hanya untuk Customer jika barang sudah dikirim) --}}
    @if(auth()->user()->role !== 'admin' && $order->status === 'dikirim')
        <div class="mt-6 print:hidden">
            <form action="{{ route('orders.complete', $order->id) }}" method="POST" onsubmit="return confirm('Konfirmasi: Barang sudah diterima dengan baik?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-8 py-3 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 shadow-lg transition transform hover:scale-105 flex items-center gap-2">
                    ✅ Pesanan Diterima & Selesai
                </button>
            </form>
        </div>
    @endif
</div>

                {{-- Footer / Catatan --}}
                <div class="border-t border-gray-200 pt-8">
                    <h4 class="text-sm font-semibold text-gray-800 mb-2">Catatan:</h4>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Terima kasih telah berbelanja di {{ env('SHOP_NAME', 'Toko Emas Kokoh') }}. Jika Anda memiliki pertanyaan terkait invoice ini, silakan hubungi tim dukungan kami di {{ env('SHOP_EMAIL', 'support@tokokamu.com') }} atau hubungi {{ env('SHOP_PHONE', '+62-812-3456-7890') }}.
                    </p>
                </div>

            </div>
            
            {{-- Tombol Kembali (Disembunyikan saat dicetak) --}}
            <div class="mt-6 print:hidden flex justify-center">
                <a href="{{ route('orders.show', $order->id) }}" class="text-sm text-gray-500 hover:text-gray-800 transition underline">
                    ← Kembali ke Detail Pesanan
                </a>
            </div>

        </div>
    </div>
</x-app-layout>