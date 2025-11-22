<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atk_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('atk_items')->cascadeOnDelete();
            $table->enum('tipe', ['masuk','keluar']);
            $table->unsignedInteger('jumlah');
            $table->enum('sumber', ['request','purchase','manual'])->nullable();
            $table->string('referensi_type')->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();
            $table->dateTime('tanggal');
            $table->string('lampiran')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atk_stock_movements');
    }
};

