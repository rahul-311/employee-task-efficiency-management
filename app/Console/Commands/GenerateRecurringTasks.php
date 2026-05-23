<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateRecurringTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
     protected $signature = 'tasks:generate-recurring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate recurring tasks automatically';

    /**
     * Execute the console command.
     */
   
   

    public function handle()
    {
        $tasks = Task::where('is_recurring', true)
            ->whereDate('next_recurrence_date', '<=', Carbon::today())
            ->with('taskAssignments')
            ->get();

        foreach ($tasks as $task) {
            DB::transaction(function () use ($task) {
                $originalStartDate = Carbon::parse($task->start_date);
                $originalEndDate   = Carbon::parse($task->end_date);

                // Calculate original duration (excluding Sundays)
                $originalDuration = 0;
                $tempDate = $originalStartDate->copy();
                while ($tempDate->lte($originalEndDate)) {
                    if (!$tempDate->isSunday()) {
                        $originalDuration++;
                    }
                    $tempDate->addDay();
                }

                // Determine recurrence start date
                $newStartDate = Carbon::parse($task->next_recurrence_date ?? $originalEndDate->copy()->addDay());
                while ($newStartDate->isSunday()) {
                    $newStartDate->addDay();
                }

                // Determine end date by skipping Sundays
                $newEndDate = $newStartDate->copy();
                $daysAdded  = 1;
                while ($daysAdded < $originalDuration) {
                    $newEndDate->addDay();
                    if (!$newEndDate->isSunday()) {
                        $daysAdded++;
                    }
                }

                // Create the new task instance (non-recurring snapshot)
                $newTask = $task->replicate();
                $newTask->start_date           = $newStartDate->format('Y-m-d');
                $newTask->end_date             = $newEndDate->format('Y-m-d');
                $newTask->is_recurring         = false;
                $newTask->recurrence_type      = null;
                $newTask->next_recurrence_date = null;
                $newTask->status               = 'Not Started';
                $newTask->save();

                // Copy task assignments
                foreach ($task->taskAssignments as $assignment) {
                    $assignment->replicate()->fill([
                        'task_id'     => $newTask->id,
                        'assigned_at' => now(),
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ])->save();
                }

                // Advance next_recurrence_date based on recurrence_type
                // Anchor from newEndDate so the next instance never overlaps the current one
                $recurrenceType = $task->recurrence_type;
                $nextRecurrence = match ($recurrenceType) {
                    'weekly'  => $newStartDate->copy()->addWeek(),
                    'monthly' => $newStartDate->copy()->addMonth(),
                    default   => $newEndDate->copy()->addDay(),   // daily
                };

                // Skip Sundays
                while ($nextRecurrence->isSunday()) {
                    $nextRecurrence->addDay();
                }

                $task->next_recurrence_date = $nextRecurrence->format('Y-m-d');
                $task->save();
            });
        }

        $this->info('Recurring tasks generated successfully.');
    }






}
