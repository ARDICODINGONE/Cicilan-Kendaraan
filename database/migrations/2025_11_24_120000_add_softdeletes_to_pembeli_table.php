<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pembeli')) {
            Schema::table('pembeli', function (Blueprint $tableAri) {
                if (!Schema::hasColumn('pembeli', 'deleted_at')) {
                    $tableAri->softDeletes();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pembeli')) {
            Schema::table('pembeli', function (Blueprint $tableAri) {
                if (Schema::hasColumn('pembeli', 'deleted_at')) {
                    $tableAri->dropColumn('deleted_at');
                }
            });
        }
    }
};
