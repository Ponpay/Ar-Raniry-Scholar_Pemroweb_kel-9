<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    public const TUGAS  = 'tugas';
    public const LAPRAK = 'laprak';

    protected $fillable = [
        'unit_id', 'module_id', 'judul', 'deskripsi',
        'lampiran_path', 'lampiran_nama_asli', 'jenis', 'tenggat',
    ];

    protected $casts = [
        'tenggat' => 'datetime',
    ];

    public function unit()        { return $this->belongsTo(Unit::class); }
    public function module()      { return $this->belongsTo(Module::class); }
    public function pengumpulans(){ return $this->hasMany(Pengumpulan::class); }

    /** Praktikan unit ini yang BELUM mengumpulkan tugas ini (untuk badge "x/y" + daftar) */
    public function belumMengumpulkan()
    {
        return $this->unit->praktikans()
            ->whereDoesntHave('pengumpulans', fn ($q) => $q->where('tugas_id', $this->id))
            ->with('user');
    }
}
