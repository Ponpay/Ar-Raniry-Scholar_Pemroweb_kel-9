<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public const DOMAIN_MAHASISWA = '@student.ar-raniry.ac.id';

    public function show()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'max:100'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if (! str_ends_with(strtolower($data['email']), self::DOMAIN_MAHASISWA)) {
            return back()->withErrors([
                'email' => 'Pendaftaran hanya untuk mahasiswa dengan email ' . self::DOMAIN_MAHASISWA,
            ])->onlyInput('name', 'email');
        }

        $user = User::create([
            'name'     => $data['name'],
            'email'    => strtolower($data['email']),
            'password' => $data['password'],
            'role'     => User::MAHASISWA, // hanya mahasiswa yang boleh daftar mandiri
        ]);

        Auth::login($user);

        return redirect()->route('mahasiswa.profil')
            ->with('status', 'Akun dibuat. Lengkapi data akademikmu untuk mendapat rekomendasi beasiswa.');
    }
}
