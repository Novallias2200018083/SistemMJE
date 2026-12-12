<x-admin-layout>
    <x-slot name="header">Manajemen Berita</x-slot>
    <x-slot name="subheader">Kelola artikel, liputan, dan publikasi resmi Portal Berita MJE #4</x-slot>

    @php
        $embedPct = $totalNews > 0 ? round(($embedNewsCount / $totalNews) * 100, 1) : 0;
        $imagePct = $totalNews > 0 ? round(($imageNewsCount / $totalNews) * 100, 1) : 0;
        $mediaTypeLabels = [
            '' => 'Semua Tipe Media',
            'embed' => 'Embed Video / Instagram',
            'image' => 'Gambar Sampul (URL)',
            'text' => 'Artikel Teks Saja',
        ];
        $selectedMediaType = (string) request('media_type', '');
    @endphp

    <div class="space-y-6">
        <!-- Top Command Bar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-newspaper text-sm"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Direktori Berita & Liputan</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold text-slate-600 tabular-nums">
                            {{ number_format($totalNews, 0, ',', '.') }} artikel
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola publikasi berita, embed Instagram/YouTube, dan informasi event untuk pengunjung.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('news.index') }}" target="_blank"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square text-slate-400 text-[11px]"></i>
                    <span>Lihat Portal</span>
                </a>
                <a href="{{ route('admin.newslatter.create') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition-colors">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Tambah Berita</span>
                </a>
            </div>
        </div>

        <!-- 4 Symmetrical KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Card 1: Total Artikel -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Artikel</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($totalNews, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">berita</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-newspaper text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Status Portal</span>
                        <span class="font-bold text-emerald-700">Aktif Publikasi</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-slate-900" style="width: 100%"></div>
                </div>
            </div>

            <!-- Card 2: Embed Sosmed/Video -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Konten Embed</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($embedNewsCount, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">({{ $embedPct }}%)</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-photo-film text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Sumber</span>
                        <span class="font-bold text-sky-700">YouTube / Instagram</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-sky-600" style="width: {{ min(100, $embedPct) }}%"></div>
                </div>
            </div>

            <!-- Card 3: Gambar Sampul -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Gambar Sampul</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ number_format($imageNewsCount, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">({{ $imagePct }}%)</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-image text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Format</span>
                        <span class="font-bold text-emerald-700">Upload Gambar</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-emerald-500" style="width: {{ min(100, $imagePct) }}%"></div>
                </div>
            </div>

            <!-- Card 4: Publikasi Terakhir -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Publikasi Terakhir</p>
                            <p class="text-[20px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ $latestNewsDate ? \Carbon\Carbon::parse($latestNewsDate)->translatedFormat('d M Y') : 'Belum ada' }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Waktu Posting</span>
                        <span class="font-bold text-slate-800 tabular-nums">
                            {{ $latestNewsDate ? \Carbon\Carbon::parse($latestNewsDate)->format('H:i') . ' WIB' : '-' }}
                        </span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-amber-500" style="width: {{ $totalNews > 0 ? 100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium flex items-center gap-2.5" role="alert">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Live Search & Custom Dropdown Filter -->
            <form id="news-filter-form" action="{{ route('admin.newslatter.index') }}" method="GET"
                class="bg-slate-50 border border-slate-200 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-7">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="news_search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Pencarian Cepat</label>
                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Live Search
                        </span>
                    </div>
                    <div class="relative">
                        <span id="news-search-icon" class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" name="search" id="news_search" value="{{ request('search') }}" autocomplete="off"
                            placeholder="Ketik judul atau isi ringkasan berita..."
                            class="w-full pl-9 pr-9 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors">
                        <button type="button" id="news-search-clear" aria-label="Hapus pencarian"
                            class="{{ request('search') ? 'flex' : 'hidden' }} absolute inset-y-0 right-0 pr-3 items-center text-slate-400 hover:text-slate-700 focus:outline-none">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <label for="media_type" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tipe Media</label>
                    <div class="relative custom-dropdown" id="media-type-dropdown">
                        <select name="media_type" id="media_type" class="sr-only" tabindex="-1" aria-hidden="true">
                            @foreach ($mediaTypeLabels as $val => $lbl)
                                <option value="{{ $val }}" {{ $selectedMediaType === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <button type="button"
                            class="dropdown-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors text-left">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-photo-film text-xs"></i>
                            </span>
                            <span class="dropdown-label truncate text-slate-800 font-medium">{{ $mediaTypeLabels[$selectedMediaType] ?? 'Semua Tipe Media' }}</span>
                            <i class="fa-solid fa-chevron-down dropdown-chevron text-[11px] text-slate-400 transition-transform duration-200 ml-2 shrink-0"></i>
                        </button>
                        <div class="dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50"></div>
                    </div>
                </div>

                <div class="lg:col-span-1 flex items-center">
                    <button type="button" id="news-filter-reset" title="Reset Filter"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-600 text-xs font-bold transition-colors">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                        <span class="lg:hidden">Reset</span>
                    </button>
                </div>
            </form>

            <!-- Live Swappable Table Container -->
            <div id="news-table-container" class="space-y-3 transition-opacity duration-150">
                <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs text-slate-500">
                    <p>
                        @if ($newslatter->total() > 0)
                            Menampilkan <strong class="text-slate-800">{{ $newslatter->firstItem() }}–{{ $newslatter->lastItem() }}</strong>
                            dari <strong class="text-slate-800">{{ number_format($newslatter->total(), 0, ',', '.') }}</strong> berita
                        @else
                            Menampilkan <strong class="text-slate-800">0</strong> berita
                        @endif
                    </p>
                    @if (request()->filled('search') || request()->filled('media_type'))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 border border-sky-100 text-[11px] font-bold">
                            <i class="fa-solid fa-filter text-[9px]"></i>Filter aktif
                        </span>
                    @endif
                </div>

                @if ($newslatter->count() > 0)
                    <div class="overflow-x-auto border border-slate-200 rounded-xl bg-white">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    <th class="py-3 pl-4 pr-2 w-12 text-center">#</th>
                                    <th class="py-3 px-4 w-28">Pratinjau</th>
                                    <th class="py-3 px-4">Judul & Ringkasan</th>
                                    <th class="py-3 px-4 w-36">Tipe Media</th>
                                    <th class="py-3 px-4 w-40">Dipublikasikan</th>
                                    <th class="py-3 pl-3 pr-4 text-right w-28">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @foreach ($newslatter as $idx => $item)
                                    @php
                                        $rowNum = ($newslatter->firstItem() ?? 1) + $idx;
                                        $hasEmbed = !empty($item->embed_url);
                                        $hasImage = !empty($item->image_url);
                                    @endphp
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-3 pl-4 pr-2 text-center text-xs font-semibold text-slate-400 tabular-nums">
                                            {{ $rowNum }}
                                        </td>

                                        <!-- Media Preview -->
                                        <td class="py-3 px-4">
                                            <div class="w-20 h-12 rounded-lg border border-slate-200 bg-slate-100 overflow-hidden flex items-center justify-center shrink-0">
                                                @if ($hasImage)
                                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                                @elseif ($hasEmbed)
                                                    <div class="flex flex-col items-center justify-center text-sky-600">
                                                        <i class="fa-solid fa-play text-xs"></i>
                                                        <span class="text-[9px] font-bold mt-0.5">Embed</span>
                                                    </div>
                                                @else
                                                    <i class="fa-regular fa-newspaper text-slate-400 text-sm"></i>
                                                @endif
                                            </div>
                                        </td>

                                        <!-- Judul & Ringkasan -->
                                        <td class="py-3 px-4">
                                            <a href="{{ route('admin.newslatter.edit', $item->id) }}"
                                                class="font-bold text-slate-900 hover:text-sky-600 text-[13px] leading-snug block transition-colors">
                                                {{ $item->title }}
                                            </a>
                                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1 max-w-lg">
                                                {{ Str::limit(strip_tags($item->description), 110) }}
                                            </p>
                                        </td>

                                        <!-- Tipe Media -->
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            @if ($hasEmbed)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 border border-sky-200 text-[11px] font-bold">
                                                    <i class="fa-solid fa-code text-[9px]"></i>Embed
                                                </span>
                                            @elseif ($hasImage)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                                                    <i class="fa-regular fa-image text-[9px]"></i>Gambar
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-semibold">
                                                    <i class="fa-solid fa-align-left text-[9px]"></i>Teks
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Tanggal -->
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <p class="text-xs font-semibold text-slate-800 tabular-nums">
                                                {{ $item->created_at->translatedFormat('d M Y') }}
                                            </p>
                                            <p class="text-[11px] text-slate-400 mt-0.5 tabular-nums">
                                                {{ $item->created_at->format('H:i') }} WIB
                                            </p>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="py-3 pl-3 pr-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white divide-x divide-slate-200 overflow-hidden">
                                                <a href="{{ route('admin.newslatter.edit', $item->id) }}" title="Edit Berita"
                                                    class="w-8 h-8 hover:bg-slate-100 text-slate-600 inline-flex items-center justify-center transition-colors">
                                                    <i class="fa-solid fa-pen text-xs"></i>
                                                </a>
                                                <form action="{{ route('admin.newslatter.destroy', $item->id) }}" method="POST" class="inline m-0"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus Berita"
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

                    <div class="pt-2 news-pagination">
                        {{ $newslatter->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-14 px-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/50">
                        <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-3">
                            <i class="fa-regular fa-newspaper text-lg"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Belum ada berita ditemukan</p>
                        <p class="text-xs text-slate-500 mt-1">Tambahkan liputan baru atau ubah kata kunci pencarian Anda.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    @include('admin.events.partials.picker-assets')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.MjePickers.initDropdowns();

            const filterForm = document.getElementById('news-filter-form');
            const searchInput = document.getElementById('news_search');
            const searchClear = document.getElementById('news-search-clear');
            const searchIcon = document.getElementById('news-search-icon');
            const mediaSelect = document.getElementById('media_type');
            const resetBtn = document.getElementById('news-filter-reset');
            const tableContainer = document.getElementById('news-table-container');
            let debounceTimer = null;
            let activeController = null;

            const bindPaginationLinks = () => {
                tableContainer?.querySelectorAll('.news-pagination a').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        fetchNews(link.href);
                    });
                });
            };

            const buildFilterUrl = () => {
                const params = new URLSearchParams();
                if (searchInput && searchInput.value.trim() !== '') params.set('search', searchInput.value.trim());
                if (mediaSelect && mediaSelect.value) params.set('media_type', mediaSelect.value);
                const base = filterForm.getAttribute('action');
                const qs = params.toString();
                return qs ? `${base}?${qs}` : base;
            };

            const fetchNews = async (url) => {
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
                    const nextContainer = doc.getElementById('news-table-container');
                    if (nextContainer) {
                        tableContainer.innerHTML = nextContainer.innerHTML;
                        history.replaceState(null, '', url);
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
                fetchNews(buildFilterUrl());
            });

            searchInput?.addEventListener('input', () => {
                toggleClearBtn();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => fetchNews(buildFilterUrl()), 220);
            });

            searchClear?.addEventListener('click', () => {
                if (!searchInput) return;
                searchInput.value = '';
                toggleClearBtn();
                fetchNews(buildFilterUrl());
                searchInput.focus();
            });

            mediaSelect?.addEventListener('change', () => fetchNews(buildFilterUrl()));

            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (mediaSelect) {
                    mediaSelect.value = '';
                    document.getElementById('media-type-dropdown')?.syncDropdown?.();
                }
                toggleClearBtn();
                fetchNews(filterForm.getAttribute('action'));
            });

            bindPaginationLinks();
        });
    </script>
    @endpush
</x-admin-layout>
