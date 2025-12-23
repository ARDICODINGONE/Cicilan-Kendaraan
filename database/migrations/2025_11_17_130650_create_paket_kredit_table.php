<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_kredit', function (Blueprint $table) {
            $table->string('Kode_paket')->primary();
            $table->string('Harga_paket');
            $table->string('Uang_muka');
            $table->string('Paket_jumlah_cicilan');
            $table->string('Bunga');
            $table->string('Nilai_cicilan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_kredit');
    }
};
