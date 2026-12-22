<?php

namespace App\Shared\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    /**
     * Menampilkan halaman awal publik (Landing Page) bagi pengunjung,
     * atau mengarahkan pengguna yang sudah login ke dashboard sesuai role.
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();

            if (! $user?->status_aktif) {
                return redirect()->route('dashboard');
            }

            if ($user->isAdminCabang()) {
                return redirect()->route('cabang.dashboard');
            }

            if ($user->isAdminPusat() || $user->isPimpinanPusat()) {
                return redirect()->route('pusat.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return view('shared.landing');
    }
}
