<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MahasiswaProfile extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa_profiles';

    protected $fillable = [
        'user_id',
        'nim',
        'prodi',
        'angkatan',
        'no_hp',
        'alamat',
    ];

    /**
     * Relasi ke tabel users
     * MahasiswaProfile dimiliki oleh 1 User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}