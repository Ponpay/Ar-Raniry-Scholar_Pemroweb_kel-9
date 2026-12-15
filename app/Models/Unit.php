<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'units';

    protected $fillable = [
        'praktikum_id',
        'nama',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruang',
    ];

    public function praktikum() { return $this->belongsTo(Praktikum::class); }
    public function praktikans() { return $this->hasMany(Praktikan::class); }
    public function assignments() { return $this->hasMany(Assignment::class); }
    public function aslabs() { return $this->belongsToMany(User::class, 'assignments')->withPivot('peran')->withTimestamps(); }

    /** Aslab lain yang mengampu di hari & jam yang tumpang tindih dengan unit ini */
    public function bentrokDengan(int $userId): ?Unit
    {
        return static::where('id', '!=', $this->id)
            ->where('hari', $this->hari)
            ->where('jam_mulai', '<', $this->jam_selesai)
            ->where('jam_selesai', '>', $this->jam_mulai)
            ->whereHas('assignments', fn ($q) => $q->where('user_id', $userId))
            ->first();
    }
}
