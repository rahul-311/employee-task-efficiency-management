<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;


use App\Models\TaskApproval;
use Illuminate\Http\Request;
use App\Models\TaskAssignment;
use Illuminate\Support\Carbon;
use App\Models\Subtask as ModelsSubtask;

class SubTask extends Controller
{  

    public function store(Request $request)
    {
        $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'subtask_comment' => 'required|string',
            'hours' => 'required|integer|min:0',
            'minutes' => 'required|integer|min:0|max:59',
            'status' => 'required',
        ]);

        $user = auth()->user();
        $commentTime = Carbon::now('Asia/Kolkata')->format('d F Y, h:i A');

        $comment = ModelsSubtask::create([
            'task_id' => $request->task_id,
            'user_id' => $user->id,
            'comment' => $request->subtask_comment,
            'time_spent' => ($request->hours * 60) + $request->minutes,
            'created_time' => $commentTime,
            'status' => $request->status,
        ]);

        $time_spend = ($request->hours * 60) + $request->minutes;
        $task = Task::find($request->task_id);

        $moveToUnderView = false;
        $taskRowHtml = null;
        $pendingApprovalRowHtml = null;

        if ($request->status == 'Completed') {
            $task->time_consumed += $time_spend;
            $task->confirmation_status = 'Pending';
            $task->status = 'Under View';
            $task->confirmed_by = null;
            $task->rejection_reason = null;
            $task->save();

            TaskApproval::where('task_id', $request->task_id)->update(['status' => 'Pending']);
            $this->createTaskApprovalChain($task);

            $moveToUnderView = true;
            $taskRowHtml = view('dashboard.tasks.partials.under_view_task_row', ['underview_task' => $task])->render();

            // Check if the current user is the next approver
            $nextApprover = $task->nextPendingApproval();
            if ($nextApprover && $nextApprover->approver_id == $user->id) {
                $pendingApprovalRowHtml = view('dashboard.tasks.partials.pending-approval-tasks', ['pending_approval_task' => $task])->render();
            }


        } else {
            $task->time_consumed += $time_spend;
            $task->status = 'In Process';
            $task->save();
        }

        return response()->json([
            'success' => true,
            'comment' => [
                'user_name' => $user->name,
                'user_initials' => strtoupper(substr($user->name, 0, 2)),
                'created_time' => $commentTime,
                'status' => $comment->status,
                'text' => $comment->comment,
            ],
            'move_to_under_view' => $moveToUnderView,
            'task_id' => $task->id,
            'task_row_html' => $taskRowHtml,
            'pending_approval_row_html' => $pendingApprovalRowHtml,
        ]);
    }

    private function createTaskApprovalChain(Task $task)
    {
        $assignment = TaskAssignment::where('task_id', $task->id)->orderByDesc('id')->first();

        $approvers = [];



        while ($assignment) {
            if (!in_array($assignment->assign_by, $approvers)) {
                $approvers[] = $assignment->assign_by;

                TaskApproval::firstOrCreate([
                    'task_id' => $task->id,
                    'approver_id' => $assignment->assign_by,
                ], [
                    'status' => 'Pending',
                ]);
            }

            $assignment = $assignment->parentAssignment;
        }
    }


 

    public function getSubtasks(Request $request)
    {
        $employeeId = $request->employee_id;
        $clientId = $request->client_id;
        $mainTaskId = $request->main_task_id;
        $days = $request->days;
        $search = $request->search;

        // Validation
        if (!$employeeId || !$days) {
            return response()->json(['html' => 'Please select employee and days'], 400);
        }

        // Date range based on selection
        if ($days === 'today') {
            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();
        } elseif ($days === 'yesterday') {
            $startDate = now()->subDay()->startOfDay();
            $endDate = now()->subDay()->endOfDay();
        } elseif (is_numeric($days)) {
            $startDate = now()->subDays($days)->startOfDay();
            $endDate = now(); // Include up to now
        } else {
            return response()->json(['html' => 'Invalid day selection'], 400);
        }

        // Get matching task IDs
        $taskIds = Task::query()
            ->when($clientId, fn($q) => $q->where('client_id', $clientId))
            ->when($mainTaskId, fn($q) => $q->where('main_task_id', $mainTaskId))
            ->pluck('id');

        // Subtask list with filters
        $subtasks = ModelsSubtask::where('user_id', $employeeId)
            ->whereIn('task_id', $taskIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['task.mainTask', 'task.client'])
            ->when($search, fn($q) => $q->where('comment', 'like', "%$search%"))
            ->orderBy('created_at', 'desc')
            ->paginate(3);

        // Calculate total time spent
        $totalMinutes = ModelsSubtask::where('user_id', $employeeId)
            ->whereIn('task_id', $taskIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when($search, fn($q) => $q->where('comment', 'like', "%$search%"))
            ->sum('time_spent');

        $totalHours = floor($totalMinutes / 60);
        $remainingMinutes = $totalMinutes % 60;
        $totalTimeFormatted = sprintf('%02d:%02d', $totalHours, $remainingMinutes);
       

        // Return partial table
        $html = view('dashboard.tasks.partials.subtask_table', compact('subtasks', 'totalTimeFormatted'))->render();

        return response()->json(['html' => $html]);
    }



    public function destroySubtask($id)
    {
        $subtask = ModelsSubtask::find($id);
        $task = Task::findOrFail($subtask->task_id);

        $task->time_consumed -= $subtask->time_spent;
        if ($task->time_consumed < 0) $task->time_consumed = 0;
        $task->save();

        $subtask->delete();

        return response()->json([
            'message' => 'Subtask deleted successfully.',
            
        ]);

    }





}
