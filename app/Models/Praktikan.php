<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Praktikan extends Model
{
    protected $table = 'praktikans';

    protected $fillable = [
        'user_id',
        'unit_id',
        'nim',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function pengumpulans() { return $this->hasMany(Pengumpulan::class); }
}
