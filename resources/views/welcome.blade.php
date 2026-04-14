<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Koleksi Emas - Toko Emas Kokoh</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="antialiased bg-[#FDFCF7] text-[#1C1C1C] font-sans selection:bg-[#D4AF37]/20 selection:text-[#B8860B]">
    
    <!-- Background Glow Elegan -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute top-0 right-0 w-[60%] h-[60%] rounded-full bg-[#D4AF37]/10 blur-[140px]"></div>
        <div class="absolute bottom-0 left-0 w-[50%] h-[50%] rounded-full bg-[#C5A028]/20 blur-[140px]"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[40%] h-[40%] rounded-full bg-[#FFE55C]/10 blur-[120px]"></div>
    </div>

    <!-- Navbar Premium -->
    <nav class="flex justify-between items-center px-8 py-6 max-w-7xl mx-auto">
        <div class="flex items-center gap-2">
            <!-- Logo Toko Emas Kokoh -->
            <div class="w-12 h-12 bg-gradient-to-br from-[#D4AF37] to-[#B8860B] rounded-xl flex items-center justify-center shadow-lg shadow-[#D4AF37]/30">
                <span class="text-white font-black text-2xl tracking-tight">K</span>
            </div>
            <div class="text-2xl font-black tracking-[-0.02em]">
                <span class="bg-gradient-to-r from-[#B8860B] to-[#D4AF37] bg-clip-text text-transparent">TOKO EMAS</span>
                <span class="text-[#1C1C1C] font-bold">KOKOH</span>
            </div>
        </div>
        @if (Route::has('login'))
            <div class="flex gap-4 items-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 text-sm font-semibold border-2 border-[#D4AF37] text-[#B8860B] rounded-full hover:bg-gradient-to-r hover:from-[#D4AF37] hover:to-[#B8860B] hover:text-white hover:border-transparent transition-all duration-300 shadow-lg hover:shadow-[#D4AF37]/40">DASHBOARD</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold tracking-wider text-[#4A4A4A] hover:text-[#B8860B] transition px-4 py-2">MASUK</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-8 py-2.5 text-sm font-bold tracking-wider bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-white rounded-full shadow-xl shadow-[#D4AF37]/40 hover:shadow-2xl hover:shadow-[#D4AF37]/60 hover:scale-105 transition-all">DAFTAR</a>
                    @endif
                @endauth
            </div>
        @endif
    </nav>

    <main class="max-w-7xl mx-auto px-8 py-20 lg:py-32 flex flex-col items-center text-center relative">
        <!-- Badge Premium -->
        <div class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-gradient-to-r from-white to-[#FFF9E6] border border-[#D4AF37]/20 text-[#B8860B] text-xs font-black tracking-[0.2em] uppercase mb-8 shadow-lg shadow-[#D4AF37]/5 backdrop-blur-sm">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D4AF37] opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-[#D4AF37]"></span>
            </span>
            TOKO EMAS TERPERCAYA SEJAK 1985
        </div>
        
        <!-- Hero Section -->
        <h1 class="text-5xl lg:text-7xl font-black tracking-tight mb-8 leading-[1.1]">
            Kemurnian <span class="bg-gradient-to-r from-[#B8860B] to-[#D4AF37] bg-clip-text text-transparent">Abadi</span> dalam <br/> 
            <span class="relative">
                <span class="bg-gradient-to-r from-[#B8860B] to-[#D4AF37] bg-clip-text text-transparent italic">Setiap Karatnya.</span>
                <div class="absolute -bottom-2 left-0 w-full h-3 bg-[#D4AF37]/20 -skew-x-12"></div>
            </span>
        </h1>
        
        <p class="text-[#6B7280] text-lg max-w-2xl mb-12 leading-relaxed font-light">
            Temukan koleksi perhiasan <span class="text-[#B8860B] font-semibold">eksklusif</span> dan logam mulia bersertifikat di <span class="font-bold">Toko Emas Kokoh</span>. 
            Setiap produk adalah mahakarya dengan kualitas investasi tertinggi.
        </p>

        <!-- CTA Buttons -->
        <div class="flex gap-4 mb-20">
            <a href="{{ route('products.index') }}" class="px-10 py-4 bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-white font-bold rounded-full shadow-2xl shadow-[#D4AF37]/40 hover:shadow-[#D4AF37]/60 hover:scale-105 transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                JELAJAHI KOLEKSI
            </a>
            <a href="#" class="px-10 py-4 bg-white text-[#B8860B] font-bold rounded-full border-2 border-[#D4AF37]/50 hover:border-[#D4AF37] shadow-xl hover:shadow-2xl transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                SERTIFIKAT
            </a>
        </div>

        <!-- ========================================= -->
        <!-- PRODUK UNGGULAN - DARI DATABASE          -->
        <!-- ========================================= -->
        <div class="w-full mt-8">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-3xl font-bold tracking-tight flex items-center gap-3">
                    <span class="w-2 h-8 bg-gradient-to-b from-[#D4AF37] to-[#B8860B] rounded-full"></span>
                    PRODUK PILIHAN
                </h2>
                <a href="{{ route('products.index') }}" class="text-sm font-bold text-[#B8860B] hover:underline flex items-center gap-1">
                    LIHAT SEMUA
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

            <!-- Grid Produk 3 Kolom - DARI DATABASE -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($produkPilihan as $produk)
                <div class="group bg-white rounded-3xl shadow-2xl shadow-gray-200/80 hover:shadow-[#D4AF37]/20 hover:border-[#D4AF37] border border-transparent transition-all duration-500 overflow-hidden">
                    <div class="relative overflow-hidden aspect-square bg-gradient-to-br from-gray-50 to-gray-100">
                        <!-- Badge NEW untuk produk terbaru -->
                        @if($loop->first)
                        <div class="absolute top-4 left-4 z-10 bg-gradient-to-r from-[#D4AF37] to-[#B8860B] text-white text-xs font-bold px-3 py-1.5 rounded-full">
                            NEW
                        </div>
                        @endif
                        
                        <!-- GAMBAR PRODUK DARI DATABASE -->
                        <div class="w-full h-full flex items-center justify-center p-6">
                            @if($produk->gambar && file_exists(public_path('storage/products/'.$produk->gambar)))
                                <img src="{{ asset('storage/products/'.$produk->gambar) }}" 
                                     alt="{{ $produk->nama }}"
                                     class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500"
                                     loading="lazy">
                            @else
                                <!-- FALLBACK ICON JIKA GAMBAR TIDAK ADA -->
                                <div class="text-center">
                                    <span class="text-8xl filter drop-shadow-2xl">
                                        @if(str_contains(strtolower($produk->nama), 'cincin')) 💍
                                        @elseif(str_contains(strtolower($produk->nama), 'kalung')) 📿
                                        @elseif(str_contains(strtolower($produk->nama), 'gelang')) 📿
                                        @elseif(str_contains(strtolower($produk->nama), 'anting')) ✨
                                        @else 💎
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="font-bold text-xl text-left">{{ $produk->nama }}</h3>
                                <p class="text-sm text-gray-500 text-left">
                                    {{ $produk->category->name ?? 'Emas' }} • {{ $produk->karat ?? 24 }}K
                                </p>
                            </div>
                            <span class="text-xs bg-gray-100 px-2 py-1 rounded-full">{{ $produk->berat ?? 0 }}g</span>
                        </div>
                        <div class="flex justify-between items-center mt-4">
                            <div>
                                <p class="text-2xl font-bold text-[#B8860B] text-left">
                                    Rp {{ number_format($produk->harga_final,0,',','.') }}
                                </p>
                                <p class="text-xs text-gray-400 text-left">
                                    Stok: {{ $produk->stok ?? 'Tersedia' }}
                                </p>
                            </div>
                            <a href="{{ route('products.show', $produk->id) }}" 
                               class="bg-[#D4AF37] text-white p-3 rounded-full hover:bg-[#B8860B] transition-all shadow-lg hover:shadow-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <!-- FALLBACK JIKA TIDAK ADA PRODUK -->
                <div class="col-span-3 text-center py-16 bg-white/50 rounded-3xl">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <p class="text-gray-400 text-lg mb-2">Belum ada produk tersedia</p>
                    <p class="text-gray-400 text-sm">Silakan cek kembali nanti</p>
                </div>
                @endforelse
            </div>
            
            <!-- Tombol Lihat Semua Produk Mobile -->
            <div class="mt-12 text-center lg:hidden">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-[#B8860B] font-bold rounded-full border-2 border-[#D4AF37] hover:bg-gradient-to-r hover:from-[#D4AF37] hover:to-[#B8860B] hover:text-white transition-all group">
                    LIHAT SEMUA PRODUK
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Trust Badge -->
        <div class="mt-20 flex flex-wrap justify-center items-center gap-8 text-xs text-gray-400 font-bold tracking-widest uppercase">
            <span class="flex items-center gap-2">✓ 100% Original</span>
            <span class="w-1 h-1 bg-[#D4AF37] rounded-full"></span>
            <span class="flex items-center gap-2">✓ Bersertifikat</span>
            <span class="w-1 h-1 bg-[#D4AF37] rounded-full"></span>
            <span class="flex items-center gap-2">✓ Garansi Seumur Hidup</span>
        </div>
    </main>

    <!-- Footer Premium -->
    <footer class="text-center py-12 mt-20 border-t border-[#D4AF37]/10">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex justify-center gap-12 mb-6 text-[10px] tracking-[0.2em] uppercase text-gray-400 font-bold">
                <a href="#" class="hover:text-[#B8860B] transition">PRIVACY</a>
                <a href="#" class="hover:text-[#B8860B] transition">TERMS</a>
                <a href="#" class="hover:text-[#B8860B] transition">SHIPPING</a>
                <a href="#" class="hover:text-[#B8860B] transition">CONTACT</a>
            </div>
            <p class="text-gray-400 text-[10px] tracking-[0.2em] uppercase font-medium">
                &copy; 2026 TOKO EMAS KOKOH. DIBUAT DENGAN EMAS MURNI.
            </p>
            <div class="flex justify-center gap-4 mt-6">
                <span class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:bg-[#D4AF37] hover:text-white transition-all cursor-pointer">📱</span>
                <span class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:bg-[#D4AF37] hover:text-white transition-all cursor-pointer">📘</span>
                <span class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:bg-[#D4AF37] hover:text-white transition-all cursor-pointer">📸</span>
            </div>
        </div>
    </footer>
</body>
</html>