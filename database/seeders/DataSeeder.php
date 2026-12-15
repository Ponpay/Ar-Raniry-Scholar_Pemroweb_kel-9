<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Module;
use App\Models\Praktikan;
use App\Models\Praktikum;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class DataSeeder extends Seeder
{
    public function run(): void
    {
        $praktikum = Praktikum::create([
            'kode' => 'PEMROWEB',
            'nama' => 'Pemrograman Web',
            'semester' => 'Ganjil 2026/2027',
        ]);

        $modul = collect([
            ['nomor' => 2, 'judul' => 'Auth Laravel', 'status' => 'terbit', 'tenggat' => now()->subDays(2)],
            ['nomor' => 3, 'judul' => 'CRUD & Validasi', 'status' => 'terbit', 'tenggat' => now()->addDays(3)->setTime(23, 59)],
            ['nomor' => 4, 'judul' => 'Relasi Eloquent', 'status' => 'terbit', 'tenggat' => now()->addDays(10)->setTime(23, 59)],
            ['nomor' => 5, 'judul' => 'Pivot & Eager Loading', 'status' => 'draft', 'tenggat' => null],
        ])->mapWithKeys(fn ($m) => [$m['nomor'] => Module::create([
            'praktikum_id' => $praktikum->id,
            'nomor' => $m['nomor'],
            'judul' => $m['judul'],
            'status' => $m['status'],
            'tenggat' => $m['tenggat'],
        ])]);

        // Dua unit yang jadwalnya SENGAJA tumpang tindih 10 menit di hari yang sama
        // -> bahan demo deteksi bentrok saat menugaskan aslab yang sama
        $a = Unit::create([
            'praktikum_id' => $praktikum->id, 'nama' => 'TI-5A',
            'hari' => 'Rabu', 'jam_mulai' => '14:00', 'jam_selesai' => '15:40', 'ruang' => 'Lab 1',
        ]);
        $b = Unit::create([
            'praktikum_id' => $praktikum->id, 'nama' => 'TI-5B',
            'hari' => 'Rabu', 'jam_mulai' => '15:30', 'jam_selesai' => '17:10', 'ruang' => 'Lab 2',
        ]);

        $aslab = User::where('role', User::ASLAB)->get()
            ->keyBy(fn ($u) => str_replace('@student.ar-raniry.ac.id', '', $u->email));

        Assignment::create(['unit_id' => $a->id, 'user_id' => $aslab['naufal']->id, 'peran' => 'utama']);
        Assignment::create(['unit_id' => $a->id, 'user_id' => $aslab['riyan']->id, 'peran' => 'pendamping']);
        Assignment::create(['unit_id' => $a->id, 'user_id' => $aslab['imam']->id, 'peran' => 'pendamping']);
        Assignment::create(['unit_id' => $b->id, 'user_id' => $aslab['riyan']->id, 'peran' => 'utama']); // <- bentrok dengan TI-5A
        Assignment::create(['unit_id' => $b->id, 'user_id' => $aslab['ulwais']->id, 'peran' => 'pendamping']);

        // 16 praktikan: 8 pertama ke TI-5A, sisanya ke TI-5B
        User::where('role', User::PRAKTIKAN)->orderBy('id')->get()
            ->each(function ($u, $i) use ($a, $b) {
                Praktikan::create([
                    'user_id' => $u->id,
                    'unit_id' => $i < 8 ? $a->id : $b->id,
                    'nim' => '2407052'.str_pad(1 + $i, 2, '0', STR_PAD_LEFT),
                ]);
            });
    }
}
