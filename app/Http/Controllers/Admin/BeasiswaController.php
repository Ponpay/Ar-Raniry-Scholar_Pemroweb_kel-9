<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use Illuminate\Http\Request;

class BeasiswaController extends Controller
{
    private function aturanValidasi(): array
    {
        return [
            'nama'          => ['required', 'max:150'],
            'penyelenggara' => ['required', 'max:150'],
            'deskripsi'     => ['required'],
            'jenis'         => ['required', 'in:internal,eksternal'],
            'semester_min'  => ['nullable', 'integer', 'min:1', 'max:14', 'lte:semester_max'],
            'semester_max'  => ['nullable', 'integer', 'min:1', 'max:14', 'gte:semester_min'],
            'ipk_min'       => ['nullable', 'numeric', 'min:0', 'max:4'],
            'prodi'         => ['nullable', 'array'],
            'prodi.*'       => ['string', 'max:100'],
            'kuota'         => ['nullable', 'integer', 'min:0'],
            'tenggat'       => ['required', 'date'],
            'sumber_url'    => ['nullable', 'url', 'max:255'],
            'status'        => ['required', 'in:draft,terbit'],
        ];
    }

    private function siapkan(array $data): array
    {
        // prodi array -> CSV; kosong = NULL (semua prodi)
        $data['prodi'] = (! empty($data['prodi'])) ? implode(',', $data['prodi']) : null;

        return $data;
    }

    public function index()
    {
        return view('admin.beasiswa.index', [
            'beasiswas' => Beasiswa::orderBy('tenggat')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.beasiswa.create', [
            'prodiList' => Beasiswa::PRODI_LIST,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturanValidasi());
        Beasiswa::create($this->siapkan($data));

        return redirect()->route('beasiswa.index')->with('status', 'Beasiswa "' . $data['nama'] . '" berhasil ditambahkan.');
    }

    public function edit(Beasiswa $beasiswa)
    {
        return view('admin.beasiswa.edit', [
            'beasiswa'  => $beasiswa,
            'prodiList' => Beasiswa::PRODI_LIST,
        ]);
    }

    public function update(Request $request, Beasiswa $beasiswa)
    {
        $data = $request->validate($this->aturanValidasi());
        $beasiswa->update($this->siapkan($data));

        return redirect()->route('beasiswa.index')->with('status', 'Beasiswa berhasil diperbarui.');
    }

    public function destroy(Beasiswa $beasiswa)
    {
        $nama = $beasiswa->nama;
        $beasiswa->delete();

        return redirect()->route('beasiswa.index')->with('status', 'Beasiswa "' . $nama . '" dihapus.');
    }

    /** Toggle draft <-> terbit */
    public function toggle(Beasiswa $beasiswa)
    {
        $beasiswa->update([
            'status' => $beasiswa->status === Beasiswa::TERBIT ? Beasiswa::DRAFT : Beasiswa::TERBIT,
        ]);

        $pesan = $beasiswa->status === Beasiswa::TERBIT
            ? 'Beasiswa diterbitkan — sekarang terlihat mahasiswa.'
            : 'Beasiswa dikembalikan ke draf.';

        return redirect()->route('beasiswa.index')->with('status', $pesan);
    }

    /** Pratinjau detail beasiswa oleh admin (termasuk yang masih draf) */
    public function preview(Beasiswa $beasiswa)
    {
        $profil   = null;
        $cocok    = ['skor' => null, 'alasan' => []];

        return view('mahasiswa.show', [
            'beasiswa' => $beasiswa,
            'profil'   => $profil,
            'skor'     => $cocok['skor'],
            'alasan'   => $cocok['alasan'],
            'label'    => null,
        ]);
    }
}
