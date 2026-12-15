<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Praktikum extends Model
{
    protected $table = 'praktikums';

    protected $fillable = [
        'kode',
        'nama',
        'semester',
    ];

    public function units() { return $this->hasMany(Unit::class); }
    public function modules() { return $this->hasMany(Module::class); }
}
