<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanKp extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_kp';

    protected $fillable = [
        'user_id',
        'judul_kp',
        'nama_perusahaan',
        'alamat_perusahaan',
        'status',
        'status_dokumen',
        'catatan_admin',
        'catatan_kaprodi',
        'catatan_dokumen',
        'dosen_pembimbing_id',

        // Penilaian dosen pembimbing
        'nilai_angka',
        'nilai_huruf',
        'catatan_dosen',
    ];

    protected $casts = [
        'nilai_angka' => 'integer',
    ];

    /**
     * Relasi utama ke user mahasiswa pemilik pengajuan KP
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Alias relasi mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke dosen pembimbing
     */
    public function dosenPembimbing()
    {
        return $this->belongsTo(User::class, 'dosen_pembimbing_id');
    }

    /**
     * Relasi ke logbook
     */
    public function logbooks()
{
    return $this->hasMany(Logbook::class, 'pengajuan_kp_id')->latest();
}

    /**
     * Relasi ke dokumen pengajuan KP
     */
    public function dokumen()
    {
        return $this->hasMany(DokumenPengajuanKp::class, 'pengajuan_kp_id');
    }

    /**
     * Ambil satu dokumen berdasarkan jenis
     */
    public function dokumenByJenis($jenis)
    {
        return $this->dokumen()->where('jenis_dokumen', $jenis)->first();
    }
}