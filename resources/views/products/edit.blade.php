<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  class="space-y-6">

                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium">Nama Produk</label>
                    <input type="text" name="nama"
                        value="{{ old('nama', $product->nama) }}"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium">Berat (gram)</label>
                    <input type="number" step="0.01" name="berat"
                        value="{{ old('berat', $product->berat) }}"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium">Karat</label>
                    <input type="number" name="karat"
                        value="{{ old('karat', $product->karat) }}"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium">Stok</label>
                    <input type="number" name="stok"
                        value="{{ old('stok', $product->stok) }}"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium">Harga</label>
                    <input type="number" name="harga"
                        value="{{ old('harga', $product->harga) }}"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                </div>

                {{-- ✅ BAGIAN CATEGORY FIX --}}
                <div>
                    <label class="block text-sm font-medium">Kategori</label>
                    <select name="category_id"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">

                        <option value="">-- Pilih Kategori --</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                
                                {{ $category->name }} {{-- kalau di DB lo pakai name --}}
                                
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium">Gambar (opsional)</label>
                    <input type="file" name="gambar"
                        class="mt-1 w-full">
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
