@php
    $activeMenu = 'home';
    if (request()->routeIs('tentang-kami.*') || request()->routeIs('reports.*')) {
        $activeMenu = 'tentang-kami';
    } elseif (request()->is('produk*')) {
        $activeMenu = 'produk';
    } elseif (request()->routeIs('layanan.simulasi-pinjaman')) {
        $activeMenu = 'simulasi';
    } elseif (request()->routeIs('layanan.*')) {
        $activeMenu = 'layanan';
    } elseif (request()->routeIs('news.*') || request()->routeIs('promotions.*') || request()->routeIs('informasi.*') || request()->is('informasi*')) {
        $activeMenu = 'informasi';
    } elseif (request()->routeIs('home')) {
        $activeMenu = 'home';
    } else {
        $activeMenu = '';
    }
@endphp

<header class="fixed top-0 left-0 w-full z-50 bg-white/90 backdrop-blur-xl shadow-[0_1px_0_#e1e8e7,0_8px_24px_-4px_rgba(0,0,0,0.05)]" id="main-header"
        x-data="{ mobileOpen: false, hovered: null, activeMenu: '{{ $activeMenu }}' }">
    <div class="max-w-7xl mx-auto px-6 md:px-12 py-4 flex justify-between items-center gap-6">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-2 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <span class="font-sans font-extrabold text-2xl text-primary tracking-tight">BPR KR</span>
        </a>

        <!-- Desktop Navigation Menu -->
        <nav class="hidden lg:block relative">
            <ul class="flex items-center gap-1">
                <!-- Home -->
                <li class="relative" @mouseenter="hovered = 'home'" @mouseleave="hovered = null">
                    <a href="{{ route('home') }}"
                       class="flex items-center justify-center rounded px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                       :class="(activeMenu === 'home' && !hovered) || hovered === 'home' ? 'text-primary bg-primary/[0.08]' : 'text-gray-700 hover:text-primary hover:bg-[#f4f7f6]'">
                        Home
                    </a>
                </li>

                <!-- Tentang Kami (Dropdown) -->
                <li class="relative" @mouseenter="hovered = 'tentang-kami'" @mouseleave="hovered = null">
                    <a href="{{ url('/#tentang-kami') }}"
                       class="flex items-center justify-center gap-1.5 rounded px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                       :class="(activeMenu === 'tentang-kami' && !hovered) || hovered === 'tentang-kami' ? 'text-primary bg-primary/[0.08]' : 'text-gray-700 hover:text-primary hover:bg-[#f4f7f6]'">
                        Tentang kami
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300" :class="{ 'rotate-180': hovered === 'tentang-kami' }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>

                    <!-- Dropdown Menu -->
                    <div x-show="hovered === 'tentang-kami'"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         class="absolute left-0 top-full mt-3 w-64 rounded-lg bg-white border border-outline-variant shadow-xl p-2 flex flex-col gap-0.5 z-50">
                        <a href="{{ url('/#tentang-kami') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded transition-colors">Tentang Kami</a>
                        <a href="{{ url('/#pengurus') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded transition-colors">Pengurus</a>
                        <a href="{{ route('branches.index') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded transition-colors {{ request()->routeIs('branches.*') ? 'bg-primary/[0.08] text-primary font-bold' : '' }}">Kantor Cabang</a>
                        <a href="{{ route('reports.index') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded transition-colors {{ request()->routeIs('reports.*') ? 'bg-primary/[0.08] text-primary font-bold' : '' }}">Laporan Keuangan</a>
                    </div>
                </li>

                <!-- Produk (Dropdown) -->
                <li class="relative" @mouseenter="hovered = 'produk'" @mouseleave="hovered = null">
                    <button class="flex items-center justify-center gap-1.5 rounded px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                            :class="(activeMenu === 'produk' && !hovered) || hovered === 'produk' ? 'text-primary bg-primary/[0.08]' : 'text-gray-700 hover:text-primary hover:bg-[#f4f7f6]'">
                        Produk
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300" :class="{ 'rotate-180': hovered === 'produk' }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="hovered === 'produk'"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         class="absolute left-0 top-full mt-3 w-64 rounded-lg bg-white border border-outline-variant shadow-xl p-2 flex flex-col gap-0.5 z-50">
                        <a href="/produk/pinjaman" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded transition-colors {{ request()->is('produk/pinjaman') ? 'bg-primary/[0.08] text-primary font-bold' : '' }}">Pinjaman</a>
                        <a href="/produk/simpanan" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded transition-colors {{ request()->is('produk/simpanan') ? 'bg-primary/[0.08] text-primary font-bold' : '' }}">Simpanan</a>
                    </div>
                </li>

                <!-- Layanan -->
                <li class="relative" @mouseenter="hovered = 'layanan'" @mouseleave="hovered = null">
                    <a href="{{ url('/#layanan') }}"
                       class="flex items-center justify-center rounded px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                       :class="(activeMenu === 'layanan' && !hovered) || hovered === 'layanan' ? 'text-primary bg-primary/[0.08]' : 'text-gray-700 hover:text-primary hover:bg-[#f4f7f6]'">
                        Layanan
                    </a>
                </li>

                <!-- Simulasi -->
                <li class="relative" @mouseenter="hovered = 'simulasi'" @mouseleave="hovered = null">
                    <a href="{{ route('layanan.simulasi-pinjaman') }}"
                       class="flex items-center justify-center rounded px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                       :class="(activeMenu === 'simulasi' && !hovered) || hovered === 'simulasi' ? 'text-primary bg-primary/[0.08]' : 'text-gray-700 hover:text-primary hover:bg-[#f4f7f6]'">
                        Simulasi Pinjaman
                    </a>
                </li>

                <!-- Informasi (Dropdown) -->
                <li class="relative" @mouseenter="hovered = 'informasi'" @mouseleave="hovered = null">
                    <button class="flex items-center justify-center gap-1.5 rounded px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                            :class="(activeMenu === 'informasi' && !hovered) || hovered === 'informasi' ? 'text-primary bg-primary/[0.08]' : 'text-gray-700 hover:text-primary hover:bg-[#f4f7f6]'">
                        Informasi
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300" :class="{ 'rotate-180': hovered === 'informasi' }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="hovered === 'informasi'"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         class="absolute left-0 top-full mt-3 w-64 rounded-lg bg-white border border-outline-variant shadow-xl p-2 flex flex-col gap-0.5 z-50">
                        <a href="{{ route('news.index') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded transition-colors {{ request()->routeIs('news.*') ? 'bg-primary/[0.08] text-primary font-bold' : '' }}">Berita</a>
                        <a href="{{ route('promotions.index') }}" class="w-full p-3 text-sm font-medium text-gray-700 hover:bg-primary/5 hover:text-primary rounded transition-colors {{ request()->routeIs('promotions.*') ? 'bg-primary/[0.08] text-primary font-bold' : '' }}">Promo</a>
                    </div>
                </li>
            </ul>
        </nav>

        <!--<a href="{{ route('eform.create') }}" class="hidden lg:inline-flex bg-primary text-white px-6 py-2.5 rounded font-sans text-sm font-bold shadow-[0_6px_18px_rgba(0,61,61,0.22)] hover:bg-on-secondary-container hover:-translate-y-0.5 transition-all duration-300">-->
        <!--    Buka Rekening-->
        <!--</a>-->

        <!-- Mobile menu button -->
        <button type="button" @click.stop="mobileOpen = !mobileOpen" class="lg:hidden w-[42px] h-[42px] flex items-center justify-center rounded bg-surface-variant border border-outline-variant text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" :aria-expanded="mobileOpen.toString()" aria-label="Buka menu">
            <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileOpen" x-cloak @click.outside="mobileOpen = false"
         class="lg:hidden max-w-7xl mx-auto px-6 md:px-12 pb-4">
        <nav class="flex flex-col bg-white rounded-lg shadow-[0_16px_32px_rgba(0,0,0,0.08)] border border-outline-variant py-3 px-2">
            <a href="{{ route('home') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors {{ request()->routeIs('home') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Home</a>
            <span class="px-4 pt-3 pb-1 text-xs font-bold text-gray-400">Tentang kami</span>
            <a href="{{ url('/#tentang-kami') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors text-gray-600 hover:text-primary hover:bg-gray-50">Tentang Kami</a>
            <a href="{{ url('/#pengurus') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors text-gray-600 hover:text-primary hover:bg-gray-50">Pengurus</a>
            <a href="{{ route('branches.index') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors {{ request()->routeIs('branches.*') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Kantor Cabang</a>
            <a href="{{ route('reports.index') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors {{ request()->routeIs('reports.*') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Laporan Keuangan</a>
            <span class="px-4 pt-3 pb-1 text-xs font-bold text-gray-400">Produk</span>
            <a href="/produk/pinjaman" class="px-4 py-2.5 text-sm font-medium rounded transition-colors {{ request()->is('produk/pinjaman') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Pinjaman</a>
            <a href="/produk/simpanan" class="px-4 py-2.5 text-sm font-medium rounded transition-colors {{ request()->is('produk/simpanan') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Simpanan</a>
            <a href="{{ url('/#layanan') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors mt-2 {{ request()->routeIs('layanan.*') && !request()->routeIs('layanan.simulasi-pinjaman') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-700 hover:text-primary hover:bg-gray-50' }}">Layanan</a>
            <a href="{{ route('layanan.simulasi-pinjaman') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors mt-2 {{ request()->routeIs('layanan.simulasi-pinjaman') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-700 hover:text-primary hover:bg-gray-50' }}">Simulasi Pinjaman</a>
            <span class="px-4 pt-3 pb-1 text-xs font-bold text-gray-400">Informasi</span>
            <a href="{{ route('news.index') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors {{ request()->routeIs('news.*') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Berita</a>
            <a href="{{ route('promotions.index') }}" class="px-4 py-2.5 text-sm font-medium rounded transition-colors {{ request()->routeIs('promotions.*') ? 'bg-primary/[0.08] text-primary font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">Promo</a>
            <a href="{{ route('eform.create') }}" class="mt-3 bg-primary text-white px-6 md:px-7 py-3 rounded font-sans text-sm font-bold shadow-md hover:bg-on-secondary-container transition-all duration-300 text-center">Buka Rekening</a>
        </nav>
    </div>
</header>
