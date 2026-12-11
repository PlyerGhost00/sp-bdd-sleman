<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_konsultasi', function (Blueprint $table) {
            $table->string('kode_gejala_snapshot', 10)->nullable();
            $table->text('nama_gejala_snapshot')->nullable();
            $table->decimal('bobot_snapshot', 5, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('detail_konsultasi', function (Blueprint $table) {
            $table->dropColumn([
                'kode_gejala_snapshot',
                'nama_gejala_snapshot',
                'bobot_snapshot',
            ]);
        });
    }
};
