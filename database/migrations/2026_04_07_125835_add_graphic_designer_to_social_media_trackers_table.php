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
            $table->unsignedBigInteger('graphic_designer_id')->nullable()->after('assigned_to');
            $table->foreign('graphic_designer_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('social_media_trackers', function (Blueprint $table) {
            $table->dropForeign(['graphic_designer_id']);
            $table->dropColumn('graphic_designer_id');
        });
    }
};
