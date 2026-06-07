<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenPengajuanKp extends Model
{
    use HasFactory;

    protected $table = 'dokumen_pengajuan_kp';

    protected $fillable = [
        'pengajuan_kp_id',
        'jenis_dokumen',
        'nama_file',
        'file_path',
        'uploaded_by',
        'status',
        'catatan',
    ];

    /**
     * Relasi ke pengajuan KP
     */
    public function pengajuanKp()
    {
        return $this->belongsTo(PengajuanKp::class, 'pengajuan_kp_id');
    }
}