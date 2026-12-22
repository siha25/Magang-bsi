<?php

namespace App\Shared\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AnakAsuh;
use App\Models\Asrama;
use App\Shared\Requests\StoreAnakAsuhRequest;
use App\Shared\Requests\UpdateAnakAsuhRequest;
use App\Shared\Services\CsvExportService;
use App\Shared\Services\NomorIndukGenerator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnakAsuhController extends Controller
{
    /**
     * Menampilkan daftar anak asuh dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AnakAsuh::class);

        $filtered = $this->buildFilteredQuery($request);
        $query = $filtered['query'];
        $cari = $filtered['cari'];
        $asramaId = $filtered['asramaId'];
        $jenjang = $filtered['jenjang'];
        $status = $filtered['status'];
        $statusAnak = $filtered['statusAnak'];
        $isAdminCabang = $filtered['isAdminCabang'];
        $assignedAsramaId = $filtered['assignedAsramaId'];

        $anakAsuhs = $query->latest()->paginate(10)->withQueryString();

        $statsQuery = AnakAsuh::query()->when(
            $isAdminCabang,
            fn ($query) => $query->where('asrama_id', $assignedAsramaId ?? 0)
        );
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'aktif' => (clone $statsQuery)->where('status_aktif', true)->count(),
            'nonaktif' => (clone $statsQuery)->where('status_aktif', false)->count(),
            'total_sd' => (clone $statsQuery)->where('jenjang_pendidikan', 'SD')->count(),
            'total_smp' => (clone $statsQuery)->where('jenjang_pendidikan', 'SMP')->count(),
            'total_sma' => (clone $statsQuery)->where('jenjang_pendidikan', 'SMA')->count(),
        ];

        $asramas = Asrama::query()
            ->when($isAdminCabang, fn ($query) => $query->where('id', $assignedAsramaId ?? 0))
            ->orderBy('nama_asrama')
            ->get(['id', 'nama_asrama', 'kode_asrama']);

        return view('shared.anak-asuh.index', compact(
            'anakAsuhs',
            'stats',
            'asramas',
            'cari',
            'asramaId',
            'jenjang',
            'status',
            'statusAnak'
        ));
    }

    /**
     * Mengekspor data anak asuh sesuai filter ke file CSV.
     */
    public function export(Request $request, CsvExportService $csvExporter): StreamedResponse
    {
        $this->authorize('export', AnakAsuh::class);

        $filtered = $this->buildFilteredQuery($request);
        $records = $filtered['query']->latest()->get();

        $headers = [
            'No',
            'Nomor Induk',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat Tempat Tinggal',
            'Nama Ayah',
            'Nama Ibu',
            'Status Anak',
            'Asrama',
            'Kode Asrama',
            'Jenjang Pendidikan',
            'Kelas',
            'Tanggal Masuk',
            'Tahun Keluar',
            'Status Keaktifan',
        ];

        $rows = [];
        foreach ($records as $index => $anak) {
            $rows[] = [
                $index + 1,
                $anak->nomor_induk,
                $anak->nama_lengkap,
                $anak->jenis_kelamin_label,
                $anak->tempat_lahir ?: '-',
                $anak->tanggal_lahir ? $anak->tanggal_lahir->format('d/m/Y') : '-',
                $anak->alamat ?: '-',
                $anak->nama_ayah ?: '-',
                $anak->nama_ibu ?: '-',
                $anak->status_anak ?: '-',
                $anak->asrama?->nama_asrama ?? '-',
                $anak->asrama?->kode_asrama ?? '-',
                $anak->jenjang_pendidikan ?: '-',
                $anak->kelas ?: '-',
                $anak->tanggal_masuk ? $anak->tanggal_masuk->format('d/m/Y') : '-',
                $anak->tahun_keluar ? (string) $anak->tahun_keluar : '-',
                $anak->status_aktif ? 'Aktif' : 'Nonaktif',
            ];
        }

        $filename = 'data-anak-asuh-'.now()->format('Ymd-His').'.csv';

        return $csvExporter->streamDownload($filename, $headers, $rows);
    }

    /**
     * Membangun query filter anak asuh yang digunakan oleh halaman daftar dan ekspor.
     *
     * @return array{query: Builder<AnakAsuh>, cari: string, asramaId: mixed, jenjang: string, status: string, statusAnak: string, isAdminCabang: bool, assignedAsramaId: ?int}
     */
    protected function buildFilteredQuery(Request $request): array
    {
        $cari = $request->string('cari')->trim()->toString();
        $asramaId = $request->input('asrama_id');
        $jenjang = $request->string('jenjang')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $statusAnak = $request->string('status_anak')->trim()->toString();
        $isAdminCabang = $request->user()->isAdminCabang();
        $assignedAsramaId = $isAdminCabang ? $request->user()->asrama_id : null;

        $query = AnakAsuh::query()->with('asrama');

        if ($isAdminCabang) {
            $asramaId = $assignedAsramaId;
            $query->where('asrama_id', $assignedAsramaId ?? 0);
        }

        if ($cari !== '') {
            $query->search($cari);
        }

        if (! empty($asramaId) && ! $isAdminCabang) {
            $query->where('asrama_id', $asramaId);
        } elseif (! $isAdminCabang) {
            $asramaId = '';
        }

        if (in_array($jenjang, ['SD', 'SMP', 'SMA'], true)) {
            $query->where('jenjang_pendidikan', $jenjang);
        } else {
            $jenjang = '';
        }

        if ($status === 'aktif') {
            $query->where('status_aktif', true);
        } elseif ($status === 'nonaktif') {
            $query->where('status_aktif', false);
        } else {
            $status = '';
        }

        if (in_array($statusAnak, AnakAsuh::STATUS_ANAK_OPTIONS, true)) {
            $query->where('status_anak', $statusAnak);
        } else {
            $statusAnak = '';
        }

        return [
            'query' => $query,
            'cari' => $cari,
            'asramaId' => $asramaId,
            'jenjang' => $jenjang,
            'status' => $status,
            'statusAnak' => $statusAnak,
            'isAdminCabang' => $isAdminCabang,
            'assignedAsramaId' => $assignedAsramaId,
        ];
    }

    /**
     * Menampilkan formulir pendaftaran anak asuh baru.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', AnakAsuh::class);

        $user = $request->user();
        $asramas = Asrama::where('status_aktif', true)
            ->when($user?->isAdminCabang(), fn ($q) => $q->where('id', $user->asrama_id ?? 0))
            ->orderBy('nama_asrama')
            ->get();

        return view('shared.anak-asuh.create', compact('asramas'));
    }

    /**
     * Endpoint API pratinjau nomor induk berikutnya (AJAX).
     */
    public function previewNomorInduk(Request $request, NomorIndukGenerator $generator): JsonResponse
    {
        $this->authorize('create', AnakAsuh::class);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tanggal_masuk' => ['required', 'date'],
            'asrama_id' => ['nullable', 'integer', 'exists:asrama,id'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap anak asuh wajib diisi.',
            'tanggal_masuk.required' => 'Tanggal masuk asrama wajib diisi.',
            'tanggal_masuk.date' => 'Format tanggal masuk asrama tidak valid.',
            'asrama_id.exists' => 'Asrama yang dipilih tidak valid atau belum terdaftar.',
        ]);

        try {
            $result = $generator->preview($validated['nama_lengkap'], $validated['tanggal_masuk']);

            return response()->json([
                'success' => true,
                'nomor_induk' => $result['nomor_induk'],
                'nomor_urut' => $result['nomor_urut'],
                'tahun' => $result['tahun'],
                'inisial' => $result['inisial'],
                'message' => 'Nomor induk berhasil dipratinjau.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Menyimpan data anak asuh baru ke database dengan penomoran induk otomatis dan transaction locking.
     */
    public function store(StoreAnakAsuhRequest $request, NomorIndukGenerator $generator): RedirectResponse
    {
        $this->authorize('create', AnakAsuh::class);

        $validated = $request->validated();
        $validated['status_aktif'] = $request->boolean('status_aktif', true);

        $anakAsuh = DB::transaction(function () use ($validated, $generator) {
            $nomorIndukData = $generator->generateForCreation(
                $validated['nama_lengkap'],
                $validated['tanggal_masuk']
            );

            $validated['nomor_induk'] = $nomorIndukData['nomor_induk'];
            if (Schema::hasColumn('anak_asuh', 'nomor_urut')) {
                $validated['nomor_urut'] = $nomorIndukData['nomor_urut'];
            }

            return AnakAsuh::create($validated);
        });

        return redirect()
            ->route('anak-asuh.index')
            ->with('success', "Data anak asuh '{$anakAsuh->nama_lengkap}' ({$anakAsuh->nomor_induk}) berhasil ditambahkan.");
    }

    /**
     * Menampilkan halaman detail informasi lengkap anak asuh.
     */
    public function show(AnakAsuh $anakAsuh): View
    {
        $this->authorize('view', $anakAsuh);

        $anakAsuh->load('asrama');

        return view('shared.anak-asuh.show', compact('anakAsuh'));
    }

    /**
     * Menampilkan formulir edit data anak asuh.
     */
    public function edit(Request $request, AnakAsuh $anakAsuh): View
    {
        $this->authorize('update', $anakAsuh);

        $user = $request->user();
        if ($user?->isAdminCabang()) {
            $asramas = Asrama::where('id', $user->asrama_id ?? 0)->get();
        } else {
            $asramas = Asrama::where('status_aktif', true)
                ->orWhere('id', $anakAsuh->asrama_id)
                ->orderBy('nama_asrama')
                ->get();
        }

        return view('shared.anak-asuh.edit', compact('anakAsuh', 'asramas'));
    }

    /**
     * Memperbarui data anak asuh di database.
     * Nomor induk tidak diubah secara otomatis pada mode edit.
     */
    public function update(UpdateAnakAsuhRequest $request, AnakAsuh $anakAsuh): RedirectResponse
    {
        $this->authorize('update', $anakAsuh);

        $validated = $request->validated();
        $validated['status_aktif'] = $request->boolean('status_aktif', false);
        // Pastikan nomor_induk dan nomor_urut asli tidak pernah berubah saat edit
        unset($validated['nomor_induk'], $validated['nomor_urut']);

        $anakAsuh->update($validated);

        return redirect()
            ->route('anak-asuh.index')
            ->with('success', "Perubahan data anak asuh '{$anakAsuh->nama_lengkap}' berhasil disimpan.");
    }

    /**
     * Menghapus data anak asuh dari database.
     */
    public function destroy(AnakAsuh $anakAsuh): RedirectResponse
    {
        $this->authorize('delete', $anakAsuh);

        $nama = $anakAsuh->nama_lengkap;
        $nomor = $anakAsuh->nomor_induk;

        $anakAsuh->delete();

        return redirect()
            ->route('anak-asuh.index')
            ->with('success', "Data anak asuh '{$nama}' ({$nomor}) berhasil dihapus.");
    }
}
