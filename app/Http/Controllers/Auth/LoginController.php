<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 2. Proses Login
    public function login(Request $request)
    {
        // Validasi Input
        $credentials = $request->validate([
            'username' => ['required', 'string'], // Bisa NIP, NIS, atau Username Admin
            'password' => ['required', 'string'],
        ]);

        // Coba Login (Remember Me dimatikan dulu untuk kesederhanaan)
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            
            // Security: Regenerasi Session ID untuk mencegah Session Fixation
            $request->session()->regenerate();

            // Cek Status Aktif User
            if (!auth()->user()->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Akun Anda dinonaktifkan. Hubungi Admin.',
                ]);
            }

            // Redirect ke Dashboard (atau halaman yang diminta sebelumnya)
            return redirect()->intended('dashboard');
        }

        // Jika Gagal Login
        return back()->withErrors([
            'username' => 'Username atau Password salah.',
        ])->onlyInput('username');
    }
}