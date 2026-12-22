{{-- BAGIAN: PENGURUS PUSAT - Dashboard Analitik & Ringkasan Pusat --}}
@extends('shared.pusat.layout.app')

@section('title', 'Dashboard Analitik Pusat')
@section('header_title', 'Dashboard Pusat')

@section('content')
<div class="space-y-6">

    {{-- Banner Hero Pengurus Pusat --}}
    <div class="relative overflow-hidden rounded-3xl p-5 sm:p-8 lg:p-10 text-white shadow-xl"
         style="background: radial-gradient(ellipse 40% 70% at 80% 50%, rgba(217,119,6,.25) 0%, transparent 65%), linear-gradient(135deg, #064e3b 0%, #056a4c 55%, #044a3f 100%);">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4 sm:gap-5">
            <div class="flex-1 min-w-0">
                <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/10 border border-white/20 text-[11px] sm:text-xs font-semibold text-emerald-100 mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                    <span>Monitoring Nasional &bull; {{ $dashboardData['total_cabang_aktif'] }} Cabang Aktif</span>
                </div>
                <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight text-white mb-2 leading-snug">
                    Monitoring Operasional Multi-Cabang
                </h1>
                <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed max-w-2xl">
                    Pantau kinerja seluruh cabang Yayasan Rumah Harapan secara agregat, bandingkan aktivitas kegiatan harian, evaluasi capaian kurikulum diniyah, dan lakukan tindak lanjut santri.
                </p>
            </div>

            {{-- Filter KKM --}}
            <form method="GET" action="{{ route('pusat.dashboard') }}" class="w-full md:w-auto flex items-center justify-between md:justify-start gap-2.5 bg-white/10 backdrop-blur-xs p-2.5 rounded-2xl border border-white/20 shrink-0">
                @if(!empty($activityMonitoring['filters']['asrama_id']))
                    <input type="hidden" name="asrama_id" value="{{ $activityMonitoring['filters']['asrama_id'] }}">
                @endif
                <input type="hidden" name="periode" value="{{ $activityMonitoring['filters']['periode'] }}">
                <input type="hidden" name="tanggal" value="{{ $activityMonitoring['filters']['tanggal'] }}">
                <input type="hidden" name="tanggal_mulai" value="{{ $activityMonitoring['filters']['tanggal_mulai'] }}">
                <input type="hidden" name="tanggal_selesai" value="{{ $activityMonitoring['filters']['tanggal_selesai'] }}">
                @if(!empty($activityMonitoring['filters']['kategori']))
                    <input type="hidden" name="kategori" value="{{ $activityMonitoring['filters']['kategori'] }}">
                @endif
                <label for="kkm" class="text-xs font-medium text-emerald-100 whitespace-nowrap pl-1">Batas KKM:</label>
                <div class="flex items-center gap-2">
                    <input type="number" step="0.5" min="0" max="100" name="kkm" id="kkm" value="{{ $kkm }}"
                           class="w-16 h-9 px-2.5 bg-white text-slate-800 font-bold text-xs rounded-xl focus:ring-2 focus:ring-orange-400 outline-none text-center">
                    <button type="submit" class="h-9 px-3.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-xs rounded-xl shadow-xs transition-colors cursor-pointer whitespace-nowrap">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Kartu Ringkasan Statistik Nasional --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        {{-- Total Cabang --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Cabang</span>
                    <span class="text-2xl font-bold text-slate-900">{{ number_format($dashboardData['total_cabang']) }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                <span>{{ $dashboardData['total_cabang_aktif'] }} status aktif</span>
                @if(auth()->user()?->isAdminPusat())
                    <a href="{{ route('pusat.kelola-cabang.index') }}" class="font-semibold text-emerald-700 hover:underline">Kelola &rarr;</a>
                @else
                    <a href="{{ route('asrama.index') }}" class="font-semibold text-emerald-700 hover:underline">Lihat &rarr;</a>
                @endif
            </div>
        </div>

        {{-- Total Kegiatan Harian --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Kegiatan</span>
                    <span class="text-2xl font-bold text-slate-900">{{ number_format($dashboardData['total_kegiatan']) }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                <span>Seluruh cabang terdaftar</span>
                <a href="{{ route('pusat.monitoring-kegiatan.index') }}" class="font-semibold text-emerald-700 hover:underline">Lihat &rarr;</a>
            </div>
        </div>

        {{-- Rata-Rata Nilai Diniyah --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Rata-rata Diniyah</span>
                    <span class="text-2xl font-bold text-slate-900">{{ $dashboardData['rata_rata_diniyah'] }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                <span>Skala 0 - 100</span>
                <a href="{{ route('pusat.monitoring-diniyah.index') }}" class="font-semibold text-emerald-700 hover:underline">Detail &rarr;</a>
            </div>
        </div>

        {{-- Santri di Bawah KKM --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Santri &lt; KKM ({{ $kkm }})</span>
                    <span class="text-2xl font-bold {{ $dashboardData['jumlah_santri_kurang'] > 0 ? 'text-amber-600' : 'text-slate-900' }}">
                        {{ number_format($dashboardData['jumlah_santri_kurang']) }}
                    </span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                <span>Perlu evaluasi pusat</span>
                <a href="{{ route('pusat.evaluasi-diniyah.index', ['kkm' => $kkm]) }}" class="font-semibold text-amber-700 hover:underline">Evaluasi &rarr;</a>
            </div>
        </div>
    </div>

    {{-- Monitoring Aktivitas Kegiatan Asrama --}}
    @php
        $monFilters = $activityMonitoring['filters'];
        $monSummary = $activityMonitoring['summary'];
        $monChart = $activityMonitoring['chart'];
        $monLabelCount = max(1, count($monChart['labels']));
        $monCategoryCount = max(1, count($activityMonitoring['chart_categories']));
        $chartMinWidth = match ($monChart['mode']) {
            'all_range' => max(680, $monLabelCount * max(130, $monCategoryCount * 24)),
            'single_asrama' => max(540, $monLabelCount * 105),
            default => max(640, $monLabelCount * 96),
        };
    @endphp
    <div id="monitoring-aktivitas-asrama" class="bg-white rounded-3xl p-5 sm:p-6 border border-emerald-100/90 shadow-xs space-y-5">
        {{-- Header & Scope --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-base font-bold text-slate-900">Monitoring Aktivitas Kegiatan Asrama</h3>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $activityMonitoring['selected_asrama'] ? $activityMonitoring['selected_asrama']['nama_asrama'] : $monSummary['total_asrama'] . ' Asrama' }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                        {{ $activityMonitoring['periode_text'] }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    @if($monChart['mode'] === 'single_asrama')
                        Distribusi jumlah kegiatan per kategori di {{ $activityMonitoring['selected_asrama']['nama_asrama'] }}.
                    @elseif($monChart['mode'] === 'all_range')
                        Perbandingan jumlah kegiatan setiap kategori antar asrama pada rentang tanggal terpilih.
                    @else
                        Jumlah dan komposisi kategori kegiatan yang dilaporkan setiap asrama pada tanggal terpilih.
                    @endif
                    <span class="text-slate-400">Status kirim dihitung min. 1 kegiatan/hari tanpa dipengaruhi filter kategori.</span>
                </p>
            </div>
            <a href="{{ route('pusat.monitoring-kegiatan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:text-emerald-800 self-start lg:self-auto shrink-0">
                <span>Buka Log Lengkap</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>

        {{-- Filter Terintegrasi --}}
        <form id="form-monitoring-aktivitas" method="GET" action="{{ route('pusat.dashboard') }}#monitoring-aktivitas-asrama"
              class="bg-slate-50/90 rounded-2xl p-3.5 sm:p-4 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <input type="hidden" name="kkm" value="{{ $kkm }}">

            {{-- Filter Asrama --}}
            <div class="lg:col-span-3">
                <label for="filter-asrama" class="block text-[11px] font-semibold text-slate-600 mb-1">Asrama</label>
                <select id="filter-asrama" name="asrama_id"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-none">
                    <option value="">Seluruh Asrama</option>
                    @foreach($asramas as $cabang)
                        <option value="{{ $cabang->id }}" @selected((int) $monFilters['asrama_id'] === (int) $cabang->id)>
                            {{ $cabang->nama_asrama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Periode --}}
            <div class="lg:col-span-2">
                <label for="filter-periode" class="block text-[11px] font-semibold text-slate-600 mb-1">Periode</label>
                <select id="filter-periode" name="periode"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-none">
                    <option value="satu_hari" @selected($monFilters['periode'] === 'satu_hari')>Satu Hari</option>
                    <option value="7_hari" @selected($monFilters['periode'] === '7_hari')>7 Hari Terakhir</option>
                    <option value="30_hari" @selected($monFilters['periode'] === '30_hari')>30 Hari Terakhir</option>
                    <option value="bulan_ini" @selected($monFilters['periode'] === 'bulan_ini')>Bulan Ini</option>
                    <option value="rentang" @selected($monFilters['periode'] === 'rentang')>Rentang Tanggal</option>
                </select>
            </div>

            {{-- Filter Tanggal Tunggal --}}
            <div id="wrap-filter-tanggal" class="lg:col-span-2 {{ $monFilters['periode'] === 'satu_hari' ? '' : 'hidden' }}">
                <label for="filter-tanggal" class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal</label>
                <input type="date" id="filter-tanggal" name="tanggal" value="{{ $monFilters['tanggal'] }}"
                       class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>

            {{-- Filter Rentang Tanggal --}}
            <div id="wrap-filter-rentang" class="sm:col-span-2 lg:col-span-3 {{ $monFilters['periode'] === 'rentang' ? 'grid grid-cols-1 sm:grid-cols-2 gap-2' : 'hidden' }}">
                <div>
                    <label for="filter-tanggal-mulai" class="block text-[11px] font-semibold text-slate-600 mb-1">Dari</label>
                    <input type="date" id="filter-tanggal-mulai" name="tanggal_mulai" value="{{ $monFilters['tanggal_mulai'] }}"
                           class="w-full h-10 px-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
                <div>
                    <label for="filter-tanggal-selesai" class="block text-[11px] font-semibold text-slate-600 mb-1">Sampai</label>
                    <input type="date" id="filter-tanggal-selesai" name="tanggal_selesai" value="{{ $monFilters['tanggal_selesai'] }}"
                           class="w-full h-10 px-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
            </div>

            {{-- Info Periode Preset --}}
            <div id="wrap-filter-preset-info" class="lg:col-span-2 {{ in_array($monFilters['periode'], ['7_hari', '30_hari', 'bulan_ini'], true) ? '' : 'hidden' }}">
                <span class="block text-[11px] font-semibold text-slate-600 mb-1">Cakupan Hari</span>
                <div class="h-10 px-3 flex items-center bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-600 truncate">
                    {{ $activityMonitoring['period_days_count'] }} hari ({{ $activityMonitoring['periode_text'] }})
                </div>
            </div>

            {{-- Filter Kategori --}}
            <div class="lg:col-span-3">
                <label for="filter-kategori" class="block text-[11px] font-semibold text-slate-600 mb-1">Kategori Kegiatan</label>
                <select id="filter-kategori" name="kategori"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($activityMonitoring['all_categories'] as $cat)
                        <option value="{{ $cat['kode'] }}" @selected($monFilters['kategori'] === $cat['kode'])>
                            {{ $cat['nama'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol Aksi Filter --}}
            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit"
                        class="h-10 flex-1 px-3.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-xs transition-colors cursor-pointer">
                    Terapkan
                </button>
                <a href="{{ route('pusat.dashboard', ['kkm' => $kkm]) }}#monitoring-aktivitas-asrama"
                   class="px-3 py-2 bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-xs font-semibold rounded-xl transition-colors">
                    Reset
                </a>
            </div>
        </form>

        @if($activityMonitoring['period_truncated'])
            <div class="px-3.5 py-2.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                </svg>
                <span>Rentang tanggal melebihi 90 hari; tampilan otomatis dibatasi 90 hari sejak tanggal mulai agar evaluasi tetap optimal.</span>
            </div>
        @endif

        {{-- Ringkasan Pelaporan Asrama --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="rounded-2xl p-4 bg-emerald-50/70 border border-emerald-200/80 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-emerald-700">Asrama Sudah Mengirim</p>
                    <p class="text-2xl font-extrabold text-emerald-800 mt-0.5">{{ $monSummary['sudah_mengirim'] }}</p>
                    <p class="text-[11px] text-emerald-700/80 mt-0.5">
                        dari {{ $monSummary['total_asrama'] }} asrama ({{ $activityMonitoring['is_single_day'] ? 'hari terpilih' : 'lengkap semua hari' }})
                    </p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="rounded-2xl p-4 bg-rose-50/80 border border-rose-200/80 flex items-center justify-between gap-3 {{ !empty($activityMonitoring['unreported_list']) ? 'cursor-pointer hover:border-rose-300 transition-colors' : '' }}"
                 @if(!empty($activityMonitoring['unreported_list'])) onclick="window.openUnreportedModal?.()" @endif>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-rose-700">Asrama Belum Mengirim</p>
                    <p class="text-2xl font-extrabold text-rose-700 mt-0.5">{{ $monSummary['belum_mengirim'] }}</p>
                    <p class="text-[11px] text-rose-700/80 mt-0.5">
                        @if($activityMonitoring['is_single_day'])
                            belum ada laporan pada tanggal ini
                        @else
                            {{ $monSummary['belum_sama_sekali'] }} nihil &bull; {{ $monSummary['belum_lengkap'] }} belum lengkap
                        @endif
                    </p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="rounded-2xl p-4 bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-600">Total Kegiatan</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $monSummary['total_kegiatan'] }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        {{ $monFilters['kategori'] !== '' ? 'Terfilter kategori terpilih' : 'Seluruh kategori pada periode' }}
                    </p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Legenda Warna Kategori & Interaksi --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pt-1">
            <div class="flex flex-wrap items-center gap-2">
                @foreach($activityMonitoring['chart_categories'] as $cat)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-50 text-slate-700 border border-slate-200/80">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $cat['color'] }};"></span>
                        <span>{{ $cat['nama'] }}</span>
                    </span>
                @endforeach
                @if($monChart['mode'] !== 'single_asrama')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0"></span>
                        <span>0 &bull; Belum Mengirim</span>
                    </span>
                @endif
            </div>
            <p class="text-[11px] text-slate-500 shrink-0">
                Klik batang grafik untuk melihat rincian kegiatan &amp; foto dokumentasi.
            </p>
        </div>

        {{-- Grafik Dinamis dengan Horizontal Scroll --}}
        <div class="overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-emerald-200">
            <div style="width: max(100%, {{ $chartMinWidth }}px); height: 340px;" class="relative">
                <canvas id="chartKegiatanCabang"></canvas>
            </div>
        </div>

        {{-- Asrama Teraktif per Kategori --}}
        @if(!empty($activityMonitoring['top_by_category']))
            <div class="pt-3 border-t border-slate-100 space-y-2.5">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wide text-slate-700">Asrama Teraktif per Kategori</h4>
                    <span class="text-[11px] text-slate-400">Berdasarkan filter periode aktif</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-2.5">
                    @foreach($activityMonitoring['top_by_category'] as $topCat)
                        <div class="rounded-2xl p-3 bg-slate-50/90 border border-slate-200/80 flex flex-col justify-between gap-1.5">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $topCat['color'] }};"></span>
                                <span class="text-[11px] font-bold text-slate-800 truncate">{{ $topCat['nama'] }}</span>
                            </div>
                            @if($topCat['max_count'] > 0)
                                <p class="text-xs font-semibold text-emerald-700 leading-snug">
                                    {{ implode(', ', $topCat['top_names']) }}
                                </p>
                                <span class="text-[10px] font-medium text-slate-500">{{ $topCat['max_count'] }} kegiatan</span>
                            @else
                                <p class="text-[11px] text-slate-400 italic">Belum ada aktivitas</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Ringkasan Asrama Belum Mengirim + Tombol Detail Data --}}
        <div class="pt-3 border-t border-slate-100 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                <h4 class="text-xs font-bold uppercase tracking-wide text-slate-700">
                    Daftar Asrama yang Belum Mengirim Laporan
                </h4>
                <span class="text-[11px] text-slate-500">
                    Dihitung dari kelengkapan laporan harian ({{ $activityMonitoring['period_days_count'] }} hari)
                </span>
            </div>

            @if(empty($activityMonitoring['unreported_list']))
                <div class="rounded-2xl px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Seluruh asrama telah mengirim minimal 1 kegiatan di setiap hari pada periode ini.</span>
                </div>
            @else
                @php
                    $unreportedCount = count($activityMonitoring['unreported_list']);
                @endphp
                <div class="rounded-2xl p-4 bg-rose-50/70 border border-rose-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 border border-rose-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                {{ $unreportedCount }} Asrama Belum Mengirim Kegiatan
                            </span>
                            <span class="text-xs text-slate-600">
                                pada <strong>{{ $activityMonitoring['periode_text'] }}</strong>
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Klik tombol <strong>Detail Data</strong> untuk melihat daftar nama asrama yang belum mengirim laporan.
                        </p>
                    </div>

                    <button type="button"
                            id="btn-open-unreported-modal"
                            onclick="window.openUnreportedModal?.()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-95 text-white text-xs font-semibold shadow-xs transition-all shrink-0 cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span>Detail Data ({{ $unreportedCount }})</span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- Grafik Rata-Rata Nilai per Cabang & Distribusi Predikat --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Grafik Rata-rata Nilai Diniyah per Cabang --}}
        <div class="lg:col-span-2 bg-white rounded-3xl p-5 sm:p-6 border border-emerald-100/90 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Rata-Rata Capaian Diniyah per Cabang</h3>
                    <p class="text-xs text-slate-500">Perbandingan mutu pembelajaran antar cabang (garis putus-putus = KKM {{ $kkm }})</p>
                </div>
            </div>
            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="chartNilaiCabang"></canvas>
            </div>
        </div>

        {{-- Grafik Distribusi Predikat --}}
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-emerald-100/90 shadow-xs flex flex-col">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-slate-900">Distribusi Predikat Nilai</h3>
                <p class="text-xs text-slate-500">Penyebaran capaian evaluasi santri</p>
            </div>
            <div class="relative flex-1 flex items-center justify-center min-h-[200px]">
                <canvas id="chartDistribusiPredikat"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-[11px]">
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span> Mumtaz (&ge;90): <strong>{{ $dashboardData['distribusi_predikat']['mumtaz'] }}</strong></div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-teal-500"></span> Jayyid Jiddan: <strong>{{ $dashboardData['distribusi_predikat']['jayyid_jiddan'] }}</strong></div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Jayyid: <strong>{{ $dashboardData['distribusi_predikat']['jayyid'] }}</strong></div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Maqbul: <strong>{{ $dashboardData['distribusi_predikat']['maqbul'] }}</strong></div>
                <div class="flex items-center gap-1.5 col-span-2"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Kurang (&lt;60): <strong>{{ $dashboardData['distribusi_predikat']['kurang'] }}</strong></div>
            </div>
        </div>
    </div>

</div>

{{-- Modal Detail Asrama Belum Mengirim Kegiatan --}}
<div id="modal-unreported-asrama" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-3 sm:p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="modal-unreported-title">
    <div class="bg-white rounded-3xl border border-rose-100 shadow-2xl w-full max-w-3xl max-h-[88vh] flex flex-col overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3 bg-gradient-to-r from-rose-50/60 via-white to-white">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 id="modal-unreported-title" class="text-base font-bold text-slate-900">
                        Asrama Belum Mengirim Kegiatan
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 border border-rose-200">
                        {{ count($activityMonitoring['unreported_list']) }} Asrama
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Periode {{ $activityMonitoring['periode_text'] }} ({{ $activityMonitoring['period_days_count'] }} hari) &bull; Minimal 1 kegiatan per hari.
                </p>
            </div>
            <button type="button" id="close-modal-unreported"
                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
                    aria-label="Tutup modal">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @if(!empty($activityMonitoring['unreported_list']))
        <div class="px-5 sm:px-6 py-3 border-b border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center gap-2.5">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                       id="search-unreported-asrama"
                       placeholder="Cari nama asrama atau wilayah..."
                       class="w-full h-9 pl-9 pr-3 text-xs bg-white border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            @if(!$activityMonitoring['is_single_day'])
            <select id="filter-unreported-status"
                    class="h-9 px-3 text-xs bg-white border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                <option value="all">Semua Status ({{ count($activityMonitoring['unreported_list']) }})</option>
                <option value="zero">Belum Mengirim Sama Sekali ({{ $monSummary['belum_sama_sekali'] }})</option>
                <option value="partial">Belum Lengkap ({{ $monSummary['belum_lengkap'] }})</option>
            </select>
            @endif
        </div>
        @endif

        <div id="modal-unreported-body" class="p-4 sm:p-6 overflow-y-auto space-y-2.5 scrollbar-thin scrollbar-thumb-emerald-200">
            @forelse($activityMonitoring['unreported_list'] as $idx => $unrep)
                <div class="unreported-row rounded-2xl p-3.5 bg-rose-50/40 border border-rose-200/70 space-y-2"
                     data-name="{{ strtolower($unrep['nama_asrama'] . ' ' . ($unrep['wilayah'] ?? '')) }}"
                     data-zero="{{ $unrep['is_zero'] ? '1' : '0' }}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-6 h-6 rounded-lg bg-rose-100 text-rose-700 text-[11px] font-bold flex items-center justify-center shrink-0">
                                {{ $idx + 1 }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $unrep['nama_asrama'] }}</p>
                                <p class="text-[11px] text-slate-500">{{ $unrep['wilayah'] ?? '-' }}</p>
                            </div>
                        </div>

                        @if($unrep['is_zero'])
                            <span class="self-start sm:self-auto shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 border border-rose-300">
                                Belum Mengirim
                            </span>
                        @else
                            <span class="self-start sm:self-auto shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                {{ $unrep['reported_days'] }}/{{ $unrep['total_days'] }} Hari Terlapor
                            </span>
                        @endif
                    </div>

                    @if(!$activityMonitoring['is_single_day'] && !empty($unrep['missing_dates']))
                        @php
                            $maxVisibleDates = 8;
                            $extraDatesCount = count($unrep['missing_dates']) - $maxVisibleDates;
                        @endphp
                        <div class="pl-0 sm:pl-8 space-y-1">
                            <p class="text-[11px] font-medium text-rose-700">
                                Tanggal belum dilaporkan ({{ $unrep['missing_count'] }} hari):
                            </p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(array_slice($unrep['missing_dates'], 0, $maxVisibleDates) as $mDate)
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-rose-200 text-[10px] font-medium text-rose-700">
                                        {{ $mDate }}
                                    </span>
                                @endforeach
                                @if($extraDatesCount > 0)
                                    <span class="hidden missing-extra-{{ $unrep['asrama_id'] }} flex-wrap gap-1.5">
                                        @foreach(array_slice($unrep['missing_dates'], $maxVisibleDates) as $mDate)
                                            <span class="px-2 py-0.5 rounded-md bg-white border border-rose-200 text-[10px] font-medium text-rose-700">
                                                {{ $mDate }}
                                            </span>
                                        @endforeach
                                    </span>
                                    <button type="button"
                                            data-target="missing-extra-{{ $unrep['asrama_id'] }}"
                                            data-extra="{{ $extraDatesCount }}"
                                            class="toggle-missing-dates px-2 py-0.5 rounded-md bg-rose-100 hover:bg-rose-200 text-[10px] font-semibold text-rose-700 transition-colors cursor-pointer">
                                        +{{ $extraDatesCount }} tanggal lain
                                    </button>
                                @endif
                            </div>
                        </div>
                    @elseif($activityMonitoring['is_single_day'])
                        <p class="pl-0 sm:pl-8 text-[11px] text-rose-700">
                            Belum ada kegiatan tercatat pada {{ $activityMonitoring['periode_text'] }}.
                        </p>
                    @endif
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-500">
                    Seluruh asrama sudah mengirim kegiatan pada periode ini.
                </div>
            @endforelse
            <p id="unreported-empty-search" class="hidden py-6 text-center text-xs text-slate-500">
                Tidak ada asrama yang cocok dengan kata kunci atau filter tersebut.
            </p>
        </div>
    </div>
</div>

{{-- Modal Detail Aktivitas & Dokumentasi Foto --}}
<div id="modal-detail-kegiatan" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="modal-detail-title">
    <div class="bg-white rounded-3xl border border-emerald-100 shadow-2xl w-full max-w-3xl max-h-[88vh] flex flex-col overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h3 id="modal-detail-title" class="text-base font-bold text-slate-900 truncate">Rincian Aktivitas Kegiatan</h3>
                <p id="modal-detail-subtitle" class="text-xs text-slate-500 mt-0.5">Memuat informasi kegiatan...</p>
            </div>
            <button type="button" id="close-modal-detail"
                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors shrink-0"
                    aria-label="Tutup modal">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div id="modal-detail-body" class="p-5 sm:p-6 overflow-y-auto space-y-4 scrollbar-thin scrollbar-thumb-emerald-200">
        </div>
    </div>
</div>

{{-- Lightbox Foto Dokumentasi --}}
<div id="dashboard-photo-lightbox" class="hidden fixed inset-0 z-[60] bg-black/95 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Pratinjau Foto Dokumentasi">
    <button type="button" id="lightbox-close-btn"
            class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition-colors"
            aria-label="Tutup pratinjau">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <button type="button" id="lightbox-prev-btn"
            class="hidden absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition-colors"
            aria-label="Foto sebelumnya">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    <div class="max-w-4xl max-h-[85vh] flex flex-col items-center gap-3">
        <img id="lightbox-image" src="" alt="Dokumentasi kegiatan" class="max-w-full max-h-[75vh] rounded-2xl object-contain shadow-2xl">
        <div class="flex items-center gap-3 text-xs text-white/90">
            <span id="lightbox-caption" class="font-medium"></span>
            <span id="lightbox-counter" class="px-2 py-0.5 rounded-full bg-white/15"></span>
            <a id="lightbox-download" href="#" download class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors">
                Unduh
            </a>
        </div>
    </div>

    <button type="button" id="lightbox-next-btn"
            class="hidden absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition-colors"
            aria-label="Foto berikutnya">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
    </button>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($dashboardData['cabang_labels']);
    const rataNilai = @json($dashboardData['cabang_rata_nilai']);
    const kkm = {{ $kkm }};

    const monitoringChartData = @json($activityMonitoring['chart']);
    const monitoringFilters = @json($activityMonitoring['filters']);
    const detailEndpoint = @json(route('pusat.dashboard.kegiatan-detail'));

    const isDark = document.documentElement.classList.contains('dark');
    const tickColor = isDark ? '#cbd5e1' : '#475569';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(226, 232, 240, 0.6)';
    const doughnutBorder = isDark ? '#13221c' : '#ffffff';

    // Toggle input tanggal / rentang pada form filter & auto-submit agar langsung berubah pada klik pertama
    const activityFilterForm = document.getElementById('form-monitoring-aktivitas');
    const asramaFilterSelect = document.getElementById('filter-asrama');
    const kategoriFilterSelect = document.getElementById('filter-kategori');
    const periodeSelect = document.getElementById('filter-periode');
    const tanggalInput = document.getElementById('filter-tanggal');
    const tanggalMulaiInput = document.getElementById('filter-tanggal-mulai');
    const tanggalSelesaiInput = document.getElementById('filter-tanggal-selesai');
    const wrapTanggal = document.getElementById('wrap-filter-tanggal');
    const wrapRentang = document.getElementById('wrap-filter-rentang');
    const wrapPresetInfo = document.getElementById('wrap-filter-preset-info');

    asramaFilterSelect?.addEventListener('change', () => activityFilterForm?.submit());
    kategoriFilterSelect?.addEventListener('change', () => activityFilterForm?.submit());
    tanggalInput?.addEventListener('change', () => {
        if (tanggalInput.value) {
            activityFilterForm?.submit();
        }
    });
    const submitRentangIfComplete = () => {
        if (periodeSelect?.value === 'rentang' && tanggalMulaiInput?.value && tanggalSelesaiInput?.value) {
            activityFilterForm?.submit();
        }
    };
    tanggalMulaiInput?.addEventListener('change', submitRentangIfComplete);
    tanggalSelesaiInput?.addEventListener('change', submitRentangIfComplete);

    if (periodeSelect) {
        const syncPeriodVisibility = () => {
            const val = periodeSelect.value;
            wrapTanggal?.classList.toggle('hidden', val !== 'satu_hari');
            if (wrapRentang) {
                wrapRentang.classList.toggle('hidden', val !== 'rentang');
                wrapRentang.classList.toggle('grid', val === 'rentang');
                wrapRentang.classList.toggle('grid-cols-1', val === 'rentang');
                wrapRentang.classList.toggle('sm:grid-cols-2', val === 'rentang');
                wrapRentang.classList.toggle('gap-2', val === 'rentang');
            }
            wrapPresetInfo?.classList.toggle('hidden', !['7_hari', '30_hari', 'bulan_ini'].includes(val));
            if (val !== 'rentang') {
                activityFilterForm?.submit();
            }
        };
        periodeSelect.addEventListener('change', syncPeriodVisibility);
    }

    // Toggle tanggal belum dilaporkan yang banyak
    document.querySelectorAll('.toggle-missing-dates').forEach((btn) => {
        btn.addEventListener('click', function () {
            const targetClass = this.dataset.target;
            const extraCount = this.dataset.extra || '';
            const extraEl = targetClass ? document.querySelector('.' + targetClass) : null;
            if (!extraEl) return;
            const isHidden = extraEl.classList.contains('hidden');
            extraEl.classList.toggle('hidden', !isHidden);
            extraEl.classList.toggle('flex', isHidden);
            this.textContent = isHidden ? 'Sembunyikan' : '+' + extraCount + ' tanggal lain';
        });
    });

    // Helper aman anti-XSS
    const escapeHtml = (value) => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    // State modal & lightbox
    const modalDetail = document.getElementById('modal-detail-kegiatan');
    const modalTitle = document.getElementById('modal-detail-title');
    const modalSubtitle = document.getElementById('modal-detail-subtitle');
    const modalBody = document.getElementById('modal-detail-body');
    const closeModalBtn = document.getElementById('close-modal-detail');

    const lightboxEl = document.getElementById('dashboard-photo-lightbox');
    const lightboxImg = document.getElementById('lightbox-image');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxCounter = document.getElementById('lightbox-counter');
    const lightboxDownload = document.getElementById('lightbox-download');
    const lightboxPrev = document.getElementById('lightbox-prev-btn');
    const lightboxNext = document.getElementById('lightbox-next-btn');
    const lightboxClose = document.getElementById('lightbox-close-btn');

    let currentPhotos = [];
    let currentPhotoIdx = 0;

    const renderLightboxPhoto = () => {
        if (!currentPhotos.length || !lightboxImg) return;
        const item = currentPhotos[currentPhotoIdx];
        lightboxImg.src = item.url;
        lightboxImg.alt = item.nama || 'Dokumentasi kegiatan';
        if (lightboxCaption) lightboxCaption.textContent = item.nama || 'Dokumentasi';
        if (lightboxCounter) lightboxCounter.textContent = `${currentPhotoIdx + 1} / ${currentPhotos.length}`;
        if (lightboxDownload) {
            lightboxDownload.href = item.url;
            lightboxDownload.setAttribute('download', item.nama || 'dokumentasi.jpg');
        }
        const multi = currentPhotos.length > 1;
        lightboxPrev?.classList.toggle('hidden', !multi);
        lightboxNext?.classList.toggle('hidden', !multi);
    };

    const openLightbox = (photos, startIndex = 0) => {
        if (!Array.isArray(photos) || !photos.length || !lightboxEl) return;
        currentPhotos = photos;
        currentPhotoIdx = Math.max(0, Math.min(startIndex, photos.length - 1));
        renderLightboxPhoto();
        lightboxEl.classList.remove('hidden');
    };

    const closeLightbox = () => {
        lightboxEl?.classList.add('hidden');
        if (lightboxImg) lightboxImg.src = '';
    };

    lightboxClose?.addEventListener('click', closeLightbox);
    lightboxPrev?.addEventListener('click', () => {
        if (!currentPhotos.length) return;
        currentPhotoIdx = (currentPhotoIdx - 1 + currentPhotos.length) % currentPhotos.length;
        renderLightboxPhoto();
    });
    lightboxNext?.addEventListener('click', () => {
        if (!currentPhotos.length) return;
        currentPhotoIdx = (currentPhotoIdx + 1) % currentPhotos.length;
        renderLightboxPhoto();
    });
    lightboxEl?.addEventListener('click', (e) => {
        if (e.target === lightboxEl) closeLightbox();
    });

    const closeDetailModal = () => {
        modalDetail?.classList.add('hidden');
    };
    closeModalBtn?.addEventListener('click', closeDetailModal);
    modalDetail?.addEventListener('click', (e) => {
        if (e.target === modalDetail) closeDetailModal();
    });

    // Modal Detail Asrama Belum Mengirim
    const modalUnreported = document.getElementById('modal-unreported-asrama');
    const closeUnreportedBtn = document.getElementById('close-modal-unreported');
    const searchUnreportedInput = document.getElementById('search-unreported-asrama');
    const filterUnreportedSelect = document.getElementById('filter-unreported-status');
    const emptyUnreportedMsg = document.getElementById('unreported-empty-search');

    const filterUnreportedRows = () => {
        const keyword = (searchUnreportedInput?.value || '').trim().toLowerCase();
        const statusVal = filterUnreportedSelect?.value || 'all';
        let visibleCount = 0;

        document.querySelectorAll('#modal-unreported-body .unreported-row').forEach((row) => {
            const name = row.dataset.name || '';
            const isZero = row.dataset.zero === '1';
            const matchKeyword = !keyword || name.includes(keyword);
            const matchStatus = statusVal === 'all'
                || (statusVal === 'zero' && isZero)
                || (statusVal === 'partial' && !isZero);
            const show = matchKeyword && matchStatus;
            row.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });

        emptyUnreportedMsg?.classList.toggle('hidden', visibleCount > 0);
    };

    window.openUnreportedModal = () => {
        if (!modalUnreported) return;
        if (searchUnreportedInput) searchUnreportedInput.value = '';
        if (filterUnreportedSelect) filterUnreportedSelect.value = 'all';
        filterUnreportedRows();
        modalUnreported.classList.remove('hidden');
    };

    const closeUnreportedModal = () => {
        modalUnreported?.classList.add('hidden');
    };

    closeUnreportedBtn?.addEventListener('click', closeUnreportedModal);
    modalUnreported?.addEventListener('click', (e) => {
        if (e.target === modalUnreported) closeUnreportedModal();
    });
    searchUnreportedInput?.addEventListener('input', filterUnreportedRows);
    filterUnreportedSelect?.addEventListener('change', filterUnreportedRows);

    document.addEventListener('keydown', (e) => {
        if (!lightboxEl?.classList.contains('hidden')) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') lightboxPrev?.click();
            if (e.key === 'ArrowRight') lightboxNext?.click();
            return;
        }
        if (!modalUnreported?.classList.contains('hidden') && e.key === 'Escape') {
            closeUnreportedModal();
            return;
        }
        if (!modalDetail?.classList.contains('hidden') && e.key === 'Escape') {
            closeDetailModal();
        }
    });

    // Fetch detail kegiatan & buka modal
    const openActivityDetailModal = async (asramaId, kategoriKode = '') => {
        if (!asramaId || !modalDetail || !modalBody) return;

        modalDetail.classList.remove('hidden');
        if (modalTitle) modalTitle.textContent = 'Memuat Rincian Kegiatan...';
        if (modalSubtitle) modalSubtitle.textContent = 'Mohon tunggu sebentar';
        modalBody.innerHTML = `
            <div class="py-12 flex flex-col items-center justify-center gap-3 text-slate-500">
                <div class="w-8 h-8 border-2 border-emerald-500 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-xs font-medium">Mengambil data kegiatan dan dokumentasi foto...</span>
            </div>
        `;

        try {
            const params = new URLSearchParams({
                asrama_id: String(asramaId),
                tanggal_mulai: monitoringFilters.tanggal_mulai,
                tanggal_selesai: monitoringFilters.tanggal_selesai,
            });
            if (kategoriKode) {
                params.set('kategori', kategoriKode);
            }

            const res = await fetch(`${detailEndpoint}?${params.toString()}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const payload = await res.json();
            const info = payload.data;

            if (modalTitle) {
                modalTitle.textContent = `${info.asrama.nama_asrama} (${info.kategori_label})`;
            }
            if (modalSubtitle) {
                modalSubtitle.textContent = `${info.asrama.wilayah} • ${info.periode_label} • ${info.total} kegiatan`;
            }

            if (!info.items || !info.items.length) {
                modalBody.innerHTML = `
                    <div class="py-10 text-center space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Belum Ada Kegiatan Terlapor</p>
                        <p class="text-xs text-slate-500 max-w-md mx-auto">
                            Belum ditemukan laporan kegiatan untuk filter ${escapeHtml(info.kategori_label)} pada periode ${escapeHtml(info.periode_label)}.
                        </p>
                    </div>
                `;
                return;
            }

            window.__dashboardPhotoGalleries = {};

            modalBody.innerHTML = info.items.map((item, idx) => {
                const jamText = item.jam_mulai && item.jam_selesai
                    ? `${escapeHtml(item.jam_mulai)} - ${escapeHtml(item.jam_selesai)}`
                    : (item.jam_mulai ? escapeHtml(item.jam_mulai) : '-');

                const photos = Array.isArray(item.fotos) ? item.fotos : [];
                window.__dashboardPhotoGalleries[idx] = photos;

                const photosHtml = photos.length
                    ? `<div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2">
                        ${photos.map((foto, fIdx) => `
                            <button type="button"
                                    data-gallery-idx="${idx}"
                                    data-photo-idx="${fIdx}"
                                    class="dashboard-photo-thumb group relative aspect-video rounded-xl overflow-hidden border border-slate-200 bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <img src="${escapeHtml(foto.url)}" alt="${escapeHtml(foto.nama)}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200" loading="lazy">
                                <span class="absolute inset-0 bg-black/0 group-hover:bg-black/25 transition-colors flex items-center justify-center text-white text-[10px] font-semibold opacity-0 group-hover:opacity-100">
                                    Perbesar
                                </span>
                            </button>
                        `).join('')}
                       </div>`
                    : `<p class="text-[11px] text-slate-400 italic pt-1">Tidak ada dokumentasi foto yang diunggah.</p>`;

                return `
                    <div class="rounded-2xl border border-slate-200/80 p-4 space-y-2.5 bg-slate-50/50">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">${escapeHtml(item.nama_kegiatan)}</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    ${escapeHtml(item.tanggal)} &bull; ${jamText} &bull; ${Number(item.jumlah_peserta || 0)} santri &bull; Oleh: ${escapeHtml(item.penginput)}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border border-slate-200 bg-white text-slate-700 shrink-0">
                                <span class="w-2 h-2 rounded-full" style="background-color: ${escapeHtml(item.kategori_color)};"></span>
                                ${escapeHtml(item.kategori_label)}
                            </span>
                        </div>
                        ${item.deskripsi ? `<p class="text-xs text-slate-700 leading-relaxed">${escapeHtml(item.deskripsi)}</p>` : ''}
                        ${photosHtml}
                    </div>
                `;
            }).join('');

            modalBody.querySelectorAll('.dashboard-photo-thumb').forEach((btn) => {
                btn.addEventListener('click', function () {
                    const gIdx = Number(this.dataset.galleryIdx);
                    const pIdx = Number(this.dataset.photoIdx);
                    const gallery = window.__dashboardPhotoGalleries?.[gIdx] || [];
                    openLightbox(gallery, pIdx);
                });
            });
        } catch (error) {
            modalBody.innerHTML = `
                <div class="py-10 text-center space-y-2">
                    <p class="text-sm font-bold text-rose-600">Gagal Memuat Rincian Kegiatan</p>
                    <p class="text-xs text-slate-500">Terjadi kesalahan saat mengambil data dari server (${escapeHtml(error.message)}).</p>
                </div>
            `;
        }
    };

    // Plugin label merah "Belum Mengirim" untuk batang bernilai 0
    const belumMengirimPlugin = {
        id: 'belumMengirimLabel',
        afterDatasetsDraw(chart) {
            if (monitoringChartData.mode === 'single_asrama') return;
            const flags = monitoringChartData.unreported_flags || [];
            const { ctx, scales } = chart;
            const xScale = scales.x;
            const yScale = scales.y;
            if (!xScale || !yScale) return;

            ctx.save();
            ctx.font = '700 10px Inter, ui-sans-serif, system-ui, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';

            flags.forEach((isUnreported, idx) => {
                if (!isUnreported) return;
                const xPos = xScale.getPixelForValue(idx);
                const yBase = yScale.getPixelForValue(0);

                // Bar penanda tipis merah di angka 0 agar terlihat jelas
                ctx.fillStyle = 'rgba(239, 68, 68, 0.9)';
                ctx.fillRect(xPos - 14, yBase - 4, 28, 4);

                ctx.fillStyle = isDark ? '#fda4af' : '#dc2626';
                ctx.fillText('Belum Mengirim', xPos, yBase - 8);
            });

            ctx.restore();
        }
    };

    // 1. Chart Monitoring Aktivitas Kegiatan Asrama
    const ctxKegiatan = document.getElementById('chartKegiatanCabang');
    if (ctxKegiatan) {
        const hasDataLabels = Array.isArray(monitoringChartData.labels) && monitoringChartData.labels.length > 0;
        const chartLabels = hasDataLabels ? monitoringChartData.labels : ['Belum ada data'];
        const chartDatasets = hasDataLabels ? monitoringChartData.datasets : [{
            label: 'Kegiatan',
            data: [0],
            backgroundColor: '#94a3b8',
            borderRadius: 6,
        }];

        const monitoringChart = new Chart(ctxKegiatan, {
            type: 'bar',
            plugins: [belumMengirimPlugin],
            data: {
                labels: chartLabels,
                datasets: chartDatasets,
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { top: 20, right: 8, left: 4, bottom: 4 }
                },
                onHover(event, elements) {
                    event.native.target.style.cursor = (elements.length > 0 || monitoringChartData.mode !== 'single_asrama')
                        ? 'pointer'
                        : 'default';
                },
                onClick(event) {
                    const activeElements = monitoringChart.getElementsAtEventForMode(event, 'nearest', { intersect: true }, true);

                    if (monitoringChartData.mode === 'single_asrama') {
                        const targetAsramaId = monitoringChartData.asrama_ids?.[0];
                        if (!targetAsramaId) return;

                        if (activeElements.length > 0) {
                            const idx = activeElements[0].index;
                            const katKode = monitoringChartData.category_kodes?.[idx] || '';
                            openActivityDetailModal(targetAsramaId, katKode);
                            return;
                        }

                        const xIdx = monitoringChart.scales.x?.getValueForPixel(event.x);
                        if (Number.isInteger(xIdx) && xIdx >= 0 && xIdx < (monitoringChartData.category_kodes?.length || 0)) {
                            openActivityDetailModal(targetAsramaId, monitoringChartData.category_kodes[xIdx]);
                        }
                        return;
                    }

                    if (activeElements.length > 0) {
                        const el = activeElements[0];
                        const asramaId = monitoringChartData.asrama_ids?.[el.index];
                        const datasetKode = monitoringChartData.datasets?.[el.datasetIndex]?.kode || monitoringFilters.kategori || '';
                        if (asramaId) {
                            openActivityDetailModal(asramaId, datasetKode);
                        }
                        return;
                    }

                    // Fallback klik kolom (termasuk asrama dengan nilai 0 / Belum Mengirim)
                    const xVal = monitoringChart.scales.x?.getValueForPixel(event.x);
                    if (Number.isInteger(xVal) && xVal >= 0 && xVal < (monitoringChartData.asrama_ids?.length || 0)) {
                        const asramaId = monitoringChartData.asrama_ids[xVal];
                        openActivityDetailModal(asramaId, monitoringFilters.kategori || '');
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: monitoringChartData.stacked ? 'index' : 'nearest',
                        intersect: false,
                        callbacks: {
                            title: (items) => {
                                if (!items.length) return '';
                                const idx = items[0].dataIndex;
                                const baseTitle = items[0].label || '';
                                if (monitoringChartData.mode !== 'single_asrama' && monitoringChartData.unreported_flags?.[idx]) {
                                    return `${baseTitle} — Belum Mengirim`;
                                }
                                return baseTitle;
                            },
                            label: (ctx) => {
                                const val = ctx.parsed.y ?? 0;
                                if (monitoringChartData.mode === 'single_asrama') {
                                    return `${val} kegiatan`;
                                }
                                return `${ctx.dataset.label}: ${val} kegiatan`;
                            },
                            afterBody: (items) => {
                                if (!items.length) return [];
                                const idx = items[0].dataIndex;
                                if (monitoringChartData.mode !== 'single_asrama' && monitoringChartData.stacked) {
                                    const total = items.reduce((sum, it) => sum + (it.parsed.y || 0), 0);
                                    if (monitoringChartData.unreported_flags?.[idx]) {
                                        return ['Status: Belum Mengirim', 'Klik untuk cek detail'];
                                    }
                                    return [`Total: ${total} kegiatan`, 'Klik batang untuk detail & foto'];
                                }
                                return ['Klik batang untuk detail & foto'];
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        stacked: Boolean(monitoringChartData.stacked),
                        beginAtZero: true,
                        suggestedMax: 3,
                        ticks: { precision: 0, color: tickColor, font: { size: 11 } },
                        grid: { color: gridColor }
                    },
                    x: {
                        stacked: Boolean(monitoringChartData.stacked),
                        ticks: {
                            color: (ctx) => {
                                if (monitoringChartData.mode !== 'single_asrama' && monitoringChartData.unreported_flags?.[ctx.index]) {
                                    return isDark ? '#fda4af' : '#dc2626';
                                }
                                return tickColor;
                            },
                            font: (ctx) => ({
                                size: 11,
                                weight: (monitoringChartData.mode !== 'single_asrama' && monitoringChartData.unreported_flags?.[ctx.index]) ? '700' : '500'
                            })
                        },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // 2. Chart Distribusi Predikat
    const ctxDistribusi = document.getElementById('chartDistribusiPredikat');
    if (ctxDistribusi) {
        const predikat = @json($dashboardData['distribusi_predikat']);
        new Chart(ctxDistribusi, {
            type: 'doughnut',
            data: {
                labels: ['Mumtaz (≥90)', 'Jayyid Jiddan (80-89)', 'Jayyid (70-79)', 'Maqbul (60-69)', 'Kurang (<60)'],
                datasets: [{
                    data: [predikat.mumtaz, predikat.jayyid_jiddan, predikat.jayyid, predikat.maqbul, predikat.kurang],
                    backgroundColor: [
                        '#059669',
                        '#14b8a6',
                        '#3b82f6',
                        '#f59e0b',
                        '#ef4444'
                    ],
                    borderWidth: 2,
                    borderColor: doughnutBorder,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '65%'
            }
        });
    }

    // 3. Chart Rata-rata Nilai per Cabang
    const ctxNilai = document.getElementById('chartNilaiCabang');
    if (ctxNilai) {
        new Chart(ctxNilai, {
            type: 'bar',
            data: {
                labels: labels.length ? labels : ['Belum ada cabang'],
                datasets: [
                    {
                        type: 'line',
                        label: 'Garis KKM (' + kkm + ')',
                        data: labels.map(() => kkm),
                        borderColor: '#f97316',
                        borderWidth: 2,
                        borderDash: [6, 4],
                        pointRadius: 0,
                        fill: false
                    },
                    {
                        type: 'bar',
                        label: 'Rata-rata Nilai',
                        data: rataNilai.length ? rataNilai : [0],
                        backgroundColor: rataNilai.map(val => val >= kkm ? 'rgba(16, 185, 129, 0.85)' : 'rgba(239, 68, 68, 0.85)'),
                        borderRadius: 8,
                        borderSkipped: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: tickColor, font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.dataset.label}: ${ctx.parsed.y}`
                        }
                    }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: { color: tickColor, font: { size: 11 } },
                        grid: { color: gridColor }
                    },
                    x: {
                        ticks: { color: tickColor, font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>
@endpush

