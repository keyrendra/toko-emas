<x-app-layout>
    <x-slot name="header">Panel Ekspedisi — Daftar Pengiriman</x-slot>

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

        {{-- STATS --}}
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 text-center">
                <p class="text-xs text-blue-500 font-semibold uppercase tracking-widest mb-1">Siap Dikirim</p>
                <p class="text-3xl font-bold text-blue-700">
                    {{ $orders->where('status','diproses')->count() }}
                </p>
            </div>
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 text-center">
                <p class="text-xs text-yellow-600 font-semibold uppercase tracking-widest mb-1">Sedang Dikirim</p>
                <p class="text-3xl font-bold text-yellow-700">
                    {{ $orders->where('status','dikirim')->count() }}
                </p>
            </div>
        </div>

        {{-- TAB FILTER --}}
        @php
            $filter = request('status', 'semua');
            $filtered = match($filter) {
                'diproses' => $orders->where('status','diproses'),
                'dikirim'  => $orders->where('status','dikirim'),
                default    => $orders,
            };
        @endphp

        <div class="flex gap-2 flex-wrap">
            @foreach(['semua' => 'Semua', 'diproses' => 'Siap Dikirim', 'dikirim' => 'Sedang Dikirim'] as $val => $label)
                <a href="?status={{ $val }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold border transition
                   {{ $filter === $val 
                       ? 'bg-[#D4AF37] text-white border-[#B8860B] shadow' 
                       : 'bg-white text-gray-500 border-gray-200 hover:border-[#D4AF37]' }}">
                    {{ $label }}
                    <span class="ml-1 text-xs opacity-70">
                        ({{ match($val) {
                            'diproses' => $orders->where('status','diproses')->count(),
                            'dikirim'  => $orders->where('status','dikirim')->count(),
                            default    => $orders->count()
                        } }})
                    </span>
                </a>
            @endforeach
        </div>

        {{-- TABLE --}}
        @if($filtered->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/>
                </svg>
                <p class="font-medium">Tidak ada pesanan</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-[#D4AF37]/20">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-[#FDF6E3]">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold text-[#B8860B] uppercase tracking-wider">ID</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-[#B8860B] uppercase tracking-wider">Pelanggan</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-[#B8860B] uppercase tracking-wider">Alamat</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-[#B8860B] uppercase tracking-wider">Total</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-[#B8860B] uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-[#B8860B] uppercase tracking-wider">No. Resi</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-[#B8860B] uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($filtered as $order)
                        <tr class="hover:bg-yellow-50/40 transition">
                            {{-- ID --}}
                            <td class="px-5 py-4 text-sm font-mono text-gray-500">#{{ $order->id }}</td>

                            {{-- Pelanggan --}}
                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-gray-800">{{ $order->user->name ?? '-' }}</p>
                                <p class="text-xs text-gray-400">{{ $order->user->email ?? '' }}</p>
                                <p class="text-xs text-gray-400">{{ $order->phone }}</p>
                            </td>

                            {{-- Alamat --}}
                            <td class="px-5 py-4 text-sm text-gray-600 max-w-[200px]">
                                <p>{{ $order->address_detail }}</p>
                                @if($order->regency)
                                    <p class="text-xs text-gray-400">{{ $order->regency->name ?? '' }}, {{ $order->province->name ?? '' }}</p>
                                @endif
                            </td>

                            {{-- Total --}}
                            <td class="px-5 py-4 text-sm font-bold text-gray-800">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">
                                @php
                                    $badgeClass = match($order->status) {
                                        'diproses'   => 'bg-blue-100 text-blue-700 border border-blue-200',
                                        'dikirim'    => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
                                        'selesai'    => 'bg-green-100 text-green-700 border border-green-200',
                                        default      => 'bg-gray-100 text-gray-600 border border-gray-200',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            {{-- Resi --}}
                            <td class="px-5 py-4 text-sm font-mono text-gray-700">
                                {{ $order->resi ?? '-' }}
                            </td>

                            {{-- AKSI --}}
                            <td class="px-5 py-4">
                                <a href="{{ route('ekspedisi.orders') }}?detail={{ $order->id }}"
                                   class="inline-flex items-center gap-1 text-xs text-[#B8860B] hover:underline font-semibold">
                                    Detail
                                </a>
                            </td>
                        </tr>

                        {{-- INLINE FORM untuk input resi (status diproses) --}}
                        @if($order->status === 'diproses')
                        <tr class="bg-blue-50/60">
                            <td colspan="7" class="px-5 py-3">
                                <form action="{{ route('ekspedisi.kirim', $order->id) }}" method="POST" 
                                      class="flex items-center gap-3 flex-wrap">
                                    @csrf
                                    <span class="text-xs font-semibold text-blue-600">📦 Input No. Resi untuk Order #{{ $order->id }}:</span>
                                    <input type="text" name="resi" 
                                           placeholder="Contoh: JNE1234567890"
                                           required
                                           class="flex-1 min-w-[200px] border border-blue-300 rounded-lg px-3 py-2 text-sm
                                                  focus:outline-none focus:ring-2 focus:ring-[#D4AF37] bg-white">
                                    <button type="submit"
                                            class="bg-[#D4AF37] hover:bg-[#B8860B] text-white text-sm font-semibold 
                                                   px-5 py-2 rounded-lg transition">
                                        Kirim Sekarang
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endif

                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</x-app-layout>