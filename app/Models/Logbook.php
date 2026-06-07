<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    use HasFactory;

    protected $table = 'logbooks';

    protected $fillable = [
        'pengajuan_kp_id',
        'tanggal',
        'kegiatan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pengajuanKp()
    {
        return $this->belongsTo(PengajuanKp::class, 'pengajuan_kp_id');
    }
}