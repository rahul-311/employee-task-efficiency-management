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
        Schema::table('tasks', function (Blueprint $table) {
            
            $table->date('task_completion_date')->nullable()->default(null);
            $table->date('original_end_date')->nullable()->default(null);
           

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            
            $table->dropColumn('task_completion_date');
            $table->dropColumn('original_end_date');

        });
    }
};
