<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    public const INTERNAL  = 'internal';
    public const EKSTERNAL = 'eksternal';

    public const DRAFT  = 'draft';
    public const TERBIT = 'terbit';

    /** Daftar prodi UIN Ar-Raniry untuk dropdown & pembanding */
    public const PRODI_LIST = [
        'Sistem Informasi',
        'Teknik Informatika',
        'Manajemen',
        'Akuntansi',
        'Ekonomi Syariah',
        'Agribisnis',
        'Psikologi',
        'Hukum Keluarga Islam',
        'Komunikasi Penyiaran Islam',
        'Pendidikan Agama Islam',
    ];

    protected $table = 'beasiswas';

    protected $fillable = [
        'nama', 'penyelenggara', 'deskripsi', 'jenis',
        'semester_min', 'semester_max', 'ipk_min', 'prodi',
        'kuota', 'tenggat', 'sumber_url', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tenggat'     => 'date',
            'ipk_min'     => 'decimal:2',
            'semester_min' => 'integer',
            'semester_max' => 'integer',
            'kuota'       => 'integer',
        ];
    }

    /** Prodi relevan sebagai array (null = semua prodi) */
    public function daftarProdi(): ?array
    {
        return $this->prodi ? array_map('trim', explode(',', $this->prodi)) : null;
    }

    public function terbukaSemuaProdi(): bool
    {
        return $this->prodi === null || trim($this->prodi) === '';
    }

    /**
     * Skor kecocokan mahasiswa terhadap beasiswa ini (0-100) + alasan per komponen.
     * Bobot: prodi 40, semester 30, IPK 30. NULL = syarat tidak ada (otomatis penuh).
     */
    public function cocokDengan(?Profile $profil): array
    {
        if (! $profil) {
            return ['skor' => null, 'alasan' => []];
        }

        $alasan = [];
        $skor   = 0;

        // --- Prodi (40) ---
        if ($this->terbukaSemuaProdi()) {
            $skor += 40;
            $alasan[] = ['ok' => true, 'teks' => 'Terbuka untuk semua prodi'];
        } elseif (in_array($profil->prodi, $this->daftarProdi(), true)) {
            $skor += 40;
            $alasan[] = ['ok' => true, 'teks' => "Prodi {$profil->prodi} termasuk yang dicari"];
        } else {
            $alasan[] = ['ok' => false, 'teks' => "Prodi {$profil->prodi} bukan prodi target ({$this->prodi})"];
        }

        // --- Semester (30) ---
        if ($this->semester_min === null && $this->semester_max === null) {
            $skor += 30;
            $alasan[] = ['ok' => true, 'teks' => 'Terbuka untuk semua semester'];
        } elseif (
            ($this->semester_min === null || $profil->semester >= $this->semester_min)
            && ($this->semester_max === null || $profil->semester <= $this->semester_max)
        ) {
            $skor += 30;
            $rentang = trim(($this->semester_min ?? '1') . '–' . ($this->semester_max ?? '14'));
            $alasan[] = ['ok' => true, 'teks' => "Semester {$profil->semester} ada dalam rentang {$rentang}"];
        } else {
            $rentang = trim(($this->semester_min ?? '1') . '–' . ($this->semester_max ?? '14'));
            $alasan[] = ['ok' => false, 'teks' => "Semester {$profil->semester} di luar rentang {$rentang}"];
        }

        // --- IPK (30) ---
        if ($this->ipk_min === null) {
            $skor += 30;
            $alasan[] = ['ok' => true, 'teks' => 'Tanpa syarat IPK minimum'];
        } elseif ((float) $profil->ipk >= (float) $this->ipk_min) {
            $skor += 30;
            $alasan[] = ['ok' => true, 'teks' => "IPK {$profil->ipk} memenuhi minimal {$this->ipk_min}"];
        } else {
            $alasan[] = ['ok' => false, 'teks' => "IPK {$profil->ipk} di bawah minimal {$this->ipk_min}"];
        }

        return ['skor' => $skor, 'alasan' => $alasan];
    }

    /** Label rekomendasi dari skor */
    public static function labelRekomendasi(?int $skor): ?array
    {
        if ($skor === null) {
            return null;
        }

        return match (true) {
            $skor >= 80 => ['Sangat Direkomendasikan', 'emerald'],
            $skor >= 60 => ['Direkomendasikan', 'amber'],
            default     => ['Pertimbangkan', 'slate'],
        };
    }
}
