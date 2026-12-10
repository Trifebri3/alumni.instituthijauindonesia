<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('impact_posts', function (Blueprint $table) {
            if (!Schema::hasColumn('impact_posts', 'moderation_status')) {
                $table->string('moderation_status', 30)->default('published')->index()->after('shared_to_forum');
                $table->string('moderation_reason')->nullable()->after('moderation_status');
                $table->string('moderated_by')->nullable()->after('moderation_reason');
                $table->timestamp('moderated_at')->nullable()->after('moderated_by');
            }
        });

        if (!Schema::hasTable('alumni_warnings')) {
            Schema::create('alumni_warnings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
                $table->string('issued_by_name');
                $table->string('issued_by_role', 40);
                $table->string('severity', 20)->default('ringan');
                $table->string('reason');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_warnings');
        Schema::table('impact_posts', function (Blueprint $table) {
            if (Schema::hasColumn('impact_posts', 'moderation_status')) {
                $table->dropColumn(['moderation_status', 'moderation_reason', 'moderated_by', 'moderated_at']);
            }
        });
    }
};
