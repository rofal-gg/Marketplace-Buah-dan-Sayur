<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alamat extends Model
{
    protected $table = 'alamat';

    public $timestamps = false;

    protected $fillable = [
        'pengguna_id',
        'label',
        'nama_penerima',
        'no_hp',
        'alamat_lengkap',
        'kelurahan',
        'kecamatan',
        'kota',
        'provinsi',
        'kode_pos',
        'patokan',
        'alamat_utama',
    ];

    protected function casts(): array
    {
        return [
            'alamat_utama' => 'boolean',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'alamat_id');
    }

    public function ringkasanAlamat(): string
    {
        return sprintf(
            '%s, Kel. %s, Kec. %s, %s, %s %s',
            $this->alamat_lengkap,
            $this->kelurahan,
            $this->kecamatan,
            $this->kota,
            $this->provinsi,
            $this->kode_pos
        );
    }
}
