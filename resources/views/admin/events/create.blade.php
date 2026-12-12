<x-admin-layout>
    <x-slot name="header">Tambah Acara</x-slot>
    <x-slot name="subheader">Menambahkan sesi jadwal acara baru MJE #4</x-slot>

    @php
        $eventDates = config('event.dates', [1 => '2025-09-12', 2 => '2025-09-13', 3 => '2025-09-14']);
    @endphp

    <div class="w-full space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <a href="{{ route('admin.events.index') }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke Manajemen Acara</span>
            </a>
            <span class="text-[11px] font-semibold text-slate-400">Kolom bertanda <span class="text-red-500">*</span> wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/60 rounded-t-2xl flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-calendar-plus text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">Form Tambah Acara Baru</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Jadwal yang ditambahkan langsung tampil di papan rundown dan beranda publik.</p>
                    </div>
                </div>

                <div class="p-6">
                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm" role="alert">
                            <p class="font-bold flex items-center gap-2">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>Periksa kembali isian formulir:</span>
                            </p>
                            <ul class="mt-2 list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="md:col-span-2">
                                <label for="title" class="block text-xs font-bold text-slate-700 mb-1.5">Judul Acara <span class="text-red-500">*</span></label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                    placeholder="Contoh: Kajian Akbar Pembukaan"
                                    class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                            </div>

                            <div>
                                <label for="day" class="block text-xs font-bold text-slate-700 mb-1.5">Hari Pelaksanaan <span class="text-red-500">*</span></label>
                                <div class="relative custom-dropdown" id="create-day-dropdown">
                                    <select name="day" id="day" required class="sr-only" tabindex="-1" aria-hidden="true">
                                        @foreach ([1, 2, 3] as $d)
                                            <option value="{{ $d }}" {{ old('day', 1) == $d ? 'selected' : '' }}>
                                                Hari {{ $d }} ({{ \Carbon\Carbon::parse($eventDates[$d])->translatedFormat('d M Y') }})
                                            </option>
                                        @endforeach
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
                                <input type="text" name="location" id="location" value="{{ old('location') }}" required
                                    placeholder="Contoh: Main Stage Hall A"
                                    class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Waktu Mulai <span class="text-red-500">*</span></label>
                                <div class="relative custom-datetime-picker" id="start-time-picker">
                                    <input type="hidden" name="start_time" id="start_time" value="{{ old('start_time', $eventDates[1] . 'T08:00') }}" required>
                                    <button type="button"
                                        class="dt-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i class="fa-regular fa-clock text-xs"></i>
                                        </span>
                                        <span class="dt-label truncate text-slate-800 font-medium tabular-nums">Pilih tanggal & jam</span>
                                        <i class="fa-solid fa-chevron-down text-[11px] text-slate-400 ml-2 shrink-0"></i>
                                    </button>
                                    <div class="dt-popover hidden absolute left-0 mt-1.5 w-[310px] sm:w-[390px] bg-white rounded-2xl shadow-2xl border border-slate-200 z-50"></div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Waktu Selesai <span class="text-red-500">*</span></label>
                                <div class="relative custom-datetime-picker" id="end-time-picker">
                                    <input type="hidden" name="end_time" id="end_time" value="{{ old('end_time', $eventDates[1] . 'T10:00') }}" required>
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

                            <div class="md:col-span-2">
                                <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Acara <span class="text-red-500">*</span></label>
                                <textarea name="description" id="description" rows="4" required
                                    placeholder="Ringkasan kegiatan, pengisi acara, atau catatan peserta..."
                                    class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
                            <a href="{{ route('admin.events.index') }}"
                                class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold transition-colors">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs sm:text-sm font-bold transition-colors">
                                <i class="fa-solid fa-check text-xs"></i>
                                <span>Simpan Acara</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="xl:col-span-4 space-y-5">
                <div class="bg-slate-900 text-white rounded-2xl p-6 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700 text-sky-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-info text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold">Panduan Jadwal Event</h3>
                            <p class="text-[11px] text-slate-400">Tanggal resmi pelaksanaan MJE #4</p>
                        </div>
                    </div>
                    <ul class="space-y-2.5 text-xs text-slate-300 pt-2 border-t border-slate-800">
                        @foreach ([1, 2, 3] as $d)
                            <li class="flex items-center justify-between">
                                <span class="font-semibold text-white">Hari Ke-{{ $d }}</span>
                                <span class="text-slate-400">{{ \Carbon\Carbon::parse($eventDates[$d])->translatedFormat('l, d M Y') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    @include('admin.events.partials.picker-assets')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const eventDatesMap = @json($eventDates);
            window.MjePickers.initDropdowns();
            window.MjePickers.initDateTimePickers(eventDatesMap);
        });
    </script>
    @endpush
</x-admin-layout>
