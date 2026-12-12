<x-admin-layout>
    <x-slot name="header">Edit Tenan</x-slot>
    <x-slot name="subheader">Memperbarui data tenan: {{ $tenan->tenant_name }}</x-slot>

    @php
        $totalTarget3Days = (float) (($tenan->target_day_1 ?? 0) + ($tenan->target_day_2 ?? 0) + ($tenan->target_day_3 ?? 0));
        $catLabel = config('event.categories')[$tenan->category] ?? ucfirst((string) $tenan->category);
    @endphp

    <div class="w-full space-y-5">
        <!-- Breadcrumb / Back Bar -->
        <div class="flex flex-wrap items-center justify-between gap-2">
            <a href="{{ route('admin.tenan.index') }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke Manajemen Tenan</span>
            </a>
            <span class="text-[11px] font-semibold text-slate-400">Kolom bertanda <span class="text-red-500">*</span> wajib diisi</span>
        </div>

        <!-- Full-Width 12-Col Layout -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <!-- Left: Main Form (8 cols) -->
            <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/60 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">Form Edit Tenan</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui profil booth, target harian, atau reset password akun tenan.</p>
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

                    <form method="POST" action="{{ route('admin.tenan.update', $tenan->id) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <!-- Section 1: Informasi Booth -->
                        <div class="space-y-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">1. Informasi Booth & Pemilik</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="tenant_name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Tenan / Booth <span class="text-red-500">*</span></label>
                                    <input id="tenant_name" name="tenant_name" type="text" value="{{ old('tenant_name', $tenan->tenant_name) }}" required
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>

                                <div>
                                    <label for="category" class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Tenan <span class="text-red-500">*</span></label>
                                    <select id="category" name="category" required
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                        @foreach ($categories as $category)
                                            <option value="{{ $category }}" {{ old('category', $tenan->category) == $category ? 'selected' : '' }}>
                                                {{ config('event.categories')[$category] ?? ucfirst($category) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pemilik Akun <span class="text-red-500">*</span></label>
                                    <input id="name" name="name" type="text" value="{{ old('name', $tenan->user?->name) }}" required
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>

                                <div>
                                    <label for="phone_number" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                                    <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number', $tenan->phone_number) }}" required
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Target Penjualan Harian -->
                        <div class="pt-5 border-t border-slate-200 space-y-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">2. Target Penjualan Harian</p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="target_day_1" class="block text-xs font-bold text-slate-700 mb-1.5">Target Hari 1 (Rp)</label>
                                    <input id="target_day_1" name="target_day_1" type="number" min="0" value="{{ old('target_day_1', $tenan->target_day_1 ?? 0) }}"
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>
                                <div>
                                    <label for="target_day_2" class="block text-xs font-bold text-slate-700 mb-1.5">Target Hari 2 (Rp)</label>
                                    <input id="target_day_2" name="target_day_2" type="number" min="0" value="{{ old('target_day_2', $tenan->target_day_2 ?? 0) }}"
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>
                                <div>
                                    <label for="target_day_3" class="block text-xs font-bold text-slate-700 mb-1.5">Target Hari 3 (Rp)</label>
                                    <input id="target_day_3" name="target_day_3" type="number" min="0" value="{{ old('target_day_3', $tenan->target_day_3 ?? 0) }}"
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Akun Login -->
                        <div class="pt-5 border-t border-slate-200 space-y-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">3. Akun Login (Kosongkan password jika tidak diubah)</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                                    <input id="email" name="email" type="email" value="{{ old('email', $tenan->user?->email) }}" required
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>

                                <div>
                                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru (Opsional)</label>
                                    <input id="password" name="password" type="password" placeholder="Minimal 8 karakter"
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password baru"
                                        class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
                            <a href="{{ route('admin.tenan.index') }}"
                                class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold transition-colors">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs sm:text-sm font-bold transition-colors">
                                <i class="fa-solid fa-floppy-disk text-xs"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right: Tenant Summary Card (4 cols) -->
            <div class="xl:col-span-4 space-y-5">
                <div class="bg-slate-900 text-white rounded-2xl p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Ringkasan Booth</span>
                        <span class="px-2.5 py-0.5 rounded-md bg-slate-800 border border-slate-700 text-[11px] font-bold text-sky-400">
                            {{ $catLabel }}
                        </span>
                    </div>

                    <div>
                        <p class="text-base font-extrabold leading-snug">{{ $tenan->tenant_name }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $tenan->user?->name ?? '-' }} · {{ $tenan->user?->email ?? '-' }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-800 space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Total Target 3 Hari</span>
                            <span class="font-extrabold text-white tabular-nums">Rp {{ number_format($totalTarget3Days, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Nomor HP</span>
                            <span class="font-semibold text-slate-200 tabular-nums">{{ $tenan->phone_number ?: '-' }}</span>
                        </div>
                    </div>

                    <a href="{{ route('admin.tenan.show', $tenan->id) }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition-colors">
                        <i class="fa-solid fa-chart-line text-[11px]"></i>
                        <span>Lihat Detail & Penjualan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
