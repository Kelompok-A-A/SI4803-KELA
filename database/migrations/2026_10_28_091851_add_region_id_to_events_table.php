<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SCRUM-12: event dikaitkan dengan wilayah penugasan pencatat.
 * Kolom dibuat nullable supaya tidak mengganggu data/fitur anggota lain.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'region_id')) {
                $table->unsignedBigInteger('region_id')
                    ->nullable()
                    ->after('longitude');

                if (Schema::hasTable('regions')) {
                    $table->foreign('region_id')
                        ->references('id')
                        ->on('regions')
                        ->nullOnDelete();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'region_id')) {
                try {
                    $table->dropForeign(['region_id']);
                } catch (\Throwable $e) {
                    // Abaikan jika foreign key belum sempat dibuat
                }

                $table->dropColumn('region_id');
            }
        });
    }
};