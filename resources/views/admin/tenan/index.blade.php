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

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Tenan</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 tabular-nums leading-none">{{ number_format($totalTenants, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-store text-sm"></i>
                    </div>
                </div>
                <p class="text-[11px] text-slate-400 mt-4 pt-3 border-t border-slate-100">
                    Tersebar di <strong class="text-slate-700">{{ $categories->count() }}</strong> kategori produk
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Omzet Event</p>
                        <p class="text-xl sm:text-[21px] font-extrabold text-slate-900 mt-1.5 tabular-nums tracking-tight leading-none whitespace-nowrap">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-sack-dollar text-sm"></i>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 space-y-1.5">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">Capaian Target</span>
                        <span class="font-bold {{ $targetPct >= 100 ? 'text-emerald-600' : 'text-slate-700' }}">{{ $targetPct }}%</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, $targetPct) }}%"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tenan Aktif Lapor</p>
                        <div class="flex items-baseline gap-1.5 mt-1.5 leading-none">
                            <p class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ number_format($activeTenantsCount, 0, ',', '.') }}</p>
                            <span class="text-xs font-semibold text-slate-400">/ {{ $totalTenants }} booth</span>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 text-[11px] font-bold border border-sky-100 shrink-0">{{ $activePct }}%</span>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 space-y-1.5">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">Partisipasi Lapor</span>
                        <span class="font-bold text-slate-700">{{ $activeTenantsCount }} aktif</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-sky-600 rounded-full" style="width: {{ min(100, $activePct) }}%"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Rata-rata / Tenan</p>
                        <p class="text-xl sm:text-[21px] font-extrabold text-slate-900 mt-1.5 tabular-nums tracking-tight leading-none whitespace-nowrap">Rp {{ number_format($avgSalesPerTenant, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-chart-line text-sm"></i>
                    </div>
                </div>
                <p class="text-[11px] text-slate-400 mt-4 pt-3 border-t border-slate-100">
                    Rata-rata dari tenan yang melapor
                </p>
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
                                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                            <th class="py-3 pl-4 pr-2 w-12 text-center">#</th>
                                            <th class="py-3 px-4">Tenan & Kategori</th>
                                            <th class="py-3 px-4">Pemilik & Kontak</th>
                                            <th class="py-3 px-4 w-72">Performa Penjualan</th>
                                            <th class="py-3 px-4 text-right w-36">Aksi</th>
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
                                                <td class="py-3.5 pl-4 pr-2 text-center">
                                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-[11px] font-extrabold tabular-nums {{ $rank === 1 && $salesSum > 0 ? 'bg-slate-900 text-amber-400' : ($rank <= 3 && $salesSum > 0 ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-slate-500') }}">
                                                        {{ $rank }}
                                                    </span>
                                                </td>

                                                <!-- Tenan -->
                                                <td class="py-3.5 px-4">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                                            {{ strtoupper(substr($tenant->tenant_name, 0, 2)) }}
                                                        </div>
                                                        <div class="min-w-0">
                                                            <a href="{{ route('admin.tenan.show', $tenant->id) }}"
                                                                class="font-bold text-slate-900 hover:text-sky-600 text-sm leading-snug block truncate transition-colors">
                                                                {{ $tenant->tenant_name }}
                                                            </a>
                                                            <div class="flex items-center gap-1.5 mt-1">
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 border border-sky-100 text-[10px] font-bold">
                                                                    {{ $catLabel }}
                                                                </span>
                                                                @if ($salesSum > 0)
                                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold">
                                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                                                    </span>
                                                                @else
                                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-500 text-[10px] font-semibold">
                                                                        Belum Lapor
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <!-- Pemilik & Kontak -->
                                                <td class="py-3.5 px-4">
                                                    <p class="text-xs font-bold text-slate-800">{{ $tenant->user->name ?? '-' }}</p>
                                                    <div class="flex flex-col gap-0.5 text-[11px] text-slate-500 mt-1">
                                                        @if ($tenant->user?->email)
                                                            <span class="truncate max-w-[240px]"><i class="fa-regular fa-envelope mr-1.5 text-slate-400"></i>{{ $tenant->user->email }}</span>
                                                        @endif
                                                        @if ($tenant->phone_number)
                                                            <span><i class="fa-solid fa-phone mr-1.5 text-slate-400"></i>{{ $tenant->phone_number }}</span>
                                                        @endif
                                                    </div>
                                                </td>

                                                <!-- Performa Penjualan -->
                                                <td class="py-3.5 px-4">
                                                    <div class="flex items-baseline justify-between gap-2">
                                                        <span class="text-sm font-extrabold text-slate-900 tabular-nums whitespace-nowrap">
                                                            Rp {{ number_format($salesSum, 0, ',', '.') }}
                                                        </span>
                                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-[10px] font-bold text-slate-600 tabular-nums">
                                                            {{ $tenant->sales_count ?? 0 }} trx
                                                        </span>
                                                    </div>
                                                    @if ($tenantTarget > 0)
                                                        <div class="mt-2 flex items-center gap-2">
                                                            <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                                <div class="h-full {{ $tenantPct >= 100 ? 'bg-emerald-500' : 'bg-sky-600' }} rounded-full" style="width: {{ min(100, $tenantPct) }}%"></div>
                                                            </div>
                                                            <span class="text-[11px] font-bold {{ $tenantPct >= 100 ? 'text-emerald-600' : 'text-slate-600' }} tabular-nums">{{ $tenantPct }}%</span>
                                                        </div>
                                                    @else
                                                        <p class="text-[11px] text-slate-400 mt-1.5">Target belum diatur</p>
                                                    @endif
                                                </td>

                                                <!-- Aksi -->
                                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                                    <div class="inline-flex items-center gap-1.5">
                                                        <a href="{{ route('admin.tenan.show', $tenant->id) }}" title="Lihat Detail & Penjualan"
                                                            class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-sky-50 hover:border-sky-200 hover:text-sky-600 text-slate-500 inline-flex items-center justify-center transition-colors">
                                                            <i class="fa-solid fa-eye text-xs"></i>
                                                        </a>
                                                        <a href="{{ route('admin.tenan.edit', $tenant->id) }}" title="Edit Tenan"
                                                            class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                                            <i class="fa-solid fa-pen text-xs"></i>
                                                        </a>
                                                        <form action="{{ route('admin.tenan.destroy', $tenant->id) }}" method="POST" class="inline m-0"
                                                            onsubmit="return confirm('Yakin hapus tenan ini beserta data akunnya?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Hapus Tenan"
                                                                class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-red-50 hover:border-red-200 hover:text-red-600 text-slate-500 inline-flex items-center justify-center transition-colors">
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
                    <div id="analisis" class="tab-content hidden">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                            <!-- Distribusi Jumlah Tenan -->
                            <div class="rounded-2xl border border-slate-200 bg-slate-50/40 p-5">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h3 class="text-sm font-extrabold text-slate-900">Sebaran Jumlah Booth</h3>
                                        <p class="text-[11px] text-slate-500">Proporsi jumlah tenan pada setiap kategori</p>
                                    </div>
                                    <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-store"></i>
                                    </span>
                                </div>
                                <div class="space-y-3.5">
                                    @forelse ($categoryDistribution as $category => $total)
                                        @php
                                            $pct = $totalTenants > 0 ? round(($total / $totalTenants) * 100, 1) : 0;
                                            $catLabel = $categoriesConfig[$category] ?? \Illuminate\Support\Str::title(str_replace('_', ' ', (string) $category));
                                        @endphp
                                        <div>
                                            <div class="flex items-center justify-between text-xs mb-1">
                                                <span class="font-semibold text-slate-700">{{ $catLabel }}</span>
                                                <span class="font-bold text-slate-900 tabular-nums">{{ $total }} booth <span class="text-slate-400 font-medium">({{ $pct }}%)</span></span>
                                            </div>
                                            <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                                                <div class="h-full bg-sky-600 rounded-full" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-xs text-slate-400 text-center py-6">Tidak ada data kategori.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Kontribusi Omzet per Kategori -->
                            <div class="rounded-2xl border border-slate-200 bg-slate-50/40 p-5">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h3 class="text-sm font-extrabold text-slate-900">Kontribusi Omzet per Kategori</h3>
                                        <p class="text-[11px] text-slate-500">Total penjualan berdasarkan jenis produk tenan</p>
                                    </div>
                                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-sack-dollar"></i>
                                    </span>
                                </div>
                                <div class="space-y-3.5">
                                    @forelse ($categoryDistribution as $category => $total)
                                        @php
                                            $catSale = (float) ($categorySales[$category] ?? 0);
                                            $salePct = $totalSales > 0 ? round(($catSale / $totalSales) * 100, 1) : 0;
                                            $catLabel = $categoriesConfig[$category] ?? \Illuminate\Support\Str::title(str_replace('_', ' ', (string) $category));
                                        @endphp
                                        <div>
                                            <div class="flex items-center justify-between text-xs mb-1">
                                                <span class="font-semibold text-slate-700">{{ $catLabel }}</span>
                                                <span class="font-bold text-slate-900 tabular-nums">Rp {{ number_format($catSale, 0, ',', '.') }} <span class="text-slate-400 font-medium">({{ $salePct }}%)</span></span>
                                            </div>
                                            <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $salePct }}%"></div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-xs text-slate-400 text-center py-6">Belum ada data omzet kategori.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 3: UNDUH LAPORAN -->
                    <div id="laporan" class="tab-content hidden space-y-5">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Pusat Unduh Laporan Tenan</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Ekspor data booth, rekap omzet per kategori, dan laporan harian event dalam format siap pakai.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @php
                                $reports = [
                                    ['route' => 'admin.export.tenants.complete', 'icon' => 'fa-database', 'title' => 'Data Lengkap Tenan', 'desc' => 'Profil booth, kontak pemilik, target, dan total omzet.', 'badge' => 'CSV'],
                                    ['route' => 'admin.export.tenants.sales', 'icon' => 'fa-sack-dollar', 'title' => 'Penjualan per Tenan', 'desc' => 'Rincian akumulasi penjualan dari setiap booth.', 'badge' => 'CSV'],
                                    ['route' => 'admin.export.tenants.categories', 'icon' => 'fa-chart-pie', 'title' => 'Penjualan per Kategori', 'desc' => 'Perbandingan omzet antar kategori produk.', 'badge' => 'CSV'],
                                    ['route' => 'admin.export.tenants.daily', 'icon' => 'fa-calendar-day', 'title' => 'Laporan Harian', 'desc' => 'Rekapitulasi penjualan harian Hari 1 hingga Hari 3.', 'badge' => 'CSV'],
                                    ['route' => 'admin.export.tenants.summary', 'icon' => 'fa-clipboard-list', 'title' => 'Ringkasan Eksekutif', 'desc' => 'Ikhtisar performa seluruh tenan dalam satu file.', 'badge' => 'CSV'],
                                ];
                            @endphp
                            @foreach ($reports as $report)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50/40 p-5 flex flex-col justify-between hover:border-sky-300 transition-colors">
                                    <div>
                                        <div class="flex items-center justify-between mb-3.5">
                                            <div class="w-10 h-10 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center">
                                                <i class="fa-solid {{ $report['icon'] }} text-sm"></i>
                                            </div>
                                            <span class="px-2 py-0.5 rounded bg-slate-200/80 text-slate-700 text-[10px] font-bold">{{ $report['badge'] }}</span>
                                        </div>
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $report['title'] }}</h4>
                                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $report['desc'] }}</p>
                                    </div>
                                    <a href="{{ route($report['route']) }}"
                                        class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-900 hover:text-white border border-slate-200 text-slate-800 text-xs font-bold transition-colors">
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab-link');
            const contents = document.querySelectorAll('.tab-content');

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
</x-admin-layout>
