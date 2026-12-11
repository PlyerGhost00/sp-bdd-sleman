
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_konsultasi', function (Blueprint $table) {
            $table->bigIncrements('id_detail');

            $table->unsignedBigInteger('id_konsultasi');
            $table->unsignedBigInteger('id_gejala');

            $table->foreign('id_konsultasi')
                ->references('id_konsultasi')
                ->on('konsultasi')
                ->cascadeOnDelete();

            $table->foreign('id_gejala')
                ->references('id_gejala')
                ->on('gejala')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_konsultasi');
    }
};
