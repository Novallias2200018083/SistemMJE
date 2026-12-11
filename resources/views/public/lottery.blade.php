<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Undian - Muhammadiyah Jogja Expo 2025</title>
    
    <link rel="icon" href="{{ asset('mjelogo.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .modal-enter {
            opacity: 0;
            transform: scale(0.95);
        }

        .modal-leave-to {
            opacity: 0;
            transform: scale(0.95);
        }

        .modal-enter-active,
        .modal-leave-active {
            transition: all 0.3s ease;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 50%, #0369a1 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z' fill='%23ffffff'%3E%3C/path%3E%3C/svg%3E") bottom;
            background-size: cover;
            opacity: 0.1;
        }

        .card-hover {
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: rgba(14, 165, 233, 0.2);
        }

        .stats-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-left: 4px solid;
        }

        .schedule-day {
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            border-left: 4px solid #0ea5e9;
        }

        .event-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            transition: all 0.3s ease;
        }

        .event-card:hover {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            transform: translateX(10px);
        }

        .tenant-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid rgba(14, 165, 233, 0.1);
        }

        .cta-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%);
        }

        .wave-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.5), transparent);
            position: relative;
        }

        .wave-divider::before {
            content: "";
            position: absolute;
            top: -5px;
            left: 0;
            right: 0;
            height: 10px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z' fill='%230ea5e9'%3E%3C/path%3E%3C/svg%3E");
            background-size: cover;
            background-repeat: no-repeat;
            opacity: 0.2;
        }

        .logo-text {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .footer-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .footer-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #0ea5e9, #f59e0b);
            transition: width 0.3s ease;
        }

        .footer-link:hover::after {
            width: 100%;
        }

        .social-icon {
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .social-icon:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .newsletter-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .newsletter-input:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.3);
        }

        .subscribe-btn {
            background: linear-gradient(90deg, #0ea5e9, #0284c7);
            transition: all 0.3s ease;
        }

        .subscribe-btn:hover {
            background: linear-gradient(90deg, #0284c7, #0ea5e9);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .event-time {
            background: rgba(14, 165, 233, 0.1);
            border-left: 3px solid #0ea5e9;
        }

        .back-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .back-to-top.show {
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-top:hover {
            transform: translateY(-5px);
        }

        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translatey(0px);
            }

            50% {
                transform: translatey(-20px);
            }

            100% {
                transform: translatey(0px);
            }
        }

        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>

<body class="antialiased">
    @include('public.partials.header')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <main class="my-6 sm:my-10">
            <div class="max-w-6xl mx-auto space-y-10">
                <!-- Main Two-Panel Card (Solid, Zero Gradient, Compact) -->
                <div class="bg-white rounded-2xl sm:rounded-3xl shadow-lg border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                    <!-- Left Dark Sidebar -->
                    <div class="lg:col-span-4 bg-slate-900 text-white p-6 sm:p-7 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center space-x-3 mb-5">
                                <div class="w-10 h-10 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0">
                                    <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
                                </div>
                                <div class="leading-tight">
                                    <span class="block text-[11px] font-bold uppercase tracking-widest text-amber-400">Doorprize MJE #4</span>
                                    <span class="block text-xs font-semibold text-slate-300">Hadiah Utama Umroh</span>
                                </div>
                            </div>

                            <h1 class="text-2xl sm:text-[1.7rem] font-extrabold leading-tight tracking-tight">
                                Cek Status <span class="text-sky-400">Undian</span>
                            </h1>
                            <p class="text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed">
                                Masukkan nomor token dan PIN pendaftaran Anda untuk memastikan apakah Anda terdaftar sebagai pemenang doorprize.
                            </p>

                            <div class="hidden lg:block mt-6 pt-6 border-t border-slate-800 space-y-3.5">
                                <div class="flex items-start space-x-3">
                                    <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-sky-400 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-user-check text-xs"></i>
                                    </span>
                                    <div class="leading-snug">
                                        <p class="text-sm font-semibold text-white">Syarat Kehadiran</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Peserta wajib presensi minimal 1x di lokasi</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-amber-400 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </span>
                                    <div class="leading-snug">
                                        <p class="text-sm font-semibold text-white">Verifikasi PIN Aman</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Gunakan PIN yang dibuat saat registrasi</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 lg:mt-8 bg-slate-800 border border-slate-700/80 rounded-2xl p-4 space-y-3">
                            <p class="text-xs text-slate-300 flex items-center">
                                <i class="fa-regular fa-clock text-amber-400 w-5"></i>
                                <span>Jadwal: <strong class="text-white">{{ $drawTime->format('d M Y, H:i') }} WIB</strong></span>
                            </p>
                            <div class="pt-3 border-t border-slate-700/80 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-slate-400">Lupa nomor token?</span>
                                <a href="{{ route('ticket.find') }}"
                                    class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-slate-700 hover:bg-sky-600 text-white text-xs font-semibold rounded-lg transition-colors">
                                    <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                                    <span>Cari Tiket</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Content Panel -->
                    <div class="lg:col-span-8 p-5 sm:p-7 lg:p-8 flex flex-col justify-center">
                        @if (!$isDrawTime)
                            <div class="text-center py-6 sm:py-10">
                                <div class="mx-auto w-16 h-16 bg-sky-50 border border-sky-100 rounded-2xl flex items-center justify-center mb-5 text-sky-600">
                                    <i class="fa-solid fa-clock text-3xl"></i>
                                </div>
                                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pengundian Akan Segera Dimulai</h2>
                                <p class="text-slate-500 text-sm sm:text-base mt-2 max-w-lg mx-auto leading-relaxed">
                                    Daftar pemenang akan diumumkan setelah rangkaian acara berakhir. Pastikan Anda sudah melakukan presensi di Jogja Expo Center!
                                </p>
                                <div class="mt-6 inline-flex flex-col sm:flex-row items-center gap-2 sm:gap-4 bg-slate-50 border border-slate-200 px-6 py-4 rounded-2xl">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pengumuman Pada</span>
                                    <span class="text-lg sm:text-xl font-extrabold text-sky-600">{{ $drawTime->format('d F Y, H:i') }} WIB</span>
                                </div>
                            </div>
                        @else
                            <div class="border-b border-slate-100 pb-4 mb-6">
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Verifikasi Token &amp; PIN Pendaftaran</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Masukkan nomor token unik dan PIN/Password Anda untuk melihat hasil undian.</p>
                            </div>

                            <form action="{{ route('lottery.check') }}" method="GET" class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="lottery_token" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Token <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <i class="fa-solid fa-ticket text-xs"></i>
                                            </span>
                                            <input type="text" id="lottery_token" name="token" value="{{ $searchedToken }}" required
                                                placeholder="Contoh: MJE-0000001"
                                                class="w-full pl-9 pr-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="lottery_pin" class="block text-xs font-semibold text-slate-700 mb-1.5">PIN / Password Tiket <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <i class="fa-solid fa-lock text-xs"></i>
                                            </span>
                                            <input type="password" id="lottery_pin" name="pin" required minlength="6"
                                                placeholder="Masukkan PIN pendaftaran"
                                                class="w-full pl-9 pr-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors">
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                                    <p class="text-[11px] text-slate-500">
                                        <i class="fa-solid fa-shield-halved text-sky-600 mr-1"></i>
                                        PIN melindungi privasi status undian peserta.
                                    </p>
                                    <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-7 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">
                                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                        <span>Cek Status Undian</span>
                                    </button>
                                </div>
                            </form>

                            @if (!empty($pinError))
                                <div class="mt-5 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3.5 rounded-2xl text-xs sm:text-sm flex items-center gap-2.5">
                                    <i class="fa-solid fa-lock text-amber-600 shrink-0"></i>
                                    <span>{{ $pinError }}</span>
                                </div>
                            @elseif ($searchResult === 'win')
                                <div class="mt-6 bg-emerald-50 border border-emerald-200 text-emerald-900 p-5 sm:p-6 rounded-2xl flex flex-col sm:flex-row items-center gap-4">
                                    <div class="w-14 h-14 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-trophy text-2xl"></i>
                                    </div>
                                    <div class="text-center sm:text-left">
                                        <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selamat! Anda Menang</span>
                                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-0.5">
                                            {{ $matchedWinner?->prize?->name ?? 'Hadiah Doorprize MJE #4' }}
                                        </h3>
                                        <p class="text-xs sm:text-sm text-emerald-800 mt-1">
                                            Token <strong class="font-mono">{{ $searchedToken }}</strong> terdaftar sebagai pemenang. Silakan hubungi meja panitia dengan membawa e-tiket Anda.
                                        </p>
                                    </div>
                                </div>
                            @elseif ($searchResult === 'lose')
                                <div class="mt-6 bg-slate-50 border border-slate-200 text-slate-800 p-5 sm:p-6 rounded-2xl flex flex-col sm:flex-row items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-ticket text-xl"></i>
                                    </div>
                                    <div class="text-center sm:text-left">
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900">Mohon Maaf, Belum Beruntung</h3>
                                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                                            Token <strong class="font-mono">{{ $searchedToken }}</strong> belum terdaftar sebagai pemenang undian. Terima kasih atas partisipasi Anda di MJE #4!
                                        </p>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                @if ($isDrawTime)
                    <!-- Daftar Pemenang Doorprize -->
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Pengumuman Resmi</span>
                                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Daftar Pemenang Doorprize</h2>
                            </div>
                            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-600 self-start sm:self-auto">
                                <i class="fa-solid fa-award text-amber-500 mr-1.5"></i>{{ $winners->count() }} Pemenang Terverifikasi
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            @forelse ($winners as $winner)
                                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-sky-300 transition-colors">
                                    <div class="flex items-center space-x-3.5">
                                        <div class="bg-amber-100 text-amber-600 rounded-xl w-12 h-12 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-award text-xl"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-base text-slate-900 truncate">
                                                {{ $winner->attendee ? Str::mask($winner->attendee->name, '*', 3, -1) : '-' }}
                                            </p>
                                            <p class="text-xs text-slate-500 truncate">{{ $winner->attendee?->regency ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                                        <span class="font-bold text-sky-700 bg-sky-50 border border-sky-100 px-2.5 py-1 rounded-lg truncate">
                                            {{ $winner->prize?->name ?? 'Doorprize' }}
                                        </span>
                                        <span class="text-slate-400 shrink-0">
                                            {{ $winner->drawn_at ? $winner->drawn_at->format('d M Y') : '' }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-dashed border-slate-300 text-center py-12 px-4">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <i class="fa-solid fa-box-open text-2xl"></i>
                                    </div>
                                    <p class="text-base font-bold text-slate-700">Belum ada pemenang yang diumumkan</p>
                                    <p class="text-xs text-slate-500 mt-1">Daftar pemenang akan muncul secara otomatis setelah pengundian selesai.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>

    <footer class="bg-gradient-to-b from-gray-900 to-slate-800 text-gray-300 mt-16 relative overflow-hidden">
        <div
            class="absolute top-0 left-0 w-full h-1/2 opacity-5 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4yIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIgMS44LTQgNC00czQgMS44IDQgNC0xLjggNC00IDQtNC0xLjgtNC00eiIvPjwvZz48L2c+PC9zdmc+')]">
        </div>

        <div class="container mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 relative z-10">
            <div class="col-span-1 lg:col-span-2">
                <h3 class="font-extrabold text-3xl text-white mb-4">
                    <span class="logo-text">Muhammadiyah</span> <span class="text-amber-400">Jogja Expo 2025</span>
                </h3>
                <p class="text-gray-400 text-sm max-w-lg mb-6 leading-relaxed text-justify">
                    Event besar tahunan Muhammadiyah Yogyakarta yang menampilkan berbagai kegiatan, pameran, dan peluang
                    bisnis.
                    Kami mengundang Anda untuk menjelajahi inovasi, kreativitas, dan kolaborasi dalam semangat kemajuan
                    dan keislaman.
                </p>

                <div class="mt-6">
                    <h5 class="font-semibold text-white mb-3">Berlangganan Newsletter Kami</h5>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="email" placeholder="Alamat email Anda"
                            class="newsletter-input px-4 py-3 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-sky-500 flex-grow">
                        <button class="subscribe-btn px-5 py-3 rounded-lg font-medium text-white">Berlangganan</button>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="font-bold text-xl text-white mb-6 relative inline-block">
                    <span class="relative z-10">Hubungi Kami</span>
                    <span class="absolute bottom-0 left-0 w-full h-2 bg-amber-400 opacity-30 -z-0"></span>
                </h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start">
                        <div class="bg-sky-500 p-2 rounded-lg mr-3 shadow-md">
                            <i class="fa-solid fa-location-dot text-white text-sm"></i>
                        </div>
                        <a href="https://maps.google.com" target="_blank"
                            class="footer-link hover:text-white transition-colors duration-300">Yogyakarta,
                            Indonesia</a>
                    </li>
                    <li class="flex items-start">
                        <div class="bg-sky-500 p-2 rounded-lg mr-3 shadow-md">
                            <i class="fa-solid fa-phone text-white text-sm"></i>
                        </div>
                        <a href="tel:+62274xxxxxxxx"
                            class="footer-link hover:text-white transition-colors duration-300">+62 274 xxx xxxx</a>
                    </li>
                    <li class="flex items-start">
                        <div class="bg-sky-500 p-2 rounded-lg mr-3 shadow-md">
                            <i class="fa-solid fa-envelope text-white text-sm"></i>
                        </div>
                        <a href="mailto:info@muhammadiyahjogja.org"
                            class="footer-link hover:text-white transition-colors duration-300">info@muhammadiyahjogja.org</a>
                    </li>
                </ul>

                <h4 class="font-bold text-xl text-white mt-8 mb-4 relative inline-block">
                    <span class="relative z-10">Tautan Cepat</span>
                    <span class="absolute bottom-0 left-0 w-full h-2 bg-amber-400 opacity-30 -z-0"></span>
                </h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="footer-link hover:text-white">Tentang Acara</a></li>
                    <li><a href="#" class="footer-link hover:text-white">Pameran</a></li>
                    <li><a href="#" class="footer-link hover:text-white">Pendaftaran</a></li>
                    <li><a href="#" class="footer-link hover:text-white">Sponsor</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-xl text-white mb-6 relative inline-block">
                    <span class="relative z-10">Jadwal Acara</span>
                    <span class="absolute bottom-0 left-0 w-full h-2 bg-amber-400 opacity-30 -z-0"></span>
                </h4>
                <ul class="space-y-4 text-sm">
                    <li class="event-time p-3 rounded-lg">
                        <div class="flex justify-between items-center">
                            <span class="font-medium">Hari 1</span>
                            <span class="font-bold text-amber-400">08:00 - 22:00</span>
                        </div>
                        <p class="text-xs mt-1 text-gray-400">Pembukaan & Seminar Utama</p>
                    </li>
                    <li class="event-time p-3 rounded-lg">
                        <div class="flex justify-between items-center">
                            <span class="font-medium">Hari 2</span>
                            <span class="font-bold text-amber-400">08:00 - 22:00</span>
                        </div>
                        <p class="text-xs mt-1 text-gray-400">Workshop & Pameran</p>
                    </li>
                    <li class="event-time p-3 rounded-lg">
                        <div class="flex justify-between items-center">
                            <span class="font-medium">Hari 3</span>
                            <span class="font-bold text-amber-400">08:00 - 16:00</span>
                        </div>
                        <p class="text-xs mt-1 text-gray-400">Networking & Penutupan</p>
                    </li>
                </ul>

                <div class="mt-8 bg-gray-800 p-4 rounded-lg border-l-4 border-amber-400">
                    <h5 class="font-semibold text-white mb-2">Unduh Brosur Acara</h5>
                    <p class="text-xs text-gray-400 mb-3">Dapatkan informasi lengkap tentang acara kami</p>
                    <button
                        class="w-full bg-amber-500 hover:bg-amber-600 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors duration-300 flex items-center justify-center">
                        <i class="fa-solid fa-download mr-2"></i> Unduh Brosur
                    </button>
                </div>
            </div>
        </div>

        <div class="wave-divider my-6"></div>

        <div
            class="border-t border-gray-800 py-8 px-6 text-center md:flex md:justify-between md:items-center container mx-auto">
            <p class="text-gray-500 text-sm mb-4 md:mb-0">© 2025 Muhammadiyah Jogja Expo. All rights reserved.</p>

            <div class="flex justify-center md:justify-end space-x-4 text-gray-400 text-xl">
                <a href="#" aria-label="Facebook" class="social-icon bg-blue-600 hover:text-white">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="#" aria-label="Instagram" class="social-icon bg-pink-600 hover:text-white">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="#" aria-label="Twitter" class="social-icon bg-blue-400 hover:text-white">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
                <a href="#" aria-label="YouTube" class="social-icon bg-red-600 hover:text-white">
                    <i class="fa-brands fa-youtube"></i>
                </a>
            </div>
        </div>

        <div id="backToTop" class="back-to-top">
            <i class="fas fa-arrow-up"></i>
        </div>

    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const backToTopButton = document.getElementById('backToTop');

            // ===== START: Mobile Menu Toggle Functionality =====
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = mobileMenuButton.querySelector('i');

            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                if (mobileMenu.classList.contains('hidden')) {
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                } else {
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-times');
                }
            });
            // ===== END: Mobile Menu Toggle Functionality =====

            // Back to top button functionality
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('show');
                } else {
                    backToTopButton.classList.remove('show');
                }
            });

            backToTopButton.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Newsletter form functionality
            const newsletterForm = document.querySelector('.flex.flex-col.sm\\:flex-row.gap-2');
            const emailInput = document.querySelector('input[type="email"]');
            const subscribeBtn = document.querySelector('.subscribe-btn');

            if (newsletterForm && emailInput && subscribeBtn) {
                subscribeBtn.addEventListener('click', function(e) {
                    e.preventDefault();

                    if (!emailInput.value || !isValidEmail(emailInput.value)) {
                        emailInput.focus();
                        emailInput.style.borderColor = '#ef4444';
                        emailInput.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.3)';

                        // Reset border after 3 seconds
                        setTimeout(() => {
                            emailInput.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                            emailInput.style.boxShadow = 'none';
                        }, 3000);
                        return;
                    }

                    emailInput.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                    emailInput.style.boxShadow = 'none';

                    // Show success message
                    const originalText = subscribeBtn.textContent;
                    subscribeBtn.textContent = 'Berhasil!';
                    subscribeBtn.style.background = 'linear-gradient(90deg, #10b981, #059669)';

                    setTimeout(() => {
                        subscribeBtn.textContent = originalText;
                        subscribeBtn.style.background = 'linear-gradient(90deg, #0ea5e9, #0284c7)';
                        emailInput.value = '';
                    }, 2000);
                });
            }

            function isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add loading state to CTA buttons
            document.querySelectorAll('a[href*="register"], a[href*="download"]').forEach(button => {
                button.addEventListener('click', function() {
                    const originalContent = this.innerHTML;
                    this.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-3"></i>Loading...';

                    // Reset after 2 seconds (simulate loading)
                    setTimeout(() => {
                        this.innerHTML = originalContent;
                    }, 2000);
                });
            });
        });
    </script>

</body>

</html>
