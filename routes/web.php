<?php

// BAGIAN: SHARED - Definisi Rute Operasional Sistem Multi-Cabang & Pusat

use App\AdminPusat\Controllers\CabangController;
use App\AdminPusat\Controllers\KategoriKegiatanController as PusatKategoriKegiatanController;
use App\AdminPusat\Controllers\KelolaCabangController as PusatKelolaCabangController;
use App\AdminPusat\Controllers\UserController;
use App\Cabang\Controllers\AnakAsuhController as CabangAnakAsuhController;
use App\Cabang\Controllers\DashboardController as CabangDashboardController;
use App\Cabang\Controllers\DiniyahController as CabangDiniyahController;
use App\Cabang\Controllers\HafalanHadistController as CabangHafalanHadistController;
use App\Cabang\Controllers\HafalanQuranController as CabangHafalanQuranController;
use App\Cabang\Controllers\KegiatanHarianController as CabangKegiatanHarianController;
use App\Cabang\Controllers\PengaturanController;
use App\Cabang\Controllers\ProfilCabangController;
use App\Shared\Controllers\AnakAsuhController;
use App\Shared\Controllers\AsramaController;
use App\Shared\Controllers\AuthController;
use App\Shared\Controllers\DashboardController;
use App\Shared\Controllers\DokumentasiKegiatanController;
use App\Shared\Controllers\EvaluasiDiniyahController;
use App\Shared\Controllers\KegiatanHarianController;
use App\Shared\Controllers\LandingController;
use App\Shared\Controllers\MustahiqController;
use App\Shared\Pusat\Controllers\DashboardController as PusatDashboardController;
use App\Shared\Pusat\Controllers\EvaluasiDiniyahController as PusatEvaluasiDiniyahController;
use App\Shared\Pusat\Controllers\HafalanHadistController as PusatHafalanHadistController;
use App\Shared\Pusat\Controllers\LaporanController as PusatLaporanController;
use App\Shared\Pusat\Controllers\MonitoringDiniyahController as PusatMonitoringDiniyahController;
use App\Shared\Pusat\Controllers\MonitoringKegiatanController as PusatMonitoringKegiatanController;
use App\Shared\Pusat\Controllers\PengaturanController as PusatPengaturanController;
use App\Shared\Pusat\Controllers\ProfilController as PusatProfilController;
use App\Shared\Pusat\Controllers\ReviewHafalanController as PusatReviewHafalanController;
use Illuminate\Support\Facades\Route;

