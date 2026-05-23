<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('social_media_trackers', function (Blueprint $table) {
            $table->dropColumn('platform');
            $table->renameColumn('due_date', 'content_due_date');
        });

        Schema::table('social_media_trackers', function (Blueprint $table) {
            $table->date('graphic_due_date')->nullable()->after('graphic_designer_id');
            $table->integer('no_of_post')->default(0)->after('scheduling');
            $table->integer('no_of_approved_post')->default(0)->after('no_of_post');
            $table->integer('no_of_pending_post')->default(0)->after('no_of_approved_post');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('social_media_trackers', function (Blueprint $table) {
            $table->dropColumn(['graphic_due_date', 'no_of_post', 'no_of_approved_post', 'no_of_pending_post']);
            $table->renameColumn('content_due_date', 'due_date');
        });

        Schema::table('social_media_trackers', function (Blueprint $table) {
            $table->string('platform')->nullable()->after('client_id');
        });
    }
};
