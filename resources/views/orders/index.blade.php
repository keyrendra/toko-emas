<x-app-layout>
<x-slot name="header">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Riwayat Pesanan
            </h2>
            <p class="text-sm text-gray-500">
                Kelola dan pantau seluruh transaksi pelanggan
            </p>
        </div>

        <div class="text-sm text-gray-500">
            Total: {{ $orders->total() }} Order
        </div>
    </div>
</x-slot>

<div class="py-10 bg-gray-50 min-h-screen">
<div class="max-w-7xl mx-auto">

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 shadow-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

<div class="overflow-x-auto">
<table class="min-w-full text-sm">

<thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
<tr>
    <th class="px-6 py-4 text-left">Order</th>
    <th class="px-6 py-4 text-left">Pelanggan</th>
    <th class="px-6 py-4 text-left">Tanggal</th>
    <th class="px-6 py-4 text-left">Total</th>
    <th class="px-6 py-4 text-center">Status</th>
    <th class="px-6 py-4 text-center">Aksi</th>
</tr>
</thead>

<tbody class="divide-y divide-gray-100">

@forelse($orders as $o)

@php
$statusColor = [
    'pending' => 'bg-yellow-100 text-yellow-700',
    'dibayar' => 'bg-blue-100 text-blue-700',
    'dikirim' => 'bg-indigo-100 text-indigo-700',
    'selesai' => 'bg-green-100 text-green-700',
    'dibatalkan' => 'bg-red-100 text-red-700'
][$o->status] ?? 'bg-gray-100 text-gray-700';
@endphp

<tr class="hover:bg-gray-50 transition">

<td class="px-6 py-4 font-mono text-gray-700">
    #ORD-{{ str_pad($o->id,5,'0',STR_PAD_LEFT) }}
</td>

<td class="px-6 py-4">
    <div class="font-semibold text-gray-900">
        {{ $o->user->name ?? '-' }}
    </div>
    <div class="text-xs text-gray-500">
        {{ $o->user->email ?? '-' }}
    </div>
</td>

<td class="px-6 py-4 text-gray-600">
    {{ $o->created_at->format('d M Y') }}
</td>

<td class="px-6 py-4 font-semibold text-gray-800">
    Rp {{ number_format($o->total,0,',','.') }}
</td>

<td class="px-6 py-4 text-center">
    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusColor }}">
        {{ strtoupper($o->status) }}
    </span>
</td>

<td class="px-6 py-4 text-center">
    <div class="flex justify-center gap-2">

        <a href="{{ route('orders.show',$o->id) }}"
           class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition text-xs">
            Detail
        </a>

        @if(auth()->user()->role == 'admin')
        <a href="{{ route('orders.edit', $o->id) }}"
           class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition text-xs">
            Edit
        </a>

        <form action="{{ route('orders.destroy',$o->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Hapus order ini?')"
                class="px-3 py-1 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-xs">
                Hapus
            </button>
        </form>
        @endif

    </div>
</td>

</tr>

@empty

<tr>
<td colspan="6" class="text-center py-16 text-gray-400">
    📦 Belum ada data pesanan
</td>
</tr>

@endforelse

</tbody>
</table>
</div>

<div class="p-6 border-t bg-gray-50">
    {{ $orders->links() }}
</div>

</div>
</div>
</div>
</x-app-layout>