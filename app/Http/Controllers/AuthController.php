<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class AuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect logic
            return Auth::user()->role === 'superadmin' 
                ? redirect()->intended(route('adminDashboard')) 
                : redirect()->intended(route('user.index'));
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function loginView(){
        return view('login');
    }

    public function loginProses(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        $credentials['is_active'] = 1;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Menggunakan redirect()->intended(route('...')) jauh lebih aman
            if ($user->role === 'superadmin') {
                return redirect()->intended(route('dashboard'));
            }

            if ($user->role === 'operator') {
                return redirect()->intended(route('opr.permohonan'));
            }

            // Default untuk user/advokat
            return redirect()->intended(route('user.index'));
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        // Keluar dari sistem Auth
        Auth::logout();

        // Menghapus semua data session user
        $request->session()->invalidate();

        // Membuat token CSRF baru agar tidak bisa dipakai ulang
        $request->session()->regenerateToken();

        // Redirect kembali ke halaman login (rute '/')
        return redirect('/');
    }
}
