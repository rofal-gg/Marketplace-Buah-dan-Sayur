<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = null;

    protected $fillable = [
        'kode_pesanan',
        'pengguna_id',
        'alamat_id',
        'status',
        'metode_pembayaran',
        'status_pembayaran',
        'dibayar_pada',
        'jenis_pengiriman',
        'jadwal_antar',
        'catatan_pengiriman',
        'subtotal',
        'ongkos_kirim',
        'total_bayar',
    ];

    protected function casts(): array
    {
        return [
            'dibayar_pada' => 'datetime',
            'dibuat_pada' => 'datetime',
            'subtotal' => 'integer',
            'ongkos_kirim' => 'integer',
            'total_bayar' => 'integer',
        ];
    }

    public function bisaDibatalkan(): bool
    {
        return $this->status === 'menunggu';
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function alamat(): BelongsTo
    {
        return $this->belongsTo(Alamat::class, 'alamat_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PesananItem::class, 'pesanan_id');
    }
}
