    <x-app-layout>
        <x-slot name="header">
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-xl text-gray-800 uppercase tracking-tight">
                    Detail <span class="text-[#B8860B]">Koleksi</span>
                </h2>
                <a href="{{ route('products.index') }}"
                class="text-xs font-bold text-[#B8860B] hover:underline uppercase tracking-widest">
                    ← Kembali ke Galeri
                </a>
            </div>
        </x-slot>

        <div class="py-12 bg-white">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row gap-12">

{{-- GAMBAR --}}
<div class="md:w-1/2">
    <div class="sticky top-8 rounded-[3rem] overflow-hidden bg-[#FAF9F6] border border-[#D4AF37]/20 p-8 shadow-inner relative">
        
        {{-- LABEL STOK --}}
        @if($product->stok == 0)
            <div class="absolute top-8 right-8 bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-full uppercase tracking-widest z-10 shadow-md">
                Habis
            </div>
        @elseif($product->stok > 0 && $product->stok <= 5) {{-- Angka 5 bisa disesuaikan dengan batas stok menipis Anda --}}
            <div class="absolute top-8 right-8 bg-orange-500 text-white text-xs font-bold px-4 py-2 rounded-full uppercase tracking-widest z-10 shadow-md animate-pulse">
                Stok Menipis
            </div>
        @endif

        @if($product->gambar)
            <img src="{{ asset('storage/products/'.$product->gambar) }}"
                alt="{{ $product->nama }}"
                class="w-full object-contain hover:scale-105 transition">
        @endif
    </div>
</div>

                    {{-- INFO --}}
                    <div class="md:w-1/2 flex flex-col">

                        <span class="text-[#B8860B] font-bold text-xs uppercase tracking-[0.3em] mb-2">
                            {{ $product->category->name ?? 'Fine Jewelry' }}
                        </span>

                        <h1 class="text-4xl font-extrabold text-gray-900 mb-4">
                            {{ $product->nama }}
                        </h1>

                        <p class="text-3xl font-light text-[#B8860B] mb-6">
                                                            Rp {{ number_format($product->harga_final,0,',','.') }}
                        </p>

                        {{-- ADMIN BUTTON --}}
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <div class="flex gap-3 mb-6">
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-xs font-bold uppercase">
                                    Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-xl text-xs font-bold uppercase">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif

{{-- DETAIL BOX --}}
<div class="bg-[#FAF9F6] rounded-2xl p-6 border border-[#D4AF37]/10 mb-8 grid grid-cols-3 gap-4 text-center">
    <div>
        <span class="block text-xs text-gray-400 uppercase mb-1">Berat</span>
        <span class="font-bold">{{ $product->berat }} gr</span>
    </div>
    <div>
        <span class="block text-xs text-gray-400 uppercase mb-1">Kadar</span>
        <span class="font-bold">{{ $product->karat ?? '-' }}K</span>
    </div>
    <div>
        <span class="block text-xs text-gray-400 uppercase mb-1">Stok</span>
        @if($product->stok == 0)
            <span class="font-bold text-red-600">Habis</span>
        @elseif($product->stok <= 5)
            <span class="font-bold text-orange-500">{{ $product->stok }} pcs</span>
        @else
            <span class="font-bold text-green-600">{{ $product->stok }} pcs</span>
        @endif
    </div>
