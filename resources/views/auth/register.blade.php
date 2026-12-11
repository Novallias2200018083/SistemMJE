<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Tenan - Muhammadiyah Jogja Expo 2025</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">
    @include('public.partials.header')

    @php
        $tenantCategories = [
            'makanan' => 'Makanan & Kuliner',
            'multi_produk' => 'Multi Produk',
            'pcr' => 'LPCR / Ranting & Cabang',
        ];
        $selectedCat = old('category', 'makanan');
    @endphp

    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <div class="w-full max-w-6xl bg-white rounded-2xl sm:rounded-3xl shadow-lg border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Dark Info Panel (Solid, Zero Gradient) -->
            <div class="lg:col-span-4 bg-slate-900 text-white p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0">
                            <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
                        </div>
                        <div class="leading-tight">
                            <span class="block text-[11px] font-bold uppercase tracking-widest text-amber-400">Registrasi Tenan</span>
                            <span class="block text-xs font-semibold text-slate-300">MJE #4 • 2025</span>
                        </div>
                    </div>

                    <h1 class="text-2xl sm:text-[1.7rem] font-extrabold leading-tight tracking-tight">
                        Daftar Akun <span class="text-sky-400">Tenan</span>
                    </h1>
                    <p class="text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed">
                        Buat akun resmi tenan Anda untuk mulai mengelola pencatatan penjualan dan laporan selama 3 hari pameran.
                    </p>

                    <div class="hidden lg:block mt-6 pt-6 border-t border-slate-800 space-y-3.5">
                        <div class="flex items-start space-x-3">
                            <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-sky-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-store text-xs"></i>
                            </span>
                            <div class="leading-snug">
                                <p class="text-sm font-semibold text-white">Dashboard Khusus Tenan</p>
                                <p class="text-xs text-slate-400 mt-0.5">Kelola penjualan total atau detail per produk</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-amber-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-bullseye text-xs"></i>
                            </span>
                            <div class="leading-snug">
                                <p class="text-sm font-semibold text-white">Target &amp; Statistik Harian</p>
                                <p class="text-xs text-slate-400 mt-0.5">Pantau capaian omzet dan peringkat kategori</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 lg:mt-8 bg-slate-800 border border-slate-700/80 rounded-2xl p-4 flex items-center justify-between gap-2">
                    <span class="text-xs text-slate-300">Sudah punya akun tenan?</span>
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center space-x-1.5 px-3.5 py-1.5 bg-slate-700 hover:bg-sky-600 text-white text-xs font-semibold rounded-lg transition-colors shrink-0">
                        <i class="fa-solid fa-right-to-bracket text-[10px]"></i>
                        <span>Login</span>
                    </a>
                </div>
            </div>

            <!-- Right Compact Registration Form -->
            <div class="lg:col-span-8 p-5 sm:p-7 lg:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3.5 mb-5">
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Formulir Akun Tenan</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Isi identitas usaha dan akun login Anda dengan lengkap.</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-xs font-semibold border border-sky-100">
                        <i class="fa-solid fa-store mr-1.5"></i>Portal UMKM
                    </span>
                </div>

                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs sm:text-sm" role="alert">
                        <p class="font-bold mb-1"><i class="fa-solid fa-circle-exclamation mr-1.5"></i>Registrasi Gagal:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Row 1: Nama Pemilik & Nama Tenan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Pemilik Akun <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-regular fa-user text-xs"></i>
                                </span>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                                    placeholder="Nama lengkap penanggung jawab"
                                    class="block w-full pl-9 pr-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                            </div>
                        </div>

                        <div>
                            <label for="tenant_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Tenan / Usaha <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-store text-xs"></i>
                                </span>
                                <input id="tenant_name" name="tenant_name" type="text" value="{{ old('tenant_name') }}" required
                                    placeholder="Contoh: Bakpia Jogja Berkah"
                                    class="block w-full pl-9 pr-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Kategori (Custom Modern Dropdown) & Nomor HP -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="category" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Tenan <span class="text-red-500">*</span></label>
                            <div class="relative custom-dropdown">
                                <select id="category" name="category" required class="sr-only" tabindex="-1" aria-hidden="true">
                                    @foreach ($tenantCategories as $val => $lbl)
                                        <option value="{{ $val }}" {{ $selectedCat === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="dropdown-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fa-solid fa-tags text-xs"></i>
                                    </span>
                                    <span class="dropdown-label truncate text-slate-800 font-medium">
                                        {{ $tenantCategories[$selectedCat] ?? 'Makanan & Kuliner' }}
                                    </span>
                                    <i class="fa-solid fa-chevron-down dropdown-chevron text-[11px] text-slate-400 transition-transform duration-200 ml-2 shrink-0"></i>
                                </button>
                                <div class="dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50"></div>
                            </div>
                        </div>

                        <div>
                            <label for="phone_number" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-phone text-xs"></i>
                                </span>
                                <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number') }}" required
                                    placeholder="081234567890"
                                    class="block w-full pl-9 pr-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-regular fa-envelope text-xs"></i>
                            </span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                placeholder="usaha@email.com"
                                class="block w-full pl-9 pr-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                        </div>
                    </div>

                    <!-- Row 4: Password & Konfirmasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-lock text-xs"></i>
                                </span>
                                <input id="password" name="password" type="password" required
                                    placeholder="Minimal 8 karakter"
                                    class="block w-full pl-9 pr-10 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                                <button type="button" data-toggle-pass="password" aria-label="Lihat Password"
                                    class="toggle-pass-btn absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                    <i class="fa-regular fa-eye text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-lock text-xs"></i>
                                </span>
                                <input id="password_confirmation" name="password_confirmation" type="password" required
                                    placeholder="Ulangi password"
                                    class="block w-full pl-9 pr-10 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                                <button type="button" data-toggle-pass="password_confirmation" aria-label="Lihat Konfirmasi Password"
                                    class="toggle-pass-btn absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                    <i class="fa-regular fa-eye text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Submit -->
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p class="text-xs text-slate-500">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-semibold text-sky-600 hover:text-sky-700 underline underline-offset-2 ml-1">Masuk di sini</a>
                        </p>
                        <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-7 py-3 bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">
                            <i class="fa-solid fa-user-plus text-xs"></i>
                            <span>Daftar Akun Tenan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Password visibility toggles
            document.querySelectorAll('.toggle-pass-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.togglePass);
                    if (!input) return;
                    const isPass = input.type === 'password';
                    input.type = isPass ? 'text' : 'password';
                    btn.innerHTML = isPass
                        ? '<i class="fa-regular fa-eye-slash text-xs"></i>'
                        : '<i class="fa-regular fa-eye text-xs"></i>';
                });
            });

            // Custom Modern Dropdown
            document.querySelectorAll('.custom-dropdown').forEach(dd => {
                const select = dd.querySelector('select');
                const trigger = dd.querySelector('.dropdown-trigger');
                const label = dd.querySelector('.dropdown-label');
                const chevron = dd.querySelector('.dropdown-chevron');
                const menu = dd.querySelector('.dropdown-menu');

                const renderOptions = () => {
                    menu.innerHTML = '';
                    Array.from(select.options).forEach(opt => {
                        const isSelected = select.value === opt.value;
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = `w-full px-3.5 py-2.5 text-sm flex items-center justify-between text-left transition-colors ${
                            isSelected ? 'bg-sky-50 text-sky-700 font-semibold' : 'text-slate-700 hover:bg-slate-50'
                        }`;
                        item.innerHTML = `<span>${opt.textContent}</span>${isSelected ? '<i class="fa-solid fa-check text-sky-600 text-xs"></i>' : ''}`;
                        item.addEventListener('click', () => {
                            select.value = opt.value;
                            label.textContent = opt.textContent;
                            renderOptions();
                            menu.classList.add('hidden');
                            chevron.classList.remove('rotate-180');
                        });
                        menu.appendChild(item);
                    });
                };

                renderOptions();
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                    chevron.classList.toggle('rotate-180');
                });
                document.addEventListener('click', () => {
                    menu.classList.add('hidden');
                    chevron.classList.remove('rotate-180');
                });
            });
        });
    </script>
</body>
</html>
