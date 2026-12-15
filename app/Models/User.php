<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const DOSEN     = 'dosen';
    public const ASLAB     = 'aslab';
    public const PRAKTIKAN = 'praktikan';

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isDosen(): bool     { return $this->role === self::DOSEN; }
    public function isAslab(): bool     { return $this->role === self::ASLAB; }
    public function isPraktikan(): bool { return $this->role === self::PRAKTIKAN; }

    /** Data akademik praktikan (jika user ini praktikan) */
    public function praktikan()     { return $this->hasOne(Praktikan::class); }

    /** Penugasan sebagai asisten lab */
    public function assignments()   { return $this->hasMany(Assignment::class); }

    /** Unit yang diampu sebagai aslab */
    public function unitsDiampu()   { return $this->belongsToMany(Unit::class, 'assignments')->withPivot('peran')->withTimestamps(); }

    /** Pengajuan izin/tukar yang dibuat user ini */
    public function leaveRequests() { return $this->hasMany(LeaveRequest::class); }
}
