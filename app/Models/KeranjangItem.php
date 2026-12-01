<?php

namespace App\Models;

use App\Services\OrderPricingService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeranjangItem extends Model
{
    protected $table = 'keranjang_item';

    public $timestamps = false;

    protected $fillable = [
        'pengguna_id',
        'produk_id',
        'jumlah',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'float',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function subtotal(): int
    {
        if (! $this->produk) {
            return 0;
        }

        return OrderPricingService::hitungItemSubtotal($this->produk->harga, (float) $this->jumlah);
    }
}
