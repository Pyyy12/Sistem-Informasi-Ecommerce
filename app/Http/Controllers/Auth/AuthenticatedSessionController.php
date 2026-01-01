<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi dan pengalihan berdasarkan Role.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Ambil user yang baru saja login
        $user = Auth::user();

        // Logika pengalihan berdasarkan kolom 'role' di tabel users
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        } 
        
        if ($user->role === 'customer') {
            return redirect()->intended(route('customer.dashboard'));
        }

        // Default jika role tidak dikenali
        return redirect()->intended(route('home'));
    }

    /**
     * Hapus sesi (Logout).
     */
    /**
 * Destroy an authenticated session.
 */
public function destroy(Request $request): RedirectResponse
{
    Auth::guard('web')->logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    // Ubah '/' menjadi route('login')
    return redirect()->route('login');
}
}