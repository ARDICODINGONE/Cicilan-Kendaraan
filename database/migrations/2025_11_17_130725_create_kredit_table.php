<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kredit', function (Blueprint $table) {
            $table->string('Kode_kredit')->primary();
            $table->string('KTP');
            $table->string('Kode_paket');
            $table->string('Kode_mobil');
            $table->string('Tgl_kredit');
            $table->string('FotoKopi_KTP');
            $table->string('FotoKopi_slip_gaji');
            $table->foreign('KTP')->references('KTP')->on('pembeli');
            $table->foreign('Kode_paket')->references('Kode_paket')->on('paket_kredit');
            $table->foreign('Kode_mobil')->references('Kode_mobil')->on('mobil');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kredit');
    }
};
