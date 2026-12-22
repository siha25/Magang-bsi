<?php

// BAGIAN: PENGURUS PUSAT - Service Agregasi Monitoring & Grafik Multi-Cabang

namespace App\Shared\Pusat\Services;

use App\Models\AnakAsuh;
use App\Models\Asrama;
use App\Models\EvaluasiDiniyah;
use App\Models\KategoriKegiatan;
use App\Models\KegiatanHarian;
use App\Shared\Types\EvaluationStatus;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MonitoringService
{
    /**
     * Peta warna tetap untuk kategori bawaan dan palet warna konsisten bagi kategori tambahan.
     *
     * @return array<string, string>
     */
    private const FIXED_CATEGORY_COLORS = [
        'belajar' => '#10b981',
        'olahraga' => '#f97316',
        'muhadhoroh' => '#3b82f6',
        'acara_donatur' => '#8b5cf6',
        'bersih_bersih' => '#14b8a6',
    ];

    /**
     * Palet warna tambahan untuk kategori dinamis di luar kategori bawaan.
     *
     * @var list<string>
     */
    private const DYNAMIC_CATEGORY_PALETTE = [
        '#06b6d4',
        '#ec4899',
        '#eab308',
        '#6366f1',
        '#84cc16',
        '#f43f5e',
        '#0ea5e9',
        '#a855f7',
        '#d97706',
        '#22c55e',
    ];

    /**
     * Ambil seluruh kategori kegiatan dari database beserta warna konsisten.
     *
     * @return array<int, array{kode: string, nama: string, color: string, is_active: bool}>
     */
    public function getDynamicCategoriesWithColors(): array
    {
        $masterCategories = KategoriKegiatan::safeAll();
        $result = [];
        $usedColors = array_values(self::FIXED_CATEGORY_COLORS);

        foreach ($masterCategories as $cat) {
            $kode = (string) $cat->kode;
            $color = self::FIXED_CATEGORY_COLORS[$kode] ?? $this->resolveConsistentCategoryColor($kode, $usedColors);
            if (! in_array($color, $usedColors, true)) {
                $usedColors[] = $color;
            }

            $result[$kode] = [
                'kode' => $kode,
                'nama' => (string) $cat->nama,
                'color' => $color,
                'is_active' => (bool) ($cat->is_active ?? true),
            ];
        }

        // Sertakan kategori historis yang mungkin tercatat pada kegiatan_harian tetapi belum ada di master
        $recordedKodes = KegiatanHarian::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        foreach ($recordedKodes as $kode) {
            $kodeStr = (string) $kode;
            if (isset($result[$kodeStr])) {
                continue;
            }

            $color = self::FIXED_CATEGORY_COLORS[$kodeStr] ?? $this->resolveConsistentCategoryColor($kodeStr, $usedColors);
            if (! in_array($color, $usedColors, true)) {
                $usedColors[] = $color;
            }

            $result[$kodeStr] = [
                'kode' => $kodeStr,
                'nama' => ucfirst(str_replace('_', ' ', $kodeStr)),
                'color' => $color,
                'is_active' => true,
            ];
        }

        uasort($result, static fn (array $a, array $b): int => strcasecmp($a['nama'], $b['nama']));

        return array_values($result);
    }

    /**
     * Tentukan warna konsisten untuk kode kategori dinamis.
     *
     * @param  list<string>  $usedColors
     */
    private function resolveConsistentCategoryColor(string $kode, array $usedColors): string
    {
        $palette = self::DYNAMIC_CATEGORY_PALETTE;
        $hashIndex = abs(crc32($kode)) % count($palette);

        for ($offset = 0; $offset < count($palette); $offset++) {
            $candidate = $palette[($hashIndex + $offset) % count($palette)];
            if (! in_array($candidate, $usedColors, true)) {
                return $candidate;
            }
        }

        return $palette[$hashIndex];
    }

    /**
     * Hitung data Monitoring Aktivitas Kegiatan Asrama dinamis untuk Dashboard Admin Pendik.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getActivityMonitoringData(array $filters = []): array
    {
        $periode = (string) ($filters['periode'] ?? 'satu_hari');
        $allowedPeriods = ['satu_hari', '7_hari', '30_hari', 'bulan_ini', 'rentang'];
        if (! in_array($periode, $allowedPeriods, true)) {
            $periode = 'satu_hari';
        }

        $today = Carbon::today();
        $tanggalInput = $this->parseSafeDate($filters['tanggal'] ?? null, $today);

        if ($periode === 'satu_hari') {
            $start = $tanggalInput->copy()->startOfDay();
            $end = $tanggalInput->copy()->startOfDay();
        } elseif ($periode === '7_hari') {
            $end = $today->copy()->startOfDay();
            $start = $end->copy()->subDays(6);
        } elseif ($periode === '30_hari') {
            $end = $today->copy()->startOfDay();
            $start = $end->copy()->subDays(29);
        } elseif ($periode === 'bulan_ini') {
            $end = $today->copy()->startOfDay();
            $start = $end->copy()->startOfMonth();
        } else {
            $defaultStart = $today->copy()->subDays(6);
            $start = $this->parseSafeDate($filters['tanggal_mulai'] ?? null, $defaultStart)->startOfDay();
            $end = $this->parseSafeDate($filters['tanggal_selesai'] ?? null, $today)->startOfDay();
            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }
        }

        $startDateStr = $start->toDateString();
        $endDateStr = $end->toDateString();
        $isSingleDay = $startDateStr === $endDateStr;

        // Bangun daftar tanggal dalam periode untuk memeriksa kelengkapan pelaporan harian (maks 90 hari agar ringan)
        $periodDates = [];
        $periodTruncated = false;
        $totalRangeDays = (int) $start->diffInDays($end) + 1;
        $scanStart = $start->copy();
        if ($totalRangeDays > 90) {
            $scanStart = $end->copy()->subDays(89);
            $periodTruncated = true;
        }
        foreach (CarbonPeriod::create($scanStart, $end) as $dateItem) {
            $periodDates[] = $dateItem->toDateString();
        }

        $allCategories = $this->getDynamicCategoriesWithColors();
        $categoryMap = collect($allCategories)->keyBy('kode');

        $selectedKategori = trim((string) ($filters['kategori'] ?? ''));
        if ($selectedKategori !== '' && ! $categoryMap->has($selectedKategori)) {
            $selectedKategori = '';
        }

        $chartCategories = $selectedKategori !== ''
            ? [$categoryMap->get($selectedKategori)]
            : $allCategories;

        $selectedAsramaId = ! empty($filters['asrama_id']) ? (int) $filters['asrama_id'] : null;
        $activeAsramas = Asrama::where('status_aktif', true)
            ->orderBy('nama_asrama')
            ->get(['id', 'nama_asrama', 'kode_asrama', 'wilayah']);

        $selectedAsrama = $selectedAsramaId
            ? $activeAsramas->firstWhere('id', $selectedAsramaId)
            : null;
        if ($selectedAsramaId && ! $selectedAsrama) {
            $selectedAsrama = Asrama::find($selectedAsramaId, ['id', 'nama_asrama', 'kode_asrama', 'wilayah']);
        }

        /** @var Collection<int, Asrama> $targetAsramas */
        $targetAsramas = $selectedAsrama
            ? collect([$selectedAsrama])
            : $activeAsramas;

        $targetAsramaIds = $targetAsramas->pluck('id')->all();

        // 1. Status pelaporan dihitung berdasarkan minimal 1 kegiatan per hari TANPA dipengaruhi filter kategori
        $reportedDatesByAsrama = [];
        if (! empty($targetAsramaIds)) {
            $statusRows = KegiatanHarian::query()
                ->whereIn('asrama_id', $targetAsramaIds)
                ->whereBetween('tanggal_kegiatan', [$startDateStr, $endDateStr])
                ->selectRaw('asrama_id, DATE(tanggal_kegiatan) as tgl, COUNT(*) as total')
                ->groupBy('asrama_id', DB::raw('DATE(tanggal_kegiatan)'))
                ->get();

            foreach ($statusRows as $row) {
                $reportedDatesByAsrama[(int) $row->asrama_id][(string) $row->tgl] = (int) $row->total;
            }
        }

        $unreportedList = [];
        $unreportedFlagsByAsramaId = [];
        $sudahMengirimCount = 0;
        $belumMengirimCount = 0;
        $belumSamaSekaliCount = 0;
        $belumLengkapCount = 0;

        foreach ($targetAsramas as $asrama) {
            $aId = (int) $asrama->id;
            $reportedMap = $reportedDatesByAsrama[$aId] ?? [];
            $totalAnyCategory = array_sum($reportedMap);
            $hasZeroActivity = $totalAnyCategory === 0;

            $missingDates = [];
            foreach ($periodDates as $dStr) {
                if (($reportedMap[$dStr] ?? 0) === 0) {
                    $missingDates[] = Carbon::parse($dStr)->locale('id')->translatedFormat('d M Y');
                }
            }

            $unreportedFlagsByAsramaId[$aId] = $hasZeroActivity;

            if (empty($missingDates)) {
                $sudahMengirimCount++;
            } else {
                $belumMengirimCount++;
                if ($hasZeroActivity) {
                    $belumSamaSekaliCount++;
                } else {
                    $belumLengkapCount++;
                }

                $unreportedList[] = [
                    'asrama_id' => $aId,
                    'nama_asrama' => $asrama->nama_asrama,
                    'wilayah' => $asrama->wilayah ?: '-',
                    'is_zero' => $hasZeroActivity,
                    'reported_days' => count($periodDates) - count($missingDates),
                    'total_days' => count($periodDates),
                    'missing_dates' => $missingDates,
                    'missing_count' => count($missingDates),
                ];
            }
        }

        // 2. Hitung jumlah kegiatan per asrama dan kategori (dipengaruhi filter kategori jika dipilih)
        $countsByAsramaKategori = [];
        $totalKegiatanFiltered = 0;

        if (! empty($targetAsramaIds)) {
            $countRows = KegiatanHarian::query()
                ->whereIn('asrama_id', $targetAsramaIds)
                ->whereBetween('tanggal_kegiatan', [$startDateStr, $endDateStr])
                ->when($selectedKategori !== '', fn ($q) => $q->where('kategori', $selectedKategori))
                ->selectRaw('asrama_id, kategori, COUNT(*) as total')
                ->groupBy('asrama_id', 'kategori')
                ->get();

            foreach ($countRows as $row) {
                $aId = (int) $row->asrama_id;
                $kat = (string) $row->kategori;
                $cnt = (int) $row->total;
                $countsByAsramaKategori[$aId][$kat] = $cnt;
                $totalKegiatanFiltered += $cnt;
            }
        }

        // 3. Asrama teraktif pada setiap kategori yang ditampilkan
        $topByCategory = [];
        foreach ($chartCategories as $cat) {
            $kode = $cat['kode'];
            $maxCount = 0;
            $topNames = [];

            foreach ($targetAsramas as $asrama) {
                $cnt = $countsByAsramaKategori[(int) $asrama->id][$kode] ?? 0;
                if ($cnt > $maxCount) {
                    $maxCount = $cnt;
                    $topNames = [$asrama->nama_asrama];
                } elseif ($cnt > 0 && $cnt === $maxCount) {
                    $topNames[] = $asrama->nama_asrama;
                }
            }

            $topByCategory[] = [
                'kode' => $kode,
                'nama' => $cat['nama'],
                'color' => $cat['color'],
                'max_count' => $maxCount,
                'top_names' => $topNames,
            ];
        }

        // 4. Susun struktur Chart.js sesuai mode (satu asrama vs seluruh asrama + satu hari vs rentang)
        if ($selectedAsrama) {
            $mode = 'single_asrama';
            $stacked = false;
            $chartLabels = array_map(static fn (array $c): string => $c['nama'], $chartCategories);
            $categoryKodes = array_map(static fn (array $c): string => $c['kode'], $chartCategories);
            $barColors = array_map(static fn (array $c): string => $c['color'], $chartCategories);
            $barValues = array_map(
                static fn (array $c): int => $countsByAsramaKategori[(int) $selectedAsrama->id][$c['kode']] ?? 0,
                $chartCategories
            );

            $datasets = [[
                'label' => $selectedAsrama->nama_asrama,
                'data' => $barValues,
                'backgroundColor' => $barColors,
                'borderRadius' => 8,
                'borderSkipped' => false,
                'maxBarThickness' => 48,
            ]];

            $asramaIdsForChart = [(int) $selectedAsrama->id];
            $unreportedFlags = array_fill(0, count($chartLabels), false);
        } else {
            $mode = $isSingleDay ? 'all_single_day' : 'all_range';
            $stacked = $isSingleDay;
            $chartLabels = $targetAsramas->pluck('nama_asrama')->values()->all();
            $asramaIdsForChart = $targetAsramas->pluck('id')->map(static fn ($id): int => (int) $id)->values()->all();
            $categoryKodes = array_map(static fn (array $c): string => $c['kode'], $chartCategories);
            $unreportedFlags = array_map(
                static fn (int $id): bool => $unreportedFlagsByAsramaId[$id] ?? false,
                $asramaIdsForChart
            );

            $datasets = [];
            foreach ($chartCategories as $cat) {
                $dataSeries = [];
                foreach ($asramaIdsForChart as $aId) {
                    $dataSeries[] = $countsByAsramaKategori[$aId][$cat['kode']] ?? 0;
                }

                $datasets[] = [
                    'label' => $cat['nama'],
                    'kode' => $cat['kode'],
                    'data' => $dataSeries,
                    'backgroundColor' => $cat['color'],
                    'borderRadius' => $stacked ? 4 : 6,
                    'borderSkipped' => false,
                    'maxBarThickness' => $stacked ? 46 : 26,
                ];
            }
        }

        $periodeText = $isSingleDay
            ? $start->copy()->locale('id')->translatedFormat('d F Y')
            : $start->copy()->locale('id')->translatedFormat('d M Y').' s/d '.$end->copy()->locale('id')->translatedFormat('d M Y');

        return [
            'filters' => [
                'asrama_id' => $selectedAsrama?->id,
                'periode' => $periode,
                'tanggal' => $startDateStr,
                'tanggal_mulai' => $startDateStr,
                'tanggal_selesai' => $endDateStr,
                'kategori' => $selectedKategori,
            ],
            'is_single_day' => $isSingleDay,
            'periode_text' => $periodeText,
            'period_days_count' => count($periodDates),
            'period_truncated' => $periodTruncated,
            'all_categories' => $allCategories,
            'chart_categories' => $chartCategories,
            'selected_asrama' => $selectedAsrama ? [
                'id' => (int) $selectedAsrama->id,
                'nama_asrama' => $selectedAsrama->nama_asrama,
                'wilayah' => $selectedAsrama->wilayah ?: '-',
            ] : null,
            'summary' => [
                'total_asrama' => count($targetAsramaIds),
                'sudah_mengirim' => $sudahMengirimCount,
                'belum_mengirim' => $belumMengirimCount,
                'belum_sama_sekali' => $belumSamaSekaliCount,
                'belum_lengkap' => $belumLengkapCount,
                'total_kegiatan' => $totalKegiatanFiltered,
            ],
            'unreported_list' => $unreportedList,
            'top_by_category' => $topByCategory,
            'chart' => [
                'mode' => $mode,
                'stacked' => $stacked,
                'labels' => $chartLabels,
                'asrama_ids' => $asramaIdsForChart,
                'category_kodes' => $categoryKodes,
                'unreported_flags' => $unreportedFlags,
                'datasets' => $datasets,
            ],
        ];
    }

    /**
     * Parsing tanggal aman dengan nilai bawaan jika input kosong atau tidak valid.
     */
    private function parseSafeDate(mixed $value, Carbon $fallback): Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return $fallback->copy();
        }

        try {
            return Carbon::parse(trim($value));
        } catch (\Throwable) {
            return $fallback->copy();
        }
    }

    /**
     * Dapatkan daftar rincian kegiatan beserta dokumentasi foto untuk modal klik batang grafik.
     *
     * @return array<string, mixed>
     */
    public function getActivityDetailsForModal(int $asramaId, string $startDate, string $endDate, ?string $kategori = null): array
    {
        $asrama = Asrama::findOrFail($asramaId, ['id', 'nama_asrama', 'wilayah']);

        $start = $this->parseSafeDate($startDate, Carbon::today())->startOfDay();
        $end = $this->parseSafeDate($endDate, Carbon::today())->startOfDay();
        if ($start->gt($end)) {
            [$start, $end] = [$end, $start];
        }

        $relations = ['penginput'];
        if (KategoriKegiatan::hasTable() && Schema::hasColumn('kegiatan_harian', 'kategori_kegiatan_id')) {
            $relations[] = 'kategoriKegiatan';
        }
        if (Schema::hasTable('dokumentasi_kegiatan')) {
            $relations[] = 'dokumentasi';
        }

        $categories = collect($this->getDynamicCategoriesWithColors())->keyBy('kode');

        $kegiatans = KegiatanHarian::with($relations)
            ->where('asrama_id', $asrama->id)
            ->whereBetween('tanggal_kegiatan', [$start->toDateString(), $end->toDateString()])
            ->when(filled($kategori), fn ($q) => $q->where('kategori', trim((string) $kategori)))
            ->orderByDesc('tanggal_kegiatan')
            ->latest('id')
            ->get();

        $items = $kegiatans->map(function (KegiatanHarian $keg) use ($categories): array {
            $catMeta = $categories->get((string) $keg->kategori);

            return [
                'id' => $keg->id,
                'nama_kegiatan' => $keg->nama_kegiatan,
                'kategori_kode' => $keg->kategori,
                'kategori_label' => $catMeta['nama'] ?? $keg->kategori_label,
                'kategori_color' => $catMeta['color'] ?? '#10b981',
                'tanggal' => $keg->tanggal_kegiatan?->locale('id')->translatedFormat('d M Y') ?? '-',
                'jam_mulai' => $keg->jam_mulai_format,
                'jam_selesai' => $keg->jam_selesai_format,
                'jumlah_peserta' => (int) $keg->jumlah_peserta,
                'deskripsi' => $keg->deskripsi,
                'penginput' => $keg->penginput?->name ?? 'Staff Cabang',
                'fotos' => $keg->semua_foto,
            ];
        })->values()->all();

        $kategoriLabel = filled($kategori)
            ? ($categories->get(trim((string) $kategori))['nama'] ?? ucfirst(str_replace('_', ' ', (string) $kategori)))
            : 'Semua Kategori';

        $periodeLabel = $start->toDateString() === $end->toDateString()
            ? $start->copy()->locale('id')->translatedFormat('d F Y')
            : $start->copy()->locale('id')->translatedFormat('d M Y').' s/d '.$end->copy()->locale('id')->translatedFormat('d M Y');

        return [
            'asrama' => [
                'id' => $asrama->id,
                'nama_asrama' => $asrama->nama_asrama,
                'wilayah' => $asrama->wilayah ?: '-',
            ],
            'kategori_label' => $kategoriLabel,
            'periode_label' => $periodeLabel,
            'total' => count($items),
            'items' => $items,
        ];
    }

    /**
     * Dapatkan data ringkasan metrik dan grafik untuk Dashboard Pusat.
     */
    public function getDashboardData(array $filters = []): array
    {
        $kkm = (float) ($filters['kkm'] ?? EvaluationStatus::KKM_DEFAULT);

        // 1. Kartu Ringkasan
        $totalCabang = Asrama::count();
        $totalCabangAktif = Asrama::where('status_aktif', true)->count();
        $totalKegiatan = KegiatanHarian::count();
        $rataRataDiniyah = EvaluasiDiniyah::pengetahuanDiniyah()
            ->whereNotNull('nilai')
            ->avg('nilai');
        $jumlahSantriKurang = EvaluasiDiniyah::pengetahuanDiniyah()
            ->whereNotNull('nilai')
            ->where('nilai', '<', $kkm)
            ->distinct('anak_asuh_id')
            ->count('anak_asuh_id');

        // 2. Data Grafik Perbandingan Antar Cabang
        $cabangs = Asrama::where('status_aktif', true)->orderBy('nama_asrama')->get();

        $cabangLabels = [];
        $cabangKegiatanCounts = [];
        $cabangRataNilai = [];
        $cabangSantriCounts = [];

        foreach ($cabangs as $c) {
            $cabangLabels[] = $c->nama_asrama;
            $cabangKegiatanCounts[] = KegiatanHarian::where('asrama_id', $c->id)->count();
            $avgScore = EvaluasiDiniyah::pengetahuanDiniyah()
                ->where('asrama_id', $c->id)
                ->whereNotNull('nilai')
                ->avg('nilai');
            $cabangRataNilai[] = $avgScore !== null ? round((float) $avgScore, 1) : 0;
            $cabangSantriCounts[] = AnakAsuh::where('asrama_id', $c->id)->where('status_aktif', true)->count();
        }

        // 3. Distribusi Predikat Nilai Seluruh Cabang (khusus Pengetahuan Diniyah)
        $evaluasis = EvaluasiDiniyah::pengetahuanDiniyah()
            ->whereNotNull('nilai')
            ->get(['nilai']);
        $distribusi = [
            'mumtaz' => $evaluasis->where('nilai', '>=', 90)->count(),
            'jayyid_jiddan' => $evaluasis->whereBetween('nilai', [80, 89.99])->count(),
            'jayyid' => $evaluasis->whereBetween('nilai', [70, 79.99])->count(),
            'maqbul' => $evaluasis->whereBetween('nilai', [60, 69.99])->count(),
            'kurang' => $evaluasis->where('nilai', '<', 60)->count(),
        ];

        return [
            'total_cabang' => $totalCabang,
            'total_cabang_aktif' => $totalCabangAktif,
            'total_kegiatan' => $totalKegiatan,
            'rata_rata_diniyah' => $rataRataDiniyah !== null ? round((float) $rataRataDiniyah, 1) : 0,
            'jumlah_santri_kurang' => $jumlahSantriKurang,
            'kkm' => $kkm,
            'cabang_labels' => $cabangLabels,
            'cabang_kegiatan_counts' => $cabangKegiatanCounts,
            'cabang_rata_nilai' => $cabangRataNilai,
            'cabang_santri_counts' => $cabangSantriCounts,
            'distribusi_predikat' => $distribusi,
        ];
    }

    /**
     * Dapatkan data grafik dan tabel untuk Monitoring Kegiatan Harian Seluruh Cabang.
     */
    public function getMonitoringKegiatanData(array $filters = []): array
    {
        $relations = ['asrama', 'penginput'];
        if (KategoriKegiatan::hasTable() && Schema::hasColumn('kegiatan_harian', 'kategori_kegiatan_id')) {
            $relations[] = 'kategoriKegiatan';
        }
        if (Schema::hasTable('dokumentasi_kegiatan')) {
            $relations[] = 'dokumentasi';
        }

        $query = KegiatanHarian::with($relations);

        if (! empty($filters['cabang_id'])) {
            $query->where('asrama_id', $filters['cabang_id']);
        }

        if (! empty($filters['daerah'])) {
            $query->whereHas('asrama', fn ($q) => $q->where('wilayah', $filters['daerah']));
        }

        if (! empty($filters['tanggal_mulai'])) {
            $query->whereDate('tanggal_kegiatan', '>=', $filters['tanggal_mulai']);
        }

        if (! empty($filters['tanggal_selesai'])) {
            $query->whereDate('tanggal_kegiatan', '<=', $filters['tanggal_selesai']);
        }

        if (! empty($filters['kategori'])) {
            $query->where('kategori', $filters['kategori']);
        }

        // Data Agregasi Grafik: Jumlah Kegiatan & Jumlah Hari Tidak Mengirim Kegiatan per Cabang
        $today = Carbon::today();
        $hasMulai = ! empty($filters['tanggal_mulai']);
        $hasSelesai = ! empty($filters['tanggal_selesai']);

        if ($hasMulai && $hasSelesai) {
            $chartStart = $this->parseSafeDate($filters['tanggal_mulai'], $today->copy()->startOfMonth())->startOfDay();
            $chartEnd = $this->parseSafeDate($filters['tanggal_selesai'], $today->copy())->startOfDay();
        } elseif ($hasMulai) {
            $chartStart = $this->parseSafeDate($filters['tanggal_mulai'], $today->copy()->startOfMonth())->startOfDay();
            $chartEnd = $chartStart->greaterThan($today) ? $chartStart->copy() : $today->copy()->startOfDay();
        } elseif ($hasSelesai) {
            $chartEnd = $this->parseSafeDate($filters['tanggal_selesai'], $today->copy())->startOfDay();
            $chartStart = $chartEnd->copy()->startOfMonth()->startOfDay();
        } else {
            $chartStart = $today->copy()->startOfMonth()->startOfDay();
            $chartEnd = $today->copy()->startOfDay();
        }

        if ($chartStart->greaterThan($chartEnd)) {
            [$chartStart, $chartEnd] = [$chartEnd, $chartStart];
        }

        $chartStartStr = $chartStart->toDateString();
        $chartEndStr = $chartEnd->toDateString();
        $totalHariPeriode = (int) $chartStart->diffInDays($chartEnd) + 1;

        $cabangs = Asrama::where('status_aktif', true)
            ->when(! empty($filters['cabang_id']), fn ($q) => $q->where('id', $filters['cabang_id']))
            ->when(! empty($filters['daerah']), fn ($q) => $q->where('wilayah', $filters['daerah']))
            ->orderBy('nama_asrama')
            ->get();

        $cabangIds = $cabangs->pluck('id')->all();

        $kegiatanCountsByCabang = ! empty($cabangIds)
            ? KegiatanHarian::query()
                ->whereIn('asrama_id', $cabangIds)
                ->whereBetween('tanggal_kegiatan', [$chartStartStr, $chartEndStr])
                ->when(! empty($filters['kategori']), fn ($q) => $q->where('kategori', $filters['kategori']))
                ->selectRaw('asrama_id, COUNT(*) as total')
                ->groupBy('asrama_id')
                ->pluck('total', 'asrama_id')
            : collect();

        // Hitung hari tidak mengirim berdasarkan minimal 1 kegiatan apa pun per hari pada rentang tanggal
        $hariMengirimByCabang = ! empty($cabangIds)
            ? KegiatanHarian::query()
                ->whereIn('asrama_id', $cabangIds)
                ->whereBetween('tanggal_kegiatan', [$chartStartStr, $chartEndStr])
                ->selectRaw('asrama_id, COUNT(DISTINCT DATE(tanggal_kegiatan)) as hari_mengirim')
                ->groupBy('asrama_id')
                ->pluck('hari_mengirim', 'asrama_id')
            : collect();

        $chartLabels = [];
        $chartKegiatan = [];
        $chartTidakMengirim = [];
        $chartHariMengirim = [];

        foreach ($cabangs as $c) {
            $hariMengirim = min($totalHariPeriode, (int) ($hariMengirimByCabang[$c->id] ?? 0));
            $hariTidakMengirim = max(0, $totalHariPeriode - $hariMengirim);

            $chartLabels[] = $c->nama_asrama;
            $chartKegiatan[] = (int) ($kegiatanCountsByCabang[$c->id] ?? 0);
            $chartTidakMengirim[] = $hariTidakMengirim;
            $chartHariMengirim[] = $hariMengirim;
        }

        $chartPeriodeLabel = $chartStartStr === $chartEndStr
            ? $chartStart->copy()->locale('id')->translatedFormat('d M Y')
            : $chartStart->copy()->locale('id')->translatedFormat('d M Y').' s/d '.$chartEnd->copy()->locale('id')->translatedFormat('d M Y');

        $kegiatans = $query->orderByDesc('tanggal_kegiatan')->latest('id')->paginate(10)->withQueryString();

        return [
            'kegiatans' => $kegiatans,
            'chart_labels' => $chartLabels,
            'chart_kegiatan' => $chartKegiatan,
            'chart_tidak_mengirim' => $chartTidakMengirim,
            'chart_hari_mengirim' => $chartHariMengirim,
            'chart_total_hari' => $totalHariPeriode,
            'chart_periode_label' => $chartPeriodeLabel,
            'total_kegiatan_filter' => array_sum($chartKegiatan),
            'total_tidak_mengirim_filter' => array_sum($chartTidakMengirim),
        ];
    }

    /**
     * Dapatkan data grafik dan tabel untuk Monitoring Pengetahuan Diniyah Seluruh Cabang.
     * Hanya menampilkan kategori Pengetahuan Diniyah (bukan Hafalan Al-Qur'an / Hafalan Hadis).
     */
    public function getMonitoringDiniyahData(array $filters = []): array
    {
        // Gabungkan daftar kategori standar dengan kategori non-hafalan yang tercatat di database
        $existingKategori = EvaluasiDiniyah::pengetahuanDiniyah()
            ->whereNotNull('jenis_evaluasi')
            ->where('jenis_evaluasi', '!=', '')
            ->distinct()
            ->pluck('jenis_evaluasi')
            ->all();

        $kategoriPengetahuan = array_values(array_unique(array_merge(
            EvaluationStatus::KATEGORI_PENGETAHUAN_DINIYAH,
            $existingKategori
        )));

        $applyCommonFilters = function ($q) use ($filters): void {
            if (! empty($filters['materi'])) {
                $q->where('jenis_evaluasi', $filters['materi']);
            }
            if (! empty($filters['jenjang'])) {
                $q->whereHas('anakAsuh', fn ($sub) => $sub->where('jenjang_pendidikan', $filters['jenjang']));
            }
            if (! empty($filters['tanggal_mulai'])) {
                $q->whereDate('tanggal_evaluasi', '>=', $filters['tanggal_mulai']);
            }
            if (! empty($filters['tanggal_selesai'])) {
                $q->whereDate('tanggal_evaluasi', '<=', $filters['tanggal_selesai']);
            }
            if (! empty($filters['cari'])) {
                $cari = $filters['cari'];
                $q->where(function ($searchQ) use ($cari): void {
                    $searchQ->where('materi', 'like', "%{$cari}%")
                        ->orWhereHas('anakAsuh', function ($sub) use ($cari): void {
                            $sub->where('nama_lengkap', 'like', "%{$cari}%")
                                ->orWhere('nomor_induk', 'like', "%{$cari}%");
                        });
                });
            }
        };

        $query = EvaluasiDiniyah::with(['asrama', 'anakAsuh', 'pengaju'])
            ->pengetahuanDiniyah();

        if (! empty($filters['cabang_id'])) {
            $query->where('asrama_id', $filters['cabang_id']);
        }

        if (! empty($filters['daerah'])) {
            $query->whereHas('asrama', fn ($q) => $q->where('wilayah', $filters['daerah']));
        }

        $applyCommonFilters($query);

        // 1. Grafik Rata-rata Nilai per Cabang (sinkron dengan Dashboard Pusat)
        $cabangs = Asrama::where('status_aktif', true)
            ->when(! empty($filters['cabang_id']), fn ($q) => $q->where('id', $filters['cabang_id']))
            ->when(! empty($filters['daerah']), fn ($q) => $q->where('wilayah', $filters['daerah']))
            ->orderBy('nama_asrama')
            ->get();

        $cabangLabels = [];
        $cabangRataNilai = [];

        foreach ($cabangs as $c) {
            $subQ = EvaluasiDiniyah::pengetahuanDiniyah()
                ->where('asrama_id', $c->id)
                ->whereNotNull('nilai');

            $applyCommonFilters($subQ);

            $avg = $subQ->avg('nilai');
            $cabangLabels[] = $c->nama_asrama;
            $cabangRataNilai[] = $avg !== null ? round((float) $avg, 1) : 0;
        }

        // 2. Grafik Rata-rata Nilai per Materi (hanya kategori Pengetahuan)
        $materiLabels = [];
        $materiRataNilai = [];
        $targetKategoriMateri = ! empty($filters['materi']) ? [$filters['materi']] : $kategoriPengetahuan;

        foreach ($targetKategoriMateri as $kat) {
            $subMQ = EvaluasiDiniyah::pengetahuanDiniyah()
                ->where('jenis_evaluasi', $kat)
                ->whereNotNull('nilai');

            if (! empty($filters['cabang_id'])) {
                $subMQ->where('asrama_id', $filters['cabang_id']);
            }
            if (! empty($filters['daerah'])) {
                $subMQ->whereHas('asrama', fn ($q) => $q->where('wilayah', $filters['daerah']));
            }

            $applyCommonFilters($subMQ);

            $avgM = $subMQ->avg('nilai');
            $materiLabels[] = $kat;
            $materiRataNilai[] = $avgM !== null ? round((float) $avgM, 1) : 0;
        }

        $evaluasis = $query->latest('tanggal_evaluasi')->latest('id')->paginate(20)->withQueryString();

        return [
            'evaluasis' => $evaluasis,
            'cabang_labels' => $cabangLabels,
            'cabang_rata_nilai' => $cabangRataNilai,
            'materi_labels' => $materiLabels,
            'materi_rata_nilai' => $materiRataNilai,
        ];
    }

    /**
     * Dapatkan daftar santri/cabang yang nilainya kurang dari batas minimal KKM untuk Evaluasi Ringan Pusat.
     */
    public function getEvaluasiRinganData(array $filters = [], float $kkm = 70.0): array
    {
        $query = EvaluasiDiniyah::with(['asrama', 'anakAsuh', 'penilai'])
            ->pengetahuanDiniyah()
            ->whereNotNull('nilai')
            ->where('nilai', '<', $kkm);

        if (! empty($filters['cabang_id'])) {
            $query->where('asrama_id', $filters['cabang_id']);
        }

        if (! empty($filters['daerah'])) {
            $query->whereHas('asrama', fn ($q) => $q->where('wilayah', $filters['daerah']));
        }

        if (! empty($filters['status_tindak_lanjut'])) {
            $query->where('status_tindak_lanjut', $filters['status_tindak_lanjut']);
        }

        $daftarKurang = $query->latest('tanggal_evaluasi')->latest('id')->paginate(10)->withQueryString();

        $totalKurang = (clone $query)->count();
        $totalBelumDitindak = (clone $query)->where(function ($q): void {
            $q->whereNull('status_tindak_lanjut')
                ->orWhere('status_tindak_lanjut', EvaluationStatus::TINDAK_LANJUT_BELUM);
        })->count();

        return [
            'daftar_kurang' => $daftarKurang,
            'kkm' => $kkm,
            'total_kurang' => $totalKurang,
            'total_belum_ditindak' => $totalBelumDitindak,
        ];
    }

    /**
     * Menyimpan catatan evaluasi ringan dan status tindak lanjut oleh Pengurus Pusat.
     */
    public function simpanCatatanEvaluasi(EvaluasiDiniyah $evaluasi, string $catatan, string $statusTindakLanjut, int $penilaiId): void
    {
        $evaluasi->update([
            'catatan_evaluasi_pusat' => $catatan,
            'status_tindak_lanjut' => $statusTindakLanjut,
            'dinilai_oleh' => $penilaiId,
            'dinilai_pada' => now(),
        ]);
    }
}
