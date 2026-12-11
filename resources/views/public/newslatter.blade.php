<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Berita - Muhammadiyah Jogja Expo 2025</title>
    <link rel="icon" href="{{ asset('mjelogo.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }

        .insta-wrapper {
            position: relative;
            width: 100%;
            overflow: hidden;
            background: #f1f5f9;
        }

        .insta-wrapper iframe {
            position: absolute;
            top: -60px;
            left: 0;
            width: 100% !important;
            height: calc(100% + 60px) !important;
            border: 0;
        }
    </style>
</head>

<body class="antialiased text-slate-800 min-h-screen flex flex-col">
    @include('public.partials.header')

    <main class="flex-1 py-6 sm:py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-8">

            <!-- Refined Editorial Header Card -->
            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <!-- Subtle Solid Brand Top Strip -->
                <div class="h-1 w-full flex">
                    <div class="w-1/2 bg-sky-600"></div>
                    <div class="w-1/4 bg-emerald-500"></div>
                    <div class="w-1/4 bg-amber-500"></div>
                </div>

                <div class="p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="max-w-2xl space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-sky-50 border border-sky-100 text-[11px] font-bold uppercase tracking-wider text-sky-700">
                                <i class="fa-regular fa-newspaper text-[10px]"></i>
                                Publikasi Resmi MJE #4
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 text-[11px] font-semibold text-slate-600">
                                <span id="news-visible-count" class="font-bold text-slate-900">{{ $news->count() }}</span>
                                Artikel
                            </span>
                        </div>

                        <div>
                            <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold text-slate-900 tracking-tight leading-tight">
                                Portal Berita & Liputan
                            </h1>
                            <p class="text-slate-500 text-sm sm:text-[15px] mt-1.5 leading-relaxed">
                                Kabar terbaru, liputan rangkaian acara, dan informasi resmi seputar Muhammadiyah Jogja Expo 2025.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 pt-1 text-xs text-slate-500 font-medium">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-regular fa-calendar text-sky-600"></i>
                                12–14 September 2025
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-location-dot text-amber-500"></i>
                                Jogja Expo Center (JEC)
                            </span>
                        </div>
                    </div>

                    <!-- Search & Quick Filter Controls -->
                    <div class="w-full lg:w-[340px] shrink-0 space-y-2.5">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            </span>
                            <input type="text" id="news-search-input" placeholder="Cari judul atau topik berita..."
                                class="w-full pl-9 pr-9 py-3 text-sm text-slate-800 placeholder-slate-400 bg-slate-50 border border-slate-200 rounded-xl hover:border-slate-300 focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/15 focus:outline-none transition-colors">
                            <button type="button" id="news-search-clear" aria-label="Hapus pencarian"
                                class="hidden absolute inset-y-0 right-0 pr-3.5 items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <i class="fa-solid fa-xmark text-sm"></i>
                            </button>
                        </div>

                        <div class="flex items-center justify-between text-xs px-0.5">
                            <span class="text-slate-400 font-medium">Pencarian instan aktif</span>
                            @if ($news->count() > 0)
                                @if (!request()->has('all'))
                                    <a href="{{ route('news.index', ['all' => true]) }}"
                                        class="inline-flex items-center gap-1 text-sky-600 hover:text-sky-700 font-semibold transition-colors">
                                        <span>Lihat Semua</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                @else
                                    <a href="{{ route('news.index') }}"
                                        class="inline-flex items-center gap-1 text-slate-600 hover:text-slate-900 font-semibold transition-colors">
                                        <i class="fa-solid fa-chevron-up text-[10px]"></i>
                                        <span>Tampilkan Ringkas</span>
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            @if ($news->count() > 0)
                @php
                    $featured = $news->first();
                    $restNews = $news->slice(1);
                    $featuredDesc = trim(strip_tags($featured->description ?? ''));
                    $featuredDate = $featured->created_at ? $featured->created_at->translatedFormat('d M Y') : '';
                @endphp

                <!-- Featured Latest Story -->
                <article class="news-card bg-white rounded-2xl border border-slate-200 shadow-sm hover:border-sky-300 hover:shadow-md transition-all duration-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12"
                    data-news-search="{{ strtolower($featured->title . ' ' . $featuredDesc) }}">
                    <div class="lg:col-span-7 insta-wrapper min-h-[240px] sm:min-h-[300px] lg:min-h-[340px] border-b lg:border-b-0 lg:border-r border-slate-100">
                        @if ($featured->embed_url)
                            {!! $featured->embed_url !!}
                        @elseif ($featured->image_url)
                            <img src="{{ $featured->image_url }}" alt="{{ $featured->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 py-12">
                                <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center mb-2.5">
                                    <i class="fa-regular fa-newspaper text-xl text-slate-400"></i>
                                </div>
                                <span class="text-xs font-semibold text-slate-500">Liputan Utama MJE #4</span>
                            </div>
                        @endif
                    </div>

                    <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-900 text-white text-[11px] font-bold uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                    Berita Terbaru
                                </span>
                                @if ($featuredDate)
                                    <span class="text-xs text-slate-400 font-medium inline-flex items-center gap-1.5">
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ $featuredDate }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug tracking-tight">
                                {{ $featured->title }}
                            </h2>

                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                {{ Str::limit($featuredDesc, 220, '...') }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-400">Redaksi MJE #4</span>
                            <button type="button"
                                class="open-news-modal inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs sm:text-sm font-bold transition-colors focus:outline-none"
                                data-title="{{ $featured->title }}"
                                data-date="{{ $featuredDate }}"
                                data-desc="{{ $featuredDesc }}">
                                <span>Baca Artikel</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </button>
                        </div>
                    </div>
                </article>

                @if ($restNews->count() > 0)
                    <!-- Section Divider -->
                    <div class="flex items-center justify-between pt-2">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Artikel Lainnya</h2>
                        <span class="text-xs font-medium text-slate-400">{{ $restNews->count() }} berita lainnya</span>
                    </div>

                    <!-- Unified Responsive News Grid -->
                    <div id="news-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($restNews as $item)
                            @php
                                $plainDesc = trim(strip_tags($item->description ?? ''));
                                $dateText = $item->created_at ? $item->created_at->translatedFormat('d M Y') : '';
                            @endphp
                            <article class="news-card bg-white rounded-2xl border border-slate-200 shadow-sm hover:border-sky-300 hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col"
                                data-news-search="{{ strtolower($item->title . ' ' . $plainDesc) }}">
                                <!-- Media Wrapper -->
                                <div class="insta-wrapper aspect-video border-b border-slate-100">
                                    @if ($item->embed_url)
                                        {!! $item->embed_url !!}
                                    @elseif ($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                                            <i class="fa-regular fa-newspaper text-2xl mb-1.5"></i>
                                            <span class="text-xs font-medium">Liputan MJE #4</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Card Content -->
                                <div class="p-5 flex flex-col flex-1">
                                    <div class="flex items-center justify-between gap-2 text-[11px] mb-2.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 font-bold border border-sky-100">
                                            Berita MJE
                                        </span>
                                        @if ($dateText)
                                            <span class="text-slate-400 font-medium inline-flex items-center gap-1">
                                                <i class="fa-regular fa-calendar"></i>{{ $dateText }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="text-base font-bold text-slate-900 leading-snug mb-2">
                                        {{ $item->title }}
                                    </h3>

                                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed flex-1">
                                        {{ Str::limit($plainDesc, 125, '...') }}
                                    </p>

                                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                                        <button type="button"
                                            class="open-news-modal inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-600 hover:text-sky-700 transition-colors focus:outline-none"
                                            data-title="{{ $item->title }}"
                                            data-date="{{ $dateText }}"
                                            data-desc="{{ $plainDesc }}">
                                            <span>Baca Selengkapnya</span>
                                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <!-- Empty Search State -->
                <div id="news-no-match" class="hidden bg-white rounded-2xl border border-slate-200 shadow-sm text-center py-14 px-6">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-magnifying-glass text-lg"></i>
                    </div>
                    <p class="text-base font-bold text-slate-800">Berita tidak ditemukan</p>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
                </div>

                <!-- Toggle All / Less Button -->
                <div class="text-center pt-2">
                    @if (!request()->has('all'))
                        <a href="{{ route('news.index', ['all' => true]) }}"
                            class="inline-flex items-center gap-2 px-7 py-3 bg-slate-900 hover:bg-sky-600 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">
                            <span>Lihat Semua Berita</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    @else
                        <a href="{{ route('news.index') }}"
                            class="inline-flex items-center gap-2 px-7 py-3 bg-white hover:bg-slate-100 text-slate-800 border border-slate-200 font-bold text-sm rounded-xl transition-colors">
                            <i class="fa-solid fa-chevron-up text-xs"></i>
                            <span>Tampilkan Lebih Sedikit</span>
                        </a>
                    @endif
                </div>
            @else
                <!-- Refined Empty State -->
                <section class="bg-white rounded-2xl border border-slate-200 shadow-sm px-6 py-14 sm:py-16 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-regular fa-newspaper text-2xl"></i>
                    </div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Belum Ada Berita yang Dipublikasikan</h2>
                    <p class="text-sm text-slate-500 max-w-md mx-auto mt-1.5 leading-relaxed">
                        Liputan kegiatan, dokumentasi, dan pengumuman resmi Muhammadiyah Jogja Expo #4 akan segera tampil di halaman ini.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('event.register.form') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs sm:text-sm font-bold transition-colors">
                            <i class="fa-solid fa-user-plus text-xs"></i>
                            <span>Daftar Event MJE #4</span>
                        </a>
                        <a href="{{ route('home') }}#jadwal"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition-colors">
                            <i class="fa-regular fa-calendar text-xs"></i>
                            <span>Lihat Jadwal Acara</span>
                        </a>
                    </div>
                </section>
            @endif
        </div>
    </main>

    <!-- News Reader Modal -->
    <div id="news-detail-modal" class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm hidden items-center justify-center p-4 z-[2000]">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[85vh] flex flex-col overflow-hidden border border-slate-200">
            <div class="bg-slate-900 text-white px-6 py-4 flex items-start justify-between gap-4">
                <div>
                    <span id="news-modal-date" class="text-[11px] font-bold uppercase tracking-wider text-amber-400"></span>
                    <h3 id="news-modal-title" class="text-lg sm:text-xl font-extrabold mt-0.5 leading-snug"></h3>
                </div>
                <button type="button" id="close-news-modal" aria-label="Tutup"
                    class="w-8 h-8 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center shrink-0 transition-colors">
                    <i class="fa-solid fa-times text-sm"></i>
                </button>
            </div>
            <div class="p-6 overflow-y-auto text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line" id="news-modal-desc"></div>
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button type="button" id="close-news-modal-footer"
                    class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold rounded-xl transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Clean Solid Footer -->
    <footer class="bg-slate-900 text-slate-400 border-t border-slate-800 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center p-1">
                    <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <p class="text-sm font-bold text-white leading-none">Muhammadiyah Jogja Expo #4</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">12–14 September 2025 · Jogja Expo Center</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-5 text-xs font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <a href="{{ route('event.register.form') }}" class="hover:text-white transition-colors">Pendaftaran</a>
                <a href="{{ route('ticket.find') }}" class="hover:text-white transition-colors">Cetak Tiket</a>
                <a href="{{ route('lottery.check') }}" class="hover:text-white transition-colors">Cek Undian</a>
            </div>
            <p class="text-xs text-slate-500">© 2025 MJE #4. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // News instant search filter
            const newsSearchInput = document.getElementById('news-search-input');
            const newsSearchClear = document.getElementById('news-search-clear');
            const newsCards = document.querySelectorAll('.news-card');
            const newsVisibleCount = document.getElementById('news-visible-count');
            const newsNoMatch = document.getElementById('news-no-match');

            const filterNews = () => {
                if (!newsSearchInput) return;
                const q = newsSearchInput.value.trim().toLowerCase();
                if (newsSearchClear) {
                    newsSearchClear.classList.toggle('hidden', q === '');
                    newsSearchClear.classList.toggle('flex', q !== '');
                }
                let visible = 0;
                newsCards.forEach(card => {
                    const match = !q || (card.dataset.newsSearch || '').includes(q);
                    card.classList.toggle('hidden', !match);
                    if (match) visible++;
                });
                if (newsVisibleCount) newsVisibleCount.textContent = visible;
                if (newsNoMatch) newsNoMatch.classList.toggle('hidden', visible > 0 || newsCards.length === 0);
            };

            newsSearchInput?.addEventListener('input', filterNews);
            newsSearchClear?.addEventListener('click', () => {
                if (!newsSearchInput) return;
                newsSearchInput.value = '';
                filterNews();
                newsSearchInput.focus();
            });

            // News detail reader modal
            const newsModal = document.getElementById('news-detail-modal');
            const newsModalTitle = document.getElementById('news-modal-title');
            const newsModalDate = document.getElementById('news-modal-date');
            const newsModalDesc = document.getElementById('news-modal-desc');

            const closeNewsModal = () => {
                if (!newsModal) return;
                newsModal.classList.add('hidden');
                newsModal.classList.remove('flex');
                document.body.style.overflow = 'auto';
            };

            document.querySelectorAll('.open-news-modal').forEach(btn => {
                btn.addEventListener('click', () => {
                    if (!newsModal) return;
                    newsModalTitle.textContent = btn.dataset.title || '';
                    newsModalDate.textContent = btn.dataset.date || 'Berita MJE #4';
                    newsModalDesc.textContent = btn.dataset.desc || '';
                    newsModal.classList.remove('hidden');
                    newsModal.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                });
            });

            document.getElementById('close-news-modal')?.addEventListener('click', closeNewsModal);
            document.getElementById('close-news-modal-footer')?.addEventListener('click', closeNewsModal);
            newsModal?.addEventListener('click', (e) => {
                if (e.target === newsModal) closeNewsModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && newsModal && !newsModal.classList.contains('hidden')) {
                    closeNewsModal();
                }
            });
        });
    </script>
</body>

</html>
