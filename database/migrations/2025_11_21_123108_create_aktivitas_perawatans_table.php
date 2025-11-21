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
        Schema::create('aktivitas_perawatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_gedung_id')->constrained('aset_gedungs')->onDelete('cascade');
            $table->string('aktivitas_1'); // pemeliharaan/perawatan/perizinan
            $table->string('aktivitas_2')->nullable(); // opsional
            $table->string('periode'); // mingguan/bulanan/2-12 bulan/tahunan
            $table->date('tanggal_mulai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktivitas_perawatans');
    }
};
