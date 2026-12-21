
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_social_group', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained('events')
                ->cascadeOnDelete();

            $table->foreignId('social_group_id')
                ->constrained('social_groups')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['event_id', 'social_group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_social_group');
    }
};