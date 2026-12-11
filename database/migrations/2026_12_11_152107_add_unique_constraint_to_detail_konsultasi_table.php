<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_konsultasi', function (Blueprint $table) {
            $table->unique(
                ['id_konsultasi', 'id_gejala'],
                'detail_konsultasi_unique_gejala'
            );
        });
    }

    public function down(): void
    {
        Schema::table('detail_konsultasi', function (Blueprint $table) {
            $table->dropUnique('detail_konsultasi_unique_gejala');
        });
    }
};