
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scraped_articles', function (Blueprint $table) {
            $table->string('source_type')->default('news')->after('source_name');
            $table->string('platform')->nullable()->after('source_type');
            $table->string('author_name')->nullable()->after('platform');
            $table->string('content_type')->default('article')->after('author_name');
            $table->string('external_id')->nullable()->after('content_type');
            $table->unsignedBigInteger('engagement_count')->nullable()->after('external_id');
            $table->longText('raw_content')->nullable()->after('engagement_count');

            $table->index('source_type');
            $table->index('platform');
            $table->index('external_id');
        });
    }

    public function down(): void
    {
        Schema::table('scraped_articles', function (Blueprint $table) {
            $table->dropIndex(['source_type']);
            $table->dropIndex(['platform']);
            $table->dropIndex(['external_id']);

            $table->dropColumn([
                'source_type',
                'platform',
                'author_name',
                'content_type',
                'external_id',
                'engagement_count',
                'raw_content',
            ]);
        });
    }
};
