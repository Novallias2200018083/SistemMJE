<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>
    <x-slot name="subheader">Pusat kendali & analitik Muhammadiyah Jogja Expo #4</x-slot>

    <div class="space-y-6">
        <!-- Top Command & Filter Bar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-chart-pie text-sm text-sky-400"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Ringkasan Eksekutif Event</h2>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold text-slate-600">
                            <span class="w-1.5 h-1.5 rounded-full {{ $eventDayNow ? 'bg-emerald-500' : 'bg-sky-500' }}"></span>
                            @if ($selectedDay === 'all')
                                Periode: Semua Hari (12–14 Sep 2025)
                            @else
                                Periode: Hari Ke-{{ $selectedDay }} ({{ \Carbon\Carbon::parse($eventDates[$selectedDay])->translatedFormat('d M Y') }})
                            @endif
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau omzet tenan, kehadiran peserta, target harian, dan aktivitas operasional secara real-time.</p>
                </div>
            </div>

            <!-- Segmented Day Filter + Quick CTA -->
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="inline-flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200">
                    <a href="{{ route('admin.dashboard', ['day' => 'all']) }}"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $selectedDay === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                        Semua
                    </a>
                    @foreach ([1, 2, 3] as $d)
                        <a href="{{ route('admin.dashboard', ['day' => $d]) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ (int) $selectedDay === $d ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Hari {{ $d }}
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('admin.attendance.index') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition-colors">
                    <i class="fa-solid fa-qrcode text-[11px]"></i>
                    <span>Scan Presensi</span>
                </a>
            </div>
        </div>

        <!-- 4 Primary KPI Cards (Symmetrical Grid) -->
        @php
            $activeTenantPct = $totalTenants > 0 ? round(($activeTenantsCount / $totalTenants) * 100, 1) : 0;
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- KPI 1: Total Penjualan -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Penjualan</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums tracking-tight leading-none whitespace-nowrap">
                                Rp {{ number_format($totalSales, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-sack-dollar text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Target ({{ number_format($totalTransactions) }} trx)</span>
                        <span class="font-bold {{ $targetAchievementRate >= 100 ? 'text-emerald-600' : 'text-slate-800' }} tabular-nums">
                            {{ number_format($targetAchievementRate, 1) }}%
                        </span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-emerald-500" style="width: {{ min(100, max(0, $targetAchievementRate)) }}%"></div>
                </div>
            </div>

            <!-- KPI 2: Peserta Terdaftar -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Peserta Terdaftar</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($totalAttendees, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">orang</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-users text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-sky-700 font-bold">+{{ $newAttendeesToday }} hari ini</span>
                        <a href="{{ route('admin.users.index') }}" class="font-semibold text-slate-500 hover:text-sky-600">Kelola →</a>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-sky-600" style="width: 100%"></div>
                </div>
            </div>

            <!-- KPI 3: Kehadiran Presensi -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kehadiran Presensi</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($totalAttendance, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">({{ number_format($attendanceRate, 1) }}%)</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-check text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Rasio Hadir</span>
                        <a href="{{ route('admin.attendance.index') }}" class="font-semibold text-slate-500 hover:text-sky-600">Presensi →</a>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-amber-500" style="width: {{ min(100, max(0, $attendanceRate)) }}%"></div>
                </div>
            </div>

            <!-- KPI 4: Tenan Aktif Lapor -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tenan Aktif Lapor</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($activeTenantsCount, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400">/ {{ number_format($totalTenants, 0, ',', '.') }} booth</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-store text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium truncate pr-2">
                            Avg <strong class="text-slate-800">Rp {{ number_format($avgTransaction, 0, ',', '.') }}</strong>/trx
                        </span>
                        <a href="{{ route('admin.tenan.index') }}" class="font-semibold text-slate-500 hover:text-sky-600 shrink-0">Tenan →</a>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-slate-900" style="width: {{ min(100, $activeTenantPct) }}%"></div>
                </div>
            </div>
        </div>

        <!-- Secondary Operational Status Strip -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <a href="{{ route('admin.events.index') }}"
                class="bg-white rounded-xl border border-slate-200 px-4 py-3 flex items-center justify-between hover:border-sky-300 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-calendar-days"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium text-slate-500 truncate">Jadwal Acara</p>
                        <p class="text-sm font-extrabold text-slate-900 tabular-nums">{{ $totalEvents }} sesi</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            </a>

            <a href="{{ route('admin.newslatter.index') }}"
                class="bg-white rounded-xl border border-slate-200 px-4 py-3 flex items-center justify-between hover:border-sky-300 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-newspaper"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium text-slate-500 truncate">Portal Berita</p>
                        <p class="text-sm font-extrabold text-slate-900 tabular-nums">{{ $totalNews }} artikel</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            </a>

            <a href="{{ route('admin.banners.index') }}"
                class="bg-white rounded-xl border border-slate-200 px-4 py-3 flex items-center justify-between hover:border-sky-300 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-images"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium text-slate-500 truncate">Banner Aktif</p>
                        <p class="text-sm font-extrabold text-slate-900 tabular-nums">{{ $activeBanners }} slide</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            </a>

            <a href="{{ route('admin.lottery.index') }}"
                class="bg-white rounded-xl border border-slate-200 px-4 py-3 flex items-center justify-between hover:border-sky-300 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-trophy"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium text-slate-500 truncate">Pemenang Undian</p>
                        <p class="text-sm font-extrabold text-slate-900 tabular-nums">{{ $claimedWinners }} diklaim</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            </a>
        </div>

        <!-- Interactive Charts Row (8 cols + 4 cols) -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
            <!-- Left: Omzet vs Target Harian -->
            <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Performa Penjualan & Target Harian</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbandingan realisasi omzet tenan terhadap target harian selama 3 hari expo.</p>
                    </div>
                    <div class="flex items-center gap-4 text-[11px] font-semibold text-slate-600">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm bg-sky-600"></span>Omzet Aktual
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm bg-slate-300"></span>Target Harian
                        </span>
                    </div>
                </div>

                <div class="relative h-64 sm:h-72 w-full">
                    <canvas id="dailySalesChart"></canvas>
                </div>

                <!-- 3-Day Compact Breakdown Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-5 pt-5 border-t border-slate-100">
                    @php $dayIdx = 1; @endphp
                    @foreach ($dailySales as $dayLabel => $sale)
                        @php
                            $attCount = $dailyAttendance->get($dayLabel, 0);
                            $attPct = $totalAttendees > 0 ? round(($attCount / $totalAttendees) * 100, 1) : 0;
                            $isCurrent = $dayIdx == $eventDayNow;
                        @endphp
                        <div class="rounded-xl border {{ $isCurrent ? 'border-sky-300 bg-sky-50/40' : 'border-slate-200 bg-slate-50/60' }} p-3.5">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-bold text-slate-800">{{ $dayLabel }}</span>
                                @if ($isCurrent)
                                    <span class="px-2 py-0.5 rounded bg-sky-600 text-white text-[10px] font-bold">Live</span>
                                @else
                                    <span class="text-[11px] font-medium text-slate-400">
                                        {{ \Carbon\Carbon::parse($eventDates[$dayIdx])->translatedFormat('d M') }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm font-extrabold text-emerald-700 tabular-nums">
                                Rp {{ number_format($sale, 0, ',', '.') }}
                            </p>
                            <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500">
                                <span>Presensi: <strong class="text-slate-700">{{ $attCount }}/{{ $totalAttendees }}</strong></span>
                                <span class="font-semibold">{{ $attPct }}%</span>
                            </div>
                        </div>
                        @php $dayIdx++; @endphp
                    @endforeach
                </div>
            </div>

            <!-- Right: Komposisi Omzet per Kategori -->
            <div class="xl:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Komposisi Omzet Kategori</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Kontribusi masing-masing kategori booth terhadap total penjualan.</p>
                </div>

                <div class="relative h-52 my-4 flex items-center justify-center">
                    <canvas id="categorySalesChart"></canvas>
                </div>

                <div class="space-y-2.5 pt-3 border-t border-slate-100">
                    @php
                        $catColors = ['bg-sky-600', 'bg-slate-900', 'bg-amber-500', 'bg-emerald-500'];
                    @endphp
                    @foreach ($categorySalesData as $idx => $cat)
                        <div class="flex items-center justify-between text-xs py-1">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-sm {{ $catColors[$idx % count($catColors)] }} shrink-0"></span>
                                <span class="font-semibold text-slate-700 truncate">{{ $cat['label'] }}</span>
                                <span class="text-[11px] text-slate-400">({{ $cat['tenants'] }})</span>
                            </div>
                            <div class="text-right shrink-0 pl-2">
                                <span class="font-bold text-slate-900 tabular-nums">Rp {{ number_format($cat['sales'], 0, ',', '.') }}</span>
                                <span class="text-[11px] text-slate-400 ml-1">{{ $cat['percentage'] }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Leaderboard Tenan Terlaris per Kategori -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">
                        Leaderboard Tenan Terlaris
                        <span class="text-xs font-semibold text-slate-400 ml-1">
                            ({{ $selectedDay === 'all' ? 'Semua Hari' : 'Hari Ke-' . $selectedDay }})
                        </span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Peringkat 5 besar omzet tertinggi pada setiap kategori tenan.</p>
                </div>
                <a href="{{ route('admin.tenan.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-sky-700">
                    <span>Lihat Semua Tenan</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($topTenants as $category => $tenants)
                    @php
                        $validTenants = $tenants->filter(fn($t) => ($t->total_sales ?? 0) > 0)->values();
                        $maxSale = $validTenants->max('total_sales') ?: 1;
                        $catTitle = $categoriesConfig[$category] ?? \Illuminate\Support\Str::title(str_replace('_', ' ', $category));
                    @endphp
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-200/80">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">{{ $catTitle }}</h4>
                            <span class="text-[11px] font-semibold text-slate-400">Top {{ $validTenants->count() }}</span>
                        </div>

                        <div class="space-y-3 flex-1">
                            @forelse ($validTenants as $index => $tenant)
                                @php
                                    $barWidth = round(($tenant->total_sales / $maxSale) * 100);
                                @endphp
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-5 h-5 rounded-md inline-flex items-center justify-center text-[11px] font-extrabold shrink-0 {{ $index === 0 ? 'bg-slate-900 text-amber-400' : 'bg-slate-200 text-slate-700' }}">
                                                {{ $index + 1 }}
                                            </span>
                                            <span class="font-semibold text-slate-800 truncate">{{ $tenant->tenant_name }}</span>
                                        </div>
                                        <span class="font-bold text-slate-900 tabular-nums whitespace-nowrap">
                                            Rp {{ number_format($tenant->total_sales, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="w-full h-1.5 bg-slate-200/70 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full {{ $index === 0 ? 'bg-sky-600' : 'bg-slate-400' }}" style="width: {{ $barWidth }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-6 text-center text-xs text-slate-400">
                                    Belum ada data penjualan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Bottom 3-Column Monitoring Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Col 1: Transaksi Penjualan Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Transaksi Terbaru</h3>
                        <p class="text-[11px] text-slate-500">5 laporan omzet terakhir dari tenan</p>
                    </div>
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-receipt"></i>
                    </span>
                </div>

                <div class="divide-y divide-slate-100 flex-1">
                    @forelse ($recentSales as $sale)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 truncate">
                                    {{ $sale->tenant->tenant_name ?? 'Tenan' }}
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ \Carbon\Carbon::parse($sale->sale_date)->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <span class="text-xs font-extrabold text-emerald-700 tabular-nums whitespace-nowrap">
                                +Rp {{ number_format($sale->amount, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-400">Belum ada transaksi tercatat.</div>
                    @endforelse
                </div>
            </div>

            <!-- Col 2: Sebaran Wilayah & Peserta Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Sebaran Wilayah Peserta</h3>
                        <p class="text-[11px] text-slate-500">Top 5 asal kabupaten/kota pendaftar</p>
                    </div>
                    <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </span>
                </div>

                <div class="space-y-3 mb-4">
                    @php $maxReg = $topRegencies->max('total') ?: 1; @endphp
                    @forelse ($topRegencies as $reg)
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-700 truncate pr-2">{{ $reg->regency }}</span>
                                <span class="font-bold text-slate-900 tabular-nums">{{ $reg->total }} orang</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-sky-600 rounded-full" style="width: {{ round(($reg->total / $maxReg) * 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada data wilayah peserta.</p>
                    @endforelse
                </div>

                @if ($recentAttendees->isNotEmpty())
                    <div class="pt-3 border-t border-slate-100 mt-auto">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Pendaftar Terakhir</p>
                        <div class="space-y-1.5">
                            @foreach ($recentAttendees->take(3) as $att)
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-700 truncate pr-2">{{ $att->name }}</span>
                                    <span class="font-mono text-[11px] font-semibold text-slate-500 shrink-0">{{ $att->token }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Col 3: Agenda Event & Menu Cepat -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">
                            Agenda Hari Ke-{{ $displayEventDay }}
                        </h3>
                        <p class="text-[11px] text-slate-500">
                            {{ $eventDayNow ? 'Sedang berlangsung hari ini' : 'Pratinjau rangkaian acara' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.events.index') }}" class="text-[11px] font-bold text-sky-600 hover:text-sky-700">
                        Kelola →
                    </a>
                </div>

                <div class="space-y-2.5 flex-1">
                    @forelse ($todaysEvents->take(4) as $event)
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ $event->title }}</p>
                                <span class="text-[10px] font-bold text-sky-700 bg-sky-50 border border-sky-100 px-2 py-0.5 rounded shrink-0 tabular-nums">
                                    {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-6">Tidak ada agenda terjadwal.</p>
                    @endforelse
                </div>

                <!-- Quick Operational Shortcuts -->
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">Aksi Cepat</p>
                    <div class="grid grid-cols-3 gap-2">
                        <a href="{{ route('admin.attendance.index') }}"
                            class="flex flex-col items-center justify-center p-2.5 rounded-xl bg-slate-50 hover:bg-slate-900 hover:text-white text-slate-700 border border-slate-200/80 transition-colors">
                            <i class="fa-solid fa-user-check text-sm mb-1"></i>
                            <span class="text-[10px] font-bold">Presensi</span>
                        </a>
                        <a href="{{ route('admin.lottery.index') }}"
                            class="flex flex-col items-center justify-center p-2.5 rounded-xl bg-slate-50 hover:bg-slate-900 hover:text-white text-slate-700 border border-slate-200/80 transition-colors">
                            <i class="fa-solid fa-gift text-sm mb-1"></i>
                            <span class="text-[10px] font-bold">Undian</span>
                        </a>
                        <a href="{{ route('admin.banners.index') }}"
                            class="flex flex-col items-center justify-center p-2.5 rounded-xl bg-slate-50 hover:bg-slate-900 hover:text-white text-slate-700 border border-slate-200/80 transition-colors">
                            <i class="fa-solid fa-images text-sm mb-1"></i>
                            <span class="text-[10px] font-bold">Banner</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const formatRupiah = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

                // 1. Daily Sales vs Target Bar Chart
                const salesCtx = document.getElementById('dailySalesChart');
                if (salesCtx && typeof Chart !== 'undefined') {
                    new Chart(salesCtx, {
                        type: 'bar',
                        data: {
                            labels: @json($dailyChartLabels),
                            datasets: [
                                {
                                    label: 'Omzet Aktual',
                                    data: @json($dailyChartSales),
                                    backgroundColor: '#0284c7',
                                    borderRadius: 8,
                                    maxBarThickness: 42,
                                },
                                {
                                    label: 'Target Harian',
                                    data: @json($dailyChartTargets),
                                    backgroundColor: '#cbd5e1',
                                    borderRadius: 8,
                                    maxBarThickness: 42,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: (ctx) => `${ctx.dataset.label}: ${formatRupiah(ctx.parsed.y)}`
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: { display: false },
                                    ticks: { color: '#64748b', font: { size: 11, weight: '600' } }
                                },
                                y: {
                                    beginAtZero: true,
                                    border: { display: false },
                                    grid: { color: '#f1f5f9' },
                                    ticks: {
                                        color: '#94a3b8',
                                        font: { size: 11 },
                                        callback: (val) => {
                                            if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + ' Jt';
                                            if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + ' Rb';
                                            return 'Rp ' + val;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // 2. Category Sales Doughnut Chart
                const catCtx = document.getElementById('categorySalesChart');
                if (catCtx && typeof Chart !== 'undefined') {
                    const catData = @json($categorySalesData);
                    const values = catData.map(c => c.sales);
                    const hasData = values.some(v => v > 0);

                    new Chart(catCtx, {
                        type: 'doughnut',
                        data: {
                            labels: hasData ? catData.map(c => c.label) : ['Belum Ada Penjualan'],
                            datasets: [{
                                data: hasData ? values : [1],
                                backgroundColor: hasData ? ['#0284c7', '#0f172a', '#f59e0b', '#10b981'] : ['#e2e8f0'],
                                borderWidth: 2,
                                borderColor: '#ffffff',
                                hoverOffset: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '68%',
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: (ctx) => hasData ? `${ctx.label}: ${formatRupiah(ctx.parsed)}` : 'Belum ada data'
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-admin-layout>
