
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scraped_articles', function (Blueprint $table) {
            $table->id();
            $table->string('source_name');
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->text('url');
            $table->string('url_hash', 64)->unique();
            $table->string('matched_region')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();

            $table->index('matched_region');
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scraped_articles');
    }
};
