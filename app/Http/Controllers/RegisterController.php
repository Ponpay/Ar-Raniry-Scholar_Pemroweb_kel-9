<?php

namespace App\Http\Controllers;

use App\Models\Praktikan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        ]);

        if (! str_ends_with(strtolower($data['email']), self::DOMAIN_MAHASISWA)) {
            return back()->withErrors([
                'email' => 'Pendaftaran hanya untuk mahasiswa dengan email ' . self::DOMAIN_MAHASISWA,
            ])->onlyInput('name', 'email');
        }

        $user = User::create([
            'name'     => $data['name'],
            'email'    => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'role'     => User::PRAKTIKAN, // SELALU praktikan - tidak pernah dari input
        ]);

        Praktikan::create([
            'user_id' => $user->id,
            'unit_id' => null, // belum tergabung - dipilih dosen/aslab kemudian
            'nim'     => explode('@', $user->email)[0],
        ]);

        Auth::login($user);

        return redirect()->route('praktikan.beranda')
                         ->with('status', 'Akun dibuat. Anda belum tergabung di unit - hubungi aslab/dosen.');
    }
}
