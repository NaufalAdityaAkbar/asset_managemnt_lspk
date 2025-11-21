<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aset_gedungs', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_aset');
            $table->string('lokasi_aset');
            $table->string('nama_aset');
            $table->enum('kategori', ['A', 'B', 'C']);
            $table->string('merk')->nullable();
            $table->string('nomor_seri')->nullable();
            $table->string('kode_bmn')->unique();
            $table->string('area_penempatan');
            $table->year('tahun_pemasangan')->nullable();
            $table->string('manual_book')->nullable(); // file path
            $table->string('foto_aset')->nullable(); // file path
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_gedungs');
    }
};
