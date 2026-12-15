<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumpulan extends Model
{
    protected $table = 'pengumpulan';
    public const DIKUMPULKAN = 'dikumpulkan';
    public const TERLAMBAT   = 'terlambat';
    public const DINILAI     = 'dinilai';

    protected $fillable = [
        'tugas_id', 'praktikan_id', 'path', 'nama_asli', 'ukuran',
        'dikumpulkan_pada', 'status', 'skor', 'komentar', 'dinilai_pada',
    ];

    protected $casts = [
        'dikumpulkan_pada' => 'datetime',
        'dinilai_pada'     => 'datetime',
    ];

    public function tugas()     { return $this->belongsTo(Tugas::class); }
    public function praktikan() { return $this->belongsTo(Praktikan::class); }

    public function isTerlambat(): bool { return $this->status === self::TERLAMBAT; }
}
