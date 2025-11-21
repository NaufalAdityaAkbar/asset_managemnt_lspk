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
        Schema::create('jadwal_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aktivitas_perawatan_id')->constrained('aktivitas_perawatans')->onDelete('cascade');
            $table->date('tanggal_jadwal');
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', ['pending', 'proses', 'selesai'])->default('pending');
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_selesai')->nullable();
            $table->integer('persentase_selesai')->default(0);
            $table->timestamps();
            
            $table->index('tanggal_jadwal');
            $table->index('tanggal_jatuh_tempo');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_aktivitas');
    }
};
