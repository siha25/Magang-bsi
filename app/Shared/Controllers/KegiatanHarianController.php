<?php

namespace App\Shared\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Asrama;
use App\Models\KategoriKegiatan;
use App\Models\KegiatanHarian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class KegiatanHarianController extends Controller
{
    public function index(Request $request): View
    {
        $relations = ['asrama', 'penginput'];
        if (KategoriKegiatan::hasTable() && Schema::hasColumn('kegiatan_harian', 'kategori_kegiatan_id')) {
            $relations[] = 'kategoriKegiatan';
        }

        $query = KegiatanHarian::query()
            ->byRole()
            ->with($relations);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kegiatan', $request->date('tanggal'));
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('asrama_id')) {
            $query->where('asrama_id', $request->input('asrama_id'));
        }

        $kegiatans = $query->orderByDesc('tanggal_kegiatan')->paginate(10)->withQueryString();

        $asramaOptions = Asrama::query()
            ->when(
                Auth::user()?->isAdminCabang(),
                fn ($query) => $query->where('id', Auth::user()->asrama_id ?? 0)
            )
            ->orderBy('nama_asrama')
            ->get();

        return view('shared.kegiatan-harian.index', compact('kegiatans', 'asramaOptions'));
    }

    public function show(int $kegiatanHarian): View
    {
        $relations = ['asrama', 'penginput', 'dokumentasi'];
        if (KategoriKegiatan::hasTable() && Schema::hasColumn('kegiatan_harian', 'kategori_kegiatan_id')) {
            $relations[] = 'kategoriKegiatan';
        }

        $kegiatan = KegiatanHarian::query()
            ->byRole()
            ->with($relations)
            ->findOrFail($kegiatanHarian);

        return view('shared.kegiatan-harian.show', compact('kegiatan'));
    }

    public function create(): View
    {
        $asramas = Auth::user()?->isAdminPusat()
            ? Asrama::orderBy('nama_asrama')->get()
            : collect([Auth::user()?->asrama])->filter();

        $kategoriList = KategoriKegiatan::safeActive();

        return view('shared.kegiatan-harian.create', compact('asramas', 'kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asrama_id' => ['required', 'integer', 'exists:asrama,id'],
            'tanggal_kegiatan' => ['required', 'date'],
            'kategori' => ['required', 'string'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'deskripsi' => ['nullable', 'string'],
            'jumlah_peserta' => ['required', 'integer', 'min:0'],
            'foto_dokumentasi' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'jam_selesai.after' => 'Jam selesai tidak boleh lebih awal dari jam mulai.',
            'foto_dokumentasi.image' => 'File dokumentasi harus berupa gambar.',
            'foto_dokumentasi.mimes' => 'Format file dokumentasi harus JPG, JPEG, PNG, atau WEBP.',
            'foto_dokumentasi.max' => 'Ukuran foto dokumentasi maksimal 5 MB.',
        ]);

        if (Auth::user()?->isAdminCabang() && (int) $validated['asrama_id'] !== (int) Auth::user()->asrama_id) {
            abort(403, 'Anda hanya dapat mengelola kegiatan asrama Anda sendiri.');
        }

        if (KategoriKegiatan::hasTable() && Schema::hasColumn('kegiatan_harian', 'kategori_kegiatan_id')) {
            $kategoriModel = KategoriKegiatan::where('kode', $validated['kategori'])->first();
            if ($kategoriModel) {
                $validated['kategori_kegiatan_id'] = $kategoriModel->id;
            }
        }

        if ($request->hasFile('foto_dokumentasi')) {
            $path = $request->file('foto_dokumentasi')->store('kegiatan-harian', 'public');
            $validated['foto_dokumentasi'] = $path;
        }

        $validated['penginput_id'] = Auth::id();

        KegiatanHarian::create($validated);

        return redirect()->route('kegiatan-harian.index')->with('success', 'Kegiatan harian berhasil disimpan.');
    }
}
