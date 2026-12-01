<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->string('label', 50);
            $table->string('nama_penerima', 120);
            $table->string('no_hp', 20);
            $table->text('alamat_lengkap');
            $table->string('kelurahan', 100);
            $table->string('kecamatan', 100);
            $table->string('kota', 100);
            $table->string('provinsi', 100);
            $table->string('kode_pos', 10);
            $table->text('patokan')->nullable();
            $table->boolean('alamat_utama')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat');
    }
};
