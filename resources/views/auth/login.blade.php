<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Portal Tenan - Muhammadiyah Jogja Expo 2025</title>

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

    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="w-full max-w-4xl bg-white rounded-2xl sm:rounded-3xl shadow-lg border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Dark Info Panel (Solid, Zero Gradient) -->
            <div class="lg:col-span-5 bg-slate-900 text-white p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0">
                            <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
                        </div>
                        <div class="leading-tight">
                            <span class="block text-[11px] font-bold uppercase tracking-widest text-amber-400">Portal Tenan</span>
                            <span class="block text-xs font-semibold text-slate-300">MJE #4 • 2025</span>
                        </div>
                    </div>

                    <h1 class="text-2xl sm:text-[1.7rem] font-extrabold leading-tight tracking-tight">
                        Selamat Datang <span class="text-sky-400">Kembali</span>
                    </h1>
                    <p class="text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed">
                        Masuk ke dashboard untuk mencatat transaksi penjualan harian dan memantau capaian target tenan Anda.
                    </p>

                    <div class="hidden lg:block mt-6 pt-6 border-t border-slate-800 space-y-3.5">
                        <div class="flex items-start space-x-3">
                            <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-sky-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-cash-register text-xs"></i>
                            </span>
                            <div class="leading-snug">
                                <p class="text-sm font-semibold text-white">Pencatatan Penjualan</p>
                                <p class="text-xs text-slate-400 mt-0.5">Rekap cepat metode total maupun detail produk</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-emerald-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-chart-line text-xs"></i>
                            </span>
                            <div class="leading-snug">
                                <p class="text-sm font-semibold text-white">Pantau Target &amp; Ekspor</p>
                                <p class="text-xs text-slate-400 mt-0.5">Lihat performa harian dan unduh laporan Excel</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 lg:mt-8 bg-slate-800 border border-slate-700/80 rounded-2xl p-4 flex items-center justify-between gap-2">
                    <span class="text-xs text-slate-300">Belum punya akun tenan?</span>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-slate-700 hover:bg-sky-600 text-white text-xs font-semibold rounded-lg transition-colors shrink-0">
                        <i class="fa-solid fa-store text-[10px]"></i>
                        <span>Daftar Tenan</span>
                    </a>
                </div>
            </div>

            <!-- Right Login Form -->
            <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col justify-center">
                <div class="border-b border-slate-100 pb-4 mb-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Masuk ke Akun Anda</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Gunakan email dan password yang terdaftar.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-start gap-2.5" role="alert">
                        <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
                        <div>
                            <p class="font-bold">Login Gagal</p>
                            <p>{{ $errors->first() }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-regular fa-envelope text-xs"></i>
                            </span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                placeholder="nama@email.com"
                                class="block w-full pl-9 pr-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-lock text-xs"></i>
                            </span>
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                placeholder="Masukkan password Anda"
                                class="block w-full pl-9 pr-10 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                            <button type="button" id="toggle-login-password" aria-label="Lihat Password"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <i class="fa-regular fa-eye text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center space-x-2 py-3 px-6 bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>Masuk ke Portal</span>
                        </button>
                    </div>

                    <p class="text-center text-xs text-slate-500 pt-2">
                        Belum punya akun tenan?
                        <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:text-sky-700 underline underline-offset-2 ml-1">Daftar di sini</a>
                    </p>
                </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passInput = document.getElementById('password');
            const toggleBtn = document.getElementById('toggle-login-password');
            if (passInput && toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const isPass = passInput.type === 'password';
                    passInput.type = isPass ? 'text' : 'password';
                    toggleBtn.innerHTML = isPass
                        ? '<i class="fa-regular fa-eye-slash text-xs"></i>'
                        : '<i class="fa-regular fa-eye text-xs"></i>';
                });
            }
        });
    </script>
</body>
</html>
