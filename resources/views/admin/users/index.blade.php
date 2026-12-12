<x-admin-layout>
    <x-slot name="header">Manajemen Pengguna</x-slot>
    <x-slot name="subheader">Kelola data peserta, analisis demografi, dan ekspor laporan</x-slot>

    <div class="space-y-6">
        <!-- Top Command Bar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-users text-sm text-sky-400"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Direktori Peserta Event</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold text-slate-600 tabular-nums">
                            {{ number_format($totalAttendees, 0, ',', '.') }} terdaftar
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Cari peserta, pantau status presensi 3 hari, lihat demografi, atau unduh laporan CSV.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.export.users.complete') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors">
                    <i class="fa-solid fa-file-excel text-emerald-600 text-xs"></i>
                    <span>Export Excel</span>
                </a>
                <a href="{{ route('admin.users.create') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition-colors">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Tambah Peserta</span>
                </a>
            </div>
        </div>

        <!-- 4 KPI Cards -->
        @php
            $h1 = $dailyAttendance[1] ?? 0;
            $h2 = $dailyAttendance[2] ?? 0;
            $h3 = $dailyAttendance[3] ?? 0;
            $p1 = $totalAttendees > 0 ? round(($h1 / $totalAttendees) * 100, 1) : 0;
            $p2 = $totalAttendees > 0 ? round(($h2 / $totalAttendees) * 100, 1) : 0;
            $p3 = $totalAttendees > 0 ? round(($h3 / $totalAttendees) * 100, 1) : 0;
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Card 1: Total Peserta -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Peserta</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($totalAttendees, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">orang</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-group text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Sebaran Wilayah</span>
                        <span class="font-bold text-slate-800">{{ $regencies->count() }} wilayah</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-slate-900" style="width: 100%"></div>
                </div>
            </div>

            <!-- Card 2: Hadir Hari 1 -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Hadir Hari 1</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($h1, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400">/ {{ number_format($totalAttendees, 0, ',', '.') }}</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-calendar-check text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Tingkat Kehadiran</span>
                        <span class="font-bold text-sky-700 tabular-nums">{{ $p1 }}%</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-sky-600" style="width: {{ min(100, $p1) }}%"></div>
                </div>
            </div>

            <!-- Card 3: Hadir Hari 2 -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Hadir Hari 2</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($h2, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400">/ {{ number_format($totalAttendees, 0, ',', '.') }}</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-calendar-check text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Tingkat Kehadiran</span>
                        <span class="font-bold text-emerald-700 tabular-nums">{{ $p2 }}%</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-emerald-500" style="width: {{ min(100, $p2) }}%"></div>
                </div>
            </div>

            <!-- Card 4: Hadir Hari 3 -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Hadir Hari 3</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($h3, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400">/ {{ number_format($totalAttendees, 0, ',', '.') }}</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-calendar-check text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Tingkat Kehadiran</span>
                        <span class="font-bold text-amber-700 tabular-nums">{{ $p3 }}%</span>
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
                    <a href="#daftar"
                        class="tab-link inline-flex items-center gap-2 pb-3.5 px-1 border-b-2 border-slate-900 text-xs sm:text-sm font-bold text-slate-900 transition-colors focus:outline-none">
                        <i class="fa-solid fa-list text-xs"></i>
                        <span>Daftar Peserta</span>
                    </a>
                    <a href="#analisis"
                        class="tab-link inline-flex items-center gap-2 pb-3.5 px-1 border-b-2 border-transparent text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition-colors focus:outline-none">
                        <i class="fa-solid fa-chart-column text-xs"></i>
                        <span>Analisis Demografi</span>
                    </a>
                    <a href="#laporan"
                        class="tab-link inline-flex items-center gap-2 pb-3.5 px-1 border-b-2 border-transparent text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition-colors focus:outline-none">
                        <i class="fa-solid fa-file-export text-xs"></i>
                        <span>Laporan & Export</span>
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

                <div id="tab-contents">
                    <!-- TAB 1: DAFTAR PESERTA -->
                    <div id="daftar" class="tab-content space-y-4">
                        <!-- Live Filter & Search Bar -->
                        <form id="users-filter-form" action="{{ route('admin.users.index') }}" method="GET"
                            class="bg-slate-50 border border-slate-200 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                            <div class="lg:col-span-5">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Pencarian Cepat</label>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Live Search
                                    </span>
                                </div>
                                <div class="relative">
                                    <span id="users-search-icon" class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                    </span>
                                    <input type="text" name="search" id="search" value="{{ request('search') }}" autocomplete="off"
                                        placeholder="Ketik nama, token, no. HP, wilayah, atau pekerjaan..."
                                        class="w-full pl-9 pr-9 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors">
                                    <button type="button" id="users-search-clear" aria-label="Hapus pencarian"
                                        class="{{ request('search') ? 'flex' : 'hidden' }} absolute inset-y-0 right-0 pr-3 items-center text-slate-400 hover:text-slate-700 focus:outline-none">
                                        <i class="fa-solid fa-xmark text-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="lg:col-span-3">
                                <label for="regency" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kabupaten / Kota</label>
                                <select name="regency" id="regency"
                                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors">
                                    <option value="Semua">Semua Wilayah</option>
                                    @foreach ($regencies as $regency)
                                        <option value="{{ $regency }}" {{ request('regency') == $regency ? 'selected' : '' }}>
                                            {{ $regency }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lg:col-span-3">
                                <label for="attendance_status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Kehadiran</label>
                                <select name="attendance_status" id="attendance_status"
                                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors">
                                    <option value="">Semua Status</option>
                                    <option value="Hadir" {{ request('attendance_status') == 'Hadir' ? 'selected' : '' }}>Sudah Hadir</option>
                                    <option value="Tidak Hadir" {{ request('attendance_status') == 'Tidak Hadir' ? 'selected' : '' }}>Belum Hadir</option>
                                </select>
                            </div>

                            <div class="lg:col-span-1 flex items-center">
                                <button type="button" id="users-filter-reset" title="Reset Semua Filter"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-600 text-xs font-bold transition-colors">
                                    <i class="fa-solid fa-rotate-left text-xs"></i>
                                    <span class="lg:hidden">Reset</span>
                                </button>
                            </div>
                        </form>

                        <!-- Live Swappable Table Container -->
                        <div id="users-table-container" class="space-y-3 transition-opacity duration-150">
                            <!-- Result Summary Bar -->
                            <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs text-slate-500">
                                <p>
                                    @if ($attendees->total() > 0)
                                        Menampilkan <strong class="text-slate-800">{{ $attendees->firstItem() }}–{{ $attendees->lastItem() }}</strong>
                                        dari <strong class="text-slate-800">{{ number_format($attendees->total(), 0, ',', '.') }}</strong> peserta
                                    @else
                                        Menampilkan <strong class="text-slate-800">0</strong> peserta
                                    @endif
                                </p>
                                @if (request()->filled('search') || (request()->filled('regency') && request('regency') !== 'Semua') || request()->filled('attendance_status'))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 border border-sky-100 text-[11px] font-bold">
                                        <i class="fa-solid fa-filter text-[9px]"></i>Filter aktif
                                    </span>
                                @endif
                            </div>

                            <!-- Responsive Attendee Table -->
                            @if ($attendees->count() > 0)
                                <div class="overflow-x-auto border border-slate-200 rounded-xl bg-white">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                <th class="py-3 pl-4 pr-2 w-12 text-center">#</th>
                                                <th class="py-3 px-4">Nama Peserta</th>
                                                <th class="py-3 px-4 w-40">Token Tiket</th>
                                                <th class="py-3 px-4">Wilayah & Kontak</th>
                                                <th class="py-3 px-4 w-52">Presensi 3 Hari</th>
                                                <th class="py-3 pl-3 pr-4 text-right w-32">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-sm">
                                            @foreach ($attendees as $idx => $attendee)
                                                @php
                                                    $rowNum = ($attendees->firstItem() ?? 1) + $idx;
                                                    $hadir1 = $attendee->attendances->contains('day', 1);
                                                    $hadir2 = $attendee->attendances->contains('day', 2);
                                                    $hadir3 = $attendee->attendances->contains('day', 3);
                                                    $totalHadir = $attendee->attendances->count();
                                                @endphp
                                                <tr class="hover:bg-slate-50/80 transition-colors">
                                                    <!-- Row Num -->
                                                    <td class="py-3 pl-4 pr-2 text-center text-xs font-semibold text-slate-400 tabular-nums">
                                                        {{ $rowNum }}
                                                    </td>

                                                    <!-- Nama Peserta & Pekerjaan -->
                                                    <td class="py-3 px-4">
                                                        <div class="min-w-0">
                                                            <p class="font-bold text-slate-900 text-[13px] leading-snug truncate">{{ $attendee->name }}</p>
                                                            <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                                                {{ $attendee->jobs ?: 'Pekerjaan belum diisi' }} · {{ $attendee->age }} tahun
                                                            </p>
                                                        </div>
                                                    </td>

                                                    <!-- Token Tiket -->
                                                    <td class="py-3 px-4 whitespace-nowrap">
                                                        <button type="button" data-copy-token="{{ $attendee->token }}" title="Klik untuk salin token"
                                                            class="copy-token-btn inline-flex items-center gap-1.5 font-mono text-[11px] font-bold px-2.5 py-1 rounded-md bg-slate-100 hover:bg-sky-50 hover:text-sky-700 hover:border-sky-200 text-slate-700 border border-slate-200/80 transition-colors">
                                                            <span>{{ $attendee->token }}</span>
                                                            <i class="fa-regular fa-copy text-[10px] text-slate-400"></i>
                                                        </button>
                                                    </td>

                                                    <!-- Wilayah & Kontak -->
                                                    <td class="py-3 px-4">
                                                        <p class="text-xs font-semibold text-slate-800 leading-snug">{{ $attendee->regency ?: '-' }}</p>
                                                        <p class="text-[11px] text-slate-500 mt-0.5 tabular-nums">
                                                            {{ $attendee->phone_number }}
                                                        </p>
                                                    </td>

                                                    <!-- Presensi 3 Hari -->
                                                    <td class="py-3 px-4 whitespace-nowrap">
                                                        <div class="inline-flex items-center gap-2">
                                                            <div class="inline-flex items-center rounded-lg border border-slate-200 overflow-hidden divide-x divide-slate-200 text-[11px] font-bold">
                                                                <span class="px-2 py-1 {{ $hadir1 ? 'bg-emerald-50 text-emerald-700' : 'bg-white text-slate-400' }}">H1</span>
                                                                <span class="px-2 py-1 {{ $hadir2 ? 'bg-emerald-50 text-emerald-700' : 'bg-white text-slate-400' }}">H2</span>
                                                                <span class="px-2 py-1 {{ $hadir3 ? 'bg-emerald-50 text-emerald-700' : 'bg-white text-slate-400' }}">H3</span>
                                                            </div>
                                                            <span class="text-[11px] font-bold tabular-nums {{ $totalHadir > 0 ? 'text-emerald-700' : 'text-slate-400' }}">
                                                                {{ $totalHadir }}/3
                                                            </span>
                                                        </div>
                                                    </td>

                                                    <!-- Aksi (Segmented Control) -->
                                                    <td class="py-3 pl-3 pr-4 text-right whitespace-nowrap">
                                                        <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white divide-x divide-slate-200 overflow-hidden">
                                                            <a href="{{ route('ticket.show', $attendee->token) }}" target="_blank" title="Lihat E-Tiket"
                                                                class="w-8 h-8 hover:bg-sky-50 hover:text-sky-600 text-slate-500 inline-flex items-center justify-center transition-colors">
                                                                <i class="fa-solid fa-ticket text-xs"></i>
                                                            </a>
                                                            <a href="{{ route('admin.users.edit', $attendee->id) }}" title="Edit Peserta"
                                                                class="w-8 h-8 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                                                <i class="fa-solid fa-pen text-xs"></i>
                                                            </a>
                                                            <form action="{{ route('admin.users.destroy', $attendee->id) }}" method="POST" class="inline m-0"
                                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta ini?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" title="Hapus Peserta"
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

                                <div class="pt-2 users-pagination">
                                    {{ $attendees->appends(request()->query())->links() }}
                                </div>
                            @else
                                <div class="text-center py-14 px-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/50">
                                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <i class="fa-solid fa-user-slash text-lg"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">Tidak ada peserta ditemukan</p>
                                    <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian atau reset filter yang aktif.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB 2: ANALISIS DEMOGRAFI -->
                    @php
                        $topRegency = $regencyDistribution->first();
                        $topAge = $ageDistribution->sortByDesc('total')->first();
                        $topJob = $jobsDistribution->first();
                        $topRegPct = ($topRegency && $totalAttendees > 0) ? round(($topRegency->total / $totalAttendees) * 100, 1) : 0;
                        $topAgePct = ($topAge && $totalAttendees > 0) ? round(($topAge->total / $totalAttendees) * 100, 1) : 0;
                        $topJobPct = ($topJob && $totalAttendees > 0) ? round(($topJob['total'] / $totalAttendees) * 100, 1) : 0;
                    @endphp
                    <div id="analisis" class="tab-content hidden space-y-6">
                        <!-- Top 4 Demographic Insight Highlights -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Wilayah Dominan</span>
                                    <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </span>
                                </div>
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ $topRegency->regency ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    <strong class="text-sky-700">{{ $topRegency->total ?? 0 }}</strong> peserta ({{ $topRegPct }}% total)
                                </p>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Kelompok Usia Utama</span>
                                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-users-line"></i>
                                    </span>
                                </div>
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ $topAge->age_group ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    <strong class="text-emerald-700">{{ $topAge->total ?? 0 }}</strong> peserta ({{ $topAgePct }}% total)
                                </p>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Profesi Terbanyak</span>
                                    <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-briefcase"></i>
                                    </span>
                                </div>
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ $topJob['job'] ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    <strong class="text-amber-700">{{ $topJob['total'] ?? 0 }}</strong> peserta ({{ $topJobPct }}% total)
                                </p>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Rata-rata Usia</span>
                                    <span class="w-7 h-7 rounded-lg bg-slate-200 text-slate-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-cake-candles"></i>
                                    </span>
                                </div>
                                <p class="text-sm font-extrabold text-slate-900 tabular-nums">{{ $avgAge > 0 ? $avgAge . ' tahun' : '-' }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    Rentang: <strong class="text-slate-700">{{ $minAge }}–{{ $maxAge }}</strong> tahun
                                </p>
                            </div>
                        </div>

                        <!-- Interactive Visual Charts Row (Wilayah Bar + Usia Doughnut) -->
                        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
                            <!-- Sebaran Wilayah (7 cols) -->
                            <div class="xl:col-span-7 rounded-2xl border border-slate-200 bg-white p-5 flex flex-col">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Sebaran Wilayah Peserta</h3>
                                        <p class="text-xs text-slate-500 mt-0.5">Perbandingan jumlah pendaftar berdasarkan kabupaten/kota asal</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-100 text-[11px] font-bold">
                                        {{ $regencyDistribution->count() }} Wilayah
                                    </span>
                                </div>

                                @if ($regencyDistribution->isNotEmpty())
                                    <div class="relative h-56 w-full mb-4">
                                        <canvas id="regencyDemoChart"></canvas>
                                    </div>
                                    <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5">
                                        @foreach ($regencyDistribution as $idx => $dist)
                                            @php $pct = $totalAttendees > 0 ? round(($dist->total / $totalAttendees) * 100, 1) : 0; @endphp
                                            <div class="flex items-center justify-between text-xs py-1">
                                                <div class="flex items-center gap-2 min-w-0">
                                                    <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-700 font-bold text-[10px] flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                                                    <span class="font-semibold text-slate-700 truncate">{{ $dist->regency ?: 'Tidak diisi' }}</span>
                                                </div>
                                                <span class="font-bold text-slate-900 tabular-nums shrink-0 pl-2">
                                                    {{ $dist->total }} <span class="text-slate-400 font-medium">({{ $pct }}%)</span>
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400 text-center py-10">Belum ada data wilayah peserta.</p>
                                @endif
                            </div>

                            <!-- Komposisi Kelompok Usia (5 cols) -->
                            <div class="xl:col-span-5 rounded-2xl border border-slate-200 bg-white p-5 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-3">
                                    <div>
                                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Komposisi Kelompok Usia</h3>
                                        <p class="text-xs text-slate-500 mt-0.5">Segmentasi umur peserta terdaftar</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 text-[11px] font-bold">
                                        Avg {{ $avgAge }} thn
                                    </span>
                                </div>

                                @if ($ageDistribution->isNotEmpty())
                                    <div class="relative h-48 my-2 flex items-center justify-center">
                                        <canvas id="ageDemoChart"></canvas>
                                    </div>
                                    <div class="pt-4 border-t border-slate-100 space-y-2">
                                        @php $agePalette = ['bg-sky-600', 'bg-slate-900', 'bg-emerald-500', 'bg-amber-500', 'bg-indigo-500', 'bg-slate-400']; @endphp
                                        @foreach ($ageDistribution as $idx => $dist)
                                            @php $pct = $totalAttendees > 0 ? round(($dist->total / $totalAttendees) * 100, 1) : 0; @endphp
                                            <div class="flex items-center justify-between text-xs">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-2.5 h-2.5 rounded-sm {{ $agePalette[$idx % count($agePalette)] }}"></span>
                                                    <span class="font-semibold text-slate-700">{{ $dist->age_group }}</span>
                                                </div>
                                                <span class="font-bold text-slate-900 tabular-nums">{{ $dist->total }} <span class="text-slate-400 font-medium">({{ $pct }}%)</span></span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400 text-center py-10">Belum ada data usia peserta.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Distribusi Pekerjaan Full-Width Card -->
                        <div class="rounded-2xl border border-slate-200 bg-white p-5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Distribusi Latar Belakang Pekerjaan</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi profesi dan kesibukan peserta yang terdaftar di sistem</p>
                                </div>
                                <a href="{{ route('admin.export.users.demographics') }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-900 hover:text-white text-slate-700 text-xs font-bold transition-colors self-start sm:self-auto">
                                    <i class="fa-solid fa-file-excel text-[11px] text-emerald-600"></i>
                                    <span>Unduh Demografi Excel</span>
                                </a>
                            </div>

                            @if ($jobsDistribution->isNotEmpty())
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                                    @foreach ($jobsDistribution as $idx => $dist)
                                        @php $pct = $totalAttendees > 0 ? round(($dist['total'] / $totalAttendees) * 100, 1) : 0; @endphp
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between text-xs">
                                                <div class="flex items-center gap-2 min-w-0">
                                                    <span class="w-5 h-5 rounded-md {{ $idx === 0 ? 'bg-slate-900 text-amber-400' : 'bg-slate-100 text-slate-600' }} text-[10px] font-extrabold flex items-center justify-center shrink-0">
                                                        {{ $idx + 1 }}
                                                    </span>
                                                    <span class="font-semibold text-slate-800 truncate">{{ $dist['job'] }}</span>
                                                </div>
                                                <span class="font-bold text-slate-900 tabular-nums shrink-0 pl-2">
                                                    {{ $dist['total'] }} <span class="text-slate-400 font-medium">({{ $pct }}%)</span>
                                                </span>
                                            </div>
                                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full {{ $idx === 0 ? 'bg-amber-500' : 'bg-slate-700' }} rounded-full" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-xs text-slate-400 text-center py-8">Belum ada data pekerjaan peserta.</p>
                            @endif
                        </div>
                    </div>

                    <!-- TAB 3: LAPORAN & EXPORT -->
                    <div id="laporan" class="tab-content hidden space-y-6">
                        <!-- Data Readiness Summary Strip -->
                        <div class="rounded-xl bg-slate-900 text-white p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-start sm:items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 text-sky-400 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-file-excel text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold tracking-tight">Pusat Unduh Laporan Peserta</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">Seluruh file diekspor dalam format Microsoft Excel (.xlsx) yang rapi dan siap langsung dibuka.</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0 text-[11px] font-bold">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 tabular-nums">
                                    {{ number_format($totalAttendees, 0, ',', '.') }} Peserta
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-emerald-400 tabular-nums">
                                    {{ number_format($h1 + $h2 + $h3, 0, ',', '.') }} Total Presensi
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-sky-400 tabular-nums">
                                    {{ $regencies->count() }} Wilayah
                                </span>
                            </div>
                        </div>

                        <!-- 3 Primary Export Cards -->
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                            <!-- Card 1: Data Lengkap Peserta -->
                            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm hover:border-slate-300 transition-colors p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="w-10 h-10 rounded-xl bg-slate-900 text-emerald-400 flex items-center justify-center">
                                            <i class="fa-solid fa-file-excel text-base"></i>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[10px] font-extrabold uppercase tracking-wider">
                                            XLSX · {{ number_format($totalAttendees) }} Baris
                                        </span>
                                    </div>

                                    <h4 class="text-sm sm:text-base font-extrabold text-slate-900">Data Lengkap Peserta</h4>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                        Ekspor menyeluruh seluruh peserta terdaftar beserta riwayat presensi 3 hari event.
                                    </p>

                                    <div class="mt-4 pt-3.5 border-t border-slate-100">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Kolom Disertakan</p>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach (['Token', 'Nama', 'No. HP', 'Usia', 'Pekerjaan', 'Wilayah', 'Status H1–H3'] as $col)
                                                <span class="px-2 py-0.5 rounded bg-slate-50 border border-slate-200 text-[10px] font-semibold text-slate-600">{{ $col }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ route('admin.export.users.complete') }}"
                                    class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-colors">
                                    <i class="fa-solid fa-download text-[11px]"></i>
                                    <span>Unduh Excel Lengkap</span>
                                </a>
                            </div>

                            <!-- Card 2: Laporan Kehadiran Harian -->
                            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm hover:border-emerald-300 transition-colors p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center">
                                            <i class="fa-solid fa-calendar-check text-base"></i>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-extrabold uppercase tracking-wider">
                                            XLSX · Per Hari
                                        </span>
                                    </div>

                                    <h4 class="text-sm sm:text-base font-extrabold text-slate-900">Laporan Kehadiran Harian</h4>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                        Unduh daftar presensi peserta secara spesifik per hari pelaksanaan event.
                                    </p>

                                    <div class="mt-4 pt-3.5 border-t border-slate-100 space-y-2">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pilih Hari Unduhan</p>
                                        @php $dayCounts = [1 => $h1, 2 => $h2, 3 => $h3]; @endphp
                                        <div class="space-y-1.5">
                                            @foreach ($dayCounts as $d => $cnt)
                                                <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                                    <div class="text-xs">
                                                        <span class="font-bold text-slate-800">Hari Ke-{{ $d }}</span>
                                                        <span class="text-slate-400 ml-1.5 tabular-nums">({{ $cnt }} hadir)</span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <a href="{{ route('admin.export.attendance.by_day', $d) }}" title="Unduh Daftar Hadir Hari {{ $d }}"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white hover:bg-emerald-600 hover:text-white border border-slate-200 text-slate-700 text-[11px] font-bold transition-colors">
                                                            <i class="fa-solid fa-download text-[9px]"></i>
                                                            <span>Excel</span>
                                                        </a>
                                                        <a href="{{ route('admin.export.attendance.analysis', $d) }}" title="Unduh Analisis Kehadiran Hari {{ $d }}"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white hover:bg-slate-900 hover:text-white border border-slate-200 text-slate-600 text-[11px] font-bold transition-colors">
                                                            <i class="fa-solid fa-chart-simple text-[9px]"></i>
                                                            <span>Analisis</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 3: Data Demografi Wilayah -->
                            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm hover:border-sky-300 transition-colors p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center">
                                            <i class="fa-solid fa-map-location-dot text-base"></i>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-md bg-sky-50 text-sky-700 border border-sky-100 text-[10px] font-extrabold uppercase tracking-wider">
                                            XLSX · {{ $regencies->count() }} Wilayah
                                        </span>
                                    </div>

                                    <h4 class="text-sm sm:text-base font-extrabold text-slate-900">Data Demografi Wilayah</h4>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                        Rekapitulasi jumlah dan persentase sebaran asal kabupaten/kota peserta untuk laporan evaluasi panitia.
                                    </p>

                                    <div class="mt-4 pt-3.5 border-t border-slate-100">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Kolom Disertakan</p>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach (['Kabupaten / Kota', 'Jumlah Peserta', 'Persentase (%)'] as $col)
                                                <span class="px-2 py-0.5 rounded bg-slate-50 border border-slate-200 text-[10px] font-semibold text-slate-600">{{ $col }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ route('admin.export.users.demographics') }}"
                                    class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition-colors">
                                    <i class="fa-solid fa-download text-[11px]"></i>
                                    <span>Unduh Demografi Excel</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const tabs = document.querySelectorAll('.tab-link');
                const contents = document.querySelectorAll('.tab-content');
                let demoChartsInitialized = false;

                function initDemoCharts() {
                    if (demoChartsInitialized || typeof Chart === 'undefined') return;
                    demoChartsInitialized = true;

                    const regLabels = @json($regencyDistribution->pluck('regency')->map(fn($r) => $r ?: 'Tidak diisi')->values());
                    const regValues = @json($regencyDistribution->pluck('total')->values());

                    const regCtx = document.getElementById('regencyDemoChart');
                    if (regCtx && regLabels.length > 0) {
                        new Chart(regCtx, {
                            type: 'bar',
                            data: {
                                labels: regLabels,
                                datasets: [{
                                    label: 'Jumlah Peserta',
                                    data: regValues,
                                    backgroundColor: '#0284c7',
                                    borderRadius: 6,
                                    maxBarThickness: 28,
                                }]
                            },
                            options: {
                                indexAxis: 'y',
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: '#0f172a',
                                        padding: 10,
                                        cornerRadius: 8,
                                        callbacks: {
                                            label: (ctx) => `${ctx.parsed.x} peserta`
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        beginAtZero: true,
                                        ticks: { precision: 0, color: '#64748b', font: { size: 11 } },
                                        grid: { color: '#f1f5f9' }
                                    },
                                    y: {
                                        grid: { display: false },
                                        ticks: { color: '#334155', font: { size: 11, weight: '600' } }
                                    }
                                }
                            }
                        });
                    }

                    const ageLabels = @json($ageDistribution->pluck('age_group')->values());
                    const ageValues = @json($ageDistribution->pluck('total')->values());

                    const ageCtx = document.getElementById('ageDemoChart');
                    if (ageCtx && ageLabels.length > 0) {
                        new Chart(ageCtx, {
                            type: 'doughnut',
                            data: {
                                labels: ageLabels,
                                datasets: [{
                                    data: ageValues,
                                    backgroundColor: ['#0284c7', '#0f172a', '#10b981', '#f59e0b', '#6366f1', '#94a3b8'],
                                    borderWidth: 2,
                                    borderColor: '#ffffff',
                                    hoverOffset: 5
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                cutout: '66%',
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: '#0f172a',
                                        padding: 10,
                                        cornerRadius: 8,
                                        callbacks: {
                                            label: (ctx) => `${ctx.label}: ${ctx.parsed} peserta`
                                        }
                                    }
                                }
                            }
                        });
                    }
                }

                function switchTab(targetId) {
                    contents.forEach(c => c.classList.add('hidden'));
                    tabs.forEach(t => {
                        t.classList.remove('border-slate-900', 'text-slate-900', 'font-bold');
                        t.classList.add('border-transparent', 'text-slate-500', 'font-semibold');
                    });

                    const activeTab = document.querySelector(`.tab-link[href="${targetId}"]`);
                    const activeContent = document.querySelector(targetId);

                    if (activeTab && activeContent) {
                        activeContent.classList.remove('hidden');
                        activeTab.classList.add('border-slate-900', 'text-slate-900', 'font-bold');
                        activeTab.classList.remove('border-transparent', 'text-slate-500', 'font-semibold');

                        if (targetId === '#analisis') {
                            requestAnimationFrame(initDemoCharts);
                        }
                    }
                }

                tabs.forEach(tab => {
                    tab.addEventListener('click', function(e) {
                        e.preventDefault();
                        const targetId = this.getAttribute('href');
                        history.replaceState(null, null, targetId);
                        switchTab(targetId);
                    });
                });

                const currentHash = window.location.hash;
                if (currentHash && document.querySelector(currentHash)) {
                    switchTab(currentHash);
                }

                // === Live Search & Instant Filter (AJAX Fetch Swap) ===
                const filterForm = document.getElementById('users-filter-form');
                const searchInput = document.getElementById('search');
                const searchClear = document.getElementById('users-search-clear');
                const searchIcon = document.getElementById('users-search-icon');
                const regencySelect = document.getElementById('regency');
                const statusSelect = document.getElementById('attendance_status');
                const resetBtn = document.getElementById('users-filter-reset');
                let tableContainer = document.getElementById('users-table-container');
                let debounceTimer = null;
                let activeController = null;

                const bindCopyButtons = () => {
                    document.querySelectorAll('.copy-token-btn').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const token = btn.dataset.copyToken;
                            if (!token || !navigator.clipboard) return;
                            navigator.clipboard.writeText(token).then(() => {
                                const orig = btn.innerHTML;
                                btn.innerHTML = '<i class="fa-solid fa-check text-emerald-600 text-[10px]"></i><span class="text-emerald-700">Tersalin</span>';
                                setTimeout(() => { btn.innerHTML = orig; }, 1200);
                            });
                        });
                    });
                };

                const bindPaginationLinks = () => {
                    tableContainer?.querySelectorAll('.users-pagination a').forEach(link => {
                        link.addEventListener('click', (e) => {
                            e.preventDefault();
                            fetchUsers(link.href);
                        });
                    });
                };

                const buildFilterUrl = () => {
                    const params = new URLSearchParams();
                    if (searchInput && searchInput.value.trim() !== '') params.set('search', searchInput.value.trim());
                    if (regencySelect && regencySelect.value && regencySelect.value !== 'Semua') params.set('regency', regencySelect.value);
                    if (statusSelect && statusSelect.value) params.set('attendance_status', statusSelect.value);
                    const base = filterForm.getAttribute('action');
                    const qs = params.toString();
                    return qs ? `${base}?${qs}` : base;
                };

                const fetchUsers = async (url) => {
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
                        const nextContainer = doc.getElementById('users-table-container');
                        if (nextContainer) {
                            tableContainer.innerHTML = nextContainer.innerHTML;
                            history.replaceState(null, '', url + window.location.hash);
                            bindCopyButtons();
                            bindPaginationLinks();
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
                    fetchUsers(buildFilterUrl());
                });

                searchInput?.addEventListener('input', () => {
                    toggleClearBtn();
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => fetchUsers(buildFilterUrl()), 220);
                });

                searchClear?.addEventListener('click', () => {
                    if (!searchInput) return;
                    searchInput.value = '';
                    toggleClearBtn();
                    fetchUsers(buildFilterUrl());
                    searchInput.focus();
                });

                regencySelect?.addEventListener('change', () => fetchUsers(buildFilterUrl()));
                statusSelect?.addEventListener('change', () => fetchUsers(buildFilterUrl()));

                resetBtn?.addEventListener('click', () => {
                    if (searchInput) searchInput.value = '';
                    if (regencySelect) regencySelect.value = 'Semua';
                    if (statusSelect) statusSelect.value = '';
                    toggleClearBtn();
                    fetchUsers(filterForm.getAttribute('action'));
                });

                bindCopyButtons();
                bindPaginationLinks();
            });
        </script>
    @endpush
</x-admin-layout>
