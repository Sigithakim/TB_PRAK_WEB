<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller untuk menangani autentikasi pengguna (login dan logout)
 * 
 * Controller ini mengatur proses login, logout, dan redirect user
 * berdasarkan role mereka (admin atau user biasa)
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login
     * 
     * Method ini dipanggil saat user mengakses route 'login'
     * dan menampilkan form login
     * 
     * @return View Halaman login (resources/views/auth/login.blade.php)
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna
     * 
     * Method ini dipanggil saat user submit form login.
     * Alur proses:
     * 1. Validasi kredensial (email & password)
     * 2. Regenerasi session untuk keamanan
     * 3. Cek role user (admin atau user biasa)
     * 4. Redirect ke dashboard yang sesuai
     * 
     * @param LoginRequest $request Request yang sudah tervalidasi
     * @return RedirectResponse Redirect ke dashboard admin atau user
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Melakukan autentikasi user berdasarkan kredensial yang diberikan
        // Jika gagal, akan throw ValidationException
        $request->authenticate();

        // Regenerasi session ID untuk mencegah session fixation attack
        // Session fixation adalah teknik hacking yang menggunakan session ID lama
        $request->session()->regenerate();

        // Mendapatkan data user yang sedang login
        // @var digunakan agar IDE/Intelephense mengenali tipe data User
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Cek apakah user adalah admin
        // Jika iya, redirect ke admin dashboard
        if ($user->isAdmin()) {
            // intended() akan redirect ke halaman yang user coba akses sebelumnya
            // atau ke admin dashboard jika tidak ada halaman sebelumnya
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        // Jika bukan admin (user biasa), redirect ke user dashboard
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Logout pengguna
     * 
     * Method ini dipanggil saat user klik tombol logout.
     * Alur proses:
     * 1. Logout user dari guard 'web'
     * 2. Invalidate session yang sedang aktif
     * 3. Regenerate CSRF token untuk keamanan
     * 4. Redirect ke halaman login
     * 
     * @param Request $request Request dari user
     * @return RedirectResponse Redirect ke halaman login
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Logout user dari guard 'web' (sistem autentikasi default Laravel)
        Auth::guard('web')->logout();

        // Menghapus semua data session user
        // Ini penting untuk keamanan agar session tidak bisa digunakan lagi
        $request->session()->invalidate();

        // Regenerate CSRF token untuk mencegah CSRF attack
        // CSRF token lama tidak akan valid lagi setelah ini
        $request->session()->regenerateToken();

        // Redirect user ke halaman login
        return redirect()->route('login');
    }
}
