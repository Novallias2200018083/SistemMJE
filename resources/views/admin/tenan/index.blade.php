<x-admin-layout>
    <x-slot name="header">Manajemen Tenan</x-slot>
    <x-slot name="subheader">Kelola booth, pantau performa omzet, analisis kategori, dan ekspor laporan</x-slot>

    @php
        $targetPct = $totalTargetSales > 0 ? round(($totalSales / $totalTargetSales) * 100, 1) : 0;
        $activePct = $totalTenants > 0 ? round(($activeTenantsCount / $totalTenants) * 100, 1) : 0;
        $avgSalesPerTenant = $activeTenantsCount > 0 ? ($totalSales / $activeTenantsCount) : 0;
    @endphp

    <div class="space-y-6">
        <!-- Top Command Bar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-store text-sm text-sky-400"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Direktori Tenan & Booth</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold text-slate-600 tabular-nums">
                            {{ number_format($totalTenants, 0, ',', '.') }} booth
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau omzet, target harian, sebaran kategori, serta kelola akun tenan event.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.export.tenants.complete') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors">
                    <i class="fa-solid fa-file-csv text-emerald-600 text-xs"></i>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('admin.tenan.create') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition-colors">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Tambah Tenan</span>
                </a>
            </div>
        </div>

        <!-- 4 KPI Cards (Symmetrical Grid) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Card 1: Total Tenan -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Tenan</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($totalTenants, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">booth</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-store text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Kategori Produk</span>
                        <span class="font-bold text-slate-800">{{ $categories->count() }} kategori</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-slate-900" style="width: 100%"></div>
                </div>
            </div>

            <!-- Card 2: Total Omzet -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Omzet Event</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums tracking-tight leading-none whitespace-nowrap">
                                Rp {{ number_format($totalSales, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-sack-dollar text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Capaian Target</span>
                        <span class="font-bold {{ $targetPct >= 100 ? 'text-emerald-600' : 'text-slate-800' }} tabular-nums">{{ $targetPct }}%</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-emerald-500" style="width: {{ min(100, $targetPct) }}%"></div>
                </div>
            </div>

            <!-- Card 3: Tenan Aktif Lapor -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tenan Aktif Lapor</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($activeTenantsCount, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400">/ {{ $totalTenants }} booth</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-clipboard-check text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Partisipasi Lapor</span>
                        <span class="font-bold text-sky-700 tabular-nums">{{ $activePct }}%</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-sky-600" style="width: {{ min(100, $activePct) }}%"></div>
                </div>
            </div>

            <!-- Card 4: Rata-rata / Tenan -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata / Tenan</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums tracking-tight leading-none whitespace-nowrap">
                                Rp {{ number_format($avgSalesPerTenant, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-chart-line text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Basis Perhitungan</span>
                        <span class="font-bold text-slate-800">{{ $activeTenantsCount }} tenan aktif</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-amber-500" style="width: {{ min(100, $activePct) }}%"></div>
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
                        <span>Daftar Tenan</span>
                    </a>
                    <a href="#analisis"
                        class="tab-link inline-flex items-center gap-2 pb-3.5 px-1 border-b-2 border-transparent text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition-colors focus:outline-none">
                        <i class="fa-solid fa-chart-pie text-xs"></i>
                        <span>Analisis Kategori</span>
                    </a>
                    <a href="#laporan"
                        class="tab-link inline-flex items-center gap-2 pb-3.5 px-1 border-b-2 border-transparent text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition-colors focus:outline-none">
                        <i class="fa-solid fa-file-export text-xs"></i>
                        <span>Unduh Laporan</span>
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
                    <!-- TAB 1: DAFTAR TENAN -->
                    <div id="daftar" class="tab-content space-y-4">
                        <!-- Live Filter Bar -->
                        <form id="tenans-filter-form" action="{{ route('admin.tenan.index') }}" method="GET"
                            class="bg-slate-50 border border-slate-200 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                            <div class="lg:col-span-7">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Pencarian Cepat</label>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Live Search
                                    </span>
                                </div>
                                <div class="relative">
                                    <span id="tenans-search-icon" class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                    </span>
                                    <input type="text" name="search" id="search" value="{{ request('search') }}" autocomplete="off"
                                        placeholder="Ketik nama booth, pemilik, email, atau no. HP..."
                                        class="w-full pl-9 pr-9 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors">
                                    <button type="button" id="tenans-search-clear" aria-label="Hapus pencarian"
                                        class="{{ request('search') ? 'flex' : 'hidden' }} absolute inset-y-0 right-0 pr-3 items-center text-slate-400 hover:text-slate-700 focus:outline-none">
                                        <i class="fa-solid fa-xmark text-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="lg:col-span-4">
                                <label for="category" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kategori Booth</label>
                                <select name="category" id="category"
                                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                            {{ $categoriesConfig[$cat] ?? \Illuminate\Support\Str::title(str_replace('_', ' ', $cat)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lg:col-span-1 flex items-center">
                                <button type="button" id="tenans-filter-reset" title="Reset Filter"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-600 text-xs font-bold transition-colors">
                                    <i class="fa-solid fa-rotate-left text-xs"></i>
                                    <span class="lg:hidden">Reset</span>
                                </button>
                            </div>
                        </form>

                        <!-- Live Swappable Table Container -->
                        <div id="tenans-table-container" class="space-y-3 transition-opacity duration-150">
                            <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs text-slate-500">
                                <p>
                                    @if ($tenans->total() > 0)
                                        Menampilkan <strong class="text-slate-800">{{ $tenans->firstItem() }}–{{ $tenans->lastItem() }}</strong>
                                        dari <strong class="text-slate-800">{{ number_format($tenans->total(), 0, ',', '.') }}</strong> tenan
                                    @else
                                        Menampilkan <strong class="text-slate-800">0</strong> tenan
                                    @endif
                                </p>
                                @if (request()->filled('search') || request()->filled('category'))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 border border-sky-100 text-[11px] font-bold">
                                        <i class="fa-solid fa-filter text-[9px]"></i>Filter aktif
                                    </span>
                                @endif
                            </div>

                            <!-- Responsive Tenant Table -->
                            @if ($tenans->count() > 0)
                                <div class="overflow-x-auto border border-slate-200 rounded-xl bg-white">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                            <th class="py-3 pl-4 pr-2 w-12 text-center">#</th>
                                            <th class="py-3 px-4">Nama Tenan</th>
                                            <th class="py-3 px-4 w-36">Kategori</th>
                                            <th class="py-3 px-4">Pemilik & Kontak</th>
                                            <th class="py-3 px-4 text-right w-44">Total Omzet</th>
                                            <th class="py-3 px-4 w-36">Target</th>
                                            <th class="py-3 pl-3 pr-4 text-right w-32">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-sm">
                                        @foreach ($tenans as $index => $tenant)
                                            @php
                                                $rank = ($tenans->firstItem() ?? 1) + $index;
                                                $salesSum = (float) ($tenant->sales_sum_amount ?? 0);
                                                $tenantTarget = (float) (($tenant->target_day_1 ?? 0) + ($tenant->target_day_2 ?? 0) + ($tenant->target_day_3 ?? 0));
                                                $tenantPct = $tenantTarget > 0 ? round(($salesSum / $tenantTarget) * 100, 1) : 0;
                                                $catLabel = $categoriesConfig[$tenant->category] ?? \Illuminate\Support\Str::title(str_replace('_', ' ', (string) $tenant->category));
                                            @endphp
                                            <tr class="hover:bg-slate-50/80 transition-colors">
                                                <!-- Rank -->
                                                <td class="py-3 pl-4 pr-2 text-center">
                                                    @if ($rank === 1 && $salesSum > 0)
                                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-slate-900 text-amber-400 text-[11px] font-extrabold tabular-nums">1</span>
                                                    @elseif ($rank <= 3 && $salesSum > 0)
                                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-sky-50 text-sky-700 border border-sky-200 text-[11px] font-extrabold tabular-nums">{{ $rank }}</span>
                                                    @else
                                                        <span class="text-xs font-semibold text-slate-400 tabular-nums">{{ $rank }}</span>
                                                    @endif
                                                </td>

                                                <!-- Nama Tenan -->
                                                <td class="py-3 px-4">
                                                    <div class="min-w-0">
                                                        <a href="{{ route('admin.tenan.show', $tenant->id) }}"
                                                            class="font-bold text-slate-900 hover:text-sky-600 text-[13px] leading-snug block truncate transition-colors">
                                                            {{ $tenant->tenant_name }}
                                                        </a>
                                                        <span class="inline-flex items-center gap-1.5 text-[11px] mt-0.5 {{ $salesSum > 0 ? 'text-emerald-600 font-semibold' : 'text-slate-400 font-medium' }}">
                                                            <span class="w-1.5 h-1.5 rounded-full {{ $salesSum > 0 ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                                            {{ $salesSum > 0 ? 'Aktif melapor' : 'Belum melapor' }}
                                                        </span>
                                                    </div>
                                                </td>

                                                <!-- Kategori -->
                                                <td class="py-3 px-4 whitespace-nowrap">
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-semibold">
                                                        {{ $catLabel }}
                                                    </span>
                                                </td>

                                                <!-- Pemilik & Kontak -->
                                                <td class="py-3 px-4">
                                                    <p class="text-xs font-semibold text-slate-800 leading-snug">{{ $tenant->user->name ?? '-' }}</p>
                                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate max-w-[230px]">
                                                        {{ $tenant->user?->email ?? ($tenant->phone_number ?: '-') }}
                                                    </p>
                                                </td>

                                                <!-- Total Omzet -->
                                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                                    <p class="text-[13px] font-extrabold text-slate-900 tabular-nums leading-snug">
                                                        Rp {{ number_format($salesSum, 0, ',', '.') }}
                                                    </p>
                                                    <p class="text-[11px] text-slate-400 font-medium mt-0.5 tabular-nums">
                                                        {{ $tenant->sales_count ?? 0 }} transaksi
                                                    </p>
                                                </td>

                                                <!-- Target -->
                                                <td class="py-3 px-4 whitespace-nowrap">
                                                    @if ($tenantTarget > 0)
                                                        <div class="space-y-1">
                                                            <div class="flex items-center justify-between text-[11px]">
                                                                <span class="font-bold tabular-nums {{ $tenantPct >= 100 ? 'text-emerald-600' : 'text-slate-700' }}">{{ $tenantPct }}%</span>
                                                                <span class="text-[10px] text-slate-400">target</span>
                                                            </div>
                                                            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                                <div class="h-full {{ $tenantPct >= 100 ? 'bg-emerald-500' : 'bg-sky-600' }} rounded-full" style="width: {{ min(100, $tenantPct) }}%"></div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <span class="text-[11px] text-slate-400 font-medium">Belum diatur</span>
                                                    @endif
                                                </td>

                                                <!-- Aksi (Segmented Control) -->
                                                <td class="py-3 pl-3 pr-4 text-right whitespace-nowrap">
                                                    <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white divide-x divide-slate-200 overflow-hidden">
                                                        <a href="{{ route('admin.tenan.show', $tenant->id) }}" title="Lihat Detail"
                                                            class="w-8 h-8 hover:bg-sky-50 hover:text-sky-600 text-slate-500 inline-flex items-center justify-center transition-colors">
                                                            <i class="fa-solid fa-eye text-xs"></i>
                                                        </a>
                                                        <a href="{{ route('admin.tenan.edit', $tenant->id) }}" title="Edit Tenan"
                                                            class="w-8 h-8 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                                            <i class="fa-solid fa-pen text-xs"></i>
                                                        </a>
                                                        <form action="{{ route('admin.tenan.destroy', $tenant->id) }}" method="POST" class="inline m-0"
                                                            onsubmit="return confirm('Yakin hapus tenan ini beserta data akunnya?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Hapus Tenan"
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

                                <div class="pt-2 tenans-pagination">
                                    {{ $tenans->appends(request()->query())->links() }}
                                </div>
                            @else
                                <div class="text-center py-14 px-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/50">
                                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <i class="fa-solid fa-store-slash text-lg"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">Tidak ada tenan ditemukan</p>
                                    <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian atau filter kategori.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TAB 2: ANALISIS KATEGORI -->
                    @php
                        $categoryAnalytics = collect($categoryDistribution)->map(function ($count, $key) use ($categoriesConfig, $categorySales, $totalTenants, $totalSales) {
                            $sales = (float) ($categorySales[$key] ?? 0);
                            return [
                                'key' => $key,
                                'label' => $categoriesConfig[$key] ?? \Illuminate\Support\Str::title(str_replace('_', ' ', (string) $key)),
                                'count' => (int) $count,
                                'count_pct' => $totalTenants > 0 ? round(($count / $totalTenants) * 100, 1) : 0,
                                'sales' => $sales,
                                'sales_pct' => $totalSales > 0 ? round(($sales / $totalSales) * 100, 1) : 0,
                                'avg_per_booth' => $count > 0 ? ($sales / $count) : 0,
                            ];
                        })->sortByDesc('sales')->values();

                        $topCountCat = $categoryAnalytics->sortByDesc('count')->first();
                        $topSalesCat = $categoryAnalytics->first();
                    @endphp
                    <div id="analisis" class="tab-content hidden space-y-6">
                        <!-- Top 3 Category Insight Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Kategori Booth Terbanyak</span>
                                    <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-store"></i>
                                    </span>
                                </div>
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ $topCountCat['label'] ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    <strong class="text-sky-700">{{ $topCountCat['count'] ?? 0 }} booth</strong> ({{ $topCountCat['count_pct'] ?? 0 }}% total)
                                </p>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Kontributor Omzet Utama</span>
                                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-sack-dollar"></i>
                                    </span>
                                </div>
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ $topSalesCat['label'] ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    <strong class="text-emerald-700">Rp {{ number_format($topSalesCat['sales'] ?? 0, 0, ',', '.') }}</strong> ({{ $topSalesCat['sales_pct'] ?? 0 }}%)
                                </p>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Rata-rata / Booth Tertinggi</span>
                                    <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </span>
                                </div>
                                <p class="text-sm font-extrabold text-slate-900 tabular-nums">
                                    Rp {{ number_format($topSalesCat['avg_per_booth'] ?? 0, 0, ',', '.') }}
                                </p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    Pada kategori <strong class="text-slate-700">{{ $topSalesCat['label'] ?? '-' }}</strong>
                                </p>
                            </div>
                        </div>

                        <!-- 2-Column Interactive Chart.js Row -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                            <!-- Sebaran Booth Doughnut (5 cols) -->
                            <div class="lg:col-span-5 rounded-2xl border border-slate-200 bg-white p-5 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-3">
                                    <div>
                                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Proporsi Jumlah Booth</h3>
                                        <p class="text-xs text-slate-500 mt-0.5">Sebaran tenan berdasarkan kategori</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-100 text-[11px] font-bold">
                                        {{ $totalTenants }} Booth
                                    </span>
                                </div>

                                @if ($categoryAnalytics->isNotEmpty())
                                    <div class="relative h-48 my-2 flex items-center justify-center">
                                        <canvas id="tenantBoothChart"></canvas>
                                    </div>
                                    <div class="pt-4 border-t border-slate-100 space-y-2">
                                        @php $catPalette = ['bg-sky-600', 'bg-slate-900', 'bg-amber-500', 'bg-emerald-500']; @endphp
                                        @foreach ($categoryAnalytics as $idx => $cat)
                                            <div class="flex items-center justify-between text-xs">
                                                <div class="flex items-center gap-2 min-w-0">
                                                    <span class="w-2.5 h-2.5 rounded-sm {{ $catPalette[$idx % count($catPalette)] }} shrink-0"></span>
                                                    <span class="font-semibold text-slate-700 truncate">{{ $cat['label'] }}</span>
                                                </div>
                                                <span class="font-bold text-slate-900 tabular-nums shrink-0 pl-2">
                                                    {{ $cat['count'] }} booth <span class="text-slate-400 font-medium">({{ $cat['count_pct'] }}%)</span>
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400 text-center py-10">Belum ada data kategori.</p>
                                @endif
                            </div>

                            <!-- Perbandingan Omzet Bar Chart (7 cols) -->
                            <div class="lg:col-span-7 rounded-2xl border border-slate-200 bg-white p-5 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-3">
                                    <div>
                                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Perbandingan Omzet per Kategori</h3>
                                        <p class="text-xs text-slate-500 mt-0.5">Total penjualan masing-masing jenis booth</p>
                                    </div>
                                    <a href="{{ route('admin.export.tenants.categories') }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-900 hover:text-white text-slate-700 text-xs font-bold transition-colors">
                                        <i class="fa-solid fa-download text-[10px]"></i>
                                        <span>Unduh CSV</span>
                                    </a>
                                </div>

                                @if ($categoryAnalytics->isNotEmpty())
                                    <div class="relative h-56 w-full my-2">
                                        <canvas id="tenantCategorySalesChart"></canvas>
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400 text-center py-10">Belum ada data omzet kategori.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Executive Comparison Matrix Table -->
                        @if ($categoryAnalytics->isNotEmpty())
                            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Matriks Performa per Kategori</h3>
                                    <span class="text-[11px] font-semibold text-slate-400">{{ $categoryAnalytics->count() }} kategori</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500 bg-white">
                                                <th class="py-3 px-5">Kategori</th>
                                                <th class="py-3 px-4 text-right">Jumlah Booth</th>
                                                <th class="py-3 px-4 text-right">Total Omzet</th>
                                                <th class="py-3 px-4 text-right">Rata-rata / Booth</th>
                                                <th class="py-3 px-5 w-44">Porsi Omzet</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                                            @foreach ($categoryAnalytics as $cat)
                                                <tr class="hover:bg-slate-50/70 transition-colors">
                                                    <td class="py-3 px-5 font-bold text-slate-900">{{ $cat['label'] }}</td>
                                                    <td class="py-3 px-4 text-right tabular-nums text-slate-700 font-semibold">
                                                        {{ $cat['count'] }} <span class="text-slate-400 text-[11px] font-normal">({{ $cat['count_pct'] }}%)</span>
                                                    </td>
                                                    <td class="py-3 px-4 text-right tabular-nums font-extrabold text-slate-900 whitespace-nowrap">
                                                        Rp {{ number_format($cat['sales'], 0, ',', '.') }}
                                                    </td>
                                                    <td class="py-3 px-4 text-right tabular-nums font-semibold text-slate-600 whitespace-nowrap">
                                                        Rp {{ number_format($cat['avg_per_booth'], 0, ',', '.') }}
                                                    </td>
                                                    <td class="py-3 px-5">
                                                        <div class="flex items-center gap-2">
                                                            <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $cat['sales_pct'] }}%"></div>
                                                            </div>
                                                            <span class="text-[11px] font-bold text-slate-700 tabular-nums w-10 text-right">{{ $cat['sales_pct'] }}%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- TAB 3: UNDUH LAPORAN -->
                    <div id="laporan" class="tab-content hidden space-y-5">
                        <!-- Summary Strip -->
                        <div class="rounded-xl bg-slate-900 text-white p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-start sm:items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 text-sky-400 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-file-csv text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold tracking-tight">Pusat Unduh Laporan Tenan</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">Ekspor data booth, rekap omzet per kategori, dan laporan harian dalam format UTF-8 CSV siap olah di Excel.</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0 text-[11px] font-bold">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 tabular-nums">
                                    {{ number_format($totalTenants, 0, ',', '.') }} Booth
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-emerald-400 tabular-nums">
                                    Rp {{ number_format($totalSales, 0, ',', '.') }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-sky-400 tabular-nums">
                                    {{ $categories->count() }} Kategori
                                </span>
                            </div>
                        </div>

                        <!-- Featured Primary Export (Full-Width) -->
                        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                            <div class="flex items-start gap-4 min-w-0">
                                <div class="w-11 h-11 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-database text-base"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="text-sm sm:text-base font-extrabold text-slate-900">Data Lengkap Tenan</h4>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-extrabold uppercase tracking-wider">CSV · Master Data</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">Rekap lengkap seluruh booth terdaftar beserta kategori dan target penjualan harian.</p>
                                    <div class="flex flex-wrap gap-1.5 mt-2.5">
                                        @foreach (['ID', 'Nama Tenan', 'Kategori', 'Target H1–H3', 'Total Target', 'Tanggal Daftar'] as $col)
                                            <span class="px-2 py-0.5 rounded bg-slate-50 border border-slate-200 text-[10px] font-semibold text-slate-600">{{ $col }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('admin.export.tenants.complete') }}"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs font-bold transition-colors shrink-0">
                                <i class="fa-solid fa-download text-[11px]"></i>
                                <span>Unduh Data Lengkap</span>
                            </a>
                        </div>

                        <!-- Balanced 2x2 Analytical Reports Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @php
                                $reports = [
                                    [
                                        'route' => 'admin.export.tenants.sales',
                                        'icon' => 'fa-sack-dollar',
                                        'iconBg' => 'bg-emerald-50 border-emerald-100 text-emerald-600',
                                        'title' => 'Penjualan per Tenan',
                                        'desc' => 'Rincian akumulasi omzet, jumlah transaksi, dan capaian target dari setiap booth.',
                                        'cols' => ['Nama Tenan', 'Kategori', 'Total Omzet', 'Transaksi'],
                                    ],
                                    [
                                        'route' => 'admin.export.tenants.categories',
                                        'icon' => 'fa-chart-pie',
                                        'iconBg' => 'bg-sky-50 border-sky-100 text-sky-600',
                                        'title' => 'Penjualan per Kategori',
                                        'desc' => 'Perbandingan total omzet dan jumlah booth antar kategori produk event.',
                                        'cols' => ['Kategori', 'Jumlah Booth', 'Total Omzet', 'Persentase'],
                                    ],
                                    [
                                        'route' => 'admin.export.tenants.daily',
                                        'icon' => 'fa-calendar-day',
                                        'iconBg' => 'bg-amber-50 border-amber-100 text-amber-600',
                                        'title' => 'Laporan Harian (H1–H3)',
                                        'desc' => 'Rekapitulasi tren omzet dan transaksi penjualan pada Hari 1, Hari 2, dan Hari 3.',
                                        'cols' => ['Tanggal', 'Hari Event', 'Total Omzet', 'Transaksi'],
                                    ],
                                    [
                                        'route' => 'admin.export.tenants.summary',
                                        'icon' => 'fa-clipboard-list',
                                        'iconBg' => 'bg-slate-100 border-slate-200 text-slate-700',
                                        'title' => 'Ringkasan Eksekutif',
                                        'desc' => 'Ikhtisar performa menyeluruh tenan dan penjualan event dalam satu berkas ringkas.',
                                        'cols' => ['Metrik Utama', 'Total Nilai', 'Keterangan'],
                                    ],
                                ];
                            @endphp
                            @foreach ($reports as $report)
                                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm hover:border-slate-300 transition-colors p-5 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3.5">
                                            <div class="w-10 h-10 rounded-xl border {{ $report['iconBg'] }} flex items-center justify-center">
                                                <i class="fa-solid {{ $report['icon'] }} text-sm"></i>
                                            </div>
                                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-extrabold uppercase tracking-wider">CSV</span>
                                        </div>
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $report['title'] }}</h4>
                                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $report['desc'] }}</p>

                                        <div class="flex flex-wrap gap-1.5 mt-3.5 pt-3 border-t border-slate-100">
                                            @foreach ($report['cols'] as $col)
                                                <span class="px-2 py-0.5 rounded bg-slate-50 border border-slate-200 text-[10px] font-semibold text-slate-600">{{ $col }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <a href="{{ route($report['route']) }}"
                                        class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-900 hover:text-white border border-slate-200 hover:border-slate-900 text-slate-800 text-xs font-bold transition-colors">
                                        <i class="fa-solid fa-download text-[11px]"></i>
                                        <span>Unduh Laporan</span>
                                    </a>
                                </div>
                            @endforeach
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
            let tenantChartsInitialized = false;

            function initTenantCharts() {
                if (tenantChartsInitialized || typeof Chart === 'undefined') return;
                tenantChartsInitialized = true;

                const catData = @json($categoryAnalytics ?? []);
                if (!catData.length) return;

                const labels = catData.map(c => c.label);
                const counts = catData.map(c => c.count);
                const sales = catData.map(c => c.sales);
                const formatRp = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

                const boothCtx = document.getElementById('tenantBoothChart');
                if (boothCtx) {
                    new Chart(boothCtx, {
                        type: 'doughnut',
                        data: {
                            labels,
                            datasets: [{
                                data: counts,
                                backgroundColor: ['#0284c7', '#0f172a', '#f59e0b', '#10b981'],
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
                                    callbacks: { label: (ctx) => `${ctx.label}: ${ctx.parsed} booth` }
                                }
                            }
                        }
                    });
                }

                const salesCtx = document.getElementById('tenantCategorySalesChart');
                if (salesCtx) {
                    new Chart(salesCtx, {
                        type: 'bar',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Total Omzet',
                                data: sales,
                                backgroundColor: '#10b981',
                                borderRadius: 6,
                                maxBarThickness: 32,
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
                                    callbacks: { label: (ctx) => formatRp(ctx.parsed.x) }
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    grid: { color: '#f1f5f9' },
                                    ticks: {
                                        color: '#64748b',
                                        font: { size: 11 },
                                        callback: (val) => {
                                            if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(0) + ' Jt';
                                            if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + ' Rb';
                                            return 'Rp ' + val;
                                        }
                                    }
                                },
                                y: {
                                    grid: { display: false },
                                    ticks: { color: '#334155', font: { size: 11, weight: '600' } }
                                }
                            }
                        }
                    });
                }
            }

            function switchTab(targetId) {
                contents.forEach(content => {
                    content.classList.toggle('hidden', content.id !== targetId);
                });
                tabs.forEach(tab => {
                    const isActive = tab.getAttribute('href') === '#' + targetId;
                    tab.classList.toggle('border-slate-900', isActive);
                    tab.classList.toggle('text-slate-900', isActive);
                    tab.classList.toggle('font-bold', isActive);
                    tab.classList.toggle('border-transparent', !isActive);
                    tab.classList.toggle('text-slate-500', !isActive);
                    tab.classList.toggle('font-semibold', !isActive);
                });
                if (window.location.hash !== '#' + targetId) {
                    history.replaceState(null, null, window.location.pathname + '#' + targetId);
                }
                if (targetId === 'analisis') {
                    requestAnimationFrame(initTenantCharts);
                }
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    switchTab(this.getAttribute('href').substring(1));
                });
            });

            const currentHash = window.location.hash.substring(1);
            if (currentHash && document.getElementById(currentHash)) {
                switchTab(currentHash);
            } else {
                switchTab('daftar');
            }

            // === Live Search & Instant Category Filter (AJAX Fetch Swap) ===
            const filterForm = document.getElementById('tenans-filter-form');
            const searchInput = document.getElementById('search');
            const searchClear = document.getElementById('tenans-search-clear');
            const searchIcon = document.getElementById('tenans-search-icon');
            const categorySelect = document.getElementById('category');
            const resetBtn = document.getElementById('tenans-filter-reset');
            const tableContainer = document.getElementById('tenans-table-container');
            let debounceTimer = null;
            let activeController = null;

            const bindPaginationLinks = () => {
                tableContainer?.querySelectorAll('.tenans-pagination a').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        fetchTenans(link.href);
                    });
                });
            };

            const buildFilterUrl = () => {
                const params = new URLSearchParams();
                if (searchInput && searchInput.value.trim() !== '') params.set('search', searchInput.value.trim());
                if (categorySelect && categorySelect.value) params.set('category', categorySelect.value);
                const base = filterForm.getAttribute('action');
                const qs = params.toString();
                return qs ? `${base}?${qs}` : base;
            };

            const fetchTenans = async (url) => {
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
                    const nextContainer = doc.getElementById('tenans-table-container');
                    if (nextContainer) {
                        tableContainer.innerHTML = nextContainer.innerHTML;
                        history.replaceState(null, '', url + window.location.hash);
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
                fetchTenans(buildFilterUrl());
            });

            searchInput?.addEventListener('input', () => {
                toggleClearBtn();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => fetchTenans(buildFilterUrl()), 220);
            });

            searchClear?.addEventListener('click', () => {
                if (!searchInput) return;
                searchInput.value = '';
                toggleClearBtn();
                fetchTenans(buildFilterUrl());
                searchInput.focus();
            });

            categorySelect?.addEventListener('change', () => fetchTenans(buildFilterUrl()));

            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (categorySelect) categorySelect.value = '';
                toggleClearBtn();
                fetchTenans(filterForm.getAttribute('action'));
            });

            bindPaginationLinks();
        });
    </script>
    @endpush
</x-admin-layout>
