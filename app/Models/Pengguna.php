<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    public const PERAN_ADMIN = 'Admin';
    public const PERAN_PELANGGAN = 'Pelanggan';

    protected $table = 'pengguna';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = null;

    protected $fillable = [
        'nama_lengkap',
        'email',
        'no_hp',
        'kata_sandi_hash',
        'peran',
    ];

    protected $hidden = [
        'kata_sandi_hash',
    ];

    protected function casts(): array
    {
        return [
            'dibuat_pada' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->kata_sandi_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi_hash';
    }

    public function getRememberTokenName(): ?string
    {
        return null;
    }

    public function isAdmin(): bool
    {
        return $this->peran === self::PERAN_ADMIN;
    }

    public function isPelanggan(): bool
    {
        return $this->peran === self::PERAN_PELANGGAN;
    }

    public function alamat(): HasMany
    {
        return $this->hasMany(Alamat::class, 'pengguna_id');
    }

    public function keranjangItems(): HasMany
    {
        return $this->hasMany(KeranjangItem::class, 'pengguna_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'pengguna_id');
    }
}
