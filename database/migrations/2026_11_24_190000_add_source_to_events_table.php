<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sprint 2 - Community Chronicler: tautan sumber asli event
 * (berita media mainstream atau media sosial).
 *
 * Kolom dibuat nullable di level database supaya event lama
 * (jika sudah ada) tidak error; kewajiban mengisi diatur di validasi form.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // source_name & source_url mungkin sudah ada (dibuat dari cabang/anggota lain);
            // hanya kolom yang belum ada yang ditambahkan.
            if (! Schema::hasColumn('events', 'source_name')) {
                $table->string('source_name')->nullable()->after('description');
            }
            if (! Schema::hasColumn('events', 'source_type')) {
                $table->string('source_type', 20)->nullable()->after('description');
            }
            if (! Schema::hasColumn('events', 'source_url')) {
                $table->string('source_url', 2048)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            foreach (['source_url', 'source_type', 'source_name'] as $column) {
                if (Schema::hasColumn('events', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
