<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(AuthController::homeFor(Auth::user()));
    }

    /** Halaman awal sesuai peran (PRD alur #1) */
    public static function homeFor(\App\Models\User $user): string
    {
        return match ($user->role) {
            \App\Models\User::DOSEN     => route('dosen.dashboard'),
            \App\Models\User::ASLAB     => route('aslab.unit-saya'),
            default                     => route('praktikan.beranda'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
