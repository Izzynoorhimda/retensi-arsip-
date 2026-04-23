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
        Schema::create('arsips', function (Blueprint $table) {
        $table->id();
        $table->string('kode');
        $table->string('no_kode');
        $table->string('nama_arsip');
        $table->date('tanggal_arsip');
         $table->integer('masa_retensi');
        $table->date('tanggal_pemusnahan'); // Tanggal otomatis (misal: +6 tahun)
        $table->string('file_arsip')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsips');
    }
};