</div>

                        {{-- DESKRIPSI --}}
                        <div class="mb-8">
                            <h3 class="text-xs font-bold uppercase tracking-widest mb-2">
                                Deskripsi
                            </h3>
                            <p class="text-gray-600 text-sm italic">
                                {{ $product->deskripsi }}
                            </p>
                        </div>

                        {{-- 🔥 FORM UPDATE STOK (ADMIN) --}}
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <div class="bg-gray-50 p-6 rounded-xl mb-8 border">
                                <h3 class="font-bold mb-4">Update Stok</h3>

                                <form action="{{ route('admin.products.stock', $product->id) }}" method="POST" class="flex gap-3 flex-wrap">
                                    @csrf

                                    <select name="type" class="border rounded px-3 py-2">
                                        <option value="in">Stok Masuk</option>
                                        <option value="out">Stok Keluar</option>
                                    </select>

                                    <input type="number" name="qty" min="1"
                                        class="border rounded px-3 py-2 w-24"
                                        placeholder="Qty" required>

                                    <input type="text" name="keterangan"
                                        class="border rounded px-3 py-2"
                                        placeholder="Keterangan">

                                    <button type="submit"
                                            class="bg-[#B8860B] text-white px-5 py-2 rounded-lg font-bold">
                                        Simpan
                                    </button>
                                </form>

                                {{-- RIWAYAT STOK --}}
                                <div class="mt-6 max-h-40 overflow-y-auto">
                                    @foreach($product->stockLogs()->latest()->get() as $log)
                                        <div class="flex justify-between text-sm border-b py-1">
                                            <span>
                                                {{ $log->type === 'in' ? '+' : '-' }}{{ $log->qty }}
                                                ({{ $log->keterangan ?? '-' }})
                                            </span>
                                            <span class="text-gray-400">
                                                {{ $log->created_at->format('d M Y') }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- FORM BELI USER --}}
                        @if(auth()->check() && auth()->user()->role === 'user' && $product->stok > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="space-y-6">
                                @csrf
                                <div>
                                    <label class="text-xs font-bold uppercase text-gray-400">
                                        Jumlah
                                    </label>
                                    <input type="number"
                                        name="qty"
                                        value="1"
                                        min="1"
                                        max="{{ $product->stok }}"
                                        class="border rounded px-3 py-2 w-24 mt-2">
                                </div>

                                <button type="submit"
                                        class="w-full bg-[#B8860B] hover:bg-[#9A7009] text-white py-4 rounded-2xl font-bold uppercase text-xs">
                                    Tambahkan Ke Tas
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            </div>
            
        </div>
        {{-- ================================================================
     SECTION ULASAN — tempel di products/show.blade.php
     tepat sebelum </x-app-layout>
     ================================================================ --}}

<div class="bg-[#FAF9F6] py-16 border-t border-[#D4AF37]/20">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="mb-10">
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                Ulasan <span class="text-[#B8860B]">Pelanggan</span>
            </h2>

            @if($totalReview > 0)
                <div class="flex items-center gap-2 mt-2">
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 {{ $i <= round($avgRating) ? 'text-[#D4AF37]' : 'text-gray-200' }} fill-current"
                                 viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="font-bold text-gray-800">{{ $avgRating }}</span>
                    <span class="text-sm text-gray-400">({{ $totalReview }} ulasan)</span>
                </div>
            @else
                <p class="text-sm text-gray-400 mt-1">Belum ada ulasan untuk produk ini.</p>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- ====================================================
                 FORM TULIS ULASAN (kiri)
                 Hanya muncul jika user punya order 'selesai'
                 yang mengandung produk ini
                 ==================================================== --}}
            <div class="lg:col-span-1">
                @auth
                    @if(auth()->user()->role === 'user')
                        @php
$eligibleOrder = auth()->user()
    ->orders()
    ->where('status', 'selesai')
    ->whereHas('items', fn($q) => $q->where('product_name', $product->nama))
    ->latest()
    ->first();
                        @endphp

                        @if($eligibleOrder)
                            <div class="bg-white rounded-2xl border border-[#D4AF37]/20 p-6 shadow-sm">
                                <h3 class="font-bold text-sm uppercase tracking-widest mb-4">
                                    {{ $myReview ? 'Edit Ulasan Anda' : 'Tulis Ulasan' }}
                                </h3>

                                @if(session('success'))
                                    <div class="mb-4 text-green-600 text-sm font-semibold">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form action="{{ route('reviews.store', $eligibleOrder->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

