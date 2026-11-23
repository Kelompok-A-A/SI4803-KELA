
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_social_actor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained('events')
                ->cascadeOnDelete();

            $table->foreignId('social_actor_id')
                ->constrained('social_actors')
                ->cascadeOnDelete();

            // Peran aktor dalam event
            $table->string('participation_role')->nullable();

            $table->timestamps();

            $table->unique([
                'event_id',
                'social_actor_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_social_actor');
    }
};
