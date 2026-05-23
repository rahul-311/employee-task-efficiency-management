<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::table('tasks', function (Blueprint $table) {
        //     //
        // });
        
        DB::statement("ALTER TABLE tasks MODIFY status ENUM('Not Started', 'In Process', 'Completed', 'On Hold', 'Overdue', 'Under View') DEFAULT 'Not Started'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('tasks', function (Blueprint $table) {
        //     //
        // });

        DB::statement("ALTER TABLE tasks MODIFY status ENUM('Not Started', 'In Process', 'Completed', 'On Hold', 'Overdue', 'Under View') DEFAULT 'Not Started'");
    }
};
