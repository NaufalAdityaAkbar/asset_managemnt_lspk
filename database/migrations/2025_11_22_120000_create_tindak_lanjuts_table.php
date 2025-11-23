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
        Schema::create('tindak_lanjuts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_aktivitas_id')->constrained('jadwal_aktivitas')->onDelete('cascade');
            $table->string('vendor');
            $table->string('jenis_perbaikan');
            $table->decimal('biaya', 12, 2)->nullable();
            $table->enum('status', ['pending', 'berjalan', 'selesai'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('jadwal_aktivitas_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tindak_lanjuts');
    }
};
