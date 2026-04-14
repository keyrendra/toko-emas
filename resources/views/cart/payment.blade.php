<x-app-layout>
    <x-slot name="header">Pembayaran</x-slot>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.clientKey') }}"></script>

    <div class="max-w-md mx-auto text-center py-12 space-y-6">
        <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-[#D4AF37] to-[#B8860B] flex items-center justify-center shadow-lg">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-gray-800">Selesaikan Pembayaran</h2>
            <p class="text-gray-500 mt-1 text-sm">Order #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>

        {{-- Rincian Pembayaran Box --}}
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm text-left">
            <h3 class="text-sm font-bold text-gray-700 mb-3 border-b pb-2">Rincian Pembayaran</h3>
            
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal Produk</span>
                    <span>Rp {{ number_format($order->total - $order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                
                <div class="flex justify-between text-sm text-gray-600">
                    <span>
                        Ongkos Kirim 
                        @if($order->distance)
                            <span class="text-xs text-gray-400">({{ $order->distance }} km)</span>
                        @endif
                    </span>
                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="flex justify-between items-center border-t border-dashed pt-3">
                <span class="font-bold text-gray-800">Total Tagihan</span>
                <span class="text-2xl font-extrabold text-[#B8860B]">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <button id="pay-button"
                class="w-full bg-[#B8860B] hover:bg-[#9A7009] text-white font-bold py-4 px-8 rounded-xl
                       shadow-lg shadow-[#B8860B]/30 transition-all active:scale-95 text-lg flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            Bayar Sekarang
        </button>

        <p class="text-xs text-gray-400">Kamu akan diarahkan ke halaman pembayaran Midtrans yang aman</p>
    </div>

    <script>
        document.getElementById('pay-button').onclick = function () {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function (result) {
                    // Update status order ke 'dibayar' via AJAX lalu redirect
                    fetch('/payment/update-status', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            order_id: {{ $order->id }},
                            status: 'dibayar'
                        })
                    }).then(() => {
                        window.location.href = "{{ route('payment.success') }}";
                    });
                },
                onPending: function (result) {
                    window.location.href = "{{ route('payment.pending') }}";
                },
                onError: function (result) {
                    window.location.href = "{{ route('payment.failed') }}";
                },
                onClose: function () {
                    alert('Kamu menutup popup pembayaran sebelum menyelesaikan transaksi.');
                }
            });
        };
    </script>
</x-app-layout>