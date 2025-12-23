<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bayar_cicilan')) {
            Schema::table('bayar_cicilan', function (Blueprint $table) {
                if (! Schema::hasColumn('bayar_cicilan', 'Denda')) {
                    // Denda as a monetary amount (flat penalty), defaults to 0
                    $table->decimal('Denda', 13, 2)->default(0)->after('Jumlah_cicilan');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bayar_cicilan')) {
            Schema::table('bayar_cicilan', function (Blueprint $table) {
                if (Schema::hasColumn('bayar_cicilan', 'Denda')) {
                    $table->dropColumn('Denda');
                }
            });
        }
    }
};
