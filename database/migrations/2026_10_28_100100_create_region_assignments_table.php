<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('region_assignments', function (Blueprint $table) {
            $table->id();
            // unique(): satu wilayah hanya boleh dipegang satu pencatat.
            $table->foreignId('region_id')->unique()->constrained('regions')->cascadeOnDelete();
            $table->foreignId('chronicler_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('region_assignments');
    }
};