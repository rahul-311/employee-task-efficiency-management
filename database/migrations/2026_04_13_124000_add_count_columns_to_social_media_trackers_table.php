<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('social_media_trackers', function (Blueprint $table) {
            $table->integer('content_count')->default(0)->after('no_of_pending_post');
            $table->integer('design_count')->default(0)->after('content_count');
            $table->integer('approval_count')->default(0)->after('design_count');
            $table->integer('scheduled_count')->default(0)->after('approval_count');
        });
    }

    public function down(): void
    {
        Schema::table('social_media_trackers', function (Blueprint $table) {
            $table->dropColumn(['content_count', 'design_count', 'approval_count', 'scheduled_count']);
        });
    }
};
