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
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-[#D4AF37]/20">
                    
                    @php $total = 0; @endphp

                    {{-- Daftar Produk --}}
                    <div class="space-y-4 mb-10">
                        <h3 class="text-lg font-bold text-gray-800 border-b pb-2">Item Pesanan</h3>
                        @forelse($cart as $id => $item)
                            @php 
                                $subtotal = $item['harga'] * $item['qty']; 
                                $total += $subtotal; 
                            @endphp

                            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 bg-gray-50 rounded-lg overflow-hidden border border-gray-100">
                                        <img src="{{ asset('storage/products/'.$item['gambar']) }}" class="w-full h-full object-contain p-2">
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $item['nama'] }}</h4>
                                        <p class="text-sm text-gray-500"><p class="text-sm text-gray-500">
Qty: {{ $item['qty'] }} x Rp {{ number_format($item['harga'],0,',','.') }}
</p></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-[#B8860B] mb-2">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <p class="text-gray-500">Keranjang belanja kamu masih kosong.</p>
                                <a href="{{ route('home') }}" class="text-[#B8860B] font-semibold hover:underline mt-2 inline-block">Mulai Belanja →</a>
                            </div>
                        @endforelse
                    </div>

                    @if($total > 0)
                        {{-- Form Alamat Pengiriman --}}
                        <form action="{{ route('checkout') }}" method="POST" class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                            @csrf
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#B8860B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Informasi Pengiriman
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">No. Telepon (WhatsApp)</label>
                                    <input type="text" name="phone" required placeholder="0812..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#B8860B] focus:ring-[#B8860B]">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kode Pos</label>
                                    <input type="text" name="postcode" required placeholder="12345" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#B8860B] focus:ring-[#B8860B]">
                                </div>

                                {{-- IndoRegion Dropdowns --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Provinsi</label>
                                    <select name="province_id" id="province" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#B8860B] focus:ring-[#B8860B]">
                                        <option value="">Pilih Provinsi</option>
                                        @foreach(\App\Models\Province::all() as $province)
                                            <option value="{{ $province->id }}">{{ $province->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kota/Kabupaten</label>
                                    <select name="regency_id" id="regency" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#B8860B] focus:ring-[#B8860B]">
                                        <option value="">Pilih Kota</option>
                                    </select>
                                </div>
                            </div>

                                                <div>
                        <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                        <select name="district_id" id="district" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#B8860B] focus:ring-[#B8860B]">
                            <option value="">Pilih Kecamatan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Desa/Kelurahan</label>
                        <select name="village_id" id="village" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#B8860B] focus:ring-[#B8860B]">
                            <option value="">Pilih Desa</option>
                        </select>
                    </div>

                            <div class="mt-6">
                                <label class="block text-sm font-medium text-gray-700">Alamat Lengkap (Jalan, No Rumah, Kec, Desa)</label>
                                <textarea name="address_detail" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#B8860B] focus:ring-[#B8860B]"></textarea>
                            </div>

{{-- Total & Tombol --}}
<div class="mt-8 pt-6 border-t border-gray-200">
    <div class="space-y-3 mb-6">
        <div class="flex justify-between items-center">
            <p class="text-sm text-gray-500 uppercase">Subtotal Produk</p>
            <p class="font-bold text-gray-800">Rp {{ number_format($total, 0, ',', '.') }}</p>
        </div>
        
        <div class="flex justify-between items-center border-b pb-3">
            <div>
                <p class="text-sm text-gray-500 uppercase inline-block">Biaya Pengiriman</p>
                <span id="estimasi-badge" class="ml-2 text-xs bg-green-100 text-green-700 px-2 py-1 rounded hidden"></span>
            </div>
            <p class="font-bold text-gray-800" id="ongkir-text">Rp 0</p>
            <p class="text-xs text-gray-400 mt-1 text-right w-full" id="jarak-text"></p>
        </div>

        <div class="flex justify-between items-center">
            <p class="text-sm text-gray-500 uppercase tracking-widest font-bold">Grand Total</p>
            <p class="text-3xl font-bold text-[#B8860B]" id="grand-total-text">Rp {{ number_format($total, 0, ',', '.') }}</p>
        </div>
    </div>

    <input type="hidden" name="shipping_cost" id="input-shipping-cost" value="0">
    <input type="hidden" name="distance" id="input-distance" value="0">

    <div class="flex gap-4 justify-end">
        <a href="{{ route('home') }}" class="px-6 py-3 text-gray-500 hover:text-gray-700 font-bold transition">Kembali</a>
        <button type="submit" id="btn-checkout" class="bg-[#B8860B] hover:bg-[#9A7009] text-white font-bold py-3 px-10 rounded-lg transition shadow-lg shadow-[#B8860B]/20 cursor-not-allowed opacity-50" disabled>
            Pilih Alamat Dulu
        </button>
    </div>
</div>
                        </form>
                    @endif

                </div>
            </div>
        </div>

        {{-- Script Dropdown Wilayah Otomatis --}}
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
       <script>
$(function () {

    // Province → Regency
    $('#province').on('change', function () {
        let province_id = $(this).val();
        $('#regency').empty().append('<option value="">Loading...</option>');
        $('#district').empty().append('<option value="">Pilih Kecamatan</option>');
        $('#village').empty().append('<option value="">Pilih Desa</option>');

        $.get("{{ route('get.regencies') }}", { province_id: province_id }, function (data) {
            $('#regency').empty().append('<option value="">Pilih Kota</option>');
            $.each(data, function (key, value) {
                $('#regency').append('<option value="' + value.id + '">' + value.name + '</option>');
            });
        });
    });

    // Regency → District
    $('#regency').on('change', function () {
        let regency_id = $(this).val();
        $('#district').empty().append('<option value="">Loading...</option>');
        $('#village').empty().append('<option value="">Pilih Desa</option>');

        $.get("{{ route('get.districts') }}", { regency_id: regency_id }, function (data) {
            $('#district').empty().append('<option value="">Pilih Kecamatan</option>');
            $.each(data, function (key, value) {
                $('#district').append('<option value="' + value.id + '">' + value.name + '</option>');
            });
        });
    });

    // District → Village
    $('#district').on('change', function () {
        let district_id = $(this).val();
        $('#village').empty().append('<option value="">Loading...</option>');

        $.get("{{ route('get.villages') }}", { district_id: district_id }, function (data) {
            $('#village').empty().append('<option value="">Pilih Desa</option>');
            $.each(data, function (key, value) {
                $('#village').append('<option value="' + value.id + '">' + value.name + '</option>');
            });
        });
    });

    // Tambahkan di dalam blok $(function () { ... }) yang sudah ada

$('#village').on('change', function () {
    let village_id = $(this).val();
    
    if(village_id) {
        // Tampilkan loading state
        $('#ongkir-text').text('Menghitung...');
        $('#btn-checkout').prop('disabled', true).addClass('cursor-not-allowed opacity-50').text('Menghitung Ongkir...');

        $.post("{{ route('calculate.shipping') }}", {
            _token: "{{ csrf_token() }}",
            village_id: village_id
        }, function (data) {
            // Update Text UI
            $('#jarak-text').text('Jarak: ' + data.jarak + ' KM');
            $('#ongkir-text').text('Rp ' + data.formatted_ongkir);
            $('#estimasi-badge').text(data.estimasi).removeClass('hidden');

            // Update Input Hidden
            $('#input-shipping-cost').val(data.ongkir);
            $('#input-distance').val(data.jarak);

            // Hitung Grand Total (Subtotal PHP + Ongkir JS)
            let subtotal = {{ $total }};
            let grandTotal = subtotal + data.ongkir;
            
            // Format angka ke Rupiah
            let formattedTotal = new Intl.NumberFormat('id-ID').format(grandTotal);
            $('#grand-total-text').text('Rp ' + formattedTotal);

            // Aktifkan tombol checkout
            $('#btn-checkout').prop('disabled', false).removeClass('cursor-not-allowed opacity-50').text('Checkout Sekarang');
        });
    } else {
        // Jika desa dikosongkan, reset UI
        $('#btn-checkout').prop('disabled', true).addClass('cursor-not-allowed opacity-50').text('Pilih Alamat Dulu');
        $('#ongkir-text').text('Rp 0');
        $('#jarak-text').text('');
        $('#estimasi-badge').addClass('hidden');
        $('#grand-total-text').text('Rp {{ number_format($total, 0, ',', '.') }}');
    }
});

});
</script>
    </x-app-layout>