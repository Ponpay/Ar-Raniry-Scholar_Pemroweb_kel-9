<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $table = 'modules';

    protected $fillable = [
        'praktikum_id',
        'nomor',
        'judul',
        'deskripsi',
        'materi_path',
        'materi_nama_asli',
        'status',
        'tenggat',
    ];

    protected $casts = [
        'status' => 'string',
        'tenggat' => 'datetime',
    ];

    public function praktikum() { return $this->belongsTo(Praktikum::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function submissions() { return $this->hasMany(Submission::class); }
}
