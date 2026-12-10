<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('alumni_profiles', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('name');
                $table->boolean('is_featured')->default(false)->index()->after('is_public_portfolio');
            }
        });

        Schema::table('impact_posts', function (Blueprint $table) {
            if (!Schema::hasColumn('impact_posts', 'location')) {
                $table->string('location')->nullable()->after('category');
                $table->string('external_url')->nullable()->after('cover_image_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('alumni_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('alumni_profiles', 'slug')) {
                $table->dropColumn(['slug', 'is_featured']);
            }
        });
        Schema::table('impact_posts', function (Blueprint $table) {
            if (Schema::hasColumn('impact_posts', 'location')) {
                $table->dropColumn(['location', 'external_url']);
            }
        });
    }
};
