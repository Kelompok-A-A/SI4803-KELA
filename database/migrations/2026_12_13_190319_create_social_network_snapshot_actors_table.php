
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_network_snapshot_actors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('snapshot_id')
                ->constrained('social_network_snapshots')
                ->cascadeOnDelete();

            // ID aktor asli saat snapshot dibuat.
            // Tidak menggunakan foreign key agar histori tetap tersimpan.
            $table->unsignedBigInteger('social_actor_id');

            $table->timestamps();

            $table->unique(
                ['snapshot_id', 'social_actor_id'],
                'sd_snap_actor_unique'
            );

            $table->index('social_actor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_network_snapshot_actors');
    }
};
