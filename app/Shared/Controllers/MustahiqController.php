<?php

namespace App\Shared\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Asrama;
use App\Models\Mustahiq;
use App\Shared\Requests\StoreMustahiqRequest;
use App\Shared\Requests\UpdateMustahiqRequest;
use App\Shared\Services\CsvExportService;
use App\Shared\Services\NomorIndukGenerator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MustahiqController extends Controller
{
    /**
     * Menampilkan daftar data mustahiq dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Mustahiq::class);

        $filtered = $this->buildFilteredQuery($request);
        $query = $filtered['query'];
        $cari = $filtered['cari'];
        $asramaId = $filtered['asramaId'];
        $jenisKelamin = $filtered['jenisKelamin'];
        $golongan = $filtered['golongan'];
        $status = $filtered['status'];
        $isAdminCabang = $filtered['isAdminCabang'];
        $assignedAsramaId = $filtered['assignedAsramaId'];

        $mustahiqs = $query->latest('id')->paginate(10)->withQueryString();

        $statsQuery = Mustahiq::query()->when(
            $isAdminCabang,
            fn (Builder $q) => $q->where('asrama_id', $assignedAsramaId ?? 0)
        );
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'aktif' => (clone $statsQuery)->whereNull('tanggal_keluar')->count(),
            'keluar' => (clone $statsQuery)->whereNotNull('tanggal_keluar')->count(),
            'total_asrama' => (clone $statsQuery)->distinct('asrama_id')->count('asrama_id'),
        ];

        $asramas = Asrama::query()
            ->when($isAdminCabang, fn (Builder $q) => $q->where('id', $assignedAsramaId ?? 0))
            ->orderBy('nama_asrama')
            ->get(['id', 'nama_asrama', 'kode_asrama']);
        $golonganOptions = Mustahiq::GOLONGAN_OPTIONS;

        return view('shared.mustahiq.index', compact(
            'mustahiqs',
            'stats',
            'asramas',
            'golonganOptions',
            'cari',
            'asramaId',
            'jenisKelamin',
            'golongan',
            'status'
        ));
    }

    /**
     * Mengekspor data mustahiq sesuai filter ke file CSV.
     */
    public function export(Request $request, CsvExportService $csvExporter): StreamedResponse
    {
        $this->authorize('export', Mustahiq::class);

        $filtered = $this->buildFilteredQuery($request);
        $records = $filtered['query']->latest('id')->get();

        $headers = [
            'No',
            'Nomor Induk',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Usia (Tahun)',
            'Alamat Lengkap',
            'Asrama',
            'Kode Asrama',
            'Golongan Mustahiq',
            'Tanggal Masuk',
            'Tanggal Keluar',
            'Status',
        ];

        $rows = [];
        foreach ($records as $index => $mustahiq) {
            $rows[] = [
                $index + 1,
                $mustahiq->nomor_induk,
                $mustahiq->nama_lengkap,
                $mustahiq->jenis_kelamin_label,
                $mustahiq->usia,
                $mustahiq->alamat,
                $mustahiq->asrama?->nama_asrama ?? '-',
                $mustahiq->asrama?->kode_asrama ?? '-',
                $mustahiq->golongan,
                $mustahiq->tanggal_masuk ? $mustahiq->tanggal_masuk->format('d/m/Y') : '-',
                $mustahiq->tanggal_keluar ? $mustahiq->tanggal_keluar->format('d/m/Y') : '-',
                $mustahiq->is_aktif ? 'Aktif' : 'Sudah Keluar',
            ];
        }

        $filename = 'data-mustahiq-'.now()->format('Ymd-His').'.csv';

        return $csvExporter->streamDownload($filename, $headers, $rows);
    }

    /**
     * Membangun query filter mustahiq yang digunakan oleh halaman daftar dan ekspor.
     *
     * @return array{query: Builder<Mustahiq>, cari: string, asramaId: mixed, jenisKelamin: string, golongan: string, status: string, isAdminCabang: bool, assignedAsramaId: ?int}
     */
    protected function buildFilteredQuery(Request $request): array
    {
        $cari = $request->string('cari')->trim()->toString();
        $asramaId = $request->input('asrama_id');
        $jenisKelamin = $request->string('jenis_kelamin')->trim()->toString();
        $golongan = $request->string('golongan')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $isAdminCabang = $request->user()?->isAdminCabang() ?? false;
        $assignedAsramaId = $isAdminCabang ? $request->user()?->asrama_id : null;

        $query = Mustahiq::query()->with('asrama');

        if ($isAdminCabang) {
            $asramaId = $assignedAsramaId;
            $query->where('asrama_id', $assignedAsramaId ?? 0);
        }

        if ($cari !== '') {
            $query->search($cari);
        }

        if (! empty($asramaId) && ! $isAdminCabang) {
            $query->where('asrama_id', (int) $asramaId);
        } elseif (! $isAdminCabang) {
            $asramaId = '';
        }

        if (in_array($jenisKelamin, ['L', 'P'], true)) {
            $query->where('jenis_kelamin', $jenisKelamin);
        } else {
            $jenisKelamin = '';
        }

        if (in_array($golongan, Mustahiq::GOLONGAN_OPTIONS, true)) {
            $query->where('golongan', $golongan);
        } else {
            $golongan = '';
        }

        if (in_array($status, ['aktif', 'keluar'], true)) {
            $query->status($status);
        } else {
            $status = '';
        }

        return [
            'query' => $query,
            'cari' => $cari,
            'asramaId' => $asramaId,
            'jenisKelamin' => $jenisKelamin,
            'golongan' => $golongan,
            'status' => $status,
            'isAdminCabang' => $isAdminCabang,
            'assignedAsramaId' => $assignedAsramaId,
        ];
    }

    /**
     * Menampilkan formulir penambahan data mustahiq baru.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', Mustahiq::class);

        $user = $request->user();
        $asramas = Asrama::where('status_aktif', true)
            ->when($user?->isAdminCabang(), fn (Builder $q) => $q->where('id', $user->asrama_id ?? 0))
            ->orderBy('nama_asrama')
            ->get();
        $golonganOptions = Mustahiq::GOLONGAN_OPTIONS;

        return view('shared.mustahiq.create', compact('asramas', 'golonganOptions'));
    }

    /**
     * Endpoint API pratinjau nomor induk mustahiq berikutnya (AJAX).
     */
    public function previewNomorInduk(Request $request, NomorIndukGenerator $generator): JsonResponse
    {
        $this->authorize('create', Mustahiq::class);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tanggal_masuk' => ['required', 'date'],
            'asrama_id' => ['nullable', 'integer', 'exists:asrama,id'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap mustahiq wajib diisi.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date' => 'Format tanggal masuk tidak valid.',
            'asrama_id.exists' => 'Asrama yang dipilih tidak valid atau belum terdaftar.',
        ]);

        try {
            $result = $generator->preview($validated['nama_lengkap'], $validated['tanggal_masuk'], Mustahiq::class);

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
     * Menyimpan data mustahiq baru ke database dengan penomoran induk otomatis.
     */
    public function store(StoreMustahiqRequest $request, NomorIndukGenerator $generator): RedirectResponse
    {
        $this->authorize('create', Mustahiq::class);

        $validated = $request->validated();

        $mustahiq = DB::transaction(function () use ($validated, $generator): Mustahiq {
            $nomorIndukData = $generator->generateForCreation(
                $validated['nama_lengkap'],
                $validated['tanggal_masuk'],
                Mustahiq::class
            );

            $validated['nomor_induk'] = $nomorIndukData['nomor_induk'];

            return Mustahiq::create($validated);
        });

        return redirect()
            ->route('mustahiq.index')
            ->with('success', "Data mustahiq '{$mustahiq->nama_lengkap}' ({$mustahiq->nomor_induk}) berhasil ditambahkan.");
    }

    /**
     * Menampilkan halaman detail informasi lengkap mustahiq.
     */
    public function show(Mustahiq $mustahiq): View
    {
        $this->authorize('view', $mustahiq);

        $mustahiq->load('asrama');

        return view('shared.mustahiq.show', compact('mustahiq'));
    }

    /**
     * Menampilkan formulir edit data mustahiq.
     */
    public function edit(Request $request, Mustahiq $mustahiq): View
    {
        $this->authorize('update', $mustahiq);

        $user = $request->user();
        if ($user?->isAdminCabang()) {
            $asramas = Asrama::where('id', $user->asrama_id ?? 0)->get();
        } else {
            $asramas = Asrama::where('status_aktif', true)
                ->orWhere('id', $mustahiq->asrama_id)
                ->orderBy('nama_asrama')
                ->get();
        }
        $golonganOptions = Mustahiq::GOLONGAN_OPTIONS;

        return view('shared.mustahiq.edit', compact('mustahiq', 'asramas', 'golonganOptions'));
    }

    /**
     * Memperbarui data mustahiq di database.
     * Nomor induk bersifat permanen dan tidak diubah pada mode edit.
     */
    public function update(UpdateMustahiqRequest $request, Mustahiq $mustahiq): RedirectResponse
    {
        $this->authorize('update', $mustahiq);

        $validated = $request->validated();
        unset($validated['nomor_induk']);

        $mustahiq->update($validated);

        return redirect()
            ->route('mustahiq.index')
            ->with('success', "Perubahan data mustahiq '{$mustahiq->nama_lengkap}' berhasil disimpan.");
    }
}
