<x-admin-layout>
    <x-slot name="header">Banner / Slider</x-slot>
    <x-slot name="subheader">Kelola foto hero slider dan tampilan visual halaman utama MJE #4</x-slot>

    @php
        $totalBanners = $banners->count();
        $activeCount = $banners->where('is_active', true)->count();
        $inactiveCount = $totalBanners - $activeCount;
        $containCount = $banners->where('fit_mode', 'contain')->count();
        $coverCount = $banners->where('fit_mode', 'cover')->count();
        $activePct = $totalBanners > 0 ? round(($activeCount / $totalBanners) * 100, 1) : 0;
        $inactivePct = $totalBanners > 0 ? round(($inactiveCount / $totalBanners) * 100, 1) : 0;
    @endphp

    <div class="space-y-6">
        <!-- Top Command Bar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-images text-sm"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Manajemen Banner & Slider Hero</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold text-slate-600 tabular-nums">
                            {{ $totalBanners }} slide
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Upload beberapa foto sekaligus, atur urutan tampil, serta mode tampilan layar penuh/utuh.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('home') }}" target="_blank"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square text-slate-400 text-[11px]"></i>
                    <span>Lihat Beranda</span>
                </a>
                <button type="button" id="toggle-upload-panel-btn"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition-colors">
                    <i class="fa-solid fa-cloud-arrow-up text-[11px]"></i>
                    <span>Upload Banner</span>
                </button>
            </div>
        </div>

        <!-- 4 Symmetrical KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Banner</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ $totalBanners }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">slide</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-images text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Sumber Tampilan</span>
                        <span class="font-bold text-slate-800">{{ $totalBanners > 0 ? 'Custom Slider' : '4 Slide Bawaan' }}</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-slate-900" style="width: 100%"></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Banner Aktif</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ $activeCount }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">({{ $activePct }}%)</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-check text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Status</span>
                        <span class="font-bold text-emerald-700">Tampil di Beranda</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-emerald-500" style="width: {{ min(100, $activePct) }}%"></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Banner Nonaktif</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ $inactiveCount }}
                                <span class="text-xs font-semibold text-slate-400 ml-0.5">({{ $inactivePct }}%)</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-eye-slash text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Status</span>
                        <span class="font-bold text-slate-700">Disembunyikan</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-amber-500" style="width: {{ min(100, $inactivePct) }}%"></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Mode Tampilan</p>
                            <p class="text-[22px] font-extrabold text-slate-900 mt-2 tabular-nums leading-none whitespace-nowrap">
                                {{ $containCount }} <span class="text-xs font-semibold text-slate-400">Utuh</span>
                                <span class="text-slate-300 mx-1">·</span>
                                {{ $coverCount }} <span class="text-xs font-semibold text-slate-400">Penuh</span>
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-maximize text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Rasio Rekomendasi</span>
                        <span class="font-bold text-sky-700">16:10 / Landscape</span>
                    </div>
                </div>
                <div class="h-1 w-full bg-slate-100">
                    <div class="h-full bg-sky-600" style="width: {{ $totalBanners > 0 ? 100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium flex items-center gap-2.5" role="alert">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm" role="alert">
                <p class="font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>Terjadi kesalahan saat mengupload banner:</span>
                </p>
                <ul class="mt-2 list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Upload Multi-Banner Card -->
        <div id="upload-banner-panel" class="bg-white rounded-2xl border border-slate-200 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/60 rounded-t-2xl flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-cloud-arrow-up text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-tight">Upload Banner Baru</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Bisa pilih beberapa file gambar sekaligus dalam satu kali upload.</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf

                <!-- Drag & Drop Multi-File Dropzone -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Foto Banner (Bisa lebih dari 1) <span class="text-red-500">*</span></label>
                    <label for="banner-images-input" id="banner-dropzone"
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 hover:bg-slate-50 hover:border-sky-500 cursor-pointer transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-sky-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-images text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <p id="banner-files-label" class="text-xs sm:text-sm font-bold text-slate-800 truncate">Klik atau seret beberapa foto banner ke sini</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Format JPG, PNG, WEBP · Maksimal 4 MB per foto</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold shrink-0">
                            Pilih Foto
                        </span>
                        <input id="banner-images-input" type="file" name="images[]" multiple required
                            accept="image/jpeg,image/png,image/jpg,image/webp" class="sr-only">
                    </label>
                    <!-- Selected Files Preview Strip -->
                    <div id="banner-upload-previews" class="hidden grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3 mt-3"></div>
                </div>

                <!-- Settings Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Mode Ukuran di Layar</label>
                        <div class="relative custom-dropdown">
                            <select name="fit_mode" class="sr-only" tabindex="-1" aria-hidden="true">
                                <option value="contain" selected>Utuh / Sesuai Layar (Contain)</option>
                                <option value="cover">Penuh Layar (Cover)</option>
                            </select>
                            <button type="button"
                                class="dropdown-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-maximize text-xs"></i>
                                </span>
                                <span class="dropdown-label truncate text-slate-800 font-medium">Utuh / Sesuai Layar (Contain)</span>
                                <i class="fa-solid fa-chevron-down dropdown-chevron text-[11px] text-slate-400 transition-transform duration-200 ml-2 shrink-0"></i>
                            </button>
                            <div class="dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50"></div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Slide (Opsional)</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Kosongkan jika poster sudah ada teks"
                            class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Subjudul (Opsional)</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="Deskripsi singkat slide"
                            class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Teks Tombol CTA (Opsional)</label>
                        <input type="text" name="button_text" value="{{ old('button_text') }}" placeholder="Contoh: Daftar Sekarang"
                            class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Link Tombol CTA (Opsional)</label>
                        <input type="text" name="button_url" value="{{ old('button_url') }}" placeholder="Contoh: /register-event"
                            class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Urutan Mulai</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', ($banners->max('sort_order') ?? 0) + 1) }}" min="0"
                            class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                        <span class="ml-2 text-xs font-semibold text-slate-700">Langsung tampilkan di halaman utama setelah upload</span>
                    </label>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs sm:text-sm font-bold transition-colors">
                        <i class="fa-solid fa-cloud-arrow-up text-xs"></i>
                        <span>Upload Banner</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Banner Terpasang -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Daftar Banner Terpasang</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Edit teks overlay, mode layar, urutan tampil, atau ganti foto pada masing-masing slide.</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold tabular-nums">
                    {{ $totalBanners }} Slide
                </span>
            </div>

            @if ($banners->isEmpty())
                <div class="text-center py-14 px-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50/50">
                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-regular fa-images text-lg"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-800">Belum ada banner custom yang diupload</p>
                    <p class="text-xs text-slate-500 mt-1">Saat ini beranda menampilkan 4 slide bawaan. Upload foto di atas untuk menyesuaikannya.</p>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach ($banners as $banner)
                        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col">
                            <!-- Preview Image Header -->
                            <div class="relative aspect-[16/10] bg-slate-900 rounded-t-2xl flex items-center justify-center overflow-hidden">
                                <img src="/storage/{{ $banner->image_path }}" alt="{{ $banner->title ?? 'Banner' }}"
                                    class="w-full h-full {{ $banner->fit_mode === 'contain' ? 'object-contain' : 'object-cover' }}">
                                <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-lg bg-slate-950/80 text-white border border-white/10 tabular-nums">
                                        Urutan #{{ $banner->sort_order }}
                                    </span>
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-lg {{ $banner->is_active ? 'bg-emerald-600 text-white' : 'bg-slate-700 text-slate-200' }}">
                                        {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <span class="absolute top-3 right-3 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-slate-950/80 text-sky-400 border border-white/10">
                                    {{ $banner->fit_mode === 'contain' ? 'Contain' : 'Cover' }}
                                </span>
                            </div>

                            <!-- Edit Form -->
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <form id="update-banner-{{ $banner->id }}" action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Judul</label>
                                            <input type="text" name="title" value="{{ $banner->title }}" placeholder="Tanpa judul"
                                                class="w-full px-3 py-2 text-xs sm:text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Subjudul</label>
                                            <input type="text" name="subtitle" value="{{ $banner->subtitle }}" placeholder="Tanpa subjudul"
                                                class="w-full px-3 py-2 text-xs sm:text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Teks Tombol</label>
                                            <input type="text" name="button_text" value="{{ $banner->button_text }}" placeholder="Opsional"
                                                class="w-full px-3 py-2 text-xs sm:text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">URL Tombol</label>
                                            <input type="text" name="button_url" value="{{ $banner->button_url }}" placeholder="/register-event"
                                                class="w-full px-3 py-2 text-xs sm:text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Mode Layar</label>
                                            <div class="relative custom-dropdown">
                                                <select name="fit_mode" class="sr-only" tabindex="-1" aria-hidden="true">
                                                    <option value="contain" {{ $banner->fit_mode === 'contain' ? 'selected' : '' }}>Utuh (Contain)</option>
                                                    <option value="cover" {{ $banner->fit_mode === 'cover' ? 'selected' : '' }}>Penuh (Cover)</option>
                                                </select>
                                                <button type="button"
                                                    class="dropdown-trigger w-full flex items-center justify-between px-3 py-2 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                                    <span class="dropdown-label truncate text-slate-800 font-medium">{{ $banner->fit_mode === 'contain' ? 'Utuh (Contain)' : 'Penuh (Cover)' }}</span>
                                                    <i class="fa-solid fa-chevron-down dropdown-chevron text-[10px] text-slate-400 transition-transform duration-200 ml-2 shrink-0"></i>
                                                </button>
                                                <div class="dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-xl shadow-xl border border-slate-200 py-1 z-50"></div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Urutan</label>
                                            <input type="number" name="sort_order" value="{{ $banner->sort_order }}" min="0"
                                                class="w-full px-3 py-2 text-xs sm:text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                        <label class="inline-flex items-center text-xs font-semibold text-slate-700 cursor-pointer">
                                            <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }} class="rounded border-slate-300 text-sky-600 focus:ring-sky-500 mr-1.5">
                                            Tampilkan di Beranda
                                        </label>

                                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-bold text-slate-700 cursor-pointer transition-colors">
                                            <i class="fa-solid fa-image text-slate-400"></i>
                                            <span class="replace-file-label">Ganti Foto</span>
                                            <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="sr-only replace-file-input">
                                        </label>
                                    </div>
                                </form>

                                <!-- Unified Action Row -->
                                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                                    <button type="submit" form="update-banner-{{ $banner->id }}"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs font-bold transition-colors">
                                        <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                                        <span>Simpan</span>
                                    </button>

                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-3 py-2 rounded-xl border text-xs font-bold transition-colors {{ $banner->is_active ? 'border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-800' : 'border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                                                {{ $banner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus banner ini secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-2 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition-colors">
                                                <i class="fa-solid fa-trash mr-1 text-[11px]"></i>Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    @include('admin.events.partials.picker-assets')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.MjePickers.initDropdowns();

            // Scroll smoothly to upload panel
            document.getElementById('toggle-upload-panel-btn')?.addEventListener('click', () => {
                document.getElementById('upload-banner-panel')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });

            // Multi-file upload preview
            const fileInput = document.getElementById('banner-images-input');
            const dropzone = document.getElementById('banner-dropzone');
            const filesLabel = document.getElementById('banner-files-label');
            const previewGrid = document.getElementById('banner-upload-previews');

            const renderPreviews = (files) => {
                if (!previewGrid || !filesLabel) return;
                previewGrid.innerHTML = '';
                if (!files || files.length === 0) {
                    filesLabel.textContent = 'Klik atau seret beberapa foto banner ke sini';
                    previewGrid.classList.add('hidden');
                    previewGrid.classList.remove('grid');
                    return;
                }
                filesLabel.textContent = `${files.length} foto banner siap diupload`;
                previewGrid.classList.remove('hidden');
                previewGrid.classList.add('grid');

                Array.from(files).forEach(file => {
                    const card = document.createElement('div');
                    card.className = 'rounded-xl border border-slate-200 bg-slate-50 overflow-hidden';
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        card.innerHTML = `
                            <div class="aspect-video bg-slate-900 overflow-hidden">
                                <img src="${e.target.result}" class="w-full h-full object-cover" alt="">
                            </div>
                            <p class="px-2 py-1 text-[10px] font-semibold text-slate-600 truncate">${file.name}</p>
                        `;
                    };
                    reader.readAsDataURL(file);
                    previewGrid.appendChild(card);
                });
            };

            fileInput?.addEventListener('change', () => renderPreviews(fileInput.files));

            dropzone?.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-sky-600', 'bg-sky-50/50');
            });
            dropzone?.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-sky-600', 'bg-sky-50/50');
            });
            dropzone?.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-sky-600', 'bg-sky-50/50');
                if (e.dataTransfer?.files?.length && fileInput) {
                    fileInput.files = e.dataTransfer.files;
                    renderPreviews(fileInput.files);
                }
            });

            // Show filename when replacing image in existing banner card
            document.querySelectorAll('.replace-file-input').forEach(input => {
                input.addEventListener('change', () => {
                    const label = input.closest('label')?.querySelector('.replace-file-label');
                    if (label) {
                        label.textContent = input.files?.[0] ? input.files[0].name.slice(0, 18) : 'Ganti Foto';
                    }
                });
            });
        });
    </script>
    @endpush
</x-admin-layout>
