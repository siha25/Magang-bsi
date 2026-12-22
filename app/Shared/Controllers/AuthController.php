<?php

// BAGIAN: SHARED - Autentikasi Pengguna & Inisialisasi Sesi Cabang

namespace App\Shared\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Shared\Auth\CabangSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            $target = $user->isAdminCabang() ? route('cabang.dashboard') : route('dashboard');

            return redirect()->intended($target);
        }

        return view('shared.auth.login');
    }

    /**
     * Memproses percobaan login pengguna.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $this->ensureIsNotRateLimited($request);

        $remember = $request->boolean('remember');
        $user = User::where('email', $credentials['email'])->first();

        if (! $user) {
            RateLimiter::hit($this->throttleKey($request), 60);

            throw ValidationException::withMessages([
                'email' => 'Alamat email tidak ditemukan atau belum terdaftar.',
            ]);
        }

        // Melakukan autentikasi kredensial dasar
        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($this->throttleKey($request), 60);

            throw ValidationException::withMessages([
                'password' => 'Kata sandi yang Anda masukkan salah.',
            ]);
        }

        // Memastikan status akun aktif
        $user = Auth::user();
        if (! $user->status_aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda dinonaktifkan. Silakan hubungi Administrator Pusat.',
            ]);
        }

        // Simpan cabang_id ke session saat user cabang login
        if ($user->isAdminCabang()) {
            $request->session()->put(CabangSession::SESSION_KEY, (int) $user->asrama_id);
        }

        // Bersihkan hit rate limiter setelah login berhasil
        RateLimiter::clear($this->throttleKey($request));

        // Regenerasi session ID untuk mencegah serangan session fixation
        $request->session()->regenerate();

        $target = $user->isAdminCabang() ? route('cabang.dashboard') : route('dashboard');

        return redirect()->intended($target);
    }

    /**
     * Melakukan logout pengguna, menginvalidasi session, dan meregenerasi token CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Memastikan request belum mencapai batas maksimal percobaan login.
     *
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(Request $request): void
    {
        $key = $this->throttleKey($request);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Mendapatkan kunci unik throttling login berdasarkan email dan IP pengguna.
     */
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
    }
}
