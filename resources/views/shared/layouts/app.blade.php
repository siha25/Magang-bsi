<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('Dashboard')) - {{ __('Pendidikan Ansuh | Yayasan Rumah Harapan') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (function() {
            try {
                const currentLocale = '{{ app()->getLocale() }}';
                localStorage.setItem('app_locale', currentLocale);

                const serverTheme = '{{ session("theme", auth()->user()?->theme ?? "") }}';
                const savedTheme = serverTheme || localStorage.getItem('app_theme') || 'light';
                localStorage.setItem('app_theme', savedTheme);
                if (savedTheme === 'dark' || (savedTheme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', var(--font-sans, system-ui, sans-serif);
        }

        #sidebar { transition: transform .3s ease, width .3s ease; }

        @media (min-width: 1024px) {
            #sidebar.is-collapsed { width: 5rem !important; overflow: hidden; }

            /* sembunyikan semua teks */
            #sidebar.is-collapsed span,
            #sidebar.is-collapsed p,
            #sidebar.is-collapsed .uppercase,
            #sidebar.is-collapsed a .flex-col { display: none !important; }

            /* sembunyikan badge divisi & footer */
            #sidebar.is-collapsed > div:nth-child(2),
            #sidebar.is-collapsed > div:last-child { display: none; }

            /* logo dan ikon menu ke tengah */
            #sidebar.is-collapsed > div:first-child { padding: 0; justify-content: center; }
            #sidebar.is-collapsed nav a { justify-content: center; }
        }
    </style>
</head>
<body class="h-full bg-[#f8faf9] text-slate-800 antialiased selection:bg-emerald-500 selection:text-white">

    <div class="min-h-screen flex">

        {{-- Overlay untuk Sidebar Mobile --}}
        <div id="sidebar-overlay"
             onclick="toggleSidebar(false)"
             class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs hidden transition-opacity lg:hidden"
             aria-hidden="true"></div>

        {{-- Komponen Sidebar Navigasi Kiri --}}
        @if(auth()->user()?->isAdminCabang())
            @include('cabang.layout.partials.sidebar')
        @else
            @include('shared.layouts.partials.sidebar')
        @endif

        {{-- Konten Utama Halaman --}}
        <div class="flex-1 flex flex-col min-w-0 min-h-screen overflow-x-hidden">

            {{-- Komponen Navbar Atas --}}
            @if(auth()->user()?->isAdminCabang())
                @include('cabang.layout.partials.navbar')
            @else
                @include('shared.layouts.partials.navbar')
            @endif

            {{-- Area Konten Halaman --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 sm:space-y-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>

            {{-- Footer Aplikasi --}}
            @include('shared.layouts.partials.footer')
        </div>
    </div>

    {{-- Script Interaktivitas Ringan (Vanilla JS) --}}
    <script>
        window.applyChartTheme = function () {
            if (typeof Chart === 'undefined') return;
            const isDark = document.documentElement.classList.contains('dark');
            Chart.defaults.font.family = "'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif";
            Chart.defaults.color = isDark ? '#cbd5e1' : '#475569';
            Chart.defaults.borderColor = isDark ? 'rgba(148, 163, 184, 0.16)' : 'rgba(226, 232, 240, 0.75)';
            if (Chart.defaults.scale && Chart.defaults.scale.grid) {
                Chart.defaults.scale.grid.color = isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(226, 232, 240, 0.6)';
            }
            if (Chart.defaults.plugins && Chart.defaults.plugins.legend && Chart.defaults.plugins.legend.labels) {
                Chart.defaults.plugins.legend.labels.color = isDark ? '#e2e8f0' : '#334155';
            }
        };
        document.addEventListener('DOMContentLoaded', window.applyChartTheme);

        function toggleSidebar(force) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (!sidebar) return;

            if (window.innerWidth >= 1024) {
                // Desktop: kecilkan jadi ikon saja / lebarkan
                const collapse = (typeof force === 'boolean') ? !force : !sidebar.classList.contains('is-collapsed');
                sidebar.classList.toggle('is-collapsed', collapse);
                try { localStorage.setItem('sidebar-collapsed', collapse ? '1' : '0'); } catch (e) {}
            } else {
                // Mobile: panel + overlay
                const open = (typeof force === 'boolean') ? force : sidebar.classList.contains('-translate-x-full');
                sidebar.classList.toggle('-translate-x-full', !open);
                sidebar.classList.toggle('translate-x-0', open);
                overlay.classList.toggle('hidden', !open);
                document.body.classList.toggle('overflow-hidden', open);
            }
        }

        // Ingat kondisi terakhir di desktop
        (function () {
            try {
                if (window.innerWidth >= 1024 && localStorage.getItem('sidebar-collapsed') === '1') {
                    document.getElementById('sidebar')?.classList.add('is-collapsed');
                }
            } catch (e) {}
        })();

        function toggleDropdown(id) {
            const el = document.getElementById(id);
            if (!el) return;
            const isHidden = el.classList.contains('hidden');

            if (id !== 'user-menu') {
                toggleUserMenu(false);
            }
            if (id !== 'notif-menu') {
                document.getElementById('notif-menu')?.classList.add('hidden');
            }

            el.classList.toggle('hidden', !isHidden);
        }

        // Tutup dropdown saat klik di luar area
        document.addEventListener('click', function (e) {
            if (!e.target.closest('#notification-wrapper')) {
                document.getElementById('notif-menu')?.classList.add('hidden');
            }
            const userWrapper = document.getElementById('user-wrapper');
            if (userWrapper && !userWrapper.contains(e.target)) {
                toggleUserMenu(false);
            }
        });

        function toggleUserMenu(force) {
            const menu = document.getElementById('user-menu');
            const btn = document.getElementById('user-btn');
            const chevron = document.getElementById('user-chevron');
            if (!menu) return;

            const isOpen = (typeof force === 'boolean') ? force : menu.classList.contains('hidden');
            if (isOpen) {
                document.getElementById('notif-menu')?.classList.add('hidden');
                menu.classList.remove('hidden');
                chevron?.classList.add('rotate-180');
                btn?.setAttribute('aria-expanded', 'true');
            } else {
                menu.classList.add('hidden');
                chevron?.classList.remove('rotate-180');
                btn?.setAttribute('aria-expanded', 'false');
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                toggleUserMenu(false);
                document.getElementById('notif-menu')?.classList.add('hidden');
            }
        });
    </script>
    @include('shared.layouts.partials.logout-confirm')
</body>
</html>