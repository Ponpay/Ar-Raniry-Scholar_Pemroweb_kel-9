<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profiles';

    protected $fillable = [
        'user_id', 'nama_lengkap', 'nim', 'prodi', 'semester', 'ipk', 'ips',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'ipk'      => 'decimal:2',
            'ips'      => 'decimal:2',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
}
