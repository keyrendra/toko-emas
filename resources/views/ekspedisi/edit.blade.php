<x-app-layout>
    <x-slot name="header">
        Detail Pesanan #{{ $order->id }}
    </x-slot>

    <div class="space-y-6">

        {{-- ALERT --}}
        @if(session('success'))
            <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-sm font-medium">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm font-medium">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-9v4a1 1 0 102 0V9a1 1 0 10-2 0zm0-4a1 1 0 112 0 1 1 0 01-2 0z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- STATUS TRACKER --}}
        <div class="bg-[#FDF6E3] border border-[#D4AF37]/30 rounded-xl p-6">
            <h3 class="text-sm font-bold text-[#B8860B] uppercase tracking-widest mb-4">Status Pengiriman</h3>
            <div class="flex items-center gap-2 flex-wrap">
                @php
                    $steps = [
                        'pending'    => ['label' => 'Pending',    'icon' => '🕐'],
                        'dibayar'    => ['label' => 'Dibayar',    'icon' => '💰'],
                        'diproses'   => ['label' => 'Diproses',   'icon' => '⚙️'],
                        'dikirim'    => ['label' => 'Dikirim',    'icon' => '🚚'],
                        'selesai'    => ['label' => 'Selesai',    'icon' => '✅'],
                    ];
                    $statusOrder = array_keys($steps);
                    $currentIndex = array_search($order->status, $statusOrder);
                @endphp

                @foreach($steps as $key => $step)
                    @php $idx = array_search($key, $statusOrder); @endphp
                    <div class="flex items-center gap-1">
                        <div class="flex flex-col items-center">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-base
                                {{ $idx <= $currentIndex 
                                    ? 'bg-[#D4AF37] shadow-md' 
                                    : 'bg-gray-200' }}">
                                {{ $step['icon'] }}
                            </div>
                            <span class="text-[10px] mt-1 font-semibold
                                {{ $idx <= $currentIndex ? 'text-[#B8860B]' : 'text-gray-400' }}">
                                {{ $step['label'] }}
                            </span>
                        </div>
                        @if(!$loop->last)
                            <div class="w-8 h-0.5 mb-4 {{ $idx < $currentIndex ? 'bg-[#D4AF37]' : 'bg-gray-200' }}"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- INFO PELANGGAN --}}
            <div class="bg-white border border-[#D4AF37]/20 rounded-xl p-6 space-y-3">
                <h3 class="text-sm font-bold text-[#B8860B] uppercase tracking-widest border-b border-[#D4AF37]/20 pb-2">
                    Info Pelanggan
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nama</span>
                        <span class="font-semibold text-gray-800">{{ $order->user->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Email</span>
                        <span class="font-semibold text-gray-800">{{ $order->user->email ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">No. HP</span>
                        <span class="font-semibold text-gray-800">{{ $order->phone ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- ALAMAT --}}
            <div class="bg-white border border-[#D4AF37]/20 rounded-xl p-6 space-y-3">
                <h3 class="text-sm font-bold text-[#B8860B] uppercase tracking-widest border-b border-[#D4AF37]/20 pb-2">
                    Alamat Pengiriman
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Provinsi</span>
                        <span class="font-semibold text-gray-800">{{ $order->province->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kab/Kota</span>
                        <span class="font-semibold text-gray-800">{{ $order->regency->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Detail</span>
                        <span class="font-semibold text-gray-800 text-right max-w-[200px]">{{ $order->address_detail }}</span>
                    </div>
                    @if($order->resi)
                    <div class="flex justify-between pt-2 border-t border-gray-100">
                        <span class="text-gray-500">No. Resi</span>
                        <span class="font-bold text-[#B8860B] font-mono">{{ $order->resi }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ITEM PESANAN --}}
        <div class="bg-white border border-[#D4AF37]/20 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D4AF37]/20 bg-[#FDF6E3]">
                <h3 class="text-sm font-bold text-[#B8860B] uppercase tracking-widest">Item Pesanan</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Produk</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Qty</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($order->items as $item)
                    <tr class="hover:bg-yellow-50/30 transition">
                        <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $item->product_name }}</td>
                        <td class="px-6 py-4 text-sm text-center text-gray-600">{{ $item->qty }}</td>
                        <td class="px-6 py-4 text-sm text-right text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-right font-bold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-400 text-sm">Tidak ada item</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-[#FDF6E3]">
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-right text-sm font-bold text-[#B8860B]">TOTAL</td>
                        <td class="px-6 py-4 text-right text-base font-extrabold text-gray-800">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- AKSI --}}
        <div class="flex flex-wrap gap-3">

            {{-- Input Resi (jika status diproses) --}}
            @if($order->status === 'diproses')
            <div class="w-full bg-blue-50 border border-blue-200 rounded-xl p-5">
                <p class="text-sm font-bold text-blue-700 mb-3">📦 Input No. Resi — Kirim Pesanan Ini</p>
                <form action="{{ route('ekspedisi.kirim', $order->id) }}" method="POST" class="flex gap-3 flex-wrap">
                    @csrf
                    <input type="text" name="resi"
                           placeholder="Contoh: JNE1234567890"
                           required
                           class="flex-1 min-w-[200px] border border-blue-300 rounded-lg px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#D4AF37] bg-white">
                    <button type="submit"
                            class="bg-[#D4AF37] hover:bg-[#B8860B] text-white font-bold px-6 py-2.5 rounded-lg transition text-sm">
                        🚚 Kirim Sekarang
                    </button>
                </form>
            </div>
            @endif

            {{-- Konfirmasi Selesai (jika status dikirim) --}}
            @if($order->status === 'dikirim')
            <div class="w-full bg-green-50 border border-green-200 rounded-xl p-5">
                <p class="text-sm font-bold text-green-700 mb-1">✅ Tandai sebagai Selesai</p>
                <p class="text-xs text-green-600 mb-3">Konfirmasi bahwa paket sudah diterima oleh pelanggan.</p>
                <form action="{{ route('ekspedisi.selesai', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                            onclick="return confirm('Yakin tandai pesanan ini sebagai selesai?')"
                            class="bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-2.5 rounded-lg transition text-sm">
                        Tandai Selesai
                    </button>
                </form>
            </div>
            @endif

            {{-- Tombol Kembali --}}
            <a href="{{ route('ekspedisi.orders') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#B8860B] font-semibold transition">
                ← Kembali ke Daftar
            </a>

        </div>

    </div>
</x-app-layout>