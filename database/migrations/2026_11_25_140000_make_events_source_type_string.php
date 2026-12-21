<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * events.source_type sebelumnya bertipe ENUM (dari migration lain) sehingga menolak
 * jenis sumber baru "direct" (pengamatan langsung): "Data truncated for column".
 * Diubah menjadi string biasa; nilai yang sudah ada (news, social_media) tetap utuh.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('events', 'source_type')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('source_type', 20)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Sengaja kosong: tidak mengembalikan ke ENUM agar data jenis sumber tidak hilang.
    }
};
