<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Module;
use App\Models\Praktikan;
use App\Models\Tugas;
use App\Models\Unit;

class DashboardController extends Controller
{
    public function index()
    {
        $units = Unit::with('praktikum')->withCount('praktikans')->orderBy('nama')->get();

        $baris = $units->map(function (Unit $unit) {
            // Kehadiran: agregasi dari tabel attendances (bukan kolom tersimpan)
            $status = Attendance::whereHas('praktikan', fn ($q) => $q->where('unit_id', $unit->id))
                ->selectRaw('status, count(*) as jumlah')
                ->groupBy('status')
                ->pluck('jumlah', 'status');
            $hadir = (int) ($status['hadir'] ?? 0);
            $total = (int) $status->sum();

            // Rata-rata kuis
            $rataKuis = round((float) Grade::where('jenis', Grade::QUIZ)
                ->whereHas('praktikan', fn ($q) => $q->where('unit_id', $unit->id))
                ->avg('skor'));

            // Progres modul: yang sudah terbit dari total modul praktikum ini
            $modulTotal  = Module::where('praktikum_id', $unit->praktikum_id)->count();
            $modulTerbit = Module::where('praktikum_id', $unit->praktikum_id)->where('status', 'terbit')->count();

            // Pengumpulan laprak per unit: "6/8" (signature element)
            $laprak = Tugas::where('unit_id', $unit->id)->where('jenis', Tugas::LAPRAK)->get();
            $laprakKumpul = PengumpulanCount($laprak);
            $laprakTotal  = $laprak->count() * (int) $unit->praktikans_count;

            return (object) [
                'unit'        => $unit,
                'praktikan'   => (int) $unit->praktikans_count,
                'kehadiran'   => $total > 0 ? (int) round($hadir * 100 / $total) : null,
                'rataKuis'    => $rataKuis ?: null,
                'laprakKumpul'=> $laprakKumpul,
                'laprakTotal' => $laprakTotal,
                'progres'     => "$modulTerbit/$modulTotal",
            ];
        });

        return view('dosen.dashboard', ['baris' => $baris]);
    }
}

/** Jumlah pengumpulan untuk kumpulan tugas satu unit */
function PengumpulanCount($laprak): int
{
    $jumlah = 0;
    foreach ($laprak as $t) {
        $jumlah += $t->pengumpulans()->count();
    }
    return $jumlah;
}
