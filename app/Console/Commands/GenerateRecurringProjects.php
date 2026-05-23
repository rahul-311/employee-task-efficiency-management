<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Project;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateRecurringProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:recurring-projects';

    /**
     * The console command description.
     *
     * @var string
     */
   
    protected $description = 'Generate recurring projects, tasks, and assignments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $projects = Project::with('task.taskAssignments')
            ->where('is_recurring', 1)
            ->whereNull('recurring_source_id')
            ->get();

        foreach ($projects as $project) {
            $nextStartDate = $this->getNextDate($project->start_date, $project->recurring_type);
            $nextEndDate = $this->getNextDate($project->end_date, $project->recurring_type);

            // Skip if already generated
            if ($project->last_recurring_date && Carbon::parse($project->last_recurring_date)->gte($nextStartDate)) {
                continue;
            }

            DB::transaction(function () use ($project, $nextStartDate, $nextEndDate) {
                // Clone project
                $newProject = $project->replicate();
                $newProject->start_date = $nextStartDate;
                $newProject->end_date = $nextEndDate;
                $newProject->recurring_source_id = $project->id;
                $newProject->created_at = now();
                $newProject->updated_at = now();
                $newProject->save();

                foreach ($project->task as $task) {
                    
                    $taskStart = $this->getNextDate($task->start_date, $project->recurring_type);
                    $taskEnd = $this->getNextDate($task->end_date, $project->recurring_type);

                    $newTask = $task->replicate();
                    $newTask->project_id = $newProject->id;
                    $newTask->start_date = $taskStart;
                    $newTask->end_date = $taskEnd;
                    $newTask->status = 'Not Started';
                    $newTask->created_at = now();
                    $newTask->updated_at = now();
                    $newTask->save();

                    foreach ($task->taskAssignments as $assignment) {
                        $newAssignment = $assignment->replicate();
                        $newAssignment->task_id = $newTask->id;
                        $newAssignment->assigned_at = now();
                        $newAssignment->created_at = now();
                        $newAssignment->updated_at = now();
                        $newAssignment->save();
                    }
                }

                // Update the original project’s last recurring date
                $project->last_recurring_date = $nextStartDate;
                $project->save();
            });
        }

        $this->info('Recurring projects generated successfully.');

    }

    protected function getNextDate($date, $type)
    {
        $date = Carbon::parse($date);
        return match ($type) {
            'daily' => $date->addDay(),
            'weekly' => $date->addWeek(),
            'monthly' => $date->addMonth(),
            default => $date,
        };
    }



}
