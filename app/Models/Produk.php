<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Produk extends Model
{
    protected $table = 'produk';

    public $timestamps = false;

    protected $fillable = [
        'kategori_id',
        'nama',
        'deskripsi',
        'satuan',
        'harga',
        'stok',
        'asal_daerah',
        'organik',
        'url_gambar',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'float',
            'organik' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function keranjangItems(): HasMany
    {
        return $this->hasMany(KeranjangItem::class, 'produk_id');
    }

    public function pesananItems(): HasMany
    {
        return $this->hasMany(PesananItem::class, 'produk_id');
    }

    public function getGambarUrlAttribute(): string
    {
        $gambar = $this->url_gambar;

        if (! $gambar) {
            return asset('template/img/fruite-item-1.jpg');
        }

        if (Str::startsWith($gambar, ['http://', 'https://', '/'])) {
            return $gambar;
        }

        if (Str::startsWith($gambar, 'template/')) {
            return asset($gambar);
        }

        return asset('storage/' . ltrim($gambar, '/'));
    }

    public function formatStok(): string
    {
        $stok = number_format((float) $this->stok, 2, ',', '.');

        return rtrim(rtrim($stok, '0'), ',');
    }
}
