<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'terbit'     => Beasiswa::where('status', Beasiswa::TERBIT)->count(),
            'draft'      => Beasiswa::where('status', Beasiswa::DRAFT)->count(),
            'mahasiswa'  => User::where('role', User::MAHASISWA)->count(),
            'terdekat'   => Beasiswa::where('status', Beasiswa::TERBIT)
                                ->where('tenggat', '>=', today())->orderBy('tenggat')->count(),
        ];

        $beasiswas = Beasiswa::orderBy('tenggat')->limit(6)->get();

        return view('admin.dashboard', [
            'stats'     => $stats,
            'beasiswas' => $beasiswas,
        ]);
    }

    /** Daftar mahasiswa terdaftar + profil akademiknya */
    public function mahasiswa()
    {
        return view('admin.mahasiswa', [
            'mahasiswas' => User::where('role', User::MAHASISWA)
                ->with('profile')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
