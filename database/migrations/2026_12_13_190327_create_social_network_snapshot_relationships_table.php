
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_network_snapshot_relationships', function (Blueprint $table) {
            $table->id();

            $table->foreignId('snapshot_id')
                ->constrained('social_network_snapshots')
                ->cascadeOnDelete();

            // ID hubungan asli saat snapshot dibuat.
            $table->unsignedBigInteger('social_relationship_id');

            // Identitas aktor sumber dan tujuan.
            $table->unsignedBigInteger('source_actor_id');
            $table->unsignedBigInteger('target_actor_id');

            // Salinan kondisi hubungan.
            $table->string('relationship_type');
            $table->string('current_status', 50);

            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['snapshot_id', 'social_relationship_id'],
                'sd_snap_rel_unique'
            );

            $table->index(
                ['snapshot_id', 'source_actor_id'],
                'sd_snap_source_idx'
            );

            $table->index(
                ['snapshot_id', 'target_actor_id'],
                'sd_snap_target_idx'
            );

            $table->index('current_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_network_snapshot_relationships');
    }
};
