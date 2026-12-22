
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_network_snapshots', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->date('snapshot_date');
            $table->dateTime('captured_at');

            $table->unsignedInteger('actor_count')->default(0);
            $table->unsignedInteger('relationship_count')->default(0);

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('snapshot_date');
            $table->index('captured_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_network_snapshots');
    }
};
