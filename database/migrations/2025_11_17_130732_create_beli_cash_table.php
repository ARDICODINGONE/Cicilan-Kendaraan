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
        Schema::create('beli_cash', function (Blueprint $table) {
            $table->string('Kode_cash')->primary();
            $table->string('KTP');
            $table->string('Kode_mobil');
            $table->string('Cash_tgl');
            $table->string('Cash_bayar');
            $table->foreign('KTP')->references('KTP')->on('pembeli');
            $table->foreign('Kode_mobil')->references('Kode_mobil')->on('mobil');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beli_cash');
    }
};
