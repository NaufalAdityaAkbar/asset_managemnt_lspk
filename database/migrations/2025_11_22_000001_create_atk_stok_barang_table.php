<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atk_stok_barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama');
            $table->enum('jenis', ['A','B','C'])->default('A');
            $table->string('satuan');
            $table->unsignedInteger('stock_awal')->default(0);
            $table->unsignedInteger('stock_masuk')->default(0);
            $table->unsignedInteger('stock_keluar')->default(0);
            $table->unsignedInteger('stock_akhir')->default(0);
            $table->string('lokasi_rak')->nullable();
            $table->string('gambar')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atk_stok_barang');
    }
};

