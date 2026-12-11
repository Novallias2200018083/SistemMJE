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
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        body.sidebar-collapsed .content-wrapper {
            margin-left: 76px;
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <div class="relative min-h-screen">
        <!-- Sidebar Admin -->
        @include('layouts.admin-navigation')

        <!-- Area Konten Utama -->
        <div class="content-wrapper md:ml-64 min-h-screen flex flex-col">
            <!-- Header Desktop (Sticky, sejajar tinggi h-16 + strip 3px dengan sidebar) -->
            <div class="hidden md:block sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="h-[3px] w-full bg-slate-100"></div>
                <header class="h-16 px-6 lg:px-8 flex justify-between items-center gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <button id="sidebar-toggle-desktop" type="button" aria-label="Toggle Sidebar"
                            class="w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-slate-900 hover:bg-slate-50 flex items-center justify-center transition-colors shrink-0 focus:outline-none">
                            <i class="fa-solid fa-bars text-sm"></i>
                        </button>
                        <div class="h-6 w-px bg-slate-200 shrink-0"></div>
                        <div class="min-w-0">
                            <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight truncate">{{ $header ?? 'Admin Panel' }}</h1>
                            <p class="text-xs text-slate-500 leading-tight mt-0.5 truncate">{{ $subheader ?? 'Ringkasan sistem Muhammadiyah Jogja Expo #4' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('home') }}" target="_blank"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                            <i class="fa-solid fa-arrow-up-right-from-square text-[11px] text-slate-400"></i>
                            <span>Lihat Situs</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors">
                                <i class="fa-solid fa-arrow-right-from-bracket text-[11px]"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </header>
            </div>

            <!-- Header Mobile (Sticky) -->
            <div class="sticky top-0 z-10 md:hidden bg-white border-b border-slate-200">
                <div class="h-[3px] w-full flex">
                    <div class="w-1/2 bg-sky-600"></div>
                    <div class="w-1/4 bg-emerald-500"></div>
                    <div class="w-1/4 bg-amber-500"></div>
                </div>
                <header class="h-14 px-4 flex justify-between items-center gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center p-1 shrink-0">
                            <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-slate-900 leading-none truncate">{{ $header ?? 'Admin Panel' }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-none truncate">MJE #4 Admin</p>
                        </div>
                    </div>
                    <button id="admin-sidebar-open-btn" type="button" aria-label="Buka Menu"
                        class="w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 flex items-center justify-center focus:outline-none">
                        <i class="fa-solid fa-bars text-sm"></i>
                    </button>
                </header>
            </div>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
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
        });
    </script>
</body>
</html>
