<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendances';

    protected $fillable = [
        'praktikan_id',
        'module_id',
        'status',
        'catatan',
    ];

    public function praktikan() { return $this->belongsTo(Praktikan::class); }
    public function module() { return $this->belongsTo(Module::class); }

    public const HADIR = 'hadir';
    public const IZIN  = 'izin';
    public const ALPA  = 'alpa';
}
