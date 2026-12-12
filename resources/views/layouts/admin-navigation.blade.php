<!-- Overlay untuk sidebar mobile -->
<div id="admin-sidebar-overlay" class="fixed inset-0 bg-slate-950/60 backdrop-blur-[1px] z-20 hidden md:hidden"></div>

<aside id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-300 min-h-screen flex flex-col border-r border-slate-800 transform -translate-x-full md:translate-x-0">

    <!-- Subtle 3px Brand Top Strip -->
    <div class="h-[3px] w-full flex shrink-0">
        <div class="w-1/2 bg-sky-500"></div>
        <div class="w-1/4 bg-emerald-500"></div>
        <div class="w-1/4 bg-amber-500"></div>
    </div>

    <!-- Brand Header (Aligned h-16 with Topbar) -->
    <div class="sidebar-brand h-16 px-5 flex items-center justify-between border-b border-slate-800 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
            <div class="sidebar-logo-box w-9 h-9 rounded-xl bg-white flex items-center justify-center p-1.5 shrink-0">
                <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
            </div>
            <div class="sidebar-text min-w-0">
                <p class="sidebar-brand-title font-extrabold text-sm text-white tracking-tight leading-snug truncate">MJE #4 Admin</p>
                <p class="sidebar-brand-sub text-[11px] font-medium text-slate-400 leading-snug truncate">Jogja Expo 2025</p>
            </div>
        </a>
        <button id="admin-sidebar-close-btn" aria-label="Tutup Menu"
            class="md:hidden w-8 h-8 rounded-lg border border-slate-700 text-slate-400 hover:text-white hover:bg-slate-800 flex items-center justify-center">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>

    <!-- Navigation Links (Flush-Left Half-Pill Active Style) -->
    <nav class="flex-1 pt-5 pb-4 space-y-5 overflow-y-auto">
        <!-- Dashboard (Top Primary Item) -->
        <div class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" title="Dashboard Event MJE"
                class="menu-item flex items-center gap-3.5 pl-6 pr-5 py-3.5 mr-4 rounded-r-full text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-house w-5 text-center text-[15px] {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Dashboard Event MJE</span>
            </a>
        </div>

        <!-- Manajemen Data -->
        <div class="sidebar-divider pt-4 border-t border-slate-800/80 space-y-1">
            <p class="sidebar-section-label pl-6 pr-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 mb-2">Manajemen Data</p>

            <a href="{{ route('admin.users.index') }}" title="Manajemen Pengguna"
                class="menu-item flex items-center gap-3.5 pl-6 pr-5 py-3 mr-4 rounded-r-full text-[13.5px] font-semibold transition-all {{ request()->routeIs('admin.users.*') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-users w-5 text-center text-[15px] {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Manajemen Pengguna</span>
            </a>

            <a href="{{ route('admin.tenan.index') }}" title="Manajemen Tenan"
                class="menu-item flex items-center gap-3.5 pl-6 pr-5 py-3 mr-4 rounded-r-full text-[13.5px] font-semibold transition-all {{ request()->routeIs('admin.tenan.*') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-store w-5 text-center text-[15px] {{ request()->routeIs('admin.tenan.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Manajemen Tenan</span>
            </a>
        </div>

        <!-- Konten & Acara -->
        <div class="sidebar-divider pt-4 border-t border-slate-800/80 space-y-1">
            <p class="sidebar-section-label pl-6 pr-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 mb-2">Konten & Acara</p>

            <a href="{{ route('admin.events.index') }}" title="Manajemen Acara"
                class="menu-item flex items-center gap-3.5 pl-6 pr-5 py-3 mr-4 rounded-r-full text-[13.5px] font-semibold transition-all {{ request()->routeIs('admin.events.*') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-calendar-days w-5 text-center text-[15px] {{ request()->routeIs('admin.events.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Manajemen Acara</span>
            </a>

            <a href="{{ route('admin.newslatter.index') }}" title="Manajemen Berita"
                class="menu-item flex items-center gap-3.5 pl-6 pr-5 py-3 mr-4 rounded-r-full text-[13.5px] font-semibold transition-all {{ request()->routeIs('admin.newslatter.*') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-newspaper w-5 text-center text-[15px] {{ request()->routeIs('admin.newslatter.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Manajemen Berita</span>
            </a>

            <a href="{{ route('admin.banners.index') }}" title="Banner / Slider"
                class="menu-item flex items-center gap-3.5 pl-6 pr-5 py-3 mr-4 rounded-r-full text-[13.5px] font-semibold transition-all {{ request()->routeIs('admin.banners.*') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-images w-5 text-center text-[15px] {{ request()->routeIs('admin.banners.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Banner / Slider</span>
            </a>
        </div>

        <!-- Operasional -->
        <div class="sidebar-divider pt-4 border-t border-slate-800/80 space-y-1">
            <p class="sidebar-section-label pl-6 pr-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 mb-2">Operasional</p>

            <a href="{{ route('admin.attendance.index') }}" title="Kelola Kehadiran"
                class="menu-item flex items-center gap-3.5 pl-6 pr-5 py-3 mr-4 rounded-r-full text-[13.5px] font-semibold transition-all {{ request()->routeIs('admin.attendance.*') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-user-check w-5 text-center text-[15px] {{ request()->routeIs('admin.attendance.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Kelola Kehadiran</span>
            </a>

            <a href="{{ route('admin.lottery.index') }}" title="Pengundian"
                class="menu-item flex items-center gap-3.5 pl-6 pr-5 py-3 mr-4 rounded-r-full text-[13.5px] font-semibold transition-all {{ request()->routeIs('admin.lottery.*') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-gift w-5 text-center text-[15px] {{ request()->routeIs('admin.lottery.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Pengundian</span>
            </a>
        </div>
    </nav>

    <!-- Footer User Profile Card -->
    <div class="sidebar-footer p-3 border-t border-slate-800 bg-slate-950/60 shrink-0">
        <div class="flex items-center gap-2.5 px-1.5 py-1">
            <div class="w-9 h-9 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold text-xs uppercase shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-text min-w-0 flex-1">
                <p class="sidebar-user-name text-xs font-bold text-white leading-snug truncate">{{ Auth::user()->name }}</p>
                <p class="text-[11px] text-slate-400 leading-snug truncate">Administrator</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-text m-0">
                @csrf
                <button type="submit" title="Keluar"
                    class="sidebar-logout-btn w-8 h-8 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-500/15 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
