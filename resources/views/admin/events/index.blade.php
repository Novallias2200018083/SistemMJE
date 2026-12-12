<x-admin-layout>
    <x-slot name="header">Manajemen Acara</x-slot>
    <x-slot name="subheader">Kelola jadwal, lokasi, dan rincian sesi acara Muhammadiyah Jogja Expo #4</x-slot>

    @php
        $h1 = $eventStats[1] ?? 0;
        $h2 = $eventStats[2] ?? 0;
        $h3 = $eventStats[3] ?? 0;
        $p1 = $totalEvents > 0 ? round(($h1 / $totalEvents) * 100, 1) : 0;
        $p2 = $totalEvents > 0 ? round(($h2 / $totalEvents) * 100, 1) : 0;
        $p3 = $totalEvents > 0 ? round(($h3 / $totalEvents) * 100, 1) : 0;
    @endphp

    <div class="space-y-6">
        <!-- Top Command Bar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-calendar-days text-sm"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Direktori Jadwal & Sesi Acara</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold text-slate-600 tabular-nums">
                            {{ number_format($totalEvents, 0, ',', '.') }} sesi
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Atur rundown acara selama 3 hari pelaksanaan expo agar langsung sinkron dengan halaman publik.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('home') }}#jadwal" target="_blank"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square text-slate-400 text-[11px]"></i>
                    <span>Lihat di Publik</span>
                </a>
                <button type="button" onclick="openModal()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition-colors">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Tambah Acara</span>
                </button>
            </div>
        </div>

        <!-- 4 Symmetrical KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Card 1: Total Acara -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Sesi Acara</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($totalEvents, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">sesi</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-layer-group text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Durasi Expo</span>
                        <span class="font-bold text-slate-800">3 Hari Pelaksanaan</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-slate-900" style="width: 100%"></div>
                </div>
            </div>

            <!-- Card 2: Hari 1 -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Agenda Hari 1</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($h1, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">sesi ({{ $p1 }}%)</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-calendar-day text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Tanggal</span>
                        <span class="font-bold text-sky-700">{{ \Carbon\Carbon::parse($eventDates[1])->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-sky-600" style="width: {{ min(100, $p1) }}%"></div>
                </div>
            </div>

            <!-- Card 3: Hari 2 -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Agenda Hari 2</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($h2, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">sesi ({{ $p2 }}%)</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-calendar-day text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Tanggal</span>
                        <span class="font-bold text-emerald-700">{{ \Carbon\Carbon::parse($eventDates[2])->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-emerald-500" style="width: {{ min(100, $p2) }}%"></div>
                </div>
            </div>

            <!-- Card 4: Hari 3 -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Agenda Hari 3</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($h3, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">sesi ({{ $p3 }}%)</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-calendar-day text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Tanggal</span>
                        <span class="font-bold text-amber-700">{{ \Carbon\Carbon::parse($eventDates[3])->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-amber-500" style="width: {{ min(100, $p3) }}%"></div>
                </div>
            </div>
        </div>

        <!-- Main Card with Tabs -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <!-- Tab Header -->
            <div class="px-5 sm:px-6 pt-4 border-b border-slate-200 bg-slate-50/50">
                <nav class="-mb-px flex flex-wrap gap-6" id="tabs">
                    <a href="#jadwal"
                        class="tab-link inline-flex items-center gap-2 pb-3.5 px-1 border-b-2 border-slate-900 text-xs sm:text-sm font-bold text-slate-900 transition-colors focus:outline-none">
                        <i class="fa-solid fa-table-columns text-xs"></i>
                        <span>Papan Jadwal 3 Hari</span>
                    </a>
                    <a href="#daftar"
                        class="tab-link inline-flex items-center gap-2 pb-3.5 px-1 border-b-2 border-transparent text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition-colors focus:outline-none">
                        <i class="fa-solid fa-list text-xs"></i>
                        <span>Daftar Lengkap</span>
                    </a>
                </nav>
            </div>

            <div class="p-5 sm:p-6">
                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium flex items-center gap-2.5" role="alert">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm" role="alert">
                        <p class="font-bold flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Gagal menyimpan acara, periksa isian berikut:</span>
                        </p>
                        <ul class="mt-2 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="tab-contents">
                    <!-- TAB 1: PAPAN JADWAL 3 HARI -->
                    <div id="jadwal" class="tab-content">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                            @php
                                $dayAccent = [
                                    1 => ['badge' => 'bg-sky-50 text-sky-700 border-sky-200', 'dot' => 'bg-sky-600'],
                                    2 => ['badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
                                    3 => ['badge' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'],
                                ];
                            @endphp
                            @for ($i = 1; $i <= 3; $i++)
                                @php
                                    $dayEvents = $eventsByDay->get($i, collect());
                                    $accent = $dayAccent[$i];
                                @endphp
                                <div class="rounded-2xl border border-slate-200 bg-slate-50/60 flex flex-col overflow-hidden">
                                    <!-- Column Header -->
                                    <div class="px-4 py-3.5 bg-white border-b border-slate-200 flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="w-2.5 h-2.5 rounded-full {{ $accent['dot'] }} shrink-0"></span>
                                            <div class="min-w-0">
                                                <h3 class="text-sm font-extrabold text-slate-900 leading-none">Hari Ke-{{ $i }}</h3>
                                                <p class="text-[11px] text-slate-500 mt-1 leading-none">
                                                    {{ \Carbon\Carbon::parse($eventDates[$i])->translatedFormat('l, d M Y') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span class="px-2 py-0.5 rounded-md border text-[11px] font-bold tabular-nums {{ $accent['badge'] }}">
                                                {{ $dayEvents->count() }} sesi
                                            </span>
                                            <button type="button" onclick="openModal({{ $i }})" title="Tambah acara di Hari {{ $i }}"
                                                class="w-7 h-7 rounded-lg border border-slate-200 bg-white hover:bg-slate-900 hover:text-white text-slate-600 flex items-center justify-center transition-colors">
                                                <i class="fa-solid fa-plus text-[11px]"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Event Cards List -->
                                    <div class="p-3.5 space-y-2.5 flex-1">
                                        @forelse ($dayEvents as $event)
                                            <div class="bg-white rounded-xl border border-slate-200 p-3.5 hover:border-sky-300 transition-colors">
                                                <div class="flex items-start justify-between gap-2">
                                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold tabular-nums">
                                                        <i class="fa-regular fa-clock text-[10px] text-sky-600"></i>
                                                        {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }}
                                                    </span>

                                                    <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white divide-x divide-slate-200 overflow-hidden shrink-0">
                                                        <button type="button" onclick="editEvent({{ $event->id }})" title="Edit Acara"
                                                            class="w-7 h-7 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                                            <i class="fa-solid fa-pen text-[10px]"></i>
                                                        </button>
                                                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="inline m-0"
                                                            onsubmit="return confirm('Yakin hapus acara ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Hapus Acara"
                                                                class="w-7 h-7 hover:bg-red-50 hover:text-red-600 text-slate-500 inline-flex items-center justify-center transition-colors">
                                                                <i class="fa-solid fa-trash text-[10px]"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <h4 class="text-[13px] font-bold text-slate-900 leading-snug mt-2">{{ $event->title }}</h4>

                                                @if ($event->description)
                                                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                                        {{ $event->description }}
                                                    </p>
                                                @endif

                                                <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
                                                    <i class="fa-solid fa-location-dot text-[10px] text-amber-500"></i>
                                                    <span class="truncate">{{ $event->location }}</span>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="py-10 text-center rounded-xl border border-dashed border-slate-300 bg-white/60">
                                                <i class="fa-regular fa-calendar-xmark text-xl text-slate-300 mb-2"></i>
                                                <p class="text-xs font-semibold text-slate-500">Belum ada sesi di Hari {{ $i }}</p>
                                                <button type="button" onclick="openModal({{ $i }})"
                                                    class="mt-2 text-[11px] font-bold text-sky-600 hover:text-sky-700">
                                                    + Tambah Sekarang
                                                </button>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- TAB 2: DAFTAR LENGKAP (LIVE SEARCH + TABLE) -->
                    <div id="daftar" class="tab-content hidden space-y-4">
                        <!-- Live Filter Bar -->
                        <form id="events-filter-form" action="{{ route('admin.events.index') }}" method="GET"
                            class="bg-slate-50 border border-slate-200 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                            <div class="lg:col-span-7">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="event_search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Pencarian Cepat</label>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Live Search
                                    </span>
                                </div>
                                <div class="relative">
                                    <span id="events-search-icon" class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                    </span>
                                    <input type="text" name="search" id="event_search" value="{{ request('search') }}" autocomplete="off"
                                        placeholder="Ketik judul acara, lokasi, atau deskripsi..."
                                        class="w-full pl-9 pr-9 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors">
                                    <button type="button" id="events-search-clear" aria-label="Hapus pencarian"
                                        class="{{ request('search') ? 'flex' : 'hidden' }} absolute inset-y-0 right-0 pr-3 items-center text-slate-400 hover:text-slate-700 focus:outline-none">
                                        <i class="fa-solid fa-xmark text-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="lg:col-span-4">
                                <label for="filter_day" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Filter Hari</label>
                                <div class="relative custom-dropdown" id="filter-day-dropdown">
                                    <select name="filter_day" id="filter_day" class="sr-only" tabindex="-1" aria-hidden="true">
                                        <option value="" {{ request('filter_day') ? '' : 'selected' }}>Semua Hari (Hari 1–3)</option>
                                        <option value="1" {{ request('filter_day') == 1 ? 'selected' : '' }}>Hari 1 ({{ \Carbon\Carbon::parse($eventDates[1])->translatedFormat('d M') }})</option>
                                        <option value="2" {{ request('filter_day') == 2 ? 'selected' : '' }}>Hari 2 ({{ \Carbon\Carbon::parse($eventDates[2])->translatedFormat('d M') }})</option>
                                        <option value="3" {{ request('filter_day') == 3 ? 'selected' : '' }}>Hari 3 ({{ \Carbon\Carbon::parse($eventDates[3])->translatedFormat('d M') }})</option>
                                    </select>
                                    <button type="button"
                                        class="dropdown-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors text-left">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i class="fa-regular fa-calendar text-xs"></i>
                                        </span>
                                        <span class="dropdown-label truncate text-slate-800 font-medium">Semua Hari (Hari 1–3)</span>
                                        <i class="fa-solid fa-chevron-down dropdown-chevron text-[11px] text-slate-400 transition-transform duration-200 ml-2 shrink-0"></i>
                                    </button>
                                    <div class="dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50"></div>
                                </div>
                            </div>

                            <div class="lg:col-span-1 flex items-center">
                                <button type="button" id="events-filter-reset" title="Reset Filter"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-600 text-xs font-bold transition-colors">
                                    <i class="fa-solid fa-rotate-left text-xs"></i>
                                    <span class="lg:hidden">Reset</span>
                                </button>
                            </div>
                        </form>

                        <!-- Live Swappable Table Container -->
                        <div id="events-table-container" class="space-y-3 transition-opacity duration-150">
                            <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs text-slate-500">
                                <p>
                                    Menampilkan <strong class="text-slate-800">{{ $listedEvents->count() }}</strong> sesi acara
                                </p>
                                @if (request()->filled('search') || request()->filled('filter_day'))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 border border-sky-100 text-[11px] font-bold">
                                        <i class="fa-solid fa-filter text-[9px]"></i>Filter aktif
                                    </span>
                                @endif
                            </div>

                            @if ($listedEvents->count() > 0)
                                <div class="overflow-x-auto border border-slate-200 rounded-xl bg-white">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                <th class="py-3 pl-4 pr-2 w-12 text-center">#</th>
                                                <th class="py-3 px-4">Acara & Deskripsi</th>
                                                <th class="py-3 px-4 w-28">Hari</th>
                                                <th class="py-3 px-4 w-40">Waktu</th>
                                                <th class="py-3 px-4 w-48">Lokasi</th>
                                                <th class="py-3 pl-3 pr-4 text-right w-28">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-sm">
                                            @foreach ($listedEvents as $idx => $event)
                                                @php
                                                    $dayBadgeClass = match ((int) $event->day) {
                                                        1 => 'bg-sky-50 text-sky-700 border-sky-200',
                                                        2 => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                                                    };
                                                @endphp
                                                <tr class="hover:bg-slate-50/80 transition-colors">
                                                    <td class="py-3 pl-4 pr-2 text-center text-xs font-semibold text-slate-400 tabular-nums">
                                                        {{ $idx + 1 }}
                                                    </td>
                                                    <td class="py-3 px-4">
                                                        <p class="font-bold text-slate-900 text-[13px] leading-snug">{{ $event->title }}</p>
                                                        @if ($event->description)
                                                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1 max-w-md">{{ $event->description }}</p>
                                                        @endif
                                                    </td>
                                                    <td class="py-3 px-4 whitespace-nowrap">
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md border text-[11px] font-bold {{ $dayBadgeClass }}">
                                                            Hari {{ $event->day }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4 whitespace-nowrap">
                                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-800 tabular-nums">
                                                            <i class="fa-regular fa-clock text-[11px] text-slate-400"></i>
                                                            {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4">
                                                        <span class="inline-flex items-center gap-1.5 text-xs text-slate-600">
                                                            <i class="fa-solid fa-location-dot text-[11px] text-amber-500 shrink-0"></i>
                                                            <span class="truncate max-w-[180px]">{{ $event->location }}</span>
                                                        </span>
                                                    </td>
                                                    <td class="py-3 pl-3 pr-4 text-right whitespace-nowrap">
                                                        <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white divide-x divide-slate-200 overflow-hidden">
                                                            <button type="button" onclick="editEvent({{ $event->id }})" title="Edit Acara"
                                                                class="w-8 h-8 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                                                <i class="fa-solid fa-pen text-xs"></i>
                                                            </button>
                                                            <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="inline m-0"
                                                                onsubmit="return confirm('Yakin hapus acara ini?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" title="Hapus Acara"
                                                                    class="w-8 h-8 hover:bg-red-50 hover:text-red-600 text-slate-500 inline-flex items-center justify-center transition-colors">
                                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-14 px-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/50">
                                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <i class="fa-regular fa-calendar-xmark text-lg"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">Tidak ada acara ditemukan</p>
                                    <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian atau filter hari yang dipilih.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah / Edit Acara -->
    <div id="eventModal" class="fixed inset-0 bg-slate-950/60 backdrop-blur-[1px] hidden items-center justify-center p-4 z-50 overflow-y-auto">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl my-auto">
            <!-- Dark Modal Header -->
            <div class="bg-slate-900 text-white px-6 py-4 rounded-t-2xl flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 text-sky-400 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-plus text-xs"></i>
                    </div>
                    <div>
                        <h3 id="modalTitle" class="text-base font-extrabold leading-tight">Tambah Acara Baru</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Lengkapi detail sesi acara MJE #4</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal()" aria-label="Tutup"
                    class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form id="eventForm" method="POST" class="p-6 space-y-4">
                @csrf
                <div id="formMethod"></div>

                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700 mb-1.5">Judul Acara <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" required placeholder="Contoh: Kajian Akbar Pembukaan"
                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="day" class="block text-xs font-bold text-slate-700 mb-1.5">Hari Pelaksanaan <span class="text-red-500">*</span></label>
                        <div class="relative custom-dropdown" id="modal-day-dropdown">
                            <select name="day" id="day" required class="sr-only" tabindex="-1" aria-hidden="true">
                                <option value="1">Hari 1 ({{ \Carbon\Carbon::parse($eventDates[1])->translatedFormat('d M Y') }})</option>
                                <option value="2">Hari 2 ({{ \Carbon\Carbon::parse($eventDates[2])->translatedFormat('d M Y') }})</option>
                                <option value="3">Hari 3 ({{ \Carbon\Carbon::parse($eventDates[3])->translatedFormat('d M Y') }})</option>
                            </select>
                            <button type="button"
                                class="dropdown-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-calendar-day text-xs"></i>
                                </span>
                                <span class="dropdown-label truncate text-slate-800 font-medium">Hari 1</span>
                                <i class="fa-solid fa-chevron-down dropdown-chevron text-[11px] text-slate-400 transition-transform duration-200 ml-2 shrink-0"></i>
                            </button>
                            <div class="dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50"></div>
                        </div>
                    </div>
                    <div>
                        <label for="location" class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi / Panggung <span class="text-red-500">*</span></label>
                        <input type="text" name="location" id="location" required placeholder="Contoh: Main Stage Hall A"
                            class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Waktu Mulai <span class="text-red-500">*</span></label>
                        <div class="relative custom-datetime-picker" id="start-time-picker">
                            <input type="hidden" name="start_time" id="start_time" value="{{ $eventDates[1] }}T08:00" required>
                            <button type="button"
                                class="dt-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-regular fa-clock text-xs"></i>
                                </span>
                                <span class="dt-label truncate text-slate-800 font-medium tabular-nums">Pilih tanggal & jam</span>
                                <i class="fa-solid fa-chevron-down text-[11px] text-slate-400 ml-2 shrink-0"></i>
                            </button>
                            <div class="dt-popover hidden absolute left-0 sm:left-0 mt-1.5 w-[310px] sm:w-[390px] bg-white rounded-2xl shadow-2xl border border-slate-200 z-50"></div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Waktu Selesai <span class="text-red-500">*</span></label>
                        <div class="relative custom-datetime-picker" id="end-time-picker">
                            <input type="hidden" name="end_time" id="end_time" value="{{ $eventDates[1] }}T10:00" required>
                            <button type="button"
                                class="dt-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-regular fa-clock text-xs"></i>
                                </span>
                                <span class="dt-label truncate text-slate-800 font-medium tabular-nums">Pilih tanggal & jam</span>
                                <i class="fa-solid fa-chevron-down text-[11px] text-slate-400 ml-2 shrink-0"></i>
                            </button>
                            <div class="dt-popover hidden absolute right-0 mt-1.5 w-[310px] sm:w-[390px] bg-white rounded-2xl shadow-2xl border border-slate-200 z-50"></div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Acara <span class="text-red-500">*</span></label>
                    <textarea name="description" id="description" rows="3" required placeholder="Ringkasan kegiatan atau pembicara..."
                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs sm:text-sm font-bold transition-colors">
                        <i class="fa-solid fa-check text-xs"></i>
                        <span>Simpan Acara</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    @include('admin.events.partials.picker-assets')
    <script>
        const eventDatesMap = @json($eventDates);
        const modal = document.getElementById('eventModal');
        const form = document.getElementById('eventForm');
        const modalTitle = document.getElementById('modalTitle');
        const formMethod = document.getElementById('formMethod');

        function openModal(presetDay = 1) {
            form.reset();
            form.action = "{{ route('admin.events.store') }}";
            modalTitle.textContent = "Tambah Acara Baru";
            formMethod.innerHTML = "";

            const dayVal = String(presetDay || 1);
            const daySelect = document.getElementById('day');
            daySelect.value = dayVal;
            document.getElementById('modal-day-dropdown')?.syncDropdown?.();

            const dateStr = eventDatesMap[dayVal] || eventDatesMap[1];
            if (dateStr) {
                document.getElementById('start-time-picker')?.setDateTimeValue?.(`${dateStr}T08:00`);
                document.getElementById('end-time-picker')?.setDateTimeValue?.(`${dateStr}T10:00`);
            }

            window.MjePickers?.closeAllPopovers();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            window.MjePickers?.closeAllPopovers();
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async function editEvent(id) {
            try {
                const response = await fetch(`/admin/events/${id}`);
                if (!response.ok) throw new Error('Gagal memuat data acara');
                const event = await response.json();

                form.reset();
                form.action = `/admin/events/${id}`;
                modalTitle.textContent = "Edit Detail Acara";
                formMethod.innerHTML = `@method('PATCH')`;

                document.getElementById('title').value = event.title || '';
                document.getElementById('description').value = event.description || '';
                document.getElementById('location').value = event.location || '';
                document.getElementById('day').value = event.day || 1;
                document.getElementById('modal-day-dropdown')?.syncDropdown?.();

                document.getElementById('start-time-picker')?.setDateTimeValue?.((event.start_time || '').slice(0, 16));
                document.getElementById('end-time-picker')?.setDateTimeValue?.((event.end_time || '').slice(0, 16));

                window.MjePickers?.closeAllPopovers();
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } catch (err) {
                alert('Tidak dapat memuat data acara. Silakan coba lagi.');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            window.MjePickers.initDropdowns();
            window.MjePickers.initDateTimePickers(eventDatesMap);
            // === Tabs ===
            const tabs = document.querySelectorAll('.tab-link');
            const contents = document.querySelectorAll('.tab-content');

            function switchTab(targetId) {
                contents.forEach(c => c.classList.toggle('hidden', '#' + c.id !== targetId));
                tabs.forEach(t => {
                    const isActive = t.getAttribute('href') === targetId;
                    t.classList.toggle('border-slate-900', isActive);
                    t.classList.toggle('text-slate-900', isActive);
                    t.classList.toggle('font-bold', isActive);
                    t.classList.toggle('border-transparent', !isActive);
                    t.classList.toggle('text-slate-500', !isActive);
                    t.classList.toggle('font-semibold', !isActive);
                });
                if (window.location.hash !== targetId) {
                    history.replaceState(null, null, window.location.pathname + window.location.search + targetId);
                }
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    switchTab(this.getAttribute('href'));
                });
            });

            if (window.location.hash && document.querySelector(window.location.hash)) {
                switchTab(window.location.hash);
            }

            // === Modal Backdrop & Escape ===
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });

            // === Live Search & Day Filter (AJAX Fetch Swap) ===
            const filterForm = document.getElementById('events-filter-form');
            const searchInput = document.getElementById('event_search');
            const searchClear = document.getElementById('events-search-clear');
            const searchIcon = document.getElementById('events-search-icon');
            const daySelect = document.getElementById('filter_day');
            const resetBtn = document.getElementById('events-filter-reset');
            const tableContainer = document.getElementById('events-table-container');
            let debounceTimer = null;
            let activeController = null;

            const buildFilterUrl = () => {
                const params = new URLSearchParams();
                if (searchInput && searchInput.value.trim() !== '') params.set('search', searchInput.value.trim());
                if (daySelect && daySelect.value) params.set('filter_day', daySelect.value);
                const base = filterForm.getAttribute('action');
                const qs = params.toString();
                return qs ? `${base}?${qs}` : base;
            };

            const fetchEvents = async (url) => {
                if (!tableContainer) return;
                if (activeController) activeController.abort();
                activeController = new AbortController();

                tableContainer.classList.add('opacity-50');
                if (searchIcon) searchIcon.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xs text-sky-600"></i>';

                try {
                    const res = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: activeController.signal
                    });
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextContainer = doc.getElementById('events-table-container');
                    if (nextContainer) {
                        tableContainer.innerHTML = nextContainer.innerHTML;
                        history.replaceState(null, '', url + (window.location.hash || '#daftar'));
                    }
                } catch (err) {
                    if (err.name !== 'AbortError') console.error(err);
                } finally {
                    tableContainer.classList.remove('opacity-50');
                    if (searchIcon) searchIcon.innerHTML = '<i class="fa-solid fa-magnifying-glass text-xs"></i>';
                }
            };

            const toggleClearBtn = () => {
                if (!searchClear || !searchInput) return;
                const hasVal = searchInput.value.trim() !== '';
                searchClear.classList.toggle('hidden', !hasVal);
                searchClear.classList.toggle('flex', hasVal);
            };

            filterForm?.addEventListener('submit', (e) => {
                e.preventDefault();
                fetchEvents(buildFilterUrl());
            });

            searchInput?.addEventListener('input', () => {
                toggleClearBtn();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => fetchEvents(buildFilterUrl()), 220);
            });

            searchClear?.addEventListener('click', () => {
                if (!searchInput) return;
                searchInput.value = '';
                toggleClearBtn();
                fetchEvents(buildFilterUrl());
                searchInput.focus();
            });

            daySelect?.addEventListener('change', () => fetchEvents(buildFilterUrl()));

            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (daySelect) {
                    daySelect.value = '';
                    document.getElementById('filter-day-dropdown')?.syncDropdown?.();
                }
                toggleClearBtn();
                fetchEvents(filterForm.getAttribute('action'));
            });
        });
    </script>
    @endpush
</x-admin-layout>