{{-- RATING BINTANG --}}
<div class="mb-5">
    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-2">
        Rating
    </label>
    <div class="flex gap-1">
        @for($i = 1; $i <= 5; $i++)
            <label class="cursor-pointer text-3xl leading-none">
                <input type="radio" name="rating" value="{{ $i }}"
                       class="sr-only"
                       {{ ($myReview && $myReview->rating == $i) ? 'checked' : '' }}
                       required>
                <span class="star-label transition-colors"
                      style="color: {{ ($myReview && $myReview->rating >= $i) ? '#D4AF37' : '#E5E7EB' }}">
                    ★
                </span>
            </label>
        @endfor
    </div>
    @error('rating')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

                                    {{-- KOMENTAR --}}
                                    <div class="mb-5">
                                        <label class="block text-xs text-gray-500 uppercase tracking-widest mb-2">
                                            Komentar <span class="normal-case">(opsional)</span>
                                        </label>
                                        <textarea name="comment" rows="4" maxlength="1000"
                                                  placeholder="Ceritakan pengalaman Anda…"
                                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm
                                                         focus:ring-2 focus:ring-[#D4AF37]/40 focus:border-[#D4AF37] resize-none">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                                    </div>

                                    <button type="submit"
                                            class="w-full bg-[#B8860B] hover:bg-[#9A7009] text-white py-3 rounded-xl
                                                   text-xs font-bold uppercase tracking-widest transition">
                                        {{ $myReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                                    </button>
                                </form>

                                @if($myReview)
                                    <form action="{{ route('reviews.destroy', $myReview->id) }}" method="POST"
                                          class="mt-3"
                                          onsubmit="return confirm('Hapus ulasan Anda?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full text-xs text-red-500 hover:underline">
                                            Hapus ulasan saya
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <div class="bg-white rounded-2xl border border-[#D4AF37]/20 p-6 shadow-sm text-center">
                                <p class="text-sm text-gray-500">
                                    Hanya pembeli yang sudah menerima produk ini yang dapat memberikan ulasan.
                                </p>
                            </div>
                        @endif
                    @endif
                @else
                    <div class="bg-white rounded-2xl border border-[#D4AF37]/20 p-6 shadow-sm text-center">
                        <p class="text-sm text-gray-500 mb-4">Masuk untuk memberikan ulasan.</p>
                        <a href="{{ route('login') }}"
                           class="inline-block bg-[#B8860B] text-white text-xs font-bold uppercase px-6 py-3 rounded-xl">
                            Masuk
                        </a>
                    </div>
                @endauth
            </div>

            {{-- ====================================================
                 DAFTAR ULASAN (kanan)
                 ==================================================== --}}
            <div class="lg:col-span-2 space-y-5">
                @forelse($product->reviews as $review)
                    <div class="bg-white rounded-2xl border border-[#D4AF37]/10 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#D4AF37]/20 flex items-center justify-center
                                            text-[#B8860B] font-bold text-sm uppercase">
                                    {{ mb_substr($review->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-sm text-gray-800">
                                        {{ $review->user->name }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $review->created_at->translatedFormat('d F Y') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 fill-current {{ $i <= $review->rating ? 'text-[#D4AF37]' : 'text-gray-200' }}"
                                         viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>

                        @if($review->comment)
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $review->comment }}</p>
                        @else
                            <p class="text-xs text-gray-400 italic">Tidak ada komentar.</p>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-[#D4AF37]/10 p-10 text-center shadow-sm">
                        <p class="text-gray-400 text-sm">Belum ada ulasan. Jadilah yang pertama!</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</div>

<script>
(function () {
    const labels = document.querySelectorAll('.star-label');
    if (!labels.length) return;

    let current = (() => {
        const checked = document.querySelector('input[name="rating"]:checked');
        return checked ? parseInt(checked.value) : 0;
    })();

    const paint = (n) => {
        labels.forEach((el, idx) => {
            el.style.color = (idx + 1) <= n ? '#D4AF37' : '#E5E7EB';
        });
    };

    paint(current);

    labels.forEach((el, idx) => {
        el.addEventListener('mouseenter', () => paint(idx + 1));
        el.addEventListener('mouseleave', () => paint(current));
        el.addEventListener('click', () => {
            current = idx + 1;
            paint(current);
        });
    });
})();
</script>
    </x-app-layout>