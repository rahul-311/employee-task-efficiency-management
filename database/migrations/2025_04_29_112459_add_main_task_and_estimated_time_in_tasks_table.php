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
           
            $table->foreignId('main_task_id')->nullable()->after('department_id')->constrained('main_tasks')->nullOnDelete();
            $table->string('estimate_time')->nullable()->after('time_consumed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            
            $table->dropForeign(['main_task_id']);
            $table->dropColumn('main_task_id');
            $table->dropColumn('estimate_time');
        });
    }
};
