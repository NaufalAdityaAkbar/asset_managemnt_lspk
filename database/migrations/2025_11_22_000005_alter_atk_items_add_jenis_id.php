<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atk_items', function (Blueprint $table) {
            $table->foreignId('jenis_id')->nullable()->after('nama')->constrained('atk_item_types')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('atk_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('jenis_id');
        });
    }
};

