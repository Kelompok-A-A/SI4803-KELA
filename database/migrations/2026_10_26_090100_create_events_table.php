<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel events dipakai bersama oleh PBI pencatatan event (Community Chronicler)
 * dan PBI verifikasi event (Spatial Temporal Analyst).
 *
 * Aman dijalankan walau tabel events sudah dibuat anggota lain:
 * jika tabel sudah ada, hanya kolom yang belum ada yang ditambahkan.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('events')) {
            Schema::create('events', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->dateTime('occurred_at')->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->foreignId('event_classification_id')
                    ->nullable()
                    ->constrained('event_classifications')
                    ->restrictOnDelete();
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'status')) {
                $table->string('status')->default('pending')->index();
            }
            if (! Schema::hasColumn('events', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('events', 'verified_at')) {
                $table->timestamp('verified_at')->nullable();
            }
            if (! Schema::hasColumn('events', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};