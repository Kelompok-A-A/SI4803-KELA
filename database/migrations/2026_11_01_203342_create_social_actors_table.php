<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_actors', function (Blueprint $table) {
            $table->id();

            // Nama individu, kelompok, atau organisasi
            $table->string('name');

            // Jenis aktor
            $table->string('actor_type');

            // Kategori sosial aktor
            $table->string('category');

            // Wilayah tempat aktor berada
            $table->foreignId('region_id')
                ->nullable()
                ->constrained('regions')
                ->nullOnDelete();

            // Deskripsi aktor
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_actors');
    }
};
