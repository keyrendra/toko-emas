<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-6">Alamat Pengiriman</h2>
                
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label>No. Telepon</label>
                            <input type="text" name="phone" required class="w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label>Kode Pos</label>
                            <input type="text" name="postcode" required class="w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label>Provinsi</label>
                            <select name="province_id" id="province" class="w-full rounded border-gray-300">
                                <option value="">Pilih Provinsi</option>
                                @foreach(\App\Models\Province::all() as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Kota</label>
                            <select name="regency_id" id="regency" class="w-full rounded border-gray-300">
                                <option value="">Pilih Kota</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label>Alamat Lengkap</label>
                        <textarea name="address_detail" class="w-full rounded border-gray-300"></textarea>
                    </div>

                    <button type="submit" class="mt-6 w-full bg-[#B8860B] text-white py-3 rounded-lg font-bold">
                        Buat Pesanan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    </x-app-layout>