<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Use raw ALTER TABLE to adjust column order while keeping existing data
        DB::statement("ALTER TABLE `bayar_cicilan` MODIFY COLUMN `Cicilan_ke` VARCHAR(255) NULL AFTER `Jumlah_cicilan`");
        DB::statement("ALTER TABLE `bayar_cicilan` MODIFY COLUMN `Cicilan_sisa_ke` VARCHAR(255) NULL AFTER `Cicilan_ke`");
        DB::statement("ALTER TABLE `bayar_cicilan` MODIFY COLUMN `Cicilan_sisa_harga` VARCHAR(255) NULL AFTER `Cicilan_sisa_ke`");
    }

    public function down(): void
    {
        // revert to previous order (after Kode_kredit)
        DB::statement("ALTER TABLE `bayar_cicilan` MODIFY COLUMN `Cicilan_sisa_harga` VARCHAR(255) NULL AFTER `Cicilan_sisa_ke`");
        DB::statement("ALTER TABLE `bayar_cicilan` MODIFY COLUMN `Cicilan_sisa_ke` VARCHAR(255) NULL AFTER `Kode_kredit`");
        DB::statement("ALTER TABLE `bayar_cicilan` MODIFY COLUMN `Cicilan_ke` VARCHAR(255) NULL AFTER `Kode_kredit`");
    }
};
