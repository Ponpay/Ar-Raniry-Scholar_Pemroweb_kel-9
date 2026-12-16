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

    public const ADMIN     = 'admin';
    public const MAHASISWA = 'mahasiswa';

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool     { return $this->role === self::ADMIN; }
    public function isMahasiswa(): bool { return $this->role === self::MAHASISWA; }

    /** Data akademik mahasiswa (1:1) */
    public function profile() { return $this->hasOne(Profile::class); }
}
