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
        Schema::table('jadwal_aktivitas', function (Blueprint $table) {
            $table->text('catatan_teknis')->nullable()->after('catatan');
            $table->string('photo_before')->nullable()->after('catatan_teknis');
            $table->string('photo_after')->nullable()->after('photo_before');
            $table->text('keterangan_sparepart')->nullable()->after('photo_after');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_aktivitas', function (Blueprint $table) {
            $table->dropColumn(['catatan_teknis', 'photo_before', 'photo_after', 'keterangan_sparepart']);
        });
    }
};
