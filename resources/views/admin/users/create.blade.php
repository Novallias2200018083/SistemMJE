<x-admin-layout>
    <x-slot name="header">Tambah Peserta</x-slot>
    <x-slot name="subheader">Menambahkan data peserta baru secara manual</x-slot>

    @php
        $regencyOptions = ['Kota Yogyakarta', 'Kabupaten Sleman', 'Kabupaten Bantul', 'Kabupaten Kulon Progo', 'Kabupaten Gunungkidul', 'Lain-lain'];
        $jobOptions = [
            'Pelajar/Mahasiswa' => 'Pelajar / Mahasiswa',
            'PNS/TNI/Polri' => 'PNS / TNI / Polri',
            'Karyawan Swasta/Profesional' => 'Karyawan Swasta / Profesional',
            'Wirausaha/Pengusaha/Pedagang' => 'Wirausaha / Pengusaha / Pedagang',
            'Guru/Dosen' => 'Guru / Dosen',
            'Tenaga Medis' => 'Tenaga Medis',
            'Ibu Rumah Tangga' => 'Ibu Rumah Tangga',
            'Pekerja Harian' => 'Pekerja Harian (Buruh, Tukang, dll.)',
            'Petani/Nelayan' => 'Petani / Nelayan',
            'Pensiunan' => 'Pensiunan',
            'Tidak Bekerja' => 'Tidak Bekerja',
        ];
    @endphp

    <div class="max-w-4xl mx-auto space-y-5">
        <!-- Breadcrumb / Back Bar -->
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke Manajemen Pengguna</span>
            </a>
            <span class="text-[11px] font-semibold text-slate-400">Kolom bertanda <span class="text-red-500">*</span> wajib diisi</span>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <!-- Card Header -->
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/60 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-user-plus text-sm"></i>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">Form Tambah Peserta Baru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Token e-tiket unik akan dibuat otomatis setelah data peserta disimpan.</p>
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

                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Nama Lengkap -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-regular fa-user text-xs"></i>
                                </span>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                    placeholder="Masukkan nama lengkap peserta"
                                    class="block w-full pl-9 pr-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                            </div>
                        </div>

                        <!-- Nomor HP -->
                        <div>
                            <label for="phone_number" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none {{ $errors->has('phone_number') ? 'text-red-500' : 'text-slate-400' }}">
                                    <i class="fa-solid fa-phone text-xs"></i>
                                </span>
                                <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number') }}" required
                                    placeholder="081234567890"
                                    class="block w-full pl-9 pr-4 py-2.5 text-sm text-slate-800 bg-white border rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('phone_number') ? 'border-red-400 focus:ring-red-500/20 focus:border-red-500' : 'border-slate-300 hover:border-slate-400 focus:ring-sky-500/20 focus:border-sky-600' }}">
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">Maksimal 3 peserta per nomor HP.</p>
                        </div>

                        <!-- Usia -->
                        <div>
                            <label for="age" class="block text-xs font-bold text-slate-700 mb-1.5">Usia (Tahun) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-cake-candles text-xs"></i>
                                </span>
                                <input id="age" name="age" type="number" min="1" max="120" value="{{ old('age') }}" required
                                    placeholder="25"
                                    class="block w-full pl-9 pr-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                            </div>
                        </div>

                        <!-- Kabupaten/Kota -->
                        <div>
                            <label for="regency_select" class="block text-xs font-bold text-slate-700 mb-1.5">Kabupaten / Kota <span class="text-red-500">*</span></label>
                            <select id="regency_select" name="regency" required
                                class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                <option value="" disabled {{ old('regency') ? '' : 'selected' }}>Pilih kabupaten/kota</option>
                                @foreach ($regencyOptions as $opt)
                                    <option value="{{ $opt }}" {{ old('regency') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pekerjaan -->
                        <div>
                            <label for="jobs_select" class="block text-xs font-bold text-slate-700 mb-1.5">Pekerjaan <span class="text-red-500">*</span></label>
                            <select id="jobs_select" name="jobs" required
                                class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                <option value="" disabled {{ old('jobs') ? '' : 'selected' }}>Pilih pekerjaan</option>
                                @foreach ($jobOptions as $val => $label)
                                    <option value="{{ $val }}" {{ old('jobs') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Other Regency (conditional) -->
                        <div id="other_regency_wrapper" class="md:col-span-2 {{ old('regency') === 'Lain-lain' ? '' : 'hidden' }}">
                            <label for="other_regency" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kabupaten / Kota Lainnya <span class="text-red-500">*</span></label>
                            <input id="other_regency" name="other_regency" type="text" value="{{ old('other_regency') }}"
                                placeholder="Contoh: Kabupaten Klaten"
                                class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                        </div>

                        <!-- Alamat Lengkap -->
                        <div class="md:col-span-2">
                            <label for="full_address" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea id="full_address" name="full_address" rows="3" required
                                placeholder="Jl. Malioboro No. 123, Yogyakarta"
                                class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">{{ old('full_address') }}</textarea>
                        </div>
                    </div>

                    <!-- Form Footer Actions -->
                    <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.users.index') }}"
                            class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold transition-colors">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs sm:text-sm font-bold transition-colors">
                            <i class="fa-solid fa-check text-xs"></i>
                            <span>Simpan Peserta</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const regSelect = document.getElementById('regency_select');
                const otherWrap = document.getElementById('other_regency_wrapper');
                const otherInput = document.getElementById('other_regency');
                const toggleOther = () => {
                    const isOther = regSelect?.value === 'Lain-lain';
                    otherWrap?.classList.toggle('hidden', !isOther);
                    if (otherInput) otherInput.required = isOther;
                };
                regSelect?.addEventListener('change', toggleOther);
                toggleOther();
            });
        </script>
    @endpush
</x-admin-layout>
