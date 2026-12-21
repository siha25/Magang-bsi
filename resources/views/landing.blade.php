<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Monitoring Ansuh RH - Sistem Informasi Pengelolaan dan Pemantauan Anak Asuh Yayasan Rumah Harapan Pinus Indonesia.">

    <title>Monitoring Ansuh RH — Sistem Informasi Pengelolaan dan Pemantauan Anak Asuh</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', var(--font-sans, system-ui, sans-serif);
        }

        @keyframes fadeUpIn {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatGentle {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-6px);
            }
        }

        .hero-enter {
            animation: fadeUpIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .hero-enter-delay {
            animation: fadeUpIn 0.75s 0.12s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .laptop-float {
            animation: floatGentle 6s ease-in-out infinite;
        }

        [data-reveal] {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-enter,
            .hero-enter-delay,
            .laptop-float {
                animation: none !important;
            }
            [data-reveal] {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    {{-- A. Navbar --}}
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-emerald-100/80 transition-shadow duration-200" id="main-navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 sm:h-20 flex items-center justify-between gap-4">
                {{-- Logo Monitoring Ansuh RH --}}
                <a href="#beranda" class="flex items-center gap-3 group shrink-0">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-gradient-to-tr from-emerald-600 via-emerald-500 to-teal-500 flex items-center justify-center text-white shadow-md shadow-emerald-600/20 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-1.5">
                            <span class="font-extrabold text-base sm:text-lg text-slate-900 tracking-tight leading-none group-hover:text-emerald-700 transition-colors">
                                Monitoring Ansuh RH
                            </span>
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                        </div>
                        <span class="text-[11px] font-medium text-emerald-700 tracking-wide mt-0.5">
                            Yayasan Rumah Harapan Pinus Indonesia
                        </span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav id="desktop-nav" class="hidden md:flex items-center gap-2 text-sm font-semibold text-slate-600" aria-label="Navigasi Utama">
                    <a href="#beranda" data-scrollspy="beranda" class="nav-scrollspy-link relative px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 font-bold after:content-[''] after:absolute after:bottom-1 after:left-3.5 after:right-3.5 after:h-0.5 after:rounded-full after:bg-emerald-600 after:transition-transform after:duration-200 after:origin-center after:scale-x-100 hover:text-emerald-700 hover:bg-emerald-50/70 transition-all" aria-current="location">Beranda</a>
                    <a href="#tentang" data-scrollspy="tentang" class="nav-scrollspy-link relative px-3.5 py-2 rounded-xl text-slate-600 after:content-[''] after:absolute after:bottom-1 after:left-3.5 after:right-3.5 after:h-0.5 after:rounded-full after:bg-emerald-600 after:transition-transform after:duration-200 after:origin-center after:scale-x-0 hover:text-emerald-700 hover:bg-emerald-50/70 transition-all">Tentang Sistem</a>
                    <a href="#fitur" data-scrollspy="fitur" class="nav-scrollspy-link relative px-3.5 py-2 rounded-xl text-slate-600 after:content-[''] after:absolute after:bottom-1 after:left-3.5 after:right-3.5 after:h-0.5 after:rounded-full after:bg-emerald-600 after:transition-transform after:duration-200 after:origin-center after:scale-x-0 hover:text-emerald-700 hover:bg-emerald-50/70 transition-all">Fitur</a>
                    <a href="#manfaat" data-scrollspy="manfaat" class="nav-scrollspy-link relative px-3.5 py-2 rounded-xl text-slate-600 after:content-[''] after:absolute after:bottom-1 after:left-3.5 after:right-3.5 after:h-0.5 after:rounded-full after:bg-emerald-600 after:transition-transform after:duration-200 after:origin-center after:scale-x-0 hover:text-emerald-700 hover:bg-emerald-50/70 transition-all">Manfaat</a>
                </nav>

                {{-- Login Button & Mobile Toggle --}}
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-sm hover:shadow-md transition-all duration-200">
                        <span>Login</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                    </a>

                    <button type="button"
                            id="mobile-menu-btn"
                            class="md:hidden p-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors"
                            aria-label="Buka Menu Navigasi"
                            aria-expanded="false"
                            aria-controls="mobile-menu">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-emerald-100 bg-white px-4 py-4 space-y-2 shadow-lg">
            <a href="#beranda" data-scrollspy="beranda" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors" aria-current="location">Beranda</a>
            <a href="#tentang" data-scrollspy="tentang" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">Tentang Sistem</a>
            <a href="#fitur" data-scrollspy="fitur" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">Fitur</a>
            <a href="#manfaat" data-scrollspy="manfaat" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">Manfaat</a>
            <div class="pt-2 border-t border-slate-100">
                <a href="{{ route('login') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition-colors">
                    <span>Login</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <main>
        {{-- B. Hero Section --}}
        <section id="beranda" class="scroll-mt-20 relative overflow-hidden bg-gradient-to-b from-emerald-50/70 via-white to-white pt-12 pb-16 sm:pt-16 sm:pb-24 lg:pt-20 lg:pb-28">
            {{-- Decorative Background Accents --}}
            <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-emerald-200/30 blur-3xl"></div>
            <div class="pointer-events-none absolute top-1/2 -left-24 w-80 h-80 rounded-full bg-teal-100/50 blur-3xl"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    {{-- Left Content --}}
                    <div class="lg:col-span-6 space-y-6 hero-enter">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-100/80 border border-emerald-200 text-emerald-800 text-xs font-bold tracking-wide">
                            <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                            <span>Yayasan Rumah Harapan Pinus Indonesia</span>
                        </div>

                        <div class="space-y-3">
                            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                                Monitoring Ansuh <span class="text-emerald-600">RH</span>
                            </h1>
                            <p class="text-base sm:text-lg font-bold text-[#13294b]">
                                Sistem Informasi Pengelolaan dan Pemantauan Anak Asuh Rumah Harapan.
                            </p>
                        </div>

                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                            Platform digital terintegrasi untuk mendukung pengelolaan data, pemantauan kegiatan, serta perkembangan pendidikan anak asuh di Yayasan Rumah Harapan.
                        </p>

                        {{-- Slogan --}}
                        <div class="inline-flex items-start gap-3 px-4 py-3 rounded-2xl bg-emerald-50/90 border border-emerald-200/80">
                            <div class="w-1 self-stretch rounded-full bg-emerald-600 shrink-0"></div>
                            <p class="text-xs sm:text-sm font-bold text-slate-900 italic">
                                "Satu Platform, Pantau Perkembangan Anak Asuh Lebih Terarah."
                            </p>
                        </div>

                        {{-- CTA Buttons --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-lg shadow-emerald-600/25 hover:-translate-y-0.5 transition-all duration-200">
                                <span>Masuk ke Sistem</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                            <a href="#tentang"
                               class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-[#13294b] border border-slate-200 hover:border-emerald-300 text-sm font-bold shadow-xs transition-all duration-200">
                                <span>Pelajari Lebih Lanjut</span>
                                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    {{-- Right Laptop Mockup / Screenshot Dashboard --}}
                    <div class="lg:col-span-6 hero-enter-delay">
                        <div class="laptop-float mx-auto max-w-2xl">
                            {{-- Laptop Screen Lid --}}
                            <div class="rounded-t-3xl bg-[#0f1f38] p-2.5 sm:p-3.5 shadow-2xl border border-slate-800">
                                {{-- Top Camera & Browser Chrome --}}
                                <div class="flex items-center justify-between px-3 pb-2.5">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-rose-400/90"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400/90"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400/90"></span>
                                    </div>
                                    <div class="px-3 py-0.5 rounded-full bg-slate-800/90 border border-slate-700 text-[10px] font-medium text-slate-300 flex items-center gap-1.5">
                                        <svg class="w-3 h-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 1.657-1.343 3-3 3m6-3a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10V7a7 7 0 0114 0v3m-1 11H6a2 2 0 01-2-2v-7a2 2 0 012-2h12a2 2 0 012 2v7a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Monitoring Ansuh RH — Dashboard</span>
                                    </div>
                                    <span class="w-8"></span>
                                </div>

                                {{-- Screen Viewport --}}
                                <div class="rounded-2xl overflow-hidden bg-slate-50 border border-slate-700/70">
                                    @if (file_exists(public_path('images/dashboard-preview.png')))
                                        <img src="{{ asset('images/dashboard-preview.png') }}"
                                             alt="Tampilan Dashboard Monitoring Ansuh RH"
                                             class="w-full h-auto block object-cover object-top">
                                    @else
                                        {{-- Representasi Visual Antarmuka Aplikasi Monitoring Ansuh RH (Tanpa Data Dummy) --}}
                                        <div class="grid grid-cols-12 min-h-[270px] sm:min-h-[320px] bg-[#f8faf9] text-left">
                                            {{-- Mockup Sidebar --}}
                                            <div class="col-span-4 bg-white border-r border-emerald-100 p-3 space-y-3">
                                                <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                                    <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shrink-0">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                        </svg>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="text-[10px] font-bold text-slate-900 truncate">Monitoring Ansuh RH</p>
                                                        <p class="text-[8px] text-emerald-700 truncate">Rumah Harapan</p>
                                                    </div>
                                                </div>

                                                <div class="space-y-1">
                                                    <div class="px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white text-[10px] font-semibold">Dashboard</div>
                                                    <div class="px-2.5 py-1.5 rounded-lg text-slate-600 text-[10px] font-medium">Data Asrama</div>
                                                    <div class="px-2.5 py-1.5 rounded-lg text-slate-600 text-[10px] font-medium">Data Anak Asuh</div>
                                                    <div class="px-2.5 py-1.5 rounded-lg text-slate-600 text-[10px] font-medium">Kegiatan Harian</div>
                                                    <div class="px-2.5 py-1.5 rounded-lg text-slate-600 text-[10px] font-medium">Hafalan Al-Qur'an</div>
                                                    <div class="px-2.5 py-1.5 rounded-lg text-slate-600 text-[10px] font-medium">Pengetahuan Diniyah</div>
                                                    <div class="px-2.5 py-1.5 rounded-lg text-slate-600 text-[10px] font-medium">Laporan</div>
                                                </div>
                                            </div>

                                            {{-- Mockup Main Area --}}
                                            <div class="col-span-8 p-3.5 space-y-3">
                                                <div class="rounded-xl bg-gradient-to-r from-[#0f2922] via-emerald-800 to-teal-700 p-3 text-white">
                                                    <p class="text-[9px] uppercase tracking-wider text-emerald-200 font-semibold">Panel Monitoring Terpusat</p>
                                                    <p class="text-xs sm:text-sm font-bold mt-0.5">Ringkasan Pendidikan &amp; Asrama</p>
                                                </div>

                                                <div class="grid grid-cols-3 gap-2">
                                                    <div class="rounded-xl bg-white border border-emerald-100 p-2.5">
                                                        <span class="block text-[9px] font-semibold text-slate-500">Data Asrama</span>
                                                        <span class="mt-1 inline-block px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[9px] font-bold">Terpusat</span>
                                                    </div>
                                                    <div class="rounded-xl bg-white border border-emerald-100 p-2.5">
                                                        <span class="block text-[9px] font-semibold text-slate-500">Kegiatan Harian</span>
                                                        <span class="mt-1 inline-block px-1.5 py-0.5 rounded bg-teal-50 text-teal-700 text-[9px] font-bold">Terpantau</span>
                                                    </div>
                                                    <div class="rounded-xl bg-white border border-emerald-100 p-2.5">
                                                        <span class="block text-[9px] font-semibold text-slate-500">Diniyah</span>
                                                        <span class="mt-1 inline-block px-1.5 py-0.5 rounded bg-slate-100 text-[#13294b] text-[9px] font-bold">Terstruktur</span>
                                                    </div>
                                                </div>

                                                <div class="rounded-xl bg-white border border-emerald-100 p-3 space-y-2.5">
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-[10px] font-bold text-slate-800">Grafik Monitoring Aktivitas Asrama</span>
                                                        <span class="text-[9px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Aktual</span>
                                                    </div>
                                                    <div class="flex items-end gap-2 h-20 pt-2 px-1 border-b border-slate-100">
                                                        <div class="flex-1 bg-emerald-500/85 rounded-t-md h-14"></div>
                                                        <div class="flex-1 bg-teal-500/85 rounded-t-md h-10"></div>
                                                        <div class="flex-1 bg-[#13294b]/80 rounded-t-md h-16"></div>
                                                        <div class="flex-1 bg-emerald-600/85 rounded-t-md h-12"></div>
                                                        <div class="flex-1 bg-emerald-400/85 rounded-t-md h-9"></div>
                                                    </div>
                                                    <div class="flex justify-between text-[8px] font-medium text-slate-400 px-1">
                                                        <span>Belajar</span>
                                                        <span>Muhadhoroh</span>
                                                        <span>Hafalan</span>
                                                        <span>Olahraga</span>
                                                        <span>Kebersihan</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Laptop Base / Hinge --}}
                            <div class="mx-auto w-[104%] -ml-[2%] h-3.5 sm:h-4 rounded-b-2xl bg-gradient-to-b from-slate-300 via-slate-200 to-slate-400 shadow-lg flex items-center justify-center">
                                <div class="w-20 h-1 rounded-full bg-slate-500/60"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- C. Tentang Sistem --}}
        <section id="tentang" class="scroll-mt-20 py-16 sm:py-20 bg-white border-t border-emerald-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center" data-reveal>
                    {{-- Left Visual Illustration Card --}}
                    <div class="lg:col-span-5 order-2 lg:order-1">
                        <div class="relative rounded-3xl bg-gradient-to-br from-[#0f223d] via-[#13294b] to-emerald-900 p-7 sm:p-8 text-white shadow-xl overflow-hidden">
                            <div class="pointer-events-none absolute -top-12 -right-12 w-40 h-40 rounded-full bg-emerald-400/20 blur-2xl"></div>
                            <div class="relative space-y-5">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-300">Integrasi Pusat &amp; Asrama</p>
                                    <h3 class="text-xl font-bold mt-1 leading-snug">Ekosistem Digital Pembinaan Anak Asuh</h3>
                                </div>
                                <div class="space-y-3 pt-1">
                                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/10 border border-white/10">
                                        <span class="w-8 h-8 rounded-xl bg-emerald-500/25 text-emerald-300 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </span>
                                        <span class="text-xs sm:text-sm font-medium text-slate-100">Koordinasi langsung bagian pendidikan pusat dan staf asrama</span>
                                    </div>
                                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/10 border border-white/10">
                                        <span class="w-8 h-8 rounded-xl bg-emerald-500/25 text-emerald-300 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </span>
                                        <span class="text-xs sm:text-sm font-medium text-slate-100">Rekam jejak kegiatan harian, hafalan, dan nilai diniyah anak asuh</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Description --}}
                    <div class="lg:col-span-7 order-1 lg:order-2 space-y-5">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
                            Tentang Sistem
                        </span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                            Mengenal Monitoring Ansuh RH
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Monitoring Ansuh RH merupakan sistem informasi berbasis web yang dirancang untuk membantu Yayasan Rumah Harapan dalam mengelola dan memantau data serta perkembangan pendidikan anak asuh secara terpusat. Sistem ini mendukung koordinasi antara bagian pendidikan pusat dan staf asrama dalam mengelola data, mencatat kegiatan, serta melakukan evaluasi pendidikan anak asuh.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-100">
                                <p class="text-xs font-bold text-emerald-800 uppercase tracking-wide">Terintegrasi Multi-Cabang</p>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">Menghubungkan laporan operasional setiap asrama ke pusat secara langsung.</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <p class="text-xs font-bold text-[#13294b] uppercase tracking-wide">Evaluasi Terdokumentasi</p>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">Memudahkan peninjauan perkembangan belajar dan pembinaan anak asuh.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- D. Fitur Unggulan --}}
        <section id="fitur" class="scroll-mt-20 py-16 sm:py-20 bg-emerald-50/50 border-y border-emerald-100/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto space-y-3 mb-12" data-reveal>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
                        Fitur Unggulan
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Solusi Lengkap Pengelolaan Pendidikan Anak Asuh
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600">
                        Empat pilar utama Monitoring Ansuh RH untuk mendukung operasional pendidikan pusat dan asrama cabang.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    {{-- Fitur 1 --}}
                    <article data-reveal class="group bg-white rounded-3xl p-6 border border-emerald-100/90 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center transition-colors duration-300 mb-5">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">
                            Manajemen Data Anak Asuh
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                            Pengelolaan informasi anak asuh dan data asrama secara terstruktur.
                        </p>
                    </article>

                    {{-- Fitur 2 --}}
                    <article data-reveal class="group bg-white rounded-3xl p-6 border border-emerald-100/90 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center transition-colors duration-300 mb-5">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">
                            Monitoring Kegiatan Harian
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                            Pencatatan dan pemantauan aktivitas kegiatan di setiap asrama.
                        </p>
                    </article>

                    {{-- Fitur 3 --}}
                    <article data-reveal class="group bg-white rounded-3xl p-6 border border-emerald-100/90 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center transition-colors duration-300 mb-5">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">
                            Evaluasi Pendidikan Diniyah
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                            Pencatatan dan pemantauan perkembangan hafalan Al-Qur'an, hadis, dan pengetahuan diniyah.
                        </p>
                    </article>

                    {{-- Fitur 4 --}}
                    <article data-reveal class="group bg-white rounded-3xl p-6 border border-emerald-100/90 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center transition-colors duration-300 mb-5">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">
                            Dashboard dan Laporan
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                            Penyajian informasi monitoring dan rekapitulasi data untuk mendukung evaluasi pendidikan.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- E. Manfaat Sistem --}}
        <section id="manfaat" class="scroll-mt-20 py-16 sm:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto space-y-3 mb-12" data-reveal>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
                        Manfaat Sistem
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Nilai Tambah Bagi Yayasan &amp; Asrama
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div data-reveal class="rounded-3xl p-7 bg-gradient-to-br from-emerald-50/90 to-white border border-emerald-100 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold text-sm flex items-center justify-center mb-4 shadow-sm">
                            01
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900">
                            Pengelolaan informasi lebih terpusat.
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                            Seluruh data anak asuh, cabang asrama, dan riwayat pembinaan tersimpan dalam satu platform terintegrasi.
                        </p>
                    </div>

                    <div data-reveal class="rounded-3xl p-7 bg-gradient-to-br from-emerald-50/90 to-white border border-emerald-100 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold text-sm flex items-center justify-center mb-4 shadow-sm">
                            02
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900">
                            Pemantauan kegiatan dan pendidikan lebih mudah.
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                            Aktivitas harian asrama serta perkembangan hafalan dan nilai diniyah dapat dipantau secara langsung dan akurat.
                        </p>
                    </div>

                    <div data-reveal class="rounded-3xl p-7 bg-gradient-to-br from-emerald-50/90 to-white border border-emerald-100 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold text-sm flex items-center justify-center mb-4 shadow-sm">
                            03
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900">
                            Penyajian laporan lebih terstruktur.
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                            Rekapitulasi data monitoring tersaji rapi dan siap mendukung pengambilan keputusan serta evaluasi berkala.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- F. Pengguna Sistem --}}
        <section id="pengguna" class="py-16 sm:py-20 bg-slate-50/80 border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto space-y-3 mb-12" data-reveal>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-slate-200 text-[#13294b] text-xs font-bold uppercase tracking-wider">
                        Pengguna Sistem
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Dirancang Sesuai Peran Pengurus
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600">
                        Setiap aktor memiliki ruang kerja dan hak akses terukur untuk menjaga kelancaran koordinasi.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Admin Pendik --}}
                    <div data-reveal class="bg-white rounded-3xl p-7 border border-emerald-100 shadow-xs hover:border-emerald-300 transition-colors">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900">Admin Pendik</h3>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Mengelola dan memantau data pendidikan pusat.
                        </p>
                    </div>

                    {{-- Staff Cabang --}}
                    <div data-reveal class="bg-white rounded-3xl p-7 border border-emerald-100 shadow-xs hover:border-emerald-300 transition-colors">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-11 h-11 rounded-2xl bg-teal-600 text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900">Staff Cabang</h3>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Menginput data kegiatan dan evaluasi anak asuh.
                        </p>
                    </div>

                    {{-- Manager --}}
                    <div data-reveal class="bg-white rounded-3xl p-7 border border-emerald-100 shadow-xs hover:border-emerald-300 transition-colors">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-11 h-11 rounded-2xl bg-[#13294b] text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900">Manager</h3>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Melihat dashboard dan laporan monitoring.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- G. Call to Action --}}
        <section class="py-16 sm:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div data-reveal class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0f223d] via-[#13294b] to-emerald-800 px-6 py-12 sm:px-12 sm:py-14 text-center text-white shadow-xl">
                    <div class="pointer-events-none absolute -top-20 right-10 w-64 h-64 rounded-full bg-emerald-400/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-20 left-10 w-64 h-64 rounded-full bg-teal-400/15 blur-3xl"></div>

                    <div class="relative max-w-2xl mx-auto space-y-5">
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            Bangun Pemantauan Pendidikan Anak Asuh yang Lebih Terarah.
                        </h2>
                        <p class="text-sm sm:text-base text-emerald-100/90 leading-relaxed">
                            Mulai gunakan Monitoring Ansuh RH untuk mendukung pengelolaan dan pemantauan pendidikan anak asuh Rumah Harapan.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-sm shadow-lg shadow-emerald-950/30 hover:-translate-y-0.5 transition-all duration-200">
                                <span>Login Monitoring Ansuh RH</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- H. Footer --}}
    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="flex items-start sm:items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-emerald-600 via-emerald-500 to-teal-500 flex items-center justify-center text-white shrink-0 shadow-md">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-base font-extrabold text-white tracking-tight">Monitoring Ansuh RH</p>
                        <p class="text-xs font-semibold text-emerald-400">Yayasan Rumah Harapan Pinus Indonesia</p>
                        <p class="text-xs text-slate-400 mt-0.5">Sistem Informasi Pengelolaan dan Pemantauan Anak Asuh</p>
                    </div>
                </div>

                <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-semibold text-slate-300" aria-label="Navigasi Footer">
                    <a href="#beranda" class="hover:text-emerald-400 transition-colors">Beranda</a>
                    <a href="#tentang" class="hover:text-emerald-400 transition-colors">Tentang Sistem</a>
                    <a href="#fitur" class="hover:text-emerald-400 transition-colors">Fitur</a>
                    <a href="#manfaat" class="hover:text-emerald-400 transition-colors">Manfaat</a>
                    <a href="{{ route('login') }}" class="text-emerald-400 hover:text-emerald-300 transition-colors">Login</a>
                </nav>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Monitoring Ansuh RH. Yayasan Rumah Harapan Pinus Indonesia.</p>
                <p>Satu Platform, Pantau Perkembangan Anak Asuh Lebih Terarah.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const navbar = document.getElementById('main-navbar');

            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function () {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
                });

                document.querySelectorAll('.mobile-nav-link').forEach((link) => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        mobileMenuBtn.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            window.addEventListener('scroll', () => {
                if (!navbar) return;
                navbar.classList.toggle('shadow-sm', window.scrollY > 12);
            }, { passive: true });

            // Scrollspy untuk menandai menu navbar sesuai section aktif
            const sectionIds = ['beranda', 'tentang', 'fitur', 'manfaat'];
            const sections = sectionIds
                .map((id) => document.getElementById(id))
                .filter(Boolean);
            const desktopLinks = document.querySelectorAll('#desktop-nav [data-scrollspy]');
            const mobileLinks = document.querySelectorAll('#mobile-menu [data-scrollspy]');
            let activeSectionId = null;
            let lockedSectionId = null;
            let scrollAnimationId = null;
            let scrollTicking = false;

            const setActiveNav = (targetId) => {
                if (!targetId || targetId === activeSectionId) return;
                activeSectionId = targetId;

                desktopLinks.forEach((link) => {
                    const isActive = link.dataset.scrollspy === targetId;
                    link.classList.toggle('bg-emerald-50', isActive);
                    link.classList.toggle('text-emerald-700', isActive);
                    link.classList.toggle('font-bold', isActive);
                    link.classList.toggle('text-slate-600', !isActive);
                    link.classList.toggle('after:scale-x-100', isActive);
                    link.classList.toggle('after:scale-x-0', !isActive);
                    if (isActive) {
                        link.setAttribute('aria-current', 'location');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });

                mobileLinks.forEach((link) => {
                    const isActive = link.dataset.scrollspy === targetId;
                    link.classList.toggle('bg-emerald-50', isActive);
                    link.classList.toggle('text-emerald-700', isActive);
                    link.classList.toggle('font-bold', isActive);
                    link.classList.toggle('text-slate-700', !isActive);
                    if (isActive) {
                        link.setAttribute('aria-current', 'location');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });
            };

            const getScrollTop = () => window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;

            const updateScrollspy = () => {
                scrollTicking = false;
                if (sections.length === 0) return;

                if (lockedSectionId) {
                    setActiveNav(lockedSectionId);
                    return;
                }

                const scrollTop = getScrollTop();
                if (scrollTop <= 10) {
                    setActiveNav(sections[0].id);
                    return;
                }

                const atBottom = (window.innerHeight + scrollTop) >= (document.documentElement.scrollHeight - 8);
                if (atBottom) {
                    setActiveNav(sections[sections.length - 1].id);
                    return;
                }

                const navHeight = navbar ? navbar.offsetHeight : 80;
                const activationOffset = Math.max(navHeight + 80, Math.round(window.innerHeight * 0.35));
                let currentId = sections[0].id;

                for (const section of sections) {
                    if (section.getBoundingClientRect().top <= activationOffset) {
                        currentId = section.id;
                    }
                }

                setActiveNav(currentId);
            };

            const cancelSmoothScroll = () => {
                if (scrollAnimationId !== null) {
                    window.cancelAnimationFrame(scrollAnimationId);
                    scrollAnimationId = null;
                }
                lockedSectionId = null;
            };

            const smoothScrollTo = (targetEl, targetId) => {
                cancelSmoothScroll();

                const startY = getScrollTop();
                const navHeight = navbar ? navbar.offsetHeight : 80;
                const maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
                const rawTargetY = targetId === 'beranda'
                    ? 0
                    : targetEl.getBoundingClientRect().top + startY - navHeight;
                const destY = Math.min(maxScroll, Math.max(0, Math.round(rawTargetY)));
                const distance = destY - startY;

                if (sectionIds.includes(targetId)) {
                    lockedSectionId = targetId;
                    setActiveNav(targetId);
                }

                if (Math.abs(distance) < 2) {
                    lockedSectionId = null;
                    updateScrollspy();
                    return;
                }

                const duration = Math.min(750, Math.max(380, Math.abs(distance) * 0.45));
                const startTime = performance.now();

                const step = (now) => {
                    const elapsed = now - startTime;
                    const progress = Math.min(1, elapsed / duration);
                    const eased = 1 - Math.pow(1 - progress, 3);

                    window.scrollTo({
                        top: Math.round(startY + (distance * eased)),
                        behavior: 'instant',
                    });

                    if (progress < 1) {
                        scrollAnimationId = window.requestAnimationFrame(step);
                    } else {
                        scrollAnimationId = null;
                        lockedSectionId = null;
                        updateScrollspy();
                    }
                };

                scrollAnimationId = window.requestAnimationFrame(step);
            };

            const onScrollOrResize = () => {
                if (!scrollTicking) {
                    scrollTicking = true;
                    window.requestAnimationFrame(updateScrollspy);
                }
            };

            document.querySelectorAll('a[href^="#"]').forEach((link) => {
                link.addEventListener('click', (event) => {
                    const href = link.getAttribute('href');
                    if (!href || href === '#') return;

                    const targetId = href.slice(1);
                    const targetEl = document.getElementById(targetId);
                    if (!targetEl) return;

                    event.preventDefault();
                    smoothScrollTo(targetEl, targetId);

                    if (window.history && typeof window.history.replaceState === 'function') {
                        window.history.replaceState(null, '', href);
                    }
                });
            });

            window.addEventListener('wheel', cancelSmoothScroll, { passive: true });
            window.addEventListener('touchstart', cancelSmoothScroll, { passive: true });
            window.addEventListener('scroll', onScrollOrResize, { passive: true });
            window.addEventListener('resize', onScrollOrResize, { passive: true });
            updateScrollspy();

            const revealItems = document.querySelectorAll('[data-reveal]');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                revealItems.forEach((el) => observer.observe(el));
            } else {
                revealItems.forEach((el) => el.classList.add('is-visible'));
            }
        });
    </script>
</body>
</html>
