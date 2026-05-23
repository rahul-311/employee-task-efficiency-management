<?php

use App\Models\Task;
use App\Models\Project;
use App\Models\TaskAssignment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

if (!function_exists('getTaskCountForUser')) {
    function getTaskCountForUser()
    {
        $user = Auth::user();
        if (!$user) {
            return 0;
        }

        if (in_array($user->role_id, [1, 2])) {
            return Task::count();
        }

        return TaskAssignment::where('assign_to', $user->id)
            ->distinct('task_id')
            ->count('task_id');
    }
}



if (!function_exists('getInProcessTaskCountForUser')) {
    function getInProcessTaskCountForUser()
    {
        $user = Auth::user();
        if (!$user) {
            return 0;
        }

        $statuses = ['Not Started', 'In Process', 'On Hold'];

        if (in_array($user->role_id, [1, 2])) {
            return Task::whereIn('status', $statuses)->count();
        }

        // Get task IDs assigned to user
        $assignedTaskIds = TaskAssignment::where('assign_to', $user->id)
            ->pluck('task_id')
            ->toArray();

        return Task::whereIn('id', $assignedTaskIds)
            ->whereIn('status', $statuses)
            ->count();
    }
}


if (!function_exists('getCompletedTaskCountForUser')) {
    function getCompletedTaskCountForUser()
    {
        $user = Auth::user();
        if (!$user) {
            return 0;
        }

        if (in_array($user->role_id, [1, 2])) {
            return Task::where('status', 'Completed')->count();
        }

        // Get task IDs assigned to user
        $assignedTaskIds = TaskAssignment::where('assign_to', $user->id)
            ->pluck('task_id')
            ->toArray();

        return Task::whereIn('id', $assignedTaskIds)
            ->where('status', 'Completed')
            ->count();
    }
}


if (!function_exists('getUnderViewTaskCountForUser')) {
    function getUnderViewTaskCountForUser()
    {
        $user = Auth::user();
        if (!$user) {
            return 0;
        }

        $status = 'Under View';
        $confirmationStatuses = ['Pending', 'Rejected'];

        if (in_array($user->role_id, [1, 2])) {
            return Task::where('status', $status)
                       ->whereIn('confirmation_status', $confirmationStatuses)
                       ->count();
        }

        // Get task IDs assigned to the current user
        $assignedTaskIds = TaskAssignment::where('assign_to', $user->id)
            ->pluck('task_id')
            ->toArray();

        return Task::whereIn('id', $assignedTaskIds)
                   ->where('status', $status)
                   ->whereIn('confirmation_status', $confirmationStatuses)
                   ->count();
    }
}


if (!function_exists('getPendingApprovalTaskCount')) {
    function getPendingApprovalTaskCount()
    {
        $user = Auth::user();
        if (!$user) {
            return 0;
        }

        return \App\Models\Task::whereHas('taskApprovals', function ($query) use ($user) {
                $query->where('approver_id', $user->id)
                      ->where('status', 'Pending');
            })
            ->where('confirmation_status', 'Pending')
            ->where('status', 'Under View')
            ->count();
    }
}


if (!function_exists('getOverdueTaskCount')) {
    function getOverdueTaskCount()
    {
        $authUser = Auth::user();
        if (!$authUser) {
            return 0;
        }

        return Task::where('company_id', $authUser->company_id)
            ->where('status', 'Overdue')
            ->when(!in_array($authUser->role_id, [1, 2]), function ($query) use ($authUser) {
                $query->whereHas('taskAssignments', function (Builder $q) use ($authUser) {
                    $q->where(function ($subQ) use ($authUser) {
                        $subQ->where('assign_by', $authUser->id)
                             ->orWhere('assign_to', $authUser->id);
                    });
                });
            })
            ->count();
    }
}


if (!function_exists('getTotalProjectCountForUser')) {
    function getTotalProjectCountForUser()
    {
        $user = Auth::user();
        if (!$user) {
            return 0;
        }

        if (in_array($user->role_id, [1, 2])) {
            // Owner or Manager: count all projects
            return Project::count();
        }

        // Get all task IDs assigned to this user
        $assignedTaskIds = TaskAssignment::where('assign_to', $user->id)
            ->pluck('task_id')
            ->unique()
            ->toArray();

        if (empty($assignedTaskIds)) {
            return 0;
        }

        // Get project IDs from those tasks
        $projectIds = Task::whereIn('id', $assignedTaskIds)
            ->pluck('project_id')
            ->unique()
            ->toArray();

        return Project::whereIn('id', $projectIds)->count();
    }
}


if (!function_exists('getInProcessProjectCountForUser')) {
    function getInProcessProjectCountForUser()
    {
        $user = Auth::user();
        if (!$user) {
            return 0;
        }

        $statuses = ['Not Started', 'In Progress', 'On Hold'];

        if (in_array($user->role_id, [1, 2])) {
            // Owner or Manager sees all in-process projects
            return Project::whereIn('status', $statuses)->count();
        }

        // Get all task IDs assigned to this user
        $assignedTaskIds = TaskAssignment::where('assign_to', $user->id)
            ->pluck('task_id')
            ->unique()
            ->toArray();

        if (empty($assignedTaskIds)) {
            return 0;
        }

        // Get related project IDs from those tasks
        $projectIds = Task::whereIn('id', $assignedTaskIds)
            ->pluck('project_id')
            ->unique()
            ->toArray();

        // Count projects matching status and project IDs
        return Project::whereIn('id', $projectIds)
                      ->whereIn('status', $statuses)
                      ->count();
    }
}


if (!function_exists('getCompletedProjectCountForUser')) {
    function getCompletedProjectCountForUser()
    {
        $user = Auth::user();
        if (!$user) {
            return 0;
        }

        if (in_array($user->role_id, [1, 2])) {
            // Owner/Manager: see all completed projects
            return Project::where('status', 'Completed')->count();
        }

        // Get all task IDs assigned to the current user
        $assignedTaskIds = TaskAssignment::where('assign_to', $user->id)
            ->pluck('task_id')
            ->unique()
            ->toArray();

        if (empty($assignedTaskIds)) {
            return 0;
        }

        // Get related project IDs from those tasks
        $projectIds = Task::whereIn('id', $assignedTaskIds)
            ->pluck('project_id')
            ->unique()
            ->toArray();

        // Return completed project count where the user is involved
        return Project::whereIn('id', $projectIds)
                      ->where('status', 'Completed')
                      ->count();
    }
}


if (!function_exists('statusColor')) {
    function statusColor($status)
    {
        return match ($status) {
            'To Do' => '#fbbf24',
            'In Progress' => '#3b82f6',
            'Approved' => '#22c55e',
            'In Review' => '#a855f7',
            'Scheduled' => '#f97316',
            'Live' => '#10b981',
            'Done' => '#10b981',
            default => '#9ca3af',
        };
    }
}
