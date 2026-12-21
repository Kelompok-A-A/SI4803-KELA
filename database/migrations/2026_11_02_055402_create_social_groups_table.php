
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('group_type');
            $table->text('address')->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('group_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_groups');
    }
};