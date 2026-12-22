<?php

// BAGIAN: PENGURUS PUSAT - Controller Dashboard Analitik & Ringkasan Pusat

namespace App\Shared\Pusat\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Asrama;
use App\Shared\Pusat\Services\MonitoringService;
use App\Shared\Types\EvaluationStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected MonitoringService $service
    ) {}

    public function index(Request $request): View
    {
        $kkm = (float) $request->input('kkm', EvaluationStatus::KKM_DEFAULT);
        $dashboardData = $this->service->getDashboardData(['kkm' => $kkm]);
        $activityMonitoring = $this->service->getActivityMonitoringData(
            $request->only(['asrama_id', 'periode', 'tanggal', 'tanggal_mulai', 'tanggal_selesai', 'kategori'])
        );
        $asramas = Asrama::withCount('anakAsuh')->orderBy('nama_asrama')->get();

        return view('shared.pusat.views.dashboard.index', compact(
            'dashboardData',
            'activityMonitoring',
            'asramas',
            'kkm'
        ));
    }

    /**
     * Endpoint JSON untuk memuat detail kegiatan beserta dokumentasi foto saat batang grafik diklik.
     */
    public function kegiatanDetail(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'asrama_id' => ['required', 'integer', 'exists:asrama,id'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date'],
            'kategori' => ['nullable', 'string', 'max:100'],
        ]);

        $detail = $this->service->getActivityDetailsForModal(
            (int) $validated['asrama_id'],
            (string) $validated['tanggal_mulai'],
            (string) $validated['tanggal_selesai'],
            $validated['kategori'] ?? null
        );

        return response()->json([
            'success' => true,
            'data' => $detail,
        ]);
    }
}
