<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('social_relationships', function (Blueprint $table) {
            $table->string('current_status', 50)
                ->default('netral')
                ->after('relationship_type');
        });
    }

    public function down(): void
    {
        Schema::table('social_relationships', function (Blueprint $table) {
            $table->dropColumn('current_status');
        });
    }
};
