<?php

namespace App\Shared\Controllers;

use App\AdminPusat\Requests\UpdateAsramaRequest;
use App\Http\Controllers\Controller;
use App\Models\Asrama;
use App\Shared\Requests\StoreAsramaRequest;
use App\Shared\Services\AsramaCodeGenerator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AsramaController extends Controller
{
    /**
     * Menampilkan daftar asrama dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        if (Auth::user()?->isAdminCabang()) {
            abort(403, 'Admin Cabang tidak memiliki izin untuk mengelola data asrama.');
        }

        $cari = $request->string('cari')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $wilayah = $request->string('wilayah')->trim()->toString();

        $query = Asrama::query();

        if ($cari !== '') {
            $query->search($cari);
        }

        if ($status === 'aktif') {
            $query->where('status_aktif', true);
        } elseif ($status === 'nonaktif') {
            $query->where('status_aktif', false);
        }

        if ($wilayah !== '') {
            $query->where('wilayah', $wilayah);
        }

        $asramas = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Asrama::count(),
            'aktif' => Asrama::where('status_aktif', true)->count(),
            'nonaktif' => Asrama::where('status_aktif', false)->count(),
            'total_wilayah' => Asrama::whereNotNull('wilayah')->where('wilayah', '!=', '')->distinct()->count('wilayah'),
        ];

        $wilayahOptions = Asrama::query()
            ->whereNotNull('wilayah')
            ->where('wilayah', '!=', '')
            ->distinct()
            ->orderBy('wilayah')
            ->pluck('wilayah');

        return view('shared.asrama.index', compact(
            'asramas',
            'stats',
            'wilayahOptions',
            'cari',
            'status',
            'wilayah'
        ));
    }

    /**
     * Menampilkan formulir penambahan asrama baru.
     */
    public function create(AsramaCodeGenerator $codeGenerator): View
    {
        abort_unless(Auth::user()?->isAdminPusat(), 403, 'Hanya Admin Pusat yang dapat menambah asrama.');

        $nextKodeAsrama = $codeGenerator->peekNext();

        return view('shared.asrama.create', compact('nextKodeAsrama'));
    }

    /**
     * Menyimpan data asrama baru ke database.
     */
    public function store(StoreAsramaRequest $request, AsramaCodeGenerator $codeGenerator): RedirectResponse
    {
        abort_unless(Auth::user()?->isAdminPusat(), 403, 'Hanya Admin Pusat yang dapat menambah asrama.');

        $validated = $request->validated();
        $validated['status_aktif'] = $request->boolean('status_aktif', true);

        $asrama = DB::transaction(function () use ($validated, $codeGenerator): Asrama {
            $asrama = new Asrama($validated);
            $asrama->kode_asrama = $codeGenerator->next();
            $asrama->save();

            return $asrama;
        });

        return redirect()
            ->route('asrama.index')
            ->with('success', "Asrama '{$asrama->nama_asrama}' ({$asrama->kode_asrama}) berhasil ditambahkan.");
    }

    /**
     * Menampilkan halaman detail informasi lengkap asrama.
     */
    public function show(Asrama $asrama): View
    {
        if (Auth::user()?->isAdminCabang()) {
            abort(403, 'Admin Cabang tidak memiliki izin untuk melihat detail asrama.');
        }

        $asrama->loadCount(['anakAsuh', 'users', 'kegiatanHarian'])
            ->load(['anakAsuh' => fn ($query) => $query->orderBy('nama_lengkap')]);

        return view('shared.asrama.show', compact('asrama'));
    }

    /**
     * Menampilkan formulir edit data asrama.
     */
    public function edit(Asrama $asrama): View
    {
        abort_unless(Auth::user()?->isAdminPusat(), 403, 'Hanya Admin Pusat yang dapat mengedit asrama.');

        return view('shared.asrama.edit', compact('asrama'));
    }

    /**
     * Memperbarui data asrama yang sudah ada.
     */
    public function update(UpdateAsramaRequest $request, Asrama $asrama): RedirectResponse
    {
        abort_unless(Auth::user()?->isAdminPusat(), 403, 'Hanya Admin Pusat yang dapat memperbarui asrama.');

        $validated = $request->validated();
        $validated['status_aktif'] = $request->boolean('status_aktif', false);

        $asrama->update($validated);

        return redirect()
            ->route('asrama.index')
            ->with('success', "Perubahan data asrama '{$asrama->nama_asrama}' berhasil disimpan.");
    }

    /**
     * Mengaktifkan atau menonaktifkan status asrama.
     */
    public function toggleStatus(Asrama $asrama): RedirectResponse
    {
        abort_unless(Auth::user()?->isAdminPusat(), 403, 'Hanya Admin Pusat yang dapat mengubah status asrama.');

        $statusBaru = ! $asrama->status_aktif;
        $asrama->update(['status_aktif' => $statusBaru]);

        $statusTeks = $statusBaru ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()
            ->back()
            ->with('success', "Asrama '{$asrama->nama_asrama}' berhasil {$statusTeks}.");
    }

    /**
     * Menghapus data asrama secara aman jika belum memiliki relasi operasional.
     */
    public function destroy(Asrama $asrama): RedirectResponse
    {
        abort_unless(Auth::user()?->isAdminPusat(), 403, 'Hanya Admin Pusat yang dapat menghapus asrama.');

        if (
            $asrama->anakAsuh()->exists()
            || $asrama->mustahiq()->exists()
            || $asrama->users()->exists()
            || $asrama->kegiatanHarian()->exists()
            || $asrama->evaluasiDiniyah()->exists()
        ) {
            return redirect()
                ->back()
                ->with('error', "Asrama '{$asrama->nama_asrama}' tidak dapat dihapus karena masih memiliki data anak asuh, mustahiq, akun pengurus, atau riwayat kegiatan/evaluasi terkait.");
        }

        $namaAsrama = $asrama->nama_asrama;
        $kodeAsrama = $asrama->kode_asrama;

        DB::transaction(static function () use ($asrama): void {
            $asrama->delete();
        });

        return redirect()
            ->route('asrama.index')
            ->with('success', "Asrama '{$namaAsrama}' ({$kodeAsrama}) berhasil dihapus.");
    }
}
