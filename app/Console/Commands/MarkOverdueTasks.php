<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Task;
use Illuminate\Console\Command;

class MarkOverdueTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'app:mark-overdue-tasks';

    protected $signature = 'tasks:mark-overdue';
    

    /**
     * The console command description.
     *
     * @var string
     */
    // protected $description = 'Command description';
    protected $description = 'Mark tasks as overdue if end_date has passed and status is not completed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        
        $now = Carbon::now();

        $updated = Task::where('end_date', '<', $now)
            ->whereNotIn('status', ['Completed', 'Overdue']) // adjust these if needed
            ->update(['status' => 'Overdue']);

        $this->info("$updated task(s) marked as Overdue.");


    }
}
