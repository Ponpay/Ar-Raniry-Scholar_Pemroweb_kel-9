<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;

class BeasiswaController extends Controller
{
    /** Detail beasiswa + rincian kecocokan */
    public function show(Beasiswa $beasiswa)
    {
        // draf tidak terlihat mahasiswa
        abort_unless($beasiswa->status === Beasiswa::TERBIT, 404);

        $profil = auth()->user()->profile;
        $cocok  = $beasiswa->cocokDengan($profil);

        return view('mahasiswa.show', [
            'beasiswa' => $beasiswa,
            'profil'   => $profil,
            'skor'     => $cocok['skor'],
            'alasan'   => $cocok['alasan'],
            'label'    => Beasiswa::labelRekomendasi($cocok['skor']),
        ]);
    }
}
