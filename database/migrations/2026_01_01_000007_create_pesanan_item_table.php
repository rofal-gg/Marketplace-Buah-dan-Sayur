<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->restrictOnDelete();
            $table->string('nama_produk', 150);
            $table->string('satuan', 20);
            $table->integer('harga_satuan');
            $table->decimal('jumlah', 10, 2);
            $table->integer('total_harga');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_item');
    }
};
