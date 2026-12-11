
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->bigIncrements('id_konsultasi');
            $table->string('nama_pengguna', 100);
            $table->string('gender', 20);
            $table->integer('umur');
            $table->decimal('persentase_bdd', 5, 2)->nullable();
            $table->string('hasil_diagnosis', 100)->nullable();
            $table->timestamp('tanggal_konsultasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
