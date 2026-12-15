<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table = 'grades';

    protected $fillable = [
        'praktikan_id',
        'module_id',
        'jenis',
        'skor',
    ];

    public function praktikan() { return $this->belongsTo(Praktikan::class); }
    public function module() { return $this->belongsTo(Module::class); }

    public const QUIZ   = 'quiz';
    public const LAPRAK = 'laprak';
}
