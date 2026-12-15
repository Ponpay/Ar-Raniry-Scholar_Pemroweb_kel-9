<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Module;
use App\Models\Pengumpulan;
use App\Models\Praktikan;
use App\Models\Tugas;
use App\Models\Unit;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $ti5a = Unit::where('nama', 'TI-5A')->first();
        $ti5b = Unit::where('nama', 'TI-5B')->first();
        $praktikanA = Praktikan::where('unit_id', $ti5a->id)->orderBy('id')->get();

        // Tugas LAPRAK otomatis per modul (yang sudah terbit) untuk tiap unit
        foreach (Module::where('status', 'terbit')->orderBy('nomor')->get() as $m) {
            foreach ([$ti5a, $ti5b] as $unit) {
                Tugas::create([
                    'unit_id' => $unit->id,
                    'module_id' => $m->id,
                    'judul' => "Laprak Modul {$m->nomor} - {$m->judul}",
                    'deskripsi' => "Kumpulkan laporan praktikum modul {$m->nomor} (PDF).",
                    'jenis' => Tugas::LAPRAK,
                    'tenggat' => $m->tenggat,
                ]);
            }
        }

        // Tugas manual buatan dosen
        $tugasManual = Tugas::create([
            'unit_id' => $ti5a->id,
            'judul' => 'Tugas: Form Registrasi + Validasi',
            'deskripsi' => "Buat form registrasi dengan validasi server-side.\nKumpulkan screenshot + potongan kode (PDF).",
            'jenis' => Tugas::TUGAS,
            'tenggat' => now()->addDays(2)->setTime(23, 59),
        ]);

        // Pengumpulan: 6 dari 8 praktikan TI-5A (1 terlambat) + 4 sudah dinilai
        $skor = [90, 85, 70, 88];
        foreach ($praktikanA->take(6) as $i => $p) {
            $t = Tugas::where('unit_id', $ti5a->id)
                ->whereHas('module', fn ($q) => $q->where('nomor', 2))->first();
            $terlambat = $i === 2;
            $path = "pengumpulan/{$p->nim}_Laprak2_" . uniqid() . '.pdf';
            Storage::disk('public')->put($path, "%PDF-1.4\n% dummy laporan {$p->nim} modul 2\n%%EOF\n");

            $dinilai = $i < 4 && !$terlambat;
            $p->pengumpulans()->create([
                'tugas_id' => $t->id,
                'path' => $path,
                'nama_asli' => "LAPRAK {$p->nim} FIX.pdf",
                'ukuran' => 1024 * (120 + $i),
                'dikumpulkan_pada' => $terlambat ? $t->tenggat->addHours(9) : $t->tenggat->copy()->subHours(5),
                'status' => $dinilai ? Pengumpulan::DINILAI : ($terlambat ? Pengumpulan::TERLAMBAT : Pengumpulan::DIKUMPULKAN),
                'skor' => $dinilai ? $skor[$i] : null,
                'komentar' => $dinilai ? 'Bagus, perhatikan penulisannya di bagian implementasi.' : null,
                'dinilai_pada' => $dinilai ? now()->subDay() : null,
            ]);
        }

        // 2 pengumpulan tugas manual (belum dinilai)
        foreach ($praktikanA->take(2) as $i => $p) {
            $path = "pengumpulan/{$p->nim}_FormTugas_" . uniqid() . '.pdf';
            Storage::disk('public')->put($path, "%PDF-1.4\n% dummy tugas form {$p->nim}\n%%EOF\n");
            $p->pengumpulans()->create([
                'tugas_id' => $tugasManual->id,
                'path' => $path,
                'nama_asli' => "TUGAS FORM {$p->nim}.pdf",
                'ukuran' => 1024 * (80 + $i),
                'dikumpulkan_pada' => now()->subHours(3),
                'status' => Pengumpulan::DIKUMPULKAN,
            ]);
        }

        // Kehadiran + nilai kuis Modul 2 (seperti sebelumnya)
        foreach ($praktikanA as $i => $p) {
            $p->attendances()->create([
                'module_id' => Module::where('nomor', 2)->first()->id,
                'status' => $i === 5 ? 'izin' : 'hadir',
            ]);
        }
        $nilai = [90, 85, 70, 88, 92, 60, 78, 95];
        foreach ($praktikanA as $i => $p) {
            $p->grades()->create([
                'module_id' => Module::where('nomor', 2)->first()->id,
                'jenis' => Grade::QUIZ,
                'skor' => $nilai[$i],
            ]);
        }
    }
}
