<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Console\Command;

class UpdateProjectStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'projects:update-status';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update project status to Completed if all its tasks are completed';


    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get all projects that are not yet completed
        $projects = Project::where('status', '!=', 'Completed')->get();

        foreach ($projects as $project) {
            // Get tasks for this project
            $totalTasks = Task::where('project_id', $project->id)->count();

            // If project has no tasks, skip
            if ($totalTasks == 0) continue;

            // Get completed tasks for this project
            $completedTasks = Task::where('project_id', $project->id)
                ->where('status', 'Completed') // or whatever status code you use for completed
                ->count();

            // If all tasks are completed, mark project as completed
            if ($totalTasks == $completedTasks) {
                $project->status = 'Completed'; // or status code
                $project->save();

                $this->info("Project ID {$project->id} marked as Completed.");
            }
        }

        return 0;
    }
}
