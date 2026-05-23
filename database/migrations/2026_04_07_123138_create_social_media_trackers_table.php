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
        Schema::create('social_media_trackers', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['social_media', 'website', 'paid_ads'])->default('social_media');
            $table->unsignedBigInteger('client_id');
            $table->string('platform')->nullable();
            $table->string('content_type')->nullable();
            $table->text('topic_caption')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->date('due_date')->nullable();
            $table->string('content_prepare')->default('To Do');
            $table->string('graphics_prepare')->default('To Do');
            $table->string('client_approval')->default('To Do');
            $table->string('scheduling')->default('To Do');
            $table->string('post_link')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media_trackers');
    }
};
