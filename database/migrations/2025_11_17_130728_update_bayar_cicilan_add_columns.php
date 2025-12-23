<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bayar_cicilan', function (Blueprint $table) {
            $table->string('Cicilan_ke')->after('Jumlah_cicilan')->nullable();
            $table->string('Cicilan_sisa_ke')->after('Cicilan_ke')->nullable();
            $table->string('Cicilan_sisa_harga')->after('Cicilan_sisa_ke')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bayar_cicilan', function (Blueprint $table) {
            $table->dropColumn(['Cicilan_ke', 'Cicilan_sisa_ke', 'Cicilan_sisa_harga']);
        });
    }
};
