<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PBI 11 - Pemetaan AI: menautkan draf analisis ke event yang dibuat darinya.
 * Dibuat sebagai tabel terpisah agar tabel events (dipakai banyak PBI) tidak diubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ai_mapping_draft_event')) {
            return;
        }

        Schema::create('ai_mapping_draft_event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_mapping_draft_id')->constrained('ai_mapping_drafts')->cascadeOnDelete();
            $table->foreignId('event_id')->unique()->constrained('events')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_mapping_draft_event');
    }
};