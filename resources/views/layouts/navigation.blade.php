<nav x-data="{ open: false }" 
     class="bg-white/80 backdrop-blur-md border-b border-[#D4AF37]/30 shadow-sm sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">

            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#D4AF37] to-[#B8860B] shadow"></div>
                <a href="{{ route('dashboard') }}" 
                   class="text-xl font-bold tracking-widest">
                    <span class="text-[#B8860B]">GOLDEN</span>
                    <span class="text-gray-800">SYSTEM</span>
                </a>
            </div>

            <div class="hidden sm:flex items-center gap-8">

                {{-- USER MENU --}}
                @if(Auth::user()->role == 'user')
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="relative text-gray-600 hover:text-[#B8860B] transition duration-300
                        after:absolute after:-bottom-1 after:left-0 
                        after:h-[2px] after:w-0 after:bg-[#B8860B] 
                        after:transition-all after:duration-300 
                        hover:after:w-full">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')" 
                        class="relative text-gray-600 hover:text-[#B8860B] transition duration-300
                        after:absolute after:-bottom-1 after:left-0 
                        after:h-[2px] after:w-0 after:bg-[#B8860B] 
                        after:transition-all after:duration-300 
                        hover:after:w-full">
                        Shop
                    </x-nav-link>

                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')"
                        class="relative text-gray-600 hover:text-[#B8860B] transition duration-300
                        after:absolute after:-bottom-1 after:left-0 
                        after:h-[2px] after:w-0 after:bg-[#B8860B] 
                        after:transition-all after:duration-300 
                        hover:after:w-full">
                        Pesanan Saya
                    </x-nav-link>
                @endif

                {{-- ADMIN MENU --}}
                @if(Auth::user()->role == 'admin')
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" 
                        class="relative text-gray-600 hover:text-[#B8860B] transition duration-300
                        after:absolute after:-bottom-1 after:left-0 
                        after:h-[2px] after:w-0 after:bg-[#B8860B] 
                        after:transition-all after:duration-300 
                        hover:after:w-full">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('admin.products.*') ?? request()->routeIs('products.*')"
                        class="relative text-gray-600 hover:text-[#B8860B] transition duration-300
                        after:absolute after:-bottom-1 after:left-0 
                        after:h-[2px] after:w-0 after:bg-[#B8860B] 
                        after:transition-all after:duration-300 
                        hover:after:w-full">
                        Kelola Produk
                    </x-nav-link>

                    <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')"
                        class="relative text-gray-600 hover:text-[#B8860B] transition duration-300
                        after:absolute after:-bottom-1 after:left-0 
                        after:h-[2px] after:w-0 after:bg-[#B8860B] 
                        after:transition-all after:duration-300 
                        hover:after:w-full">
                        Kategori
                    </x-nav-link>

                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')"
                        class="relative text-gray-600 hover:text-[#B8860B] transition duration-300
                        after:absolute after:-bottom-1 after:left-0 
                        after:h-[2px] after:w-0 after:bg-[#B8860B] 
                        after:transition-all after:duration-300 
                        hover:after:w-full">
                        Semua Pesanan
                    </x-nav-link>
                @endif

                {{-- EKSPEDISI MENU --}}
                @if(Auth::user()->role == 'ekspedisi')
                    <x-nav-link :href="route('ekspedisi.orders')" :active="request()->routeIs('ekspedisi.*')"
                        class="relative text-gray-600 hover:text-[#B8860B] transition duration-300
                        after:absolute after:-bottom-1 after:left-0 
                        after:h-[2px] after:w-0 after:bg-[#B8860B] 
                        after:transition-all after:duration-300 
                        hover:after:w-full">
                        Daftar Pengiriman
                    </x-nav-link>
                @endif

            </div>

            <div class="hidden sm:flex items-center gap-5">

                @if(Auth::user()->role == 'user')
                <a href="{{ route('cart.index') }}" 
                   class="relative p-2 text-gray-600 hover:text-[#B8860B] 
                   transition duration-300 transform hover:scale-110">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="absolute -top-1 -right-1 px-1.5 py-0.5 
                           text-[10px] font-bold text-white 
                           bg-gradient-to-r from-[#D4AF37] to-[#B8860B] 
                           rounded-full shadow">
                        {{ count((array) session('cart')) }}
                    </span>
                </a>
                @endif

                <div class="text-right hidden lg:block">
                    <span class="px-3 py-1 text-[10px] rounded-full 
                                 bg-gradient-to-r from-[#D4AF37] to-[#B8860B] 
                                 text-white font-semibold uppercase tracking-widest shadow">
                        {{ Auth::user()->role }}
                    </span>
                    <p class="text-sm font-bold text-gray-700 mt-1">
                        {{ Auth::user()->name }}
                    </p>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 px-3 py-1.5 
                               border border-[#D4AF37]/40 
                               rounded-full bg-white 
                               hover:shadow-md transition duration-300">
                            <svg class="h-5 w-5 text-[#B8860B]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" 
                                d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" 
                                clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                         this.closest('form').submit();" 
                                class="text-red-600">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

            </div>

            <div class="sm:hidden">
                <button @click="open = ! open" 
                    class="p-2 rounded-md text-[#B8860B] hover:bg-[#D4AF37]/10">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" 
                        class="inline-flex" stroke-linecap="round" 
                        stroke-linejoin="round" stroke-width="2" 
                        d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" 
                        class="hidden" stroke-linecap="round" 
                        stroke-linejoin="round" stroke-width="2" 
                        d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-[#D4AF37]/20 bg-white">
        <div class="pt-2 pb-3 space-y-1 px-4">

            @if(Auth::user()->role == 'user')
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')">Shop</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">Pesanan Saya</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">Keranjang</x-responsive-nav-link>
            @endif

            @if(Auth::user()->role == 'admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard Admin</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('products.index')">Kelola Produk</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.categories.index')">Kategori</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('orders.index')">Semua Pesanan</x-responsive-nav-link>
            @endif

            @if(Auth::user()->role == 'ekspedisi')
                <x-responsive-nav-link :href="route('ekspedisi.orders')">Daftar Pengiriman</x-responsive-nav-link>
            @endif

        </div>

        <div class="pt-4 pb-2 border-t border-[#D4AF37]/20 px-4">
            <div class="text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</div>
            <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="text-red-600">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>

</nav>