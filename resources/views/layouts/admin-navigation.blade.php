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
    <div class="h-16 px-4 flex items-center justify-between border-b border-slate-800 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center p-1.5 shrink-0">
                <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
            </div>
            <div class="sidebar-text min-w-0">
                <p class="font-extrabold text-sm text-white tracking-tight leading-snug truncate">MJE #4 Admin</p>
                <p class="text-[11px] font-medium text-slate-400 leading-snug truncate">Jogja Expo 2025</p>
            </div>
        </a>
        <button id="admin-sidebar-close-btn" aria-label="Tutup Menu"
            class="md:hidden w-8 h-8 rounded-lg border border-slate-700 text-slate-400 hover:text-white hover:bg-slate-800 flex items-center justify-center">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto">
        <!-- Menu Utama -->
        <div class="space-y-1">
            <p class="sidebar-section-label px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}" title="Dashboard"
                class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-table-columns w-4 text-center text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Dashboard Event MJE</span>
            </a>

            <a href="{{ route('admin.users.index') }}" title="Manajemen Pengguna"
                class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-users w-4 text-center text-sm {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Manajemen Pengguna</span>
            </a>

            <a href="{{ route('admin.tenan.index') }}" title="Manajemen Tenan"
                class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ request()->routeIs('admin.tenan.*') ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-store w-4 text-center text-sm {{ request()->routeIs('admin.tenan.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Manajemen Tenan</span>
            </a>
        </div>

        <!-- Konten & Acara -->
        <div class="pt-4 border-t border-slate-800/80 space-y-1">
            <p class="sidebar-section-label px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Konten & Acara</p>

            <a href="{{ route('admin.events.index') }}" title="Manajemen Acara"
                class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ request()->routeIs('admin.events.*') ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-calendar-days w-4 text-center text-sm {{ request()->routeIs('admin.events.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Manajemen Acara</span>
            </a>

            <a href="{{ route('admin.newslatter.index') }}" title="Manajemen Berita"
                class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ request()->routeIs('admin.newslatter.*') ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-newspaper w-4 text-center text-sm {{ request()->routeIs('admin.newslatter.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Manajemen Berita</span>
            </a>

            <a href="{{ route('admin.banners.index') }}" title="Banner / Slider"
                class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ request()->routeIs('admin.banners.*') ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-images w-4 text-center text-sm {{ request()->routeIs('admin.banners.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Banner / Slider</span>
            </a>
        </div>

        <!-- Operasional -->
        <div class="pt-4 border-t border-slate-800/80 space-y-1">
            <p class="sidebar-section-label px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Operasional</p>

            <a href="{{ route('admin.attendance.index') }}" title="Kelola Kehadiran"
                class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ request()->routeIs('admin.attendance.*') ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-user-check w-4 text-center text-sm {{ request()->routeIs('admin.attendance.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Kelola Kehadiran</span>
            </a>

            <a href="{{ route('admin.lottery.index') }}" title="Pengundian"
                class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ request()->routeIs('admin.lottery.*') ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-gift w-4 text-center text-sm {{ request()->routeIs('admin.lottery.*') ? 'text-white' : 'text-slate-400' }}"></i>
                <span class="sidebar-text truncate">Pengundian</span>
            </a>
        </div>
    </nav>

    <!-- Footer User Profile Card -->
    <div class="p-3 border-t border-slate-800 bg-slate-950/60 shrink-0">
        <div class="flex items-center gap-2.5 px-1.5 py-1">
            <div class="w-9 h-9 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold text-xs uppercase shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-text min-w-0 flex-1">
                <p class="text-xs font-bold text-white leading-snug truncate">{{ Auth::user()->name }}</p>
                <p class="text-[11px] text-slate-400 leading-snug truncate">Administrator</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-text m-0">
                @csrf
                <button type="submit" title="Keluar"
                    class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-500/15 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
