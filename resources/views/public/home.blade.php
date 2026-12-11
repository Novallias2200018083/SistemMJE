<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Muhammadiyah Jogja Expo 2025</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            margin: 0;
            padding: 0;
        }

        /* Header Sticky Two-Tier */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .site-header.scrolled {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .header-hidden {
            transform: translateY(-100%);
        }

        .nav-tab-link {
            position: relative;
            outline: none !important;
        }

        .nav-tab-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2.5px;
            background: linear-gradient(90deg, #0284c7, #f59e0b);
            border-radius: 9999px;
            transition: width 0.25s ease;
        }

        .nav-tab-link:hover::after,
        .nav-tab-link.is-active::after {
            width: 100%;
        }

        /* Split-Hero Modern Showcase */
        .hero-split-section {
            background-color: #ffffff;
            background-image:
                radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.10) 0%, transparent 42%),
                radial-gradient(circle at 8% 82%, rgba(245, 158, 11, 0.08) 0%, transparent 38%),
                radial-gradient(rgba(148, 163, 184, 0.22) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 26px 26px;
            padding: 44px 0 56px;
            position: relative;
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .hero-split-section {
                padding: 56px 0 68px;
            }
        }

        .hero-showcase-wrapper {
            position: relative;
            width: 100%;
            max-width: 620px;
            margin: 0 auto;
        }

        .hero-ambient-glow {
            position: absolute;
            inset: -14px;
            border-radius: 2.5rem;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.28), rgba(20, 184, 166, 0.18), rgba(245, 158, 11, 0.26));
            filter: blur(28px);
            opacity: 0.7;
            z-index: 0;
            pointer-events: none;
        }

        .fullscreen-carousel {
            width: 100%;
            aspect-ratio: 16 / 10;
            position: relative;
            overflow: hidden;
            background: #0b192c;
            border-radius: 1.25rem;
            z-index: 1;
        }

        .carousel-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.9s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .carousel-slide.active {
            opacity: 1;
            pointer-events: auto;
            z-index: 2;
        }

        .carousel-slide .slide-bg-blur {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: blur(20px) brightness(0.6);
            transform: scale(1.1);
            z-index: 0;
        }

        .carousel-slide .slide-img {
            position: relative;
            width: 100%;
            height: 100%;
            z-index: 1;
            transition: transform 6s ease-out;
        }

        .carousel-slide.active .slide-img.object-cover {
            transform: scale(1.05);
        }

        .carousel-nav {
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 9999px;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(8px);
            z-index: 10;
        }

        .carousel-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.55);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .carousel-dot.active {
            width: 20px;
            background: #f59e0b;
        }

        .carousel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(8px);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.25s ease;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .carousel-control:hover {
            background: #0284c7;
            transform: translateY(-50%) scale(1.08);
        }

        .carousel-control.prev {
            left: 22px;
        }

        .carousel-control.next {
            right: 22px;
        }

        /* Section Styles */
        section {
            padding: 80px 0;
        }

        .schedule-section {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        }

        .join-section {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
        }

        /* Stats Card Styles */
        .stats-card {
            background: white;
            border-left: 4px solid;
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Schedule Day */
        .schedule-day {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-left: 4px solid #0ea5e9;
        }

        .event-card {
            background: white;
            transition: all 0.3s ease;
        }

        .event-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Tenant Card */
        .tenant-card {
            background: white;
            border-top: 4px solid #f59e0b;
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* CTA Section */
        .cta-gradient {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            position: relative;
        }

        /* Schedule Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-container {
            background: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);
            width: 100%;
            max-width: 780px;
            max-height: 86vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0.96) translateY(8px);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .modal-overlay.show .modal-container {
            transform: scale(1) translateY(0);
        }

        .modal-header {
            padding: 1.25rem 1.75rem;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #0c4a6e 100%);
            color: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .modal-close-btn {
            background: rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
            border-radius: 9999px;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.15);
            flex-shrink: 0;
        }

        .modal-close-btn:hover {
            background: rgba(255, 255, 255, 0.24);
            color: #ffffff;
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 1.5rem 1.75rem;
            overflow-y: auto;
            flex: 1;
            background: #f8fafc;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .modal-footer {
            padding: 0.9rem 1.75rem;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        /* Scroll Animations */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .carousel-content {
                left: 5%;
                bottom: 15%;
                max-width: 90%;
            }
            .carousel-content h1 {
                font-size: 2rem;
            }
            .carousel-control {
                width: 40px;
                height: 40px;
            }
            section {
                padding: 60px 0;
            }
        }

        @media (max-width: 480px) {
            .carousel-content h1 {
                font-size: 1.8rem;
            }
            .carousel-content p {
                font-size: 0.9rem;
            }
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
            transform: translateY(20px);
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: none;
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
            0% { transform: translatey(0px); }
            50% { transform: translatey(-15px); }
            100% { transform: translatey(0px); }
        }

        .event-time {
            background: rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .event-time:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .wave-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #0ea5e9, #f59e0b, transparent);
        }
    </style>
</head>

<body class="antialiased">
    @include('public.partials.header')

    <!-- MAIN CONTENT -->
    <main>
        <!-- SPLIT HERO SECTION -->
        <section class="hero-split-section" id="hero">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    <!-- Left Column: Clean Typography, CTA & Key Metrics -->
                    <div class="lg:col-span-6 space-y-6 text-center lg:text-left">
                        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-sky-50 border border-sky-200/70 text-sky-700 text-xs font-semibold">
                            <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                            <span>12–14 September 2025 • Jogja Expo Center</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-[3.25rem] font-extrabold text-slate-900 leading-[1.15] tracking-tight">
                            Menghadirkan Momen <br>
                            <span class="bg-gradient-to-r from-sky-600 via-blue-600 to-teal-500 bg-clip-text text-transparent">Islamic Expo Terbaik</span>
                        </h1>

                        <p class="text-slate-600 text-base sm:text-lg max-w-lg mx-auto lg:mx-0 leading-relaxed">
                            Pameran inovasi, kajian pencerahan, bazar ratusan UMKM, dan berbagai acara inspiratif Muhammadiyah Yogyakarta dalam satu perhelatan akbar.
                        </p>

                        <!-- Action Buttons -->
                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 pt-1">
                            <a href="{{ route('event.register.form') }}"
                                class="inline-flex items-center justify-center space-x-2 h-12 px-7 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-sm sm:text-base rounded-xl shadow-md shadow-sky-600/20 hover:shadow-lg transition-all duration-200">
                                <i class="fa-solid fa-user-plus text-xs"></i>
                                <span>Daftar Sekarang</span>
                            </a>
                            <a href="#schedule"
                                class="inline-flex items-center justify-center space-x-2 h-12 px-6 bg-white hover:bg-slate-50 text-slate-700 hover:text-sky-600 border border-slate-200 font-semibold text-sm sm:text-base rounded-xl transition-all duration-200">
                                <span>Lihat Jadwal</span>
                                <i class="fa-solid fa-arrow-right text-xs text-sky-600"></i>
                            </a>
                        </div>

                        <!-- Clean Minimalist Metrics Row -->
                        <div class="pt-4 border-t border-slate-200/80 grid grid-cols-3 gap-4 max-w-md mx-auto lg:mx-0">
                            <div>
                                <p class="text-xl sm:text-2xl font-extrabold text-slate-900">3 Hari</p>
                                <p class="text-xs text-slate-500 mt-0.5">Rangkaian Acara</p>
                            </div>
                            <div class="border-l border-slate-200 pl-4">
                                <p class="text-xl sm:text-2xl font-extrabold text-sky-600">Gratis</p>
                                <p class="text-xs text-slate-500 mt-0.5">Terbuka Umum</p>
                            </div>
                            <div class="border-l border-slate-200 pl-4">
                                <p class="text-xl sm:text-2xl font-extrabold text-amber-500">Umroh</p>
                                <p class="text-xs text-slate-500 mt-0.5">Doorprize Utama</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Unified Elevated Showcase Card -->
                    <div class="lg:col-span-6">
                        <div class="hero-showcase-wrapper group">
                            <!-- Soft Ambient Glow -->
                            <div class="hero-ambient-glow"></div>

                            <!-- Unified Clean White Card -->
                            <div class="relative z-10 bg-white/95 backdrop-blur p-2.5 sm:p-3 rounded-[1.75rem] shadow-2xl shadow-slate-900/10 ring-1 ring-slate-200/80">
                                <div class="fullscreen-carousel">
                                    @if (isset($heroBanners) && $heroBanners->isNotEmpty())
                                        @foreach ($heroBanners as $index => $banner)
                                            <div class="carousel-slide {{ $index === 0 ? 'active' : '' }}">
                                                @if ($banner->fit_mode === 'contain')
                                                    <img src="{{ asset('storage/' . $banner->image_path) }}" alt="" aria-hidden="true" class="slide-bg-blur">
                                                @endif
                                                <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title ?? 'Muhammadiyah Jogja Expo 2025' }}"
                                                    class="slide-img {{ $banner->fit_mode === 'contain' ? 'object-contain' : 'object-cover' }}">
                                            </div>
                                        @endforeach
                                    @else
                                        <!-- Default Slide 1 -->
                                        <div class="carousel-slide active">
                                            <img src="{{ asset('images/logomje.jpg') }}" alt="" aria-hidden="true" class="slide-bg-blur">
                                            <img src="{{ asset('images/logomje.jpg') }}" alt="Muhammadiyah Jogja Expo" class="slide-img object-contain">
                                        </div>
                                        <!-- Default Slide 2 -->
                                        <div class="carousel-slide">
                                            <img src="{{ asset('images/mje1.jpg') }}" alt="Inovasi dan Kreativitas" class="slide-img object-cover">
                                        </div>
                                        <!-- Default Slide 3 -->
                                        <div class="carousel-slide">
                                            <img src="{{ asset('images/mje2.jpeg') }}" alt="Kolaborasi dan Sinergi" class="slide-img object-cover">
                                        </div>
                                        <!-- Default Slide 4 -->
                                        <div class="carousel-slide">
                                            <img src="{{ asset('images/mje3.jpg') }}" alt="Acara Inspiratif" class="slide-img object-cover">
                                        </div>
                                    @endif

                                    <!-- Carousel Controls (Subtle on hover) -->
                                    <button type="button" class="carousel-control prev sm:opacity-0 sm:group-hover:opacity-100" aria-label="Previous slide">
                                        <i class="fa-solid fa-chevron-left text-xs"></i>
                                    </button>
                                    <button type="button" class="carousel-control next sm:opacity-0 sm:group-hover:opacity-100" aria-label="Next slide">
                                        <i class="fa-solid fa-chevron-right text-xs"></i>
                                    </button>

                                    <!-- Carousel Navigation Dots -->
                                    <div class="carousel-nav"></div>
                                </div>

                                <!-- Card Footer Caption Bar -->
                                <div class="mt-2.5 px-2.5 py-1 flex items-center justify-between text-xs">
                                    <span class="inline-flex items-center space-x-2 text-slate-600 font-medium">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span>Sorotan Acara &amp; Poster Resmi MJE 2025</span>
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 font-bold tracking-wide">
                                        <span id="carousel-current">01</span>
                                        <span class="mx-1 text-sky-400">/</span>
                                        <span id="carousel-total">04</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Highlights Strip -->
                <div class="mt-12 pt-8 border-t border-slate-200/70 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="flex items-center space-x-3.5 bg-white/80 backdrop-blur border border-slate-200/70 rounded-2xl px-4 py-3.5 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-ticket text-base"></i>
                        </div>
                        <div class="leading-tight">
                            <p class="text-sm font-bold text-slate-800">Gratis Untuk Umum</p>
                            <p class="text-xs text-slate-500 mt-0.5">Daftar online &amp; dapatkan e-tiket QR</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3.5 bg-white/80 backdrop-blur border border-slate-200/70 rounded-2xl px-4 py-3.5 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-gift text-base"></i>
                        </div>
                        <div class="leading-tight">
                            <p class="text-sm font-bold text-slate-800">Doorprize Utama Umroh</p>
                            <p class="text-xs text-slate-500 mt-0.5">Undian menarik bagi pengunjung hadir</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3.5 bg-white/80 backdrop-blur border border-slate-200/70 rounded-2xl px-4 py-3.5 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-store text-base"></i>
                        </div>
                        <div class="leading-tight">
                            <p class="text-sm font-bold text-slate-800">Ratusan Tenan &amp; UMKM</p>
                            <p class="text-xs text-slate-500 mt-0.5">Kuliner halal, multiproduk &amp; inovasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SCHEDULE SECTION -->
        <section class="py-20 sm:py-24 bg-slate-50/90 border-t border-slate-200/70" id="schedule">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                @php
                    $eventDatesConfig = config('event.dates', [
                        1 => '2025-09-12',
                        2 => '2025-09-13',
                        3 => '2025-09-14',
                    ]);
                @endphp

                <!-- Section Header -->
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-sky-600 mb-3">
                            <span class="w-6 h-0.5 bg-sky-600 rounded-full"></span>
                            <span>Rundown Acara Resmi</span>
                        </span>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">Jadwal Acara</h2>
                        <p class="text-slate-600 text-base sm:text-lg mt-2.5">Rangkaian seminar, tabligh akbar, pameran, dan kegiatan unggulan selama 3 hari di Jogja Expo Center.</p>
                    </div>

                    <!-- Segmented Day Tabs (Large & Crisp) -->
                    <div class="grid grid-cols-3 gap-2 sm:gap-3 bg-white p-2 rounded-2xl border border-slate-200/90 shadow-sm w-full lg:w-auto" role="tablist">
                        @for ($i = 1; $i <= 3; $i++)
                            @php
                                $dateLabel = isset($eventDatesConfig[$i])
                                    ? \Carbon\Carbon::parse($eventDatesConfig[$i])->translatedFormat('d M Y')
                                    : 'Hari ' . $i;
                                $countDay = $eventsByDay->get($i, collect())->count();
                            @endphp
                            <button type="button"
                                class="schedule-tab-btn px-4 sm:px-6 py-3 sm:py-3.5 rounded-xl text-left transition-all duration-200 focus:outline-none {{ $i === 1 ? 'bg-slate-900 text-white shadow-md' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}"
                                data-schedule-tab="{{ $i }}"
                                aria-selected="{{ $i === 1 ? 'true' : 'false' }}">
                                <span class="block text-sm sm:text-base font-extrabold leading-tight">Hari {{ $i }}</span>
                                <span class="block text-xs mt-1 {{ $i === 1 ? 'text-slate-300' : 'text-slate-400' }}">{{ $dateLabel }}</span>
                            </button>
                        @endfor
                    </div>
                </div>

                <!-- Schedule Panels (Full Container Width) -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-lg shadow-slate-200/50 overflow-hidden">
                    @for ($i = 1; $i <= 3; $i++)
                        @php
                            $eventsThisDay = $eventsByDay->get($i, collect());
                            $fullDateLabel = isset($eventDatesConfig[$i])
                                ? \Carbon\Carbon::parse($eventDatesConfig[$i])->translatedFormat('l, d F Y')
                                : 'Hari ' . $i;
                        @endphp

                        <div class="schedule-tab-panel {{ $i === 1 ? '' : 'hidden' }}" data-schedule-panel="{{ $i }}">
                            <!-- Panel Header Bar -->
                            <div class="px-6 sm:px-10 py-5 bg-gradient-to-r from-slate-900 via-slate-800 to-sky-900 text-white flex flex-wrap items-center justify-between gap-4">
                                <div class="flex items-center space-x-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center text-amber-400">
                                        <i class="fa-regular fa-calendar-days text-lg"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg sm:text-xl font-bold leading-tight">Agenda Hari {{ $i }}</h3>
                                        <p class="text-xs sm:text-sm text-slate-300 mt-0.5">{{ $fullDateLabel }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center space-x-2 text-xs sm:text-sm font-semibold bg-white/10 border border-white/15 px-4 py-2 rounded-full">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    <span>{{ $eventsThisDay->count() }} Sesi Terjadwal</span>
                                </span>
                            </div>

                            <!-- Event Cards Grid -->
                            @if ($eventsThisDay->isNotEmpty())
                                <div class="p-6 sm:p-10">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                                        @foreach ($eventsThisDay->take(6) as $idx => $event)
                                            <div class="group bg-white rounded-2xl p-6 border border-slate-200/90 hover:border-sky-300 hover:shadow-lg hover:shadow-sky-900/5 transition-all duration-200 flex flex-col justify-between">
                                                <div>
                                                    <div class="flex items-center justify-between gap-3 mb-4">
                                                        <span class="inline-flex items-center space-x-2 text-xs sm:text-sm font-bold text-sky-700 bg-sky-50 border border-sky-100 px-3.5 py-1.5 rounded-xl tabular-nums">
                                                            <i class="fa-regular fa-clock text-sky-500"></i>
                                                            <span>{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB</span>
                                                        </span>
                                                        <span class="text-xs font-bold text-slate-400 tracking-wider">
                                                            #{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                                        </span>
                                                    </div>

                                                    <h4 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-sky-700 transition-colors leading-snug">
                                                        {{ $event->title }}
                                                    </h4>

                                                    @if ($event->description)
                                                        <p class="text-sm sm:text-[15px] text-slate-600 mt-2.5 leading-relaxed">
                                                            {{ \Illuminate\Support\Str::limit($event->description, 150) }}
                                                        </p>
                                                    @endif
                                                </div>

                                                @if ($event->location)
                                                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center text-xs sm:text-sm font-medium text-slate-600">
                                                        <span class="inline-flex items-center bg-slate-50 border border-slate-200/70 px-3 py-1.5 rounded-lg">
                                                            <i class="fa-solid fa-location-dot text-amber-500 mr-2"></i>
                                                            <span>{{ $event->location }}</span>
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                    @if ($eventsThisDay->count() > 6)
                                        <div class="mt-8 text-center">
                                            <button type="button"
                                                class="show-more-btn inline-flex items-center space-x-2.5 px-7 py-3.5 bg-slate-900 hover:bg-sky-600 text-white rounded-xl text-sm sm:text-base font-semibold transition-all duration-200 shadow-md"
                                                data-day="{{ $i }}"
                                                data-title="Rundown Lengkap Hari {{ $i }}">
                                                <span>Lihat Semua {{ $eventsThisDay->count() }} Agenda Hari {{ $i }}</span>
                                                <i class="fa-solid fa-arrow-right text-xs"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="px-6 py-20 text-center">
                                    <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                        <i class="fa-regular fa-calendar text-2xl"></i>
                                    </div>
                                    <p class="text-lg font-bold text-slate-800">Jadwal Hari {{ $i }} belum tersedia</p>
                                    <p class="text-sm text-slate-500 mt-1.5">Rundown acara untuk hari ini akan segera diumumkan.</p>
                                </div>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        <!-- JOIN SECTION with Background Image -->
        <section 
            id="join" 
            class="relative min-h-screen flex items-center justify-center text-white" 
            style="background-image: url('{{ asset('images/muhammadiyah-bg.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"
        >
            <!-- Dark Overlay -->
            <div class="absolute top-0 left-0 w-full h-full bg-black/60 z-0"></div>

            <!-- Content -->
            <div class="relative container mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center text-center z-10 animate-on-scroll">
                <div class="max-w-3xl">
                    <h2 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">
                        Jadilah Bagian Dari <br class="md:hidden">
                        <span class="text-amber-400">Gerakan Pencerahan</span>
                    </h2>
                    <p class="text-lg md:text-xl text-white/90 mx-auto mb-10" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.7);">
                        Jangan lewatkan kesempatan untuk berpartisipasi dalam event terbesar Muhammadiyah Jogja. Daftar sekarang sebagai peserta atau jadi bagian dari pameran sebagai tenan.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                        <a href="{{ route('event.register.form') }}" class="w-full sm:w-auto bg-amber-400 text-slate-900 font-bold py-4 px-8 rounded-xl hover:bg-amber-500 transition-all duration-300 shadow-lg flex items-center justify-center transform hover:-translate-y-1">
                            <i class="fa-solid fa-user-plus mr-3"></i>
                            Daftar Sekarang
                        </a>

                        <a href="{{ route('login') }}" class="w-full sm:w-auto bg-transparent border-2 border-white/80 text-white font-bold py-4 px-8 rounded-xl hover:bg-white/10 hover:border-white transition-all duration-300 flex items-center justify-center">
                            <i class="fa-solid fa-store mr-3"></i>
                            Jadi Tenan
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- CALL TO ACTION BANNER -->
        <section class="py-16 sm:py-20 bg-white">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-sky-950 text-white p-8 sm:p-12 lg:p-16 overflow-hidden shadow-2xl border border-slate-800 animate-on-scroll">
                    <!-- Subtle Decorative Glows -->
                    <div class="pointer-events-none absolute -top-24 -right-24 w-80 h-80 rounded-full bg-sky-500/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-amber-500/15 blur-3xl"></div>

                    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                        <!-- Left Column: Copy & Benefits -->
                        <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                            <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-amber-300 text-xs font-semibold">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>Pendaftaran Terbuka • 100% Gratis Untuk Umum</span>
                            </div>

                            <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold leading-[1.15] tracking-tight">
                                Bergabunglah di Event Terbesar <span class="text-amber-400">Muhammadiyah Jogja</span> Tahun Ini
                            </h2>

                            <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                                Daftarkan diri Anda sekarang untuk menikmati rangkaian kajian, pameran inovasi, ratusan tenan UMKM halal, serta kesempatan meraih doorprize utama.
                            </p>

                            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-x-6 gap-y-2.5 pt-2 text-xs sm:text-sm text-slate-200">
                                <span class="inline-flex items-center space-x-2">
                                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                    <span>E-Tiket QR Instan</span>
                                </span>
                                <span class="inline-flex items-center space-x-2">
                                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                    <span>Akses Semua Sesi</span>
                                </span>
                                <span class="inline-flex items-center space-x-2">
                                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                    <span>Doorprize Utama Umroh</span>
                                </span>
                            </div>
                        </div>

                        <!-- Right Column: Glass Action Card -->
                        <div class="lg:col-span-5">
                            <div class="bg-white/5 backdrop-blur-md border border-white/15 rounded-2xl p-6 sm:p-7 space-y-4">
                                <div class="flex items-center justify-between text-xs text-slate-300 pb-3 border-b border-white/10">
                                    <span class="inline-flex items-center space-x-2">
                                        <i class="fa-regular fa-calendar text-sky-400"></i>
                                        <span>12–14 September 2025</span>
                                    </span>
                                    <span class="inline-flex items-center space-x-1.5">
                                        <i class="fa-solid fa-location-dot text-amber-400"></i>
                                        <span>JEC Yogyakarta</span>
                                    </span>
                                </div>

                                <a href="{{ route('event.register.form') }}"
                                    class="w-full inline-flex items-center justify-center space-x-2.5 py-3.5 px-6 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-500 text-white font-bold rounded-xl shadow-lg shadow-amber-500/20 transition-all duration-200 text-sm sm:text-base">
                                    <i class="fa-solid fa-calendar-check"></i>
                                    <span>Daftar Event Gratis</span>
                                </a>

                                <a href="{{ route('ticket.find') }}"
                                    class="w-full inline-flex items-center justify-center space-x-2.5 py-3.5 px-6 bg-white hover:bg-slate-100 text-slate-900 font-bold rounded-xl shadow-sm transition-all duration-200 text-sm sm:text-base">
                                    <i class="fa-solid fa-download text-sky-600"></i>
                                    <span>Download / Cetak Tiket</span>
                                </a>

                                <p class="text-center text-xs text-slate-400 pt-1">
                                    Sudah hadir di lokasi?
                                    <a href="{{ route('lottery.check') }}" class="text-sky-400 hover:text-sky-300 font-semibold underline underline-offset-2 ml-1">
                                        Cek Status Undian →
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-gradient-to-b from-gray-900 to-slate-800 text-gray-300 mt-16 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute top-0 left-0 w-full h-1/2 opacity-5 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4yIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIgMS44LTQgNC00czQgMS44IDQgNC0xLjggNC00IDQtNC0xLjgtNC00eiIvPjwvZz48L2c+PC9zdmc+')]"></div>

        <!-- Footer Content -->
        <div class="container mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 relative z-10">
            <!-- Column 1 & 2: Brand & Newsletter -->
            <div class="col-span-1 lg:col-span-2">
                <h3 class="font-extrabold text-3xl text-white mb-4">
                    <span class="logo-text">Muhammadiyah</span> <span class="text-amber-400">Jogja Expo 2025</span>
                </h3>
                <p class="text-gray-400 text-sm max-w-lg mb-6 leading-relaxed text-justify">
                    Event besar tahunan Muhammadiyah Yogyakarta yang menampilkan berbagai kegiatan, pameran, dan peluang bisnis.
                    Kami mengundang Anda untuk menjelajahi inovasi, kreativitas, dan kolaborasi dalam semangat kemajuan dan keislaman.
                </p>

                <div class="mt-6">
                    <h5 class="font-semibold text-white mb-3">Berlangganan Newsletter Kami</h5>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="email" 
                               placeholder="Alamat email Anda" 
                               class="newsletter-input px-4 py-3 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-sky-500 flex-grow">
                        <button class="subscribe-btn px-5 py-3 rounded-lg font-medium text-white">Berlangganan</button>
                    </div>
                </div>
            </div>

            <!-- Column 3: Contact & Quick Links -->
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
                        <a href="https://maps.google.com" target="_blank" class="footer-link hover:text-white transition-colors duration-300">
                            Yogyakarta, Indonesia
                        </a>
                    </li>
                    <li class="flex items-start">
                        <div class="bg-sky-500 p-2 rounded-lg mr-3 shadow-md">
                            <i class="fa-solid fa-phone text-white text-sm"></i>
                        </div>
                        <a href="tel:+62274xxxxxxxx" class="footer-link hover:text-white transition-colors duration-300">
                            +62 274 xxx xxxx
                        </a>
                    </li>
                    <li class="flex items-start">
                        <div class="bg-sky-500 p-2 rounded-lg mr-3 shadow-md">
                            <i class="fa-solid fa-envelope text-white text-sm"></i>
                        </div>
                        <a href="mailto:info@muhammadiyahjogja.org" class="footer-link hover:text-white transition-colors duration-300">
                            info@muhammadiyahjogja.org
                        </a>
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

            <!-- Column 4: Event Schedule & Brochure -->
            <div>
                <h4 class="font-bold text-xl text-white mb-6 relative inline-block">
                    <span class="relative z-10">Jadwal Acara</span>
                    <span class="absolute bottom-0 left-0 w-full h-2 bg-amber-400 opacity-30 -z-0"></span>
                </h4>
                <ul class="space-y-4 text-sm">
                    <li class="event-time p-3 rounded-lg">
                        <div class="flex justify-between items-center">
                            <span class="font-medium">Hari 1</span>
                            <span class="font-bold text-amber-400">08:00 - 17:00</span>
                        </div>
                        <p class="text-xs mt-1 text-gray-400">Pembukaan & Seminar Utama</p>
                    </li>
                    <li class="event-time p-3 rounded-lg">
                        <div class="flex justify-between items-center">
                            <span class="font-medium">Hari 2</span>
                            <span class="font-bold text-amber-400">08:00 - 17:00</span>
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
                    <button class="w-full bg-amber-500 hover:bg-amber-600 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors duration-300 flex items-center justify-center">
                        <i class="fa-solid fa-download mr-2"></i> Unduh Brosur
                    </button>
                </div>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="wave-divider my-6"></div>

        <!-- Copyright & Social Media -->
        <div class="border-t border-gray-800 py-8 px-6 text-center md:flex md:justify-between md:items-center container mx-auto">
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
    </footer>

    <!-- BACK TO TOP BUTTON -->
    <button id="back-to-top" class="back-to-top" aria-label="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>
    
    <!-- SCHEDULE MODAL -->
    <div id="schedule-modal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <div>
                    <span class="inline-flex items-center space-x-1.5 text-[11px] font-bold uppercase tracking-widest text-amber-300">
                        <i class="fa-regular fa-calendar-days"></i>
                        <span>Muhammadiyah Jogja Expo #4</span>
                    </span>
                    <h2 id="modal-title" class="text-xl sm:text-2xl font-extrabold text-white mt-0.5"></h2>
                </div>
                <button id="modal-close" class="modal-close-btn" aria-label="Close modal">
                    <i class="fa-solid fa-times text-base"></i>
                </button>
            </div>
            <div id="modal-body" class="modal-body space-y-3.5"></div>
            <div class="modal-footer">
                <span id="modal-count" class="text-xs font-semibold text-slate-500"></span>
                <div class="flex items-center space-x-2.5">
                    <a href="{{ route('event.register.form') }}" class="inline-flex items-center space-x-1.5 px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs sm:text-sm font-semibold rounded-xl transition-colors">
                        <i class="fa-solid fa-user-plus text-xs"></i>
                        <span>Daftar Gratis</span>
                    </a>
                    <button type="button" id="modal-close-footer" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold rounded-xl transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JAVASCRIPT -->
    <script>
    // Data Events from Laravel Backend
    const allEvents = @json($eventsByDay);

    document.addEventListener('DOMContentLoaded', () => {
        // ===== HEADER SCROLL LOGIC =====
        const header = document.getElementById('main-header');
        let lastScrollY = window.scrollY;
        
        window.addEventListener('scroll', () => {
            // Add scrolled class when scrolling down
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            // Hide header when scrolling down, show when scrolling up
            if (lastScrollY < window.scrollY && window.scrollY > 150) {
                header.classList.add('header-hidden');
            } else {
                header.classList.remove('header-hidden');
            }
            lastScrollY = window.scrollY;
        });

        // ===== FULLSCREEN CAROUSEL LOGIC =====
        const slides = document.querySelectorAll('.carousel-slide');
        const navContainer = document.querySelector('.carousel-nav');
        const prevBtn = document.querySelector('.carousel-control.prev');
        const nextBtn = document.querySelector('.carousel-control.next');
        const carousel = document.querySelector('.fullscreen-carousel');
        const counterCurrent = document.getElementById('carousel-current');
        const counterTotal = document.getElementById('carousel-total');
        let currentSlide = 0;
        let slideInterval;

        if (counterTotal) {
            counterTotal.textContent = String(slides.length).padStart(2, '0');
        }

        // Create navigation dots
        slides.forEach((_, i) => {
            const dot = document.createElement('div');
            dot.classList.add('carousel-dot');
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => {
                goToSlide(i);
                resetInterval();
            });
            navContainer.appendChild(dot);
        });
        
        const dots = document.querySelectorAll('.carousel-dot');

        // Function to go to specific slide
        const goToSlide = (slideIndex) => {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');
            currentSlide = (slideIndex + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
            if (counterCurrent) {
                counterCurrent.textContent = String(currentSlide + 1).padStart(2, '0');
            }
        };

        // Next button
        nextBtn.addEventListener('click', () => {
            goToSlide(currentSlide + 1);
            resetInterval();
        });
        
        // Previous button
        prevBtn.addEventListener('click', () => {
            goToSlide(currentSlide - 1);
            resetInterval();
        });

        // Auto play carousel
        const startInterval = () => {
            slideInterval = setInterval(() => {
                goToSlide(currentSlide + 1);
            }, 5000); // Change slide every 5 seconds
        };
        
        const resetInterval = () => {
            clearInterval(slideInterval);
            startInterval();
        };
        
        // Pause on hover
        carousel.addEventListener('mouseenter', () => clearInterval(slideInterval));
        carousel.addEventListener('mouseleave', startInterval);

        startInterval();
        
        // ===== SCHEDULE DAY TABS =====
        const scheduleTabBtns = document.querySelectorAll('.schedule-tab-btn');
        const schedulePanels = document.querySelectorAll('.schedule-tab-panel');

        scheduleTabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetDay = btn.dataset.scheduleTab;

                scheduleTabBtns.forEach(b => {
                    const isActive = b.dataset.scheduleTab === targetDay;
                    b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    b.classList.toggle('bg-slate-900', isActive);
                    b.classList.toggle('text-white', isActive);
                    b.classList.toggle('shadow-sm', isActive);
                    b.classList.toggle('text-slate-600', !isActive);
                    b.classList.toggle('hover:text-slate-900', !isActive);
                    b.classList.toggle('hover:bg-slate-50', !isActive);

                    const sub = b.querySelector('span:last-child');
                    if (sub) {
                        sub.classList.toggle('text-slate-300', isActive);
                        sub.classList.toggle('text-slate-400', !isActive);
                    }
                });

                schedulePanels.forEach(panel => {
                    panel.classList.toggle('hidden', panel.dataset.schedulePanel !== targetDay);
                });
            });
        });

        // ===== SCHEDULE MODAL LOGIC =====
        const modal = document.getElementById('schedule-modal');
        const modalTitle = document.getElementById('modal-title');
        const modalBody = document.getElementById('modal-body');
        const modalCount = document.getElementById('modal-count');
        const modalCloseBtn = document.getElementById('modal-close');
        const modalCloseFooterBtn = document.getElementById('modal-close-footer');
        
        // Show modal when "Lihat Semua" button clicked
        document.querySelectorAll('.show-more-btn').forEach(button => {
            button.addEventListener('click', () => {
                const day = button.dataset.day;
                const title = button.dataset.title;
                const events = allEvents[day] || [];
                
                modalTitle.textContent = title;
                if (modalCount) {
                    modalCount.textContent = `${events.length} sesi terjadwal`;
                }
                modalBody.innerHTML = ''; // Clear previous content

                if (events.length > 0) {
                    const escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (m) => ({
                        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                    }[m]));
                    events.forEach((event, idx) => {
                        const num = String(idx + 1).padStart(2, '0');
                        const eventHtml = `
                            <div class="flex items-start gap-3.5 sm:gap-4 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 hover:border-sky-300 shadow-sm transition-all">
                                <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 text-sky-700 font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                    ${num}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                        <span class="inline-flex items-center space-x-1.5 text-xs font-bold text-sky-700 bg-sky-50 px-2.5 py-1 rounded-lg tabular-nums">
                                            <i class="fa-regular fa-clock text-sky-500"></i>
                                            <span>${escapeHtml(event.formatted_time)} WIB</span>
                                        </span>
                                        <span class="inline-flex items-center space-x-1.5 text-xs font-medium text-slate-500">
                                            <i class="fa-solid fa-location-dot text-amber-500"></i>
                                            <span>${escapeHtml(event.location)}</span>
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-slate-900 text-base leading-snug">${escapeHtml(event.title)}</h4>
                                    <p class="text-slate-600 text-xs sm:text-sm mt-1.5 leading-relaxed">${escapeHtml(event.description)}</p>
                                </div>
                            </div>
                        `;
                        modalBody.insertAdjacentHTML('beforeend', eventHtml);
                    });
                } else {
                    modalBody.innerHTML = '<p class="text-center text-slate-500 py-8">Jadwal belum tersedia.</p>';
                }

                modal.classList.add('show');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            });
        });
        
        // Close modal function
        const closeModal = () => {
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
        };

        // Close modal when close button clicked
        modalCloseBtn.addEventListener('click', closeModal);
        if (modalCloseFooterBtn) {
            modalCloseFooterBtn.addEventListener('click', closeModal);
        }
        
        // Close modal when clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
        
        // Close modal when pressing Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === "Escape" && modal.classList.contains('show')) {
                 closeModal();
            }
        });

        // ===== BACK TO TOP BUTTON =====
        const backToTopButton = document.getElementById('back-to-top');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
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
        
        // ===== SMOOTH SCROLLING FOR ANCHOR LINKS =====
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // ===== ANIMATE ON SCROLL (INTERSECTION OBSERVER) =====
        const animatedElements = document.querySelectorAll('.animate-on-scroll');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target); // Stop observing once animated
                }
            });
        }, {
            threshold: 0.1 // Trigger when 10% of element is visible
        });

        animatedElements.forEach(el => {
            observer.observe(el);
        });
    });
    </script>
</body>
</html>