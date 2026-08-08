<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function landing() {
        return Inertia::render('Landing');
    }
    
    // 1. Tampilkan Halaman Login
    public function showLogin()
    {
        return Inertia::render('Login');
    }

    // 2. Proses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Cek Role dan Arahkan rute sesuai hak aksesnya
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->intended('/dashboard'); // Ke Dashboard Utama Admin
            } else {
                return redirect()->intended('/dashboard'); // Staff langsung diarahkan ke Stok Barang (contoh)
            }
        }

        // Jika gagal login, kirim error validasi ke Vue
        throw ValidationException::withMessages([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ]);
    }

    // 3. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}