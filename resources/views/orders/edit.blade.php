<x-app-layout>
<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">Edit Status Pesanan</h2>
</x-slot>

<div class="py-12 bg-gray-50 min-h-screen">
<div class="max-w-3xl mx-auto">

<div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">

    <div class="mb-6">
        <p class="text-sm text-gray-500">Order ID</p>
        <p class="text-lg font-bold text-gray-800">
            #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
        </p>
    </div>

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Status Pesanan</label>

            <select name="status"
                    class="w-full border-gray-300 rounded-xl focus:ring-[#B8860B] focus:border-[#B8860B] text-gray-700">

                <option value="pending"     {{ $order->status == 'pending'     ? 'selected' : '' }}>🕐 Pending</option>
                <option value="dibayar"     {{ $order->status == 'dibayar'     ? 'selected' : '' }}>💰 Dibayar</option>
                <option value="diproses"    {{ $order->status == 'diproses'    ? 'selected' : '' }}>⚙️ Diproses</option>
                <option value="dikirim"     {{ $order->status == 'dikirim'     ? 'selected' : '' }}>🚚 Dikirim</option>
                <option value="selesai"     {{ $order->status == 'selesai'     ? 'selected' : '' }}>✅ Selesai</option>
                <option value="dibatalkan"  {{ $order->status == 'dibatalkan'  ? 'selected' : '' }}>❌ Dibatalkan</option>

            </select>
        </div>

        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('orders.index') }}"
               class="px-5 py-2 border border-gray-300 text-gray-600 rounded-xl hover:bg-gray-100 transition text-sm">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-[#B8860B] text-white font-bold rounded-xl hover:bg-[#9A7009] transition shadow-md">
                Simpan Perubahan
            </button>
        </div>
    </form>

</div>
</div>
</div>
</x-app-layout>