<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('alumni_profiles')) {
        Schema::create('alumni_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_user_id')->nullable()->index();
            $table->string('email')->unique();
            $table->string('name');
            $table->string('alumni_number')->nullable()->index();
            $table->string('avatar_url')->nullable();
            $table->string('role', 40)->default('student');
            $table->string('membership_status', 40)->default('verified_alumni');
            $table->string('headline')->nullable();
            $table->text('bio')->nullable();
            $table->string('province', 100)->nullable()->index();
            $table->string('city', 100)->nullable()->index();
            $table->string('profession')->nullable();
            $table->string('organization')->nullable();
            $table->json('programs_json')->nullable();
            $table->json('skills_json')->nullable();
            $table->json('education_json')->nullable();
            $table->json('experience_json')->nullable();
            $table->json('emblems_json')->nullable();
            $table->boolean('is_public_portfolio')->default(true);
            $table->boolean('show_forum_activity')->default(true);
            $table->unsignedInteger('impact_score')->default(0);
            $table->timestamp('last_active_at')->nullable();
            $table->timestamps();
        });
        }

        if (!Schema::hasTable('impact_posts')) {
        Schema::create('impact_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->string('post_type', 40)->default('general')->index();
            $table->string('title')->nullable();
            $table->text('content');
            $table->string('category', 80)->nullable()->index();
            $table->string('cover_image_url')->nullable();
            $table->json('hashtags_json')->nullable();
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->unsignedInteger('reposts_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('shared_to_forum')->default(false);
            $table->timestamps();
        });
        }

        if (!Schema::hasTable('impact_post_comments')) {
        Schema::create('impact_post_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('impact_post_id')->constrained('impact_posts')->cascadeOnDelete();
            $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });
        }

        if (!Schema::hasTable('impact_post_likes')) {
        Schema::create('impact_post_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('impact_post_id')->constrained('impact_posts')->cascadeOnDelete();
            $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['impact_post_id', 'alumni_profile_id'], 'post_like_unique');
        });
        }

        if (!Schema::hasTable('alumni_follows')) {
        Schema::create('alumni_follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->foreignId('following_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['follower_id', 'following_id'], 'alumni_follow_unique');
        });
        }

        if (!Schema::hasTable('impact_reports')) {
        Schema::create('impact_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('program_name')->nullable();
            $table->string('category', 60)->default('community_activity')->index();
            $table->string('province', 100)->index();
            $table->string('city', 100)->index();
            $table->string('district', 100)->nullable();
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->date('activity_date')->nullable();
            $table->unsignedInteger('beneficiaries_count')->default(0);
            $table->unsignedInteger('team_size')->default(1);
            $table->text('description');
            $table->text('outcomes')->nullable();
            $table->string('documentation_url')->nullable();
            $table->string('verification_status', 30)->default('pending')->index();
            $table->string('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
        }

        if (!Schema::hasTable('alumni_opportunities')) {
        Schema::create('alumni_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->string('type', 40)->default('collaboration')->index();
            $table->string('title');
            $table->string('organization')->nullable();
            $table->string('location')->nullable();
            $table->text('description');
            $table->string('required_skills')->nullable();
            $table->string('contact_or_url')->nullable();
            $table->string('status', 20)->default('open')->index();
            $table->timestamps();
        });
        }

        if (!Schema::hasTable('alumni_chapters')) {
        Schema::create('alumni_chapters', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('chapter_type', 30)->default('regional');
            $table->string('region_or_topic')->nullable();
            $table->text('description')->nullable();
            $table->string('coordinator_name')->nullable();
            $table->timestamps();
        });
        }

        if (!Schema::hasTable('alumni_chapter_members')) {
        Schema::create('alumni_chapter_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_chapter_id')->constrained('alumni_chapters')->cascadeOnDelete();
            $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->string('role', 30)->default('member');
            $table->timestamps();
            $table->unique(['alumni_chapter_id', 'alumni_profile_id'], 'chapter_member_unique');
        });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_chapter_members');
        Schema::dropIfExists('alumni_chapters');
        Schema::dropIfExists('alumni_opportunities');
        Schema::dropIfExists('impact_reports');
        Schema::dropIfExists('alumni_follows');
        Schema::dropIfExists('impact_post_likes');
        Schema::dropIfExists('impact_post_comments');
        Schema::dropIfExists('impact_posts');
        Schema::dropIfExists('alumni_profiles');
    }
};
