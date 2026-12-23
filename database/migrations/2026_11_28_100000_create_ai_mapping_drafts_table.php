<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PBI 11 - Pemetaan AI: catatan audit setiap analisis teks oleh AI
 * (teks sumber, hasil usulan, dan status tinjauan analyst).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ai_mapping_drafts')) {
            return;
        }

        Schema::create('ai_mapping_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('source_type', 20)->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_url', 2048)->nullable();
            $table->longText('source_text');
            $table->string('model')->nullable();
            $table->json('result')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_mapping_drafts');
    }
};