<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop kode_mobil from kredit (drop FK first)
        if (Schema::hasTable('kredit')) {
            Schema::table('kredit', function (Blueprint $table) {
                if (Schema::hasColumn('kredit', 'Kode_mobil')) {
                    $table->dropForeign(['Kode_mobil']);
                    $table->dropColumn('Kode_mobil');
                }
            });
        }

        // Replace Harga_paket with Kode_mobil on paket_kredit
        if (Schema::hasTable('paket_kredit')) {
            Schema::table('paket_kredit', function (Blueprint $table) {
                if (Schema::hasColumn('paket_kredit', 'Harga_paket')) {
                    $table->dropColumn('Harga_paket');
                }

                if (!Schema::hasColumn('paket_kredit', 'Kode_mobil')) {
                    // place Kode_mobil after Uang_muka
                    $table->string('Kode_mobil')->after('Uang_muka');
                    $table->foreign('Kode_mobil')->references('Kode_mobil')->on('mobil');
                }
            });
        }

        // Replace Harga_paket with Kode_mobil on paket_ircin (if exists)
        if (Schema::hasTable('paket_ircin')) {
            Schema::table('paket_ircin', function (Blueprint $table) {
                if (Schema::hasColumn('paket_ircin', 'Harga_paket')) {
                    $table->dropColumn('Harga_paket');
                }

                if (!Schema::hasColumn('paket_ircin', 'Kode_mobil')) {
                    // place Kode_mobil after Uang_muka
                    $table->string('Kode_mobil')->after('Uang_muka');
                    $table->foreign('Kode_mobil')->references('Kode_mobil')->on('mobil');
                }
            });
        }
    }

    public function down(): void
    {
        // Re-add kode_mobil to kredit and restore FK
        if (Schema::hasTable('kredit')) {
            Schema::table('kredit', function (Blueprint $table) {
                if (!Schema::hasColumn('kredit', 'Kode_mobil')) {
                    $table->string('Kode_mobil');
                    $table->foreign('Kode_mobil')->references('Kode_mobil')->on('mobil');
                }
            });
        }

        // Revert paket_kredit changes
        if (Schema::hasTable('paket_kredit')) {
            Schema::table('paket_kredit', function (Blueprint $table) {
                if (Schema::hasColumn('paket_kredit', 'Kode_mobil')) {
                    $table->dropForeign(['Kode_mobil']);
                    $table->dropColumn('Kode_mobil');
                }

                if (!Schema::hasColumn('paket_kredit', 'Harga_paket')) {
                    $table->string('Harga_paket');
                }
            });
        }

        // Revert paket_ircin changes
        if (Schema::hasTable('paket_ircin')) {
            Schema::table('paket_ircin', function (Blueprint $table) {
                if (Schema::hasColumn('paket_ircin', 'Kode_mobil')) {
                    $table->dropForeign(['Kode_mobil']);
                    $table->dropColumn('Kode_mobil');
                }

                if (!Schema::hasColumn('paket_ircin', 'Harga_paket')) {
                    $table->string('Harga_paket');
                }
            });
        }
    }
};
