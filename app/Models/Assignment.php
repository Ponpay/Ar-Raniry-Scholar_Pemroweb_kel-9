<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $table = 'assignments';

    protected $fillable = [
        'unit_id',
        'user_id',
        'peran',
    ];

    public function unit() { return $this->belongsTo(Unit::class); }
    public function user() { return $this->belongsTo(User::class); }
}
