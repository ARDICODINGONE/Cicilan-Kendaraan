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
        Schema::create('bayar_cicilan', function (Blueprint $table) {
            $table->string('Kode_cicilan')->primary();
            $table->string('Kode_kredit');
            $table->string('Tgl_cicilan');
            $table->string('Jumlah_cicilan');
            $table->foreign('Kode_kredit')->references('Kode_kredit')->on('kredit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bayar_cicilan');
    }
};
