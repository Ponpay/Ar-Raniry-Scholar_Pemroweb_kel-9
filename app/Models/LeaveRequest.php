<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $table = 'leave_requests';

    protected $fillable = [
        'user_id',
        'unit_id',
        'module_id',
        'jenis',
        'alasan',
        'pengganti_id',
        'status',
        'catatan',
        'diputus_pada',
    ];

    protected $casts = [
        'diputus_pada' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function module() { return $this->belongsTo(Module::class); }
    public function pengganti() { return $this->belongsTo(User::class, 'pengganti_id'); }

    public const MENUNGGU  = 'menunggu';
    public const DISETUJUI = 'disetujui';
    public const DITOLAK   = 'ditolak';
}
