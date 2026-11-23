
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_relationships', function (Blueprint $table) {
            $table->id();

            $table->foreignId('source_actor_id')
                ->constrained('social_actors')
                ->cascadeOnDelete();

            $table->foreignId('target_actor_id')
                ->constrained('social_actors')
                ->cascadeOnDelete();

            // Jenis hubungan antaraktor
            $table->string('relationship_type');

            // Periode hubungan
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_relationships');
    }
};
