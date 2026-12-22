
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_relationship_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('social_relationship_id')
                ->constrained('social_relationships')
                ->cascadeOnDelete();

            $table->string('previous_status', 50)->nullable();
            $table->string('new_status', 50);

            $table->text('notes')->nullable();

            $table->date('changed_at');

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
    
            $table->index(
                ['social_relationship_id', 'changed_at'],
                'sd_hist_rel_changed_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_relationship_histories');
    }
};
