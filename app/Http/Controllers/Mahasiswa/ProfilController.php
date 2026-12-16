<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('mahasiswa.profil', [
            'prodiList' => Beasiswa::PRODI_LIST,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'max:100'],
            'nim'          => ['required', 'max:20', 'unique:profiles,nim,' . ($request->user()->profile?->id ?? 'NULL')],
            'prodi'        => ['required', 'in:' . implode(',', Beasiswa::PRODI_LIST)],
            'semester'     => ['required', 'integer', 'min:1', 'max:14'],
            'ipk'          => ['required', 'numeric', 'min:0', 'max:4'],
            'ips'          => ['required', 'numeric', 'min:0', 'max:4'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nim.required'          => 'NIM wajib diisi.',
            'nim.unique'            => 'NIM sudah dipakai akun lain.',
            'prodi.required'        => 'Pilih program studi.',
            'prodi.in'              => 'Program studi tidak valid.',
        ]);

        $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $data
        );

        return redirect()->route('mahasiswa.beranda')
            ->with('status', 'Profil tersimpan. Rekomendasi beasiswa diperbarui.');
    }
}