// Halaman Awal Publik (Landing Page)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Rute Autentikasi Pengurus
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute Operasional Sistem (Wajib Login & Akun Aktif)
Route::middleware(['auth', 'active'])->group(function () {

    // Rute Dashboard Umum
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('role:admin_pusat,admin_cabang,pimpinan_pusat');

    // =========================================================================
    // MODUL PENGURUS CABANG (Operasional Input Data Cabang Sendiri)
    // =========================================================================
    Route::prefix('cabang')->name('cabang.')->middleware('role:admin_cabang')->group(function () {
        Route::get('/', [CabangDashboardController::class, 'index'])->name('dashboard');

        // Input & Rekap Kegiatan Harian Cabang
        Route::prefix('kegiatan-harian')->name('kegiatan-harian.')->group(function () {
            Route::get('/', [CabangKegiatanHarianController::class, 'index'])->name('index');
            Route::get('/create', [CabangKegiatanHarianController::class, 'create'])->name('create');
            Route::post('/', [CabangKegiatanHarianController::class, 'store'])->name('store');
            Route::get('/{id}', [CabangKegiatanHarianController::class, 'show'])->name('show');
        });

        // Input & Evaluasi Hafalan Al-Qur'an Cabang
        Route::prefix('hafalan-quran')->name('hafalan-quran.')->group(function () {
            Route::get('/', [CabangHafalanQuranController::class, 'index'])->name('index');
            Route::get('/create', [CabangHafalanQuranController::class, 'create'])->name('create');
            Route::post('/', [CabangHafalanQuranController::class, 'store'])->name('store');
            Route::get('/{id}', [CabangHafalanQuranController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [CabangHafalanQuranController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CabangHafalanQuranController::class, 'update'])->name('update');
        });

        // Input & Evaluasi Hafalan Hadist Cabang
        Route::prefix('hafalan-hadist')->name('hafalan-hadist.')->group(function () {
            Route::get('/', [CabangHafalanHadistController::class, 'index'])->name('index');
            Route::get('/create', [CabangHafalanHadistController::class, 'create'])->name('create');
            Route::post('/', [CabangHafalanHadistController::class, 'store'])->name('store');
            Route::get('/{id}', [CabangHafalanHadistController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [CabangHafalanHadistController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CabangHafalanHadistController::class, 'update'])->name('update');
        });

        // Input & Evaluasi Pengetahuan Diniyah Cabang
        Route::prefix('diniyah')->name('diniyah.')->group(function () {
            Route::get('/', [CabangDiniyahController::class, 'index'])->name('index');
            Route::get('/create', [CabangDiniyahController::class, 'create'])->name('create');
            Route::post('/', [CabangDiniyahController::class, 'store'])->name('store');
            Route::get('/{id}', [CabangDiniyahController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [CabangDiniyahController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CabangDiniyahController::class, 'update'])->name('update');
        });

        // Daftar Santri Cabang
        Route::get('/santri', [CabangAnakAsuhController::class, 'index'])->name('santri.index');

        // Profil Cabang
        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [ProfilCabangController::class, 'index'])->name('index');
            Route::put('/', [ProfilCabangController::class, 'update'])->name('update');
        });

        // Pengaturan Sistem & Bahasa Cabang
        Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
            Route::get('/', [PengaturanController::class, 'index'])->name('index');
            Route::put('/', [PengaturanController::class, 'update'])->name('update');
            Route::post('/ganti-bahasa', [PengaturanController::class, 'switchLocale'])->name('ganti-bahasa');
        });
    });

    // =========================================================================
    // MODUL PENGURUS PUSAT (Monitoring, Analitik, & Manajemen Multi-Cabang)
    // =========================================================================
    Route::prefix('pusat')->name('pusat.')->middleware('role:pusat')->group(function () {
        Route::get('/', [PusatDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/kegiatan-detail', [PusatDashboardController::class, 'kegiatanDetail'])->name('dashboard.kegiatan-detail');

        // Ganti Bahasa (i18n) - Shortcut navbar Pusat
        Route::post('/ganti-bahasa', [PusatPengaturanController::class, 'switchLocale'])->name('ganti-bahasa');

        // Profil Akun Pengurus Pusat (Admin Pendik & Manager)
        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [PusatProfilController::class, 'index'])->name('index');
            Route::put('/', [PusatProfilController::class, 'update'])->name('update');
            Route::put('/password', [PusatProfilController::class, 'updatePassword'])->name('update-password');
        });

        // Pengaturan Sistem & Bahasa Pengurus Pusat
        Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
            Route::get('/', [PusatPengaturanController::class, 'index'])->name('index');
            Route::put('/', [PusatPengaturanController::class, 'update'])->name('update');
            Route::post('/ganti-bahasa', [PusatPengaturanController::class, 'switchLocale'])->name('ganti-bahasa');
        });

        // Pusat Laporan & Rekapitulasi Seluruh Cabang
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [PusatLaporanController::class, 'index'])->name('index');
            Route::get('/export', [PusatLaporanController::class, 'exportCsv'])->name('export');
        });

        // Monitoring Kegiatan Harian Nasional (Read-Only)
        Route::get('/monitoring-kegiatan', [PusatMonitoringKegiatanController::class, 'index'])->name('monitoring-kegiatan.index');

        // Monitoring Capaian Diniyah Nasional (Read-Only)
        Route::get('/monitoring-diniyah', [PusatMonitoringDiniyahController::class, 'index'])->name('monitoring-diniyah.index');

        // Evaluasi Ringan Diniyah untuk Santri di Bawah Batas KKM
        Route::get('/evaluasi-diniyah', [PusatEvaluasiDiniyahController::class, 'index'])->name('evaluasi-diniyah.index');
        Route::post('/evaluasi-diniyah/{id}/catatan', [PusatEvaluasiDiniyahController::class, 'simpanCatatan'])->name('evaluasi-diniyah.simpan-catatan');

        // Review & Persetujuan Hafalan (hanya daftar & detail bisa diakses role:pusat)
        // Aksi mutasi (approve/revisi) memerlukan role admin_pusat — dicek eksplisit di controller
        Route::prefix('review-hafalan')->name('review-hafalan.')->group(function () {
            Route::get('/quran', [PusatReviewHafalanController::class, 'indexQuran'])->name('quran.index');
            Route::get('/hadis', [PusatReviewHafalanController::class, 'indexHadis'])->name('hadis.index');
            Route::get('/{id}', [PusatReviewHafalanController::class, 'show'])->name('show');
            Route::post('/{id}/approve', [PusatReviewHafalanController::class, 'approve'])->name('approve');
            Route::post('/{id}/approve-revisi', [PusatReviewHafalanController::class, 'approveWithRevisi'])->name('approve-revisi');
        });

        // Monitoring & Evaluasi Hafalan Hadist Pusat
        Route::prefix('hafalan-hadist')->name('hafalan-hadist.')->group(function () {
            Route::get('/', [PusatHafalanHadistController::class, 'index'])->name('index');
            Route::get('/create', [PusatHafalanHadistController::class, 'create'])->name('create');
            Route::post('/', [PusatHafalanHadistController::class, 'store'])->name('store');
            Route::get('/{id}', [PusatHafalanHadistController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PusatHafalanHadistController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PusatHafalanHadistController::class, 'update'])->name('update');
        });

        // Manajemen Akun & Wilayah Cabang (Khusus Admin Pusat)
        Route::prefix('kelola-cabang')->name('kelola-cabang.')->middleware('role:admin_pusat')->group(function () {
            Route::get('/', [PusatKelolaCabangController::class, 'index'])->name('index');
            Route::get('/create', [PusatKelolaCabangController::class, 'create'])->name('create');
            Route::post('/', [PusatKelolaCabangController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PusatKelolaCabangController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PusatKelolaCabangController::class, 'update'])->name('update');
            Route::post('/{id}/reset-password', [PusatKelolaCabangController::class, 'resetPassword'])->name('reset-password');
            Route::patch('/{id}/toggle-status', [PusatKelolaCabangController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Pengelolaan Master Kategori Kegiatan Multi-Cabang (Khusus Admin Pusat)
        Route::prefix('kategori-kegiatan')->name('kategori-kegiatan.')->middleware('role:admin_pusat')->group(function () {
            Route::get('/', [PusatKategoriKegiatanController::class, 'index'])->name('index');
            Route::post('/', [PusatKategoriKegiatanController::class, 'store'])->name('store');
            Route::put('/{id}', [PusatKategoriKegiatanController::class, 'update'])->name('update');
            Route::patch('/{id}/toggle-status', [PusatKategoriKegiatanController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{id}', [PusatKategoriKegiatanController::class, 'destroy'])->name('destroy');
        });
    });

    // =========================================================================
    // MODUL EXISTING / SHARED (Kompatibilitas Penuh & Backward Compatibility)
    // =========================================================================

    // Modul Data Asrama
    Route::prefix('asrama')->name('asrama.')->group(function () {
        Route::get('/', [AsramaController::class, 'index'])->name('index')->middleware('role:admin_pusat,admin_cabang,pimpinan_pusat');
        Route::get('/tambah', [AsramaController::class, 'create'])->name('create')->middleware('role:admin_pusat');
        Route::post('/', [AsramaController::class, 'store'])->name('store')->middleware('role:admin_pusat');
        Route::get('/{asrama}', [AsramaController::class, 'show'])->name('show')->middleware('role:admin_pusat,pimpinan_pusat')->whereNumber('asrama');
        Route::get('/{asrama}/edit', [AsramaController::class, 'edit'])->name('edit')->middleware('role:admin_pusat')->whereNumber('asrama');
        Route::put('/{asrama}', [AsramaController::class, 'update'])->name('update')->middleware('role:admin_pusat')->whereNumber('asrama');
        Route::patch('/{asrama}/toggle-status', [AsramaController::class, 'toggleStatus'])->name('toggle-status')->middleware('role:admin_pusat')->whereNumber('asrama');
        Route::delete('/{asrama}', [AsramaController::class, 'destroy'])->name('destroy')->middleware('role:admin_pusat')->whereNumber('asrama');
    });

    // Modul Data Anak Asuh
    Route::prefix('anak-asuh')->name('anak-asuh.')->group(function () {
        Route::get('/', [AnakAsuhController::class, 'index'])->name('index')->middleware('role:admin_pusat,admin_cabang,pimpinan_pusat');
        Route::get('/export', [AnakAsuhController::class, 'export'])->name('export')->middleware('role:admin_pusat,admin_cabang');
        Route::get('/preview-nomor-induk', [AnakAsuhController::class, 'previewNomorInduk'])->name('preview-nomor-induk')->middleware('role:admin_pusat,admin_cabang');
        Route::get('/tambah', [AnakAsuhController::class, 'create'])->name('create')->middleware('role:admin_pusat,admin_cabang');
        Route::post('/', [AnakAsuhController::class, 'store'])->name('store')->middleware('role:admin_pusat,admin_cabang');
        Route::get('/{anakAsuh}', [AnakAsuhController::class, 'show'])->name('show')->middleware('role:admin_pusat,admin_cabang,pimpinan_pusat')->whereNumber('anakAsuh');
        Route::get('/{anakAsuh}/edit', [AnakAsuhController::class, 'edit'])->name('edit')->middleware('role:admin_pusat,admin_cabang')->whereNumber('anakAsuh');
        Route::put('/{anakAsuh}', [AnakAsuhController::class, 'update'])->name('update')->middleware('role:admin_pusat,admin_cabang')->whereNumber('anakAsuh');
        Route::delete('/{anakAsuh}', [AnakAsuhController::class, 'destroy'])->name('destroy')->middleware('role:admin_pusat,admin_cabang')->whereNumber('anakAsuh');
    });

    // Modul Data Mustahiq (Admin Pendik & Semua Cabang)
    Route::prefix('mustahiq')->name('mustahiq.')->middleware('role:admin_pusat,admin_cabang')->group(function () {
        Route::get('/', [MustahiqController::class, 'index'])->name('index');
        Route::get('/export', [MustahiqController::class, 'export'])->name('export');
        Route::get('/preview-nomor-induk', [MustahiqController::class, 'previewNomorInduk'])->name('preview-nomor-induk');
        Route::get('/tambah', [MustahiqController::class, 'create'])->name('create');
        Route::post('/', [MustahiqController::class, 'store'])->name('store');
        Route::get('/{mustahiq}', [MustahiqController::class, 'show'])->name('show')->whereNumber('mustahiq');
        Route::get('/{mustahiq}/edit', [MustahiqController::class, 'edit'])->name('edit')->whereNumber('mustahiq');
        Route::put('/{mustahiq}', [MustahiqController::class, 'update'])->name('update')->whereNumber('mustahiq');
    });

    // Modul Kegiatan Harian
    Route::prefix('kegiatan-harian')->name('kegiatan-harian.')->group(function () {
        Route::get('/', [KegiatanHarianController::class, 'index'])->name('index')->middleware('role:admin_pusat,admin_cabang,pimpinan_pusat');
        Route::get('/tambah', [KegiatanHarianController::class, 'create'])->name('create')->middleware('role:admin_pusat,admin_cabang');
        Route::post('/', [KegiatanHarianController::class, 'store'])->name('store')->middleware('role:admin_pusat,admin_cabang');
        Route::get('/{kegiatanHarian}', [KegiatanHarianController::class, 'show'])->name('show')->middleware('role:admin_pusat,admin_cabang,pimpinan_pusat');
    });

    // Akses Privat & Aman Dokumentasi Foto Kegiatan
    Route::get('dokumentasi-kegiatan/{id}', [DokumentasiKegiatanController::class, 'showFile'])->name('kegiatan-harian.dokumentasi.show');
    Route::get('kegiatan-harian-legacy-foto/{id}', [DokumentasiKegiatanController::class, 'showLegacyFoto'])->name('kegiatan-harian.legacy-foto');

    // Modul Evaluasi Diniyah
    Route::prefix('evaluasi-diniyah')->name('evaluasi-diniyah.')->group(function () {
        Route::get('/', [EvaluasiDiniyahController::class, 'index'])->name('index')->middleware('role:admin_pusat,admin_cabang,pimpinan_pusat');
        Route::get('/tambah', [EvaluasiDiniyahController::class, 'create'])->name('create')->middleware('role:admin_pusat,admin_cabang');
        Route::post('/', [EvaluasiDiniyahController::class, 'store'])->name('store')->middleware('role:admin_pusat,admin_cabang');
        Route::get('/asrama/{asramaId}/santri', [EvaluasiDiniyahController::class, 'getSantriByAsrama'])->name('santri-by-asrama')->middleware('role:admin_pusat,admin_cabang');
        Route::get('/{evaluasiDiniyah}', [EvaluasiDiniyahController::class, 'show'])->name('show')->middleware('role:admin_pusat,admin_cabang,pimpinan_pusat');
        Route::get('/{evaluasiDiniyah}/edit', [EvaluasiDiniyahController::class, 'edit'])->name('edit')->middleware('role:admin_pusat,admin_cabang');
        Route::put('/{evaluasiDiniyah}', [EvaluasiDiniyahController::class, 'update'])->name('update')->middleware('role:admin_pusat,admin_cabang');
        Route::delete('/{evaluasiDiniyah}', [EvaluasiDiniyahController::class, 'destroy'])->name('destroy')->middleware('role:admin_pusat,admin_cabang');
    });

    // Rute Legacy Manajemen Data Cabang (Diamankan untuk Lingkungan Produksi)
    Route::prefix('data-cabang')->middleware('role:admin_pusat')->group(function () {
        Route::get('/', [CabangController::class, 'index'])->name('cabang.index');
        Route::get('/tambah', [CabangController::class, 'create'])->name('cabang.create');
        Route::post('/', [CabangController::class, 'store'])->name('cabang.store');
        Route::get('/{cabang}/edit', [CabangController::class, 'edit'])->name('cabang.edit');
        Route::put('/{cabang}', [CabangController::class, 'update'])->name('cabang.update');
        Route::patch('/{cabang}/toggle-status', [CabangController::class, 'toggleStatus'])->name('cabang.toggle-status');
    });

    // Modul Pengelola Akun Pengguna (Khusus Admin Pusat)
    Route::prefix('pengguna')->name('users.')->middleware('role:admin_pusat')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/tambah', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
        Route::patch('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});
