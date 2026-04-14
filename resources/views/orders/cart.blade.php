<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#B8860B] leading-tight flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            {{ __('Keranjang Belanja') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-[#D4AF37]/20">
                <div class="p-6 text-gray-900">
                    
                    @if(count($cart) > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-100">
                                        <th class="py-4 px-2 text-[#B8860B] font-bold uppercase text-xs tracking-widest">Produk</th>
                                        <th class="py-4 px-2 text-[#B8860B] font-bold uppercase text-xs tracking-widest">Harga</th>
                                        <th class="py-4 px-2 text-[#B8860B] font-bold uppercase text-xs tracking-widest text-center">Jumlah</th>
                                        <th class="py-4 px-2 text-[#B8860B] font-bold uppercase text-xs tracking-widest">Subtotal</th>
                                        <th class="py-4 px-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach($cart as $id => $details)
                                        @php $total += $details['harga'] * $details['qty'] @endphp
                                        <tr class="border-b border-gray-50 hover:bg-[#FAF9F6] transition-colors">
                                            <td class="py-4 px-2">
                                                <div class="font-bold text-gray-800">{{ $details['nama'] }}</div>
                                            </td>
                                            <td class="py-4 px-2 text-gray-600">
                                                Rp {{ number_format($details['harga'], 0, ',', '.') }}
                                            </td>
                                            <td class="py-4 px-2 text-center text-gray-800 font-medium">
                                                {{ $details['qty'] }}
                                            </td>
                                            <td class="py-4 px-2 font-bold text-[#B8860B]">
                                                Rp {{ number_format($details['harga'] * $details['qty'], 0, ',', '.') }}
                                            </td>
                                            <td class="py-4 px-2 text-right">
                                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-red-400 hover:text-red-600 transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-8 flex flex-col items-end gap-4">
                            <div class="text-right">
                                <p class="text-sm text-gray-500 uppercase tracking-widest">Total Estimasi</p>
                                <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($total, 0, ',', '.') }}</p>
                            </div>
                            
                            <div class="flex gap-3">
                                <a href="{{ route('home') }}" class="px-6 py-3 text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors">
                                    Lanjut Belanja
                                </a>
                                <form action="{{ route('checkout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-8 py-3 bg-[#B8860B] hover:bg-[#966d09] text-white font-bold rounded-lg shadow-lg shadow-[#B8860B]/20 transition-all active:scale-95">
                                        Checkout Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="py-20 text-center">
                            <div class="inline-flex items-center justify-center w-20 h-20 bg-[#FAF9F6] rounded-full mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#D4AF37]/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Keranjangmu masih kosong</h3>
                            <p class="text-gray-500 mb-6">Sepertinya belum ada perhiasan yang memikat hatimu.</p>
                            <a href="{{ route('home') }}" class="inline-block px-8 py-3 bg-[#B8860B] text-white font-bold rounded-lg hover:bg-[#966d09] transition-all shadow-md">
                                Mulai Belanja
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>