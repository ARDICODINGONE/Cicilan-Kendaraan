<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kredit', function (Blueprint $table) {
            $table->string('Fotokopi_kk')->after('FotoKopi_KTP')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('kredit', function (Blueprint $table) {
            $table->dropColumn('Fotokopi_kk');
        });
    }
};
