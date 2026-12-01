<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 30)->unique();
            $table->foreignId('pengguna_id')->constrained('pengguna')->restrictOnDelete();
            $table->foreignId('alamat_id')->constrained('alamat')->restrictOnDelete();
            $table->string('status', 20)->default('menunggu');
            $table->string('metode_pembayaran', 30);
            $table->string('status_pembayaran', 20)->default('belum_dibayar');
            $table->timestamp('dibayar_pada')->nullable();
            $table->string('jenis_pengiriman', 30);
            $table->string('jadwal_antar', 50);
            $table->text('catatan_pengiriman')->nullable();
            $table->integer('subtotal');
            $table->integer('ongkos_kirim');
            $table->integer('total_bayar');
            $table->timestamp('dibuat_pada')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
