<style>
    .site-header {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .site-header.scrolled {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .header-hidden {
        transform: translateY(-100%);
    }

    .nav-tab-link {
        position: relative;
        outline: none !important;
    }

    .nav-tab-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2.5px;
        background: linear-gradient(90deg, #0284c7, #f59e0b);
        border-radius: 9999px;
        transition: width 0.25s ease;
    }

    .nav-tab-link:hover::after,
    .nav-tab-link.is-active::after {
        width: 100%;
    }
</style>

@php
    $isHome = request()->routeIs('home');
    $isRegister = request()->routeIs('event.register.*');
    $isTicket = request()->routeIs('ticket.find') || request()->routeIs('ticket.show');
    $isLottery = request()->routeIs('lottery.check');
    $isNews = request()->routeIs('news.*');
@endphp

<!-- HEADER (Two-Tier Clean White Navbar) -->
<header class="site-header" id="main-header">
    <!-- Top Gradient Accent -->
    <div class="h-1 w-full bg-gradient-to-r from-sky-600 via-teal-500 to-amber-500"></div>

    <!-- Row 1: Brand, Quick Search & Actions -->
    <div class="border-b border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-3 gap-4">
                <!-- Logo & Brand -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 shrink-0 group focus:outline-none">
                    <div class="p-2 bg-gradient-to-br from-sky-50 to-amber-50 ring-1 ring-sky-200/70 rounded-xl shadow-sm group-hover:shadow transition-all">
                        <img src="{{ asset('mjelogo.png') }}" alt="MJELogo" class="w-7 h-7 object-contain">
                    </div>
                    <div class="leading-tight">
                        <span class="block font-extrabold text-base sm:text-lg tracking-tight text-sky-700">Muhammadiyah</span>
                        <span class="block font-semibold text-xs sm:text-sm text-amber-500">Jogja Expo 2025</span>
                    </div>
                </a>

                <!-- Center Quick Search (Desktop) -->
                <form action="{{ route('ticket.find') }}" method="GET" class="hidden md:flex items-center flex-1 max-w-md mx-6">
                    <div class="relative w-full group">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tiket dengan nomor HP atau token..."
                            class="w-full bg-gray-50 hover:bg-white text-gray-700 placeholder-gray-400 text-sm rounded-full pl-5 pr-12 py-2.5 border border-gray-200/80 focus:border-sky-400 focus:bg-white focus:ring-4 focus:ring-sky-500/10 focus:outline-none transition-all">
                        <button type="submit" aria-label="Cari Tiket"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-700 hover:to-blue-700 text-white flex items-center justify-center shadow-sm transition-all">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </button>
                    </div>
                </form>

                <!-- Right Actions -->
                <div class="flex items-center space-x-2.5">
                    <a href="{{ route('event.register.form') }}"
                        class="hidden lg:inline-flex items-center space-x-2 px-4 py-2.5 bg-sky-50 hover:bg-sky-100 text-sky-700 text-sm font-semibold rounded-xl transition-colors focus:outline-none">
                        <i class="fa-solid fa-user-plus text-xs"></i>
                        <span>Daftar Gratis</span>
                    </a>

                    <a href="{{ route('login') }}" title="Portal Tenan" aria-label="Portal Tenan"
                        class="hidden md:inline-flex items-center justify-center w-10 h-10 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-full shadow-md shadow-amber-500/20 hover:shadow-lg transition-all duration-200 focus:outline-none">
                        <i class="fa-regular fa-circle-user text-lg"></i>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button id="public-mobile-menu-button" type="button" class="md:hidden p-2 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-sky-600 focus:outline-none" aria-label="Open menu">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Navigation Links & Event Info (Desktop) -->
    <div class="hidden md:block bg-white/95 backdrop-blur">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center text-sm">
                <nav class="flex items-center space-x-7">
                    <a href="{{ $isHome ? '#hero' : route('home') }}"
                        class="nav-tab-link py-3 inline-flex items-center space-x-1.5 transition-colors {{ $isHome ? 'is-active font-semibold text-sky-600' : 'font-medium text-gray-600 hover:text-sky-600' }}">
                        <i class="fa-solid fa-house text-xs"></i>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('event.register.form') }}"
                        class="nav-tab-link py-3 inline-flex items-center space-x-1.5 transition-colors {{ $isRegister ? 'is-active font-semibold text-sky-600' : 'font-medium text-gray-600 hover:text-sky-600' }}">
                        <i class="fa-solid fa-calendar-check text-xs"></i>
                        <span>Pendaftaran</span>
                    </a>
                    <a href="{{ route('ticket.find') }}"
                        class="nav-tab-link py-3 inline-flex items-center space-x-1.5 transition-colors {{ $isTicket ? 'is-active font-semibold text-sky-600' : 'font-medium text-gray-600 hover:text-sky-600' }}">
                        <i class="fa-solid fa-print text-xs"></i>
                        <span>Cetak Tiket</span>
                    </a>
                    <a href="{{ route('lottery.check') }}"
                        class="nav-tab-link py-3 inline-flex items-center space-x-1.5 transition-colors {{ $isLottery ? 'is-active font-semibold text-sky-600' : 'font-medium text-gray-600 hover:text-sky-600' }}">
                        <i class="fa-solid fa-gift text-xs"></i>
                        <span>Cek Undian</span>
                    </a>
                    <a href="{{ route('news.index') }}"
                        class="nav-tab-link py-3 inline-flex items-center space-x-1.5 transition-colors {{ $isNews ? 'is-active font-semibold text-sky-600' : 'font-medium text-gray-600 hover:text-sky-600' }}">
                        <i class="fa-solid fa-newspaper text-xs"></i>
                        <span>Portal Berita</span>
                    </a>
                </nav>

                <div class="flex items-center space-x-3 text-xs">
                    <span class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200/70">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Gratis Umum</span>
                    </span>
                    <span class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-gray-600 font-medium">
                        <i class="fa-regular fa-calendar text-sky-600"></i>
                        <span>12–14 Sept 2025</span>
                    </span>
                    <span class="hidden lg:inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-gray-600 font-medium">
                        <i class="fa-solid fa-location-dot text-amber-500"></i>
                        <span>Jogja Expo Center</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="public-mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg">
        <nav class="flex flex-col p-4 space-y-2">
            <a href="{{ $isHome ? '#hero' : route('home') }}"
                class="px-4 py-2.5 rounded-lg transition-colors {{ $isHome ? 'text-sky-600 bg-sky-50 font-semibold' : 'text-gray-700 hover:bg-sky-50 hover:text-sky-600 font-medium' }}">
                <i class="fa-solid fa-house fa-fw mr-3"></i>Beranda
            </a>
            <a href="{{ route('event.register.form') }}"
                class="px-4 py-2.5 rounded-lg transition-colors {{ $isRegister ? 'text-sky-600 bg-sky-50 font-semibold' : 'text-gray-700 hover:bg-sky-50 hover:text-sky-600 font-medium' }}">
                <i class="fa-solid fa-calendar-check fa-fw mr-3"></i>Pendaftaran
            </a>
            <a href="{{ route('ticket.find') }}"
                class="px-4 py-2.5 rounded-lg transition-colors {{ $isTicket ? 'text-sky-600 bg-sky-50 font-semibold' : 'text-gray-700 hover:bg-sky-50 hover:text-sky-600 font-medium' }}">
                <i class="fa-solid fa-print fa-fw mr-3"></i>Cetak Tiket
            </a>
            <a href="{{ route('lottery.check') }}"
                class="px-4 py-2.5 rounded-lg transition-colors {{ $isLottery ? 'text-sky-600 bg-sky-50 font-semibold' : 'text-gray-700 hover:bg-sky-50 hover:text-sky-600 font-medium' }}">
                <i class="fa-solid fa-gift fa-fw mr-3"></i>Cek Undian
            </a>
            <a href="{{ route('news.index') }}"
                class="px-4 py-2.5 rounded-lg transition-colors {{ $isNews ? 'text-sky-600 bg-sky-50 font-semibold' : 'text-gray-700 hover:bg-sky-50 hover:text-sky-600 font-medium' }}">
                <i class="fa-solid fa-newspaper fa-fw mr-3"></i>Portal Berita
            </a>
            <div class="pt-2 border-t border-gray-100">
                <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-xl font-semibold transition-colors">
                    <i class="fa-regular fa-circle-user"></i>
                    <span>Portal Tenan</span>
                </a>
            </div>
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('public-mobile-menu-button');
        const menu = document.getElementById('public-mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', () => menu.classList.toggle('hidden'));
            menu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => menu.classList.add('hidden'));
            });
        }
    });
</script>
