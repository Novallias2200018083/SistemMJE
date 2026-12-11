<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Event - Muhammadiyah Jogja Expo 2025</title>
    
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
        <main class="my-4 sm:my-6">
            <div class="max-w-7xl mx-auto bg-white rounded-2xl sm:rounded-3xl shadow-lg border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                <!-- Left Info Sidebar (Solid Dark, Clean & Structured) -->
                <div class="lg:col-span-3 bg-slate-900 text-white p-5 sm:p-6 flex flex-col justify-between">
                    <div>
                        <!-- Brand Header -->
                        <div class="flex items-center space-x-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0">
                                <img src="{{ asset('mjelogo.png') }}" alt="MJE Logo" class="w-full h-full object-contain">
                            </div>
                            <div class="leading-tight">
                                <span class="block text-[11px] font-bold uppercase tracking-widest text-amber-400">MJE #4 • 2025</span>
                                <span class="block text-xs font-semibold text-slate-300">Gratis Untuk Umum</span>
                            </div>
                        </div>

                        <!-- Balanced Headline -->
                        <h2 class="text-2xl sm:text-[1.7rem] font-extrabold leading-tight tracking-tight">
                            Pendaftaran <span class="text-sky-400">Peserta</span>
                        </h2>
                        <p class="text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed">
                            Lengkapi data singkat untuk langsung mendapatkan e-tiket QR dan akses penuh seluruh acara.
                        </p>

                        <!-- Structured Benefits List -->
                        <div class="hidden lg:block mt-6 pt-6 border-t border-slate-800 space-y-4">
                            <div class="flex items-start space-x-3">
                                <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-sky-400 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-qrcode text-xs"></i>
                                </span>
                                <div class="leading-snug">
                                    <p class="text-sm font-semibold text-white">E-Tiket QR Instan</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Token unik langsung aktif setelah daftar</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-emerald-400 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-calendar-check text-xs"></i>
                                </span>
                                <div class="leading-snug">
                                    <p class="text-sm font-semibold text-white">Akses 3 Hari Penuh</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Presensi semua kajian &amp; pameran</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <span class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 text-amber-400 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-gift text-xs"></i>
                                </span>
                                <div class="leading-snug">
                                    <p class="text-sm font-semibold text-white">Doorprize Utama Umroh</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Otomatis ikut undian saat hadir</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Event Info Card -->
                    <div class="mt-6 lg:mt-8 bg-slate-800 border border-slate-700/80 rounded-2xl p-4 space-y-3">
                        <div class="flex flex-wrap lg:flex-col gap-x-4 gap-y-2 text-xs text-slate-200">
                            <p class="flex items-center font-medium">
                                <i class="fa-regular fa-calendar text-sky-400 w-5"></i>
                                <span>12–14 September 2025</span>
                            </p>
                            <p class="flex items-center font-medium">
                                <i class="fa-solid fa-location-dot text-amber-400 w-5"></i>
                                <span>Jogja Expo Center</span>
                            </p>
                        </div>

                        <div class="pt-3 border-t border-slate-700/80 flex items-center justify-between gap-2">
                            <span class="text-[11px] text-slate-400">Sudah punya tiket?</span>
                            <a href="{{ route('ticket.find') }}"
                                class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-slate-700 hover:bg-sky-600 text-white text-xs font-semibold rounded-lg transition-colors">
                                <i class="fa-solid fa-print text-[10px]"></i>
                                <span>Cetak Tiket</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Compact Form -->
                <div class="lg:col-span-9 p-5 sm:p-6 lg:p-7">
                    @php
                        $oldParticipants = old('participants', [
                            ['name' => old('name', ''), 'jobs' => old('jobs', ''), 'age' => old('age', '')]
                        ]);
                        $initialCount = max(1, min(3, count($oldParticipants)));
                        $initialMode = old('registration_mode', $initialCount > 1 ? 'group' : 'single');
                        $jobOptions = [
                            'Tidak Bekerja' => 'Tidak Bekerja',
                            'Pelajar/Mahasiswa' => 'Pelajar / Mahasiswa',
                            'PNS/TNI/Polri' => 'PNS / TNI / Polri',
                            'Karyawan Swasta' => 'Karyawan Swasta / Profesional',
                            'Wirausaha/Wiraswasta' => 'Wirausaha / Pengusaha / Pedagang',
                            'Pekerja Harian' => 'Pekerja Harian',
                            'Petani/Nelayan' => 'Petani / Nelayan',
                            'Guru/Dosen' => 'Guru / Dosen',
                            'Tenaga Medis' => 'Tenaga Medis',
                            'Ibu Rumah Tangga' => 'Ibu Rumah Tangga',
                            'Pensiunan' => 'Pensiunan',
                        ];
                    @endphp

                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-4">
                        <div>
                            <h3 class="text-lg sm:text-xl font-bold text-slate-900">Formulir Pendaftaran Peserta</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Pilih pendaftaran sendiri atau beberapa orang sekaligus (maks. 3 per No. HP).</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-xs font-semibold border border-sky-100">
                            <i class="fa-solid fa-bolt mr-1.5"></i>Proses 1 Menit
                        </span>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs sm:text-sm" role="alert">
                            <p class="font-bold mb-1"><i class="fa-solid fa-circle-exclamation mr-1.5"></i>Periksa kembali input Anda:</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('event.register.submit') }}" class="space-y-3.5" id="register-event-form">
                        @csrf
                        <input type="hidden" name="registration_mode" id="registration_mode" value="{{ $initialMode }}">

                        <!-- STEP 1: Pilih Sendiri atau Beberapa Orang -->
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-3 sm:p-3.5 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-700">
                                    1. Berapa Orang yang Didaftarkan?
                                </span>
                                <span class="text-[11px] text-slate-500 font-medium">Maks. 3 orang / No. HP</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <button type="button" data-mode-btn="single"
                                    class="mode-btn flex items-center space-x-3 p-3 rounded-xl border text-left transition-colors {{ $initialMode === 'single' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300' }}">
                                    <span class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 {{ $initialMode === 'single' ? 'bg-slate-800 text-sky-400' : 'bg-slate-100 text-slate-500' }}">
                                        <i class="fa-solid fa-user text-sm"></i>
                                    </span>
                                    <div class="leading-tight">
                                        <span class="block text-sm font-bold">Daftar Sendiri</span>
                                        <span class="block text-[11px] {{ $initialMode === 'single' ? 'text-slate-300' : 'text-slate-500' }}">1 peserta, 1 e-tiket QR</span>
                                    </div>
                                </button>

                                <button type="button" data-mode-btn="group"
                                    class="mode-btn flex items-center space-x-3 p-3 rounded-xl border text-left transition-colors {{ $initialMode === 'group' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300' }}">
                                    <span class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 {{ $initialMode === 'group' ? 'bg-slate-800 text-amber-400' : 'bg-slate-100 text-slate-500' }}">
                                        <i class="fa-solid fa-users text-sm"></i>
                                    </span>
                                    <div class="leading-tight">
                                        <span class="block text-sm font-bold">Beberapa Orang</span>
                                        <span class="block text-[11px] {{ $initialMode === 'group' ? 'text-slate-300' : 'text-slate-500' }}">2–3 peserta, QR unik masing-masing</span>
                                    </div>
                                </button>
                            </div>

                            <!-- Pilihan Jumlah Peserta saat Mode Group -->
                            <div id="group-count-wrapper" class="{{ $initialMode === 'group' ? 'flex' : 'hidden' }} items-center justify-between pt-2 border-t border-slate-200">
                                <span class="text-xs font-semibold text-slate-700">Pilih jumlah peserta:</span>
                                <div class="inline-flex items-center space-x-2">
                                    <button type="button" data-count-btn="2"
                                        class="count-btn px-3.5 py-1.5 rounded-lg text-xs font-bold border transition-colors {{ $initialCount === 2 ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100' }}">
                                        2 Orang
                                    </button>
                                    <button type="button" data-count-btn="3"
                                        class="count-btn px-3.5 py-1.5 rounded-lg text-xs font-bold border transition-colors {{ $initialCount === 3 ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100' }}">
                                        3 Orang
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: Data Peserta (Dinamis 1 - 3 Orang) -->
                        <div class="space-y-3" id="participants-container">
                            @for ($p = 0; $p < 3; $p++)
                                @php
                                    $pData = $oldParticipants[$p] ?? ['name' => '', 'jobs' => '', 'age' => ''];
                                    $isVisible = $p < $initialCount;
                                @endphp
                                <div class="participant-card {{ $isVisible ? '' : 'hidden' }} {{ $initialCount > 1 ? 'p-4 rounded-2xl border border-slate-200 bg-slate-50/50' : '' }}" data-participant-index="{{ $p }}">
                                    <div class="participant-header {{ $initialCount > 1 ? 'flex' : 'hidden' }} items-center justify-between mb-3">
                                        <span class="inline-flex items-center space-x-2 text-xs font-bold text-slate-800">
                                            <span class="w-5 h-5 rounded-md bg-slate-900 text-white flex items-center justify-center text-[10px]">{{ $p + 1 }}</span>
                                            <span>Data Peserta {{ $p + 1 }}</span>
                                        </span>
                                        <span class="text-[11px] text-slate-400">Mendapat QR &amp; Token sendiri</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                                        <!-- Nama Lengkap -->
                                        <div class="sm:col-span-5">
                                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                                            <div class="relative">
                                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                    <i class="fa-regular fa-user text-xs"></i>
                                                </span>
                                                <input name="participants[{{ $p }}][name]" type="text" value="{{ $pData['name'] ?? '' }}"
                                                    placeholder="Nama peserta {{ $p + 1 }}" {{ $isVisible ? 'required' : 'disabled' }}
                                                    class="participant-input block w-full pl-9 pr-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                                            </div>
                                        </div>

                                        <!-- Pekerjaan (Custom Modern Dropdown) -->
                                        <div class="sm:col-span-5">
                                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pekerjaan <span class="text-red-500">*</span></label>
                                            <div class="relative custom-dropdown">
                                                <select name="participants[{{ $p }}][jobs]" {{ $isVisible ? 'required' : 'disabled' }} class="participant-input sr-only" tabindex="-1" aria-hidden="true">
                                                    <option value="" disabled {{ !empty($pData['jobs']) ? '' : 'selected' }}>Pilih Pekerjaan</option>
                                                    @foreach ($jobOptions as $val => $lbl)
                                                        <option value="{{ $val }}" {{ ($pData['jobs'] ?? '') == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button" class="dropdown-trigger w-full flex items-center justify-between pl-9 pr-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                        <i class="fa-solid fa-briefcase text-xs"></i>
                                                    </span>
                                                    <span class="dropdown-label truncate {{ !empty($pData['jobs']) ? 'text-slate-800 font-medium' : 'text-slate-400' }}">
                                                        {{ !empty($pData['jobs']) ? ($jobOptions[$pData['jobs']] ?? $pData['jobs']) : 'Pilih Pekerjaan' }}
                                                    </span>
                                                    <i class="fa-solid fa-chevron-down dropdown-chevron text-[11px] text-slate-400 transition-transform duration-200 ml-2 shrink-0"></i>
                                                </button>
                                                <div class="dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50 max-h-56 overflow-y-auto"></div>
                                            </div>
                                        </div>

                                        <!-- Usia -->
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Usia <span class="text-red-500">*</span></label>
                                            <input name="participants[{{ $p }}][age]" type="number" min="1" max="120"
                                                value="{{ $pData['age'] ?? '' }}" placeholder="25" {{ $isVisible ? 'required' : 'disabled' }}
                                                class="participant-input block w-full px-3 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>

                        <!-- STEP 3: Kontak, PIN Keamanan & Alamat (Compact Multi-Column) -->
                        <div class="pt-3.5 border-t border-slate-100 space-y-3.5">
                            <!-- Nomor HP, PIN Unik & Kabupaten/Kota dalam 1 baris di desktop -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                <div>
                                    <label for="phone_number" class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                            <i class="fa-solid fa-phone text-xs @error('phone_number') text-red-500 @else text-slate-400 @enderror"></i>
                                        </span>
                                        <input id="phone_number" name="phone_number" type="tel"
                                            value="{{ old('phone_number') }}" placeholder="081234567890" required
                                            class="block w-full pl-9 pr-3 py-2 text-sm bg-white border rounded-xl focus:ring-2 focus:outline-none transition-colors
                                                   @error('phone_number')
                                                       border-red-500 text-red-900 focus:ring-red-500/20 focus:border-red-500
                                                   @else
                                                       border-slate-300 text-slate-800 hover:border-slate-400 focus:ring-sky-500/20 focus:border-sky-600
                                                   @enderror" />
                                    </div>
                                    @error('phone_number')
                                        <p class="text-red-600 text-[11px] mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="ticket_pin" class="block text-xs font-semibold text-slate-700 mb-1">PIN / Password Tiket <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                            <i class="fa-solid fa-lock text-xs @error('ticket_pin') text-red-500 @else text-slate-400 @enderror"></i>
                                        </span>
                                        <input id="ticket_pin" name="ticket_pin" type="password" minlength="6"
                                            placeholder="Min. 6 karakter" required
                                            class="block w-full pl-9 pr-9 py-2 text-sm bg-white border rounded-xl focus:ring-2 focus:outline-none transition-colors
                                                   @error('ticket_pin')
                                                       border-red-500 text-red-900 focus:ring-red-500/20 focus:border-red-500
                                                   @else
                                                       border-slate-300 text-slate-800 hover:border-slate-400 focus:ring-sky-500/20 focus:border-sky-600
                                                   @enderror" />
                                        <button type="button" id="toggle-pin-visibility" aria-label="Lihat PIN"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                            <i class="fa-regular fa-eye text-xs"></i>
                                        </button>
                                    </div>
                                    @error('ticket_pin')
                                        <p class="text-red-600 text-[11px] mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                                    @enderror
                                </div>

                                <div id="regency_col">
                                    <label for="regency_select" class="block text-xs font-semibold text-slate-700 mb-1">Kabupaten/Kota <span class="text-red-500">*</span></label>
                                    <div class="relative custom-dropdown" data-dropdown="regency">
                                        <select id="regency_select" name="regency" required class="sr-only" tabindex="-1" aria-hidden="true">
                                            <option value="" disabled {{ old('regency') ? '' : 'selected' }}>Pilih kabupaten/kota</option>
                                            <option value="Kota Yogyakarta" {{ old('regency') == 'Kota Yogyakarta' ? 'selected' : '' }}>Kota Yogyakarta</option>
                                            <option value="Kabupaten Sleman" {{ old('regency') == 'Kabupaten Sleman' ? 'selected' : '' }}>Kabupaten Sleman</option>
                                            <option value="Kabupaten Bantul" {{ old('regency') == 'Kabupaten Bantul' ? 'selected' : '' }}>Kabupaten Bantul</option>
                                            <option value="Kabupaten Kulon Progo" {{ old('regency') == 'Kabupaten Kulon Progo' ? 'selected' : '' }}>Kabupaten Kulon Progo</option>
                                            <option value="Kabupaten Gunungkidul" {{ old('regency') == 'Kabupaten Gunungkidul' ? 'selected' : '' }}>Kabupaten Gunungkidul</option>
                                            <option value="Lain-lain" {{ old('regency') == 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
                                        </select>
                                        <button type="button" class="dropdown-trigger w-full flex items-center justify-between pl-9 pr-3 py-2 text-sm bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors text-left">
                                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <i class="fa-solid fa-map-location-dot text-xs"></i>
                                            </span>
                                            <span class="dropdown-label truncate {{ old('regency') ? 'text-slate-800 font-medium' : 'text-slate-400' }}">
                                                {{ old('regency') ?: 'Pilih kabupaten/kota' }}
                                            </span>
                                            <i class="fa-solid fa-chevron-down dropdown-chevron text-[11px] text-slate-400 transition-transform duration-200 ml-2 shrink-0"></i>
                                        </button>
                                        <div class="dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50 max-h-56 overflow-y-auto"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Alamat Lengkap & Other Regency (jika Lain-lain) -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                                <div id="other_regency_wrapper" class="{{ old('regency') === 'Lain-lain' ? '' : 'hidden' }} sm:col-span-4">
                                    <label for="other_regency" class="block text-xs font-semibold text-slate-700 mb-1">Kabupaten/Kota Lainnya <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i class="fa-solid fa-pen text-xs"></i>
                                        </span>
                                        <input id="other_regency" name="other_regency" type="text"
                                            value="{{ old('other_regency') }}" placeholder="Contoh: Kab. Klaten"
                                            class="block w-full pl-9 pr-3 py-2 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                                    </div>
                                </div>

                                <div id="address_col" class="{{ old('regency') === 'Lain-lain' ? 'sm:col-span-8' : 'sm:col-span-12' }}">
                                    <label for="full_address" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <input id="full_address" name="full_address" type="text" value="{{ old('full_address') }}"
                                        placeholder="Jl. Malioboro No. 123, Yogyakarta" required
                                        class="block w-full px-3.5 py-2 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none transition-colors" />
                                </div>
                            </div>
                        </div>

                        <!-- Submit Footer (Solid Button, Zero Gradient) -->
                        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-xs text-slate-500">
                                <i class="fa-solid fa-shield-halved text-sky-600 mr-1"></i>
                                Maksimal 3 pendaftaran per nomor HP.
                            </p>
                            <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-7 py-3 bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm rounded-xl shadow-sm transition-colors duration-200">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                                <span id="submit-btn-label">{{ $initialCount > 1 ? "Daftar {$initialCount} Peserta" : 'Daftar Sekarang' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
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
            const regencySelect = document.getElementById('regency_select');
            const addressCol = document.getElementById('address_col');
            const otherRegencyWrapper = document.getElementById('other_regency_wrapper');
            const otherRegencyInput = document.getElementById('other_regency');
            const backToTopButton = document.getElementById('backToTop');

            function toggleOtherRegency(focusInput = false) {
                if (!regencySelect || !otherRegencyWrapper || !otherRegencyInput) return;

                if (regencySelect.value === 'Lain-lain') {
                    otherRegencyWrapper.classList.remove('hidden');
                    if (addressCol) {
                        addressCol.classList.remove('sm:col-span-12');
                        addressCol.classList.add('sm:col-span-8');
                    }
                    otherRegencyInput.setAttribute('required', 'required');
                    if (focusInput) otherRegencyInput.focus();
                } else {
                    otherRegencyWrapper.classList.add('hidden');
                    if (addressCol) {
                        addressCol.classList.remove('sm:col-span-8');
                        addressCol.classList.add('sm:col-span-12');
                    }
                    otherRegencyInput.removeAttribute('required');
                    otherRegencyInput.value = '';
                }
            }

            toggleOtherRegency(false);
            if (regencySelect) {
                regencySelect.addEventListener('change', () => toggleOtherRegency(true));
            }

            // ===== MODE SENDIRI / ROMBONGAN & JUMLAH PESERTA =====
            const modeInput = document.getElementById('registration_mode');
            const modeBtns = document.querySelectorAll('.mode-btn');
            const groupCountWrapper = document.getElementById('group-count-wrapper');
            const countBtns = document.querySelectorAll('.count-btn');
            const participantCards = document.querySelectorAll('.participant-card');
            const submitBtnLabel = document.getElementById('submit-btn-label');
            let selectedGroupCount = {{ $initialCount > 1 ? $initialCount : 2 }};

            const applyParticipantCount = (count, mode) => {
                if (modeInput) modeInput.value = mode;

                modeBtns.forEach(btn => {
                    const active = btn.dataset.modeBtn === mode;
                    btn.classList.toggle('bg-slate-900', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('border-slate-900', active);
                    btn.classList.toggle('bg-white', !active);
                    btn.classList.toggle('text-slate-700', !active);
                    btn.classList.toggle('border-slate-200', !active);

                    const iconBox = btn.querySelector('span:first-child');
                    const subText = btn.querySelector('div span:last-child');
                    if (iconBox) {
                        iconBox.classList.toggle('bg-slate-800', active);
                        iconBox.classList.toggle('bg-slate-100', !active);
                    }
                    if (subText) {
                        subText.classList.toggle('text-slate-300', active);
                        subText.classList.toggle('text-slate-500', !active);
                    }
                });

                if (groupCountWrapper) {
                    groupCountWrapper.classList.toggle('hidden', mode !== 'group');
                    groupCountWrapper.classList.toggle('flex', mode === 'group');
                }

                countBtns.forEach(btn => {
                    const active = Number(btn.dataset.countBtn) === count;
                    btn.classList.toggle('bg-sky-600', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('border-sky-600', active);
                    btn.classList.toggle('bg-white', !active);
                    btn.classList.toggle('text-slate-700', !active);
                    btn.classList.toggle('border-slate-300', !active);
                });

                participantCards.forEach((card, index) => {
                    const visible = index < count;
                    card.classList.toggle('hidden', !visible);
                    card.classList.toggle('p-4', count > 1);
                    card.classList.toggle('rounded-2xl', count > 1);
                    card.classList.toggle('border', count > 1);
                    card.classList.toggle('border-slate-200', count > 1);
                    card.classList.toggle('bg-slate-50/50', count > 1);

                    const header = card.querySelector('.participant-header');
                    if (header) {
                        header.classList.toggle('hidden', count <= 1);
                        header.classList.toggle('flex', count > 1);
                    }

                    card.querySelectorAll('.participant-input').forEach(input => {
                        if (visible) {
                            input.removeAttribute('disabled');
                            input.setAttribute('required', 'required');
                        } else {
                            input.setAttribute('disabled', 'disabled');
                            input.removeAttribute('required');
                        }
                    });
                });

                if (submitBtnLabel) {
                    submitBtnLabel.textContent = count > 1 ? `Daftar ${count} Peserta` : 'Daftar Sekarang';
                }
            };

            modeBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const mode = btn.dataset.modeBtn;
                    const count = mode === 'group' ? selectedGroupCount : 1;
                    applyParticipantCount(count, mode);
                });
            });

            countBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    selectedGroupCount = Number(btn.dataset.countBtn);
                    applyParticipantCount(selectedGroupCount, 'group');
                });
            });

            // Toggle PIN visibility
            const pinInput = document.getElementById('ticket_pin');
            const togglePinBtn = document.getElementById('toggle-pin-visibility');
            if (pinInput && togglePinBtn) {
                togglePinBtn.addEventListener('click', () => {
                    const isPass = pinInput.type === 'password';
                    pinInput.type = isPass ? 'text' : 'password';
                    togglePinBtn.innerHTML = isPass
                        ? '<i class="fa-regular fa-eye-slash text-xs"></i>'
                        : '<i class="fa-regular fa-eye text-xs"></i>';
                });
            }

            // ===== CUSTOM MODERN DROPDOWN INITIALIZER =====
            const dropdowns = document.querySelectorAll('.custom-dropdown');

            const closeAllDropdowns = (except = null) => {
                dropdowns.forEach(dd => {
                    if (dd === except) return;
                    dd.querySelector('.dropdown-menu')?.classList.add('hidden');
                    dd.querySelector('.dropdown-chevron')?.classList.remove('rotate-180');
                    dd.querySelector('.dropdown-trigger')?.classList.remove('border-sky-600', 'ring-2', 'ring-sky-500/20');
                });
            };

            dropdowns.forEach(dd => {
                const select = dd.querySelector('select');
                const trigger = dd.querySelector('.dropdown-trigger');
                const label = dd.querySelector('.dropdown-label');
                const chevron = dd.querySelector('.dropdown-chevron');
                const menu = dd.querySelector('.dropdown-menu');

                const renderOptions = () => {
                    menu.innerHTML = '';
                    Array.from(select.options).forEach(opt => {
                        if (opt.disabled) return;
                        const isSelected = select.value === opt.value;
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = `w-full px-3.5 py-2.5 text-sm flex items-center justify-between text-left transition-colors ${
                            isSelected
                                ? 'bg-sky-50 text-sky-700 font-semibold'
                                : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900'
                        }`;
                        item.innerHTML = `
                            <span class="truncate pr-2">${opt.textContent}</span>
                            ${isSelected ? '<i class="fa-solid fa-check text-sky-600 text-xs shrink-0"></i>' : ''}
                        `;
                        item.addEventListener('click', () => {
                            select.value = opt.value;
                            label.textContent = opt.textContent;
                            label.classList.remove('text-slate-400');
                            label.classList.add('text-slate-800', 'font-medium');
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                            renderOptions();
                            closeAllDropdowns();
                        });
                        menu.appendChild(item);
                    });
                };

                renderOptions();

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = !menu.classList.contains('hidden');
                    closeAllDropdowns(dd);
                    if (isOpen) {
                        menu.classList.add('hidden');
                        chevron.classList.remove('rotate-180');
                        trigger.classList.remove('border-sky-600', 'ring-2', 'ring-sky-500/20');
                    } else {
                        menu.classList.remove('hidden');
                        chevron.classList.add('rotate-180');
                        trigger.classList.add('border-sky-600', 'ring-2', 'ring-sky-500/20');
                    }
                });
            });

            document.addEventListener('click', () => closeAllDropdowns());
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeAllDropdowns();
            });

            // Back to top button functionality
            if (backToTopButton) {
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
            }
        });
    </script>
</body>

</html>
