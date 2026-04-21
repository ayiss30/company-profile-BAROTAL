<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User; // Pastikan model User diimpor

class LoginController extends Controller
{
    /**
     * Menampilkan form login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Menangani proses login.
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba autentikasi pengguna
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            // Regenerasi session untuk mencegah session fixation attacks
            $request->session()->regenerate();
            
            // Redirect ke halaman yang diinginkan setelah login
            return redirect()->intended('/dashboard');
        }

        // Jika autentikasi gagal
        throw ValidationException::withMessages([
            'email' => __('auth.failed'), // Menggunakan pesan error dari file language
        ]);
    }

    /**
     * Menangani proses logout.
     */
    public function logout(Request $request)
    {
        // Logout pengguna
        Auth::logout();
        
        // Invalidasi session
        $request->session()->invalidate();
        
        // Regenerasi token CSRF
        $request->session()->regenerateToken();
        
        // Redirect ke halaman utama atau halaman login dengan header no-cache
        return redirect()->route('login')->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                                       ->header('Pragma', 'no-cache')
                                       ->header('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
    }
}
