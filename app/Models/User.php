<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Role constants (biar tidak typo di seluruh project)
     */
    const ROLE_ADMIN = 'admin';
    const ROLE_MAHASISWA = 'mahasiswa';
    const ROLE_KAPRODI = 'kaprodi';
    const ROLE_DOSEN = 'dosen_pembimbing';
    const ROLE_PEMBIMBING_LAPANGAN = 'pembimbing_lapangan';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Default value saat create user
     */
    protected $attributes = [
        'role' => self::ROLE_MAHASISWA,
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |----------------------------------------------------------------------
    | RELATIONS
    |----------------------------------------------------------------------
    */

    public function mahasiswaProfile(): HasOne
    {
        return $this->hasOne(MahasiswaProfile::class, 'user_id');
    }

    public function pengajuanKp(): HasMany
    {
        return $this->hasMany(PengajuanKp::class, 'user_id');
    }

    public function bimbinganKp(): HasMany
    {
        return $this->hasMany(PengajuanKp::class, 'dosen_pembimbing_id');
    }

    public function pengajuanKpTerbaru()
    {
        return $this->hasOne(PengajuanKp::class, 'user_id')->latestOfMany();
    }

    /*
    |----------------------------------------------------------------------
    | ROLE HELPERS (penting banget 🔥)
    |----------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isMahasiswa(): bool
    {
        return $this->role === self::ROLE_MAHASISWA;
    }

    public function isKaprodi(): bool
    {
        return $this->role === self::ROLE_KAPRODI;
    }

    public function isDosen(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    public function isPembimbingLapangan(): bool
    {
        return $this->role === self::ROLE_PEMBIMBING_LAPANGAN;
    }
}