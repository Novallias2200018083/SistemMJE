<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - {{ config('app.name', 'MJE #4') }}</title>

    <link rel="icon" href="{{ asset('mjelogo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        #admin-sidebar, .content-wrapper {
            transition: all 0.25s ease-in-out;
        }
        body.sidebar-collapsed #admin-sidebar {
            width: 76px;
        }
        body.sidebar-collapsed #admin-sidebar .sidebar-text,
        body.sidebar-collapsed #admin-sidebar .sidebar-section-label {
            display: none;
        }
        body.sidebar-collapsed #admin-sidebar .menu-item {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
            margin-left: 0.75rem;
            margin-right: 0.75rem;
            border-radius: 0.75rem;
        }
        body.sidebar-collapsed .content-wrapper {
            margin-left: 76px;
        }

        /* === Light (White) Sidebar Theme === */
        body.sidebar-light #admin-sidebar {
            background-color: #ffffff;
            color: #334155;
            border-right-color: #e2e8f0;
        }
        body.sidebar-light #admin-sidebar .sidebar-brand,
        body.sidebar-light #admin-sidebar .sidebar-divider {
            border-color: #e2e8f0;
        }
        body.sidebar-light #admin-sidebar .sidebar-logo-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        body.sidebar-light #admin-sidebar .sidebar-brand-title,
        body.sidebar-light #admin-sidebar .sidebar-user-name {
            color: #0f172a;
        }
        body.sidebar-light #admin-sidebar .sidebar-brand-sub,
        body.sidebar-light #admin-sidebar .sidebar-section-label {
            color: #64748b;
        }
        body.sidebar-light #admin-sidebar .menu-item:not(.bg-sky-600) {
            color: #475569;
        }
        body.sidebar-light #admin-sidebar .menu-item:not(.bg-sky-600) i {
            color: #64748b;
        }
        body.sidebar-light #admin-sidebar .menu-item:not(.bg-sky-600):hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        body.sidebar-light #admin-sidebar .menu-item:not(.bg-sky-600):hover i {
            color: #0f172a;
        }
        body.sidebar-light #admin-sidebar .sidebar-footer {
            background-color: #f8fafc;
            border-top-color: #e2e8f0;
        }
        body.sidebar-light #admin-sidebar .sidebar-logout-btn {
            color: #64748b;
        }
        body.sidebar-light #admin-sidebar .sidebar-logout-btn:hover {
            background-color: #fef2f2;
            color: #dc2626;
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <script>
        if (localStorage.getItem('adminSidebarTheme') === 'light') {
            document.body.classList.add('sidebar-light');
        }
    </script>
    <div class="relative min-h-screen">
        <!-- Sidebar Admin -->
        @include('layouts.admin-navigation')

        <!-- Area Konten Utama -->
        <div class="content-wrapper md:ml-64 min-h-screen flex flex-col">
            <!-- Floating Detached Topbar (Desktop) -->
            <div class="hidden md:block sticky top-0 z-20 px-4 sm:px-6 lg:px-8 pt-1.5 bg-slate-50/90 backdrop-blur-[2px]">
                <header class="h-16 px-4 sm:px-5 rounded-2xl bg-white/95 backdrop-blur border border-slate-200/90 shadow-sm flex justify-between items-center gap-4">
                    <!-- Left: Collapse Toggle + Title & Breadcrumb -->
                    <div class="flex items-center gap-3.5 min-w-0">
                        <button id="sidebar-toggle-desktop" type="button" aria-label="Toggle Sidebar" title="Sembunyikan / Tampilkan Sidebar"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition-colors shrink-0 focus:outline-none">
                            <i class="fa-solid fa-bars-staggered text-sm"></i>
                        </button>

                        <div class="h-6 w-px bg-slate-200 shrink-0"></div>

                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h1 class="text-base font-extrabold text-slate-900 leading-tight truncate">{{ $header ?? 'Admin Panel' }}</h1>
                                <span class="hidden lg:inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-[10px] font-bold text-slate-500">
                                    MJE #4
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 leading-tight mt-0.5 truncate">{{ $subheader ?? 'Ringkasan sistem Muhammadiyah Jogja Expo #4' }}</p>
                        </div>
                    </div>

                    <!-- Right: Utility Icon Controls + Admin Profile Dropdown -->
                    <div class="flex items-center gap-2 shrink-0">
                        <!-- Date Pill -->
                        <div class="hidden xl:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] font-semibold text-slate-600 mr-1">
                            <i class="fa-regular fa-calendar text-sky-600 text-[11px]"></i>
                            <span>{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d M Y') }}</span>
                        </div>

                        <!-- Sidebar Theme Toggle Icon -->
                        <button type="button" id="sidebar-theme-toggle" title="Ganti Warna Sidebar (Gelap / Putih)"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 hover:text-slate-900 flex items-center justify-center transition-colors focus:outline-none">
                            <i id="sidebar-theme-icon" class="fa-solid fa-sun text-xs text-amber-500"></i>
                        </button>

                        <!-- Public Site Shortcut Icon -->
                        <a href="{{ route('home') }}" target="_blank" title="Lihat Situs Publik"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 hover:bg-sky-50 hover:border-sky-200 hover:text-sky-600 text-slate-600 flex items-center justify-center transition-colors">
                            <i class="fa-solid fa-globe text-xs"></i>
                        </a>

                        <div class="h-6 w-px bg-slate-200 mx-1"></div>

                        <!-- Admin Profile Dropdown -->
                        <div class="relative" id="admin-profile-dropdown-wrap">
                            <button type="button" id="admin-profile-dropdown-btn"
                                class="flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition-colors focus:outline-none">
                                <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="text-left hidden lg:block leading-tight">
                                    <p class="text-xs font-bold text-slate-900 max-w-[120px] truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] font-medium text-slate-400">Administrator</p>
                                </div>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-0.5"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="admin-profile-dropdown-menu"
                                class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-slate-200 shadow-lg py-2 z-50">
                                <div class="px-4 py-2.5 border-b border-slate-100">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="py-1 px-1.5 space-y-0.5">
                                    <a href="{{ route('home') }}" target="_blank"
                                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center text-slate-400"></i>
                                        <span>Lihat Situs Publik</span>
                                    </a>
                                    <button type="button" id="sidebar-theme-toggle-menu"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors text-left">
                                        <i id="sidebar-theme-icon-menu" class="fa-solid fa-sun w-4 text-center text-amber-500"></i>
                                        <span id="sidebar-theme-label">Ganti ke Sidebar Putih</span>
                                    </button>
                                </div>
                                <div class="pt-1 mt-1 border-t border-slate-100 px-1.5">
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit"
                                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-red-600 hover:bg-red-50 transition-colors text-left">
                                            <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i>
                                            <span>Keluar / Logout</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
            </div>

            <!-- Floating Detached Header Mobile (Sticky) -->
            <div class="sticky top-0 z-20 md:hidden px-3 pt-1.5 bg-slate-50/90 backdrop-blur-[2px]">
                <header class="h-14 px-3.5 rounded-2xl bg-white/95 backdrop-blur border border-slate-200 shadow-sm flex justify-between items-center gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center p-1 shrink-0">
                            <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-slate-900 leading-tight truncate">{{ $header ?? 'Admin Panel' }}</p>
                            <p class="text-[11px] text-slate-500 leading-tight truncate">MJE #4 Admin</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" id="sidebar-theme-toggle-mobile" aria-label="Ganti Warna Sidebar"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 hover:text-slate-900 flex items-center justify-center focus:outline-none">
                            <i id="sidebar-theme-icon-mobile" class="fa-solid fa-sun text-xs text-amber-500"></i>
                        </button>
                        <button id="admin-sidebar-open-btn" type="button" aria-label="Buka Menu"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 hover:text-slate-900 flex items-center justify-center focus:outline-none">
                            <i class="fa-solid fa-bars text-sm"></i>
                        </button>
                    </div>
                </header>
            </div>

            <main class="flex-1 pt-5 pb-8 px-4 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');
            const openBtn = document.getElementById('admin-sidebar-open-btn');
            const closeBtn = document.getElementById('admin-sidebar-close-btn');

            const openSidebar = () => {
                if (sidebar) sidebar.classList.remove('-translate-x-full');
                if (overlay) overlay.classList.remove('hidden');
            };

            const closeSidebar = () => {
                if (sidebar) sidebar.classList.add('-translate-x-full');
                if (overlay) overlay.classList.add('hidden');
            };

            openBtn?.addEventListener('click', openSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            overlay?.addEventListener('click', closeSidebar);

            const desktopToggleButton = document.getElementById('sidebar-toggle-desktop');
            const body = document.body;

            const toggleDesktopSidebar = () => {
                body.classList.toggle('sidebar-collapsed');
                const isCollapsed = body.classList.contains('sidebar-collapsed');
                localStorage.setItem('sidebarState', isCollapsed ? 'collapsed' : 'open');
            };

            desktopToggleButton?.addEventListener('click', toggleDesktopSidebar);

            if (window.innerWidth >= 768) {
                if (localStorage.getItem('sidebarState') === 'collapsed') {
                    body.classList.add('sidebar-collapsed');
                }
            }

            // === Sidebar Theme Toggle (Dark / Light White) ===
            const themeBtn = document.getElementById('sidebar-theme-toggle');
            const themeBtnMenu = document.getElementById('sidebar-theme-toggle-menu');
            const themeBtnMobile = document.getElementById('sidebar-theme-toggle-mobile');
            const themeIcon = document.getElementById('sidebar-theme-icon');
            const themeIconMenu = document.getElementById('sidebar-theme-icon-menu');
            const themeIconMobile = document.getElementById('sidebar-theme-icon-mobile');
            const themeLabel = document.getElementById('sidebar-theme-label');

            const syncThemeUI = () => {
                const isLight = body.classList.contains('sidebar-light');
                if (themeIcon) {
                    themeIcon.className = isLight
                        ? 'fa-solid fa-moon text-xs text-slate-700'
                        : 'fa-solid fa-sun text-xs text-amber-500';
                }
                if (themeIconMenu) {
                    themeIconMenu.className = isLight
                        ? 'fa-solid fa-moon w-4 text-center text-slate-700'
                        : 'fa-solid fa-sun w-4 text-center text-amber-500';
                }
                if (themeIconMobile) {
                    themeIconMobile.className = isLight
                        ? 'fa-solid fa-moon text-xs text-slate-700'
                        : 'fa-solid fa-sun text-xs text-amber-500';
                }
                if (themeLabel) {
                    themeLabel.textContent = isLight ? 'Ganti ke Sidebar Gelap' : 'Ganti ke Sidebar Putih';
                }
            };

            const toggleSidebarTheme = () => {
                body.classList.toggle('sidebar-light');
                const isLight = body.classList.contains('sidebar-light');
                localStorage.setItem('adminSidebarTheme', isLight ? 'light' : 'dark');
                syncThemeUI();
            };

            themeBtn?.addEventListener('click', toggleSidebarTheme);
            themeBtnMenu?.addEventListener('click', toggleSidebarTheme);
            themeBtnMobile?.addEventListener('click', toggleSidebarTheme);
            syncThemeUI();

            // === Admin Profile Dropdown ===
            const profileBtn = document.getElementById('admin-profile-dropdown-btn');
            const profileMenu = document.getElementById('admin-profile-dropdown-menu');
            const profileWrap = document.getElementById('admin-profile-dropdown-wrap');

            profileBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                profileMenu?.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (profileWrap && !profileWrap.contains(e.target)) {
                    profileMenu?.classList.add('hidden');
                }
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') profileMenu?.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
