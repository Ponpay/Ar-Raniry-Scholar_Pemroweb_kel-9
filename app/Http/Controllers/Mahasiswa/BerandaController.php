<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;

class BerandaController extends Controller
{
    /** Daftar beasiswa terbit + skor kecocokan + filter (prodi/semester/jenis/pencarian) */
    public function index()
    {
        $mahasiswa = auth()->user();
        $profil    = $mahasiswa->profile;

        $query = Beasiswa::where('status', Beasiswa::TERBIT)->orderBy('tenggat');

        // --- Filter via GET query ---
        if ($f = request('prodi')) {
            // beasiswa tanpa prodi (semua) tetap tampil
            $query->where(function ($q) use ($f) {
                $q->whereNull('prodi')->orWhere('prodi', 'like', '%' . $f . '%');
            });
        }

        if ($s = request('semester')) {
            $s = (int) $s;
            $query->where(function ($q) use ($s) {
                $q->where(function ($q2) use ($s) {
                    $q2->whereNull('semester_min')->whereNull('semester_max');
                })->orWhere(function ($q2) use ($s) {
                    $q2->where('semester_min', '<=', $s)->where('semester_max', '>=', $s);
                })->orWhere(function ($q2) use ($s) {
                    $q2->whereNull('semester_min')->where('semester_max', '>=', $s);
                })->orWhere(function ($q2) use ($s) {
                    $q2->where('semester_min', '<=', $s)->whereNull('semester_max');
                });
            });
        }

        if ($j = request('jenis')) {
            $query->where('jenis', $j);
        }

        if ($c = request('cari')) {
            $query->where(function ($q) use ($c) {
                $q->where('nama', 'like', '%' . $c . '%')
                  ->orWhere('penyelenggara', 'like', '%' . $c . '%');
            });
        }

        // --- Skor kecocokan per beasiswa ---
        $items = $query->get()->map(function (Beasiswa $b) use ($profil) {
            $cocok = $b->cocokDengan($profil);

            return (object) [
                'beasiswa' => $b,
                'skor'     => $cocok['skor'],
                'alasan'   => $cocok['alasan'],
                'label'    => Beasiswa::labelRekomendasi($cocok['skor']),
            ];
        })->sortByDesc(function ($item) {
            return $item->skor ?? -1; // tanpa profil: di bawah semua
        })->values();

        return view('mahasiswa.beranda', [
            'items'  => $items,
            'profil' => $profil,
            'prodiList' => Beasiswa::PRODI_LIST,
            'filter' => request()->only(['prodi', 'semester', 'jenis', 'cari']),
        ]);
    }
}
