<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\OverdueRequest;

use App\Models\OverdueApproval;


class OverdueRequestController extends Controller
{

    public function store(Request $request, Task $task)
    {
        $request->validate([
            'overdue_reason' => 'required|string',
            'requested_extended_date' => 'required|date|after_or_equal:' . $task->end_date,
        ]);

        // Check if already has a pending request
        if ($task->hasPendingOverdueRequest()) {
            return response()->json(['success' => false, 'message' => 'Already pending request exists.']);
        }

        $overdueRequest = OverdueRequest::create([
            'task_id' => $task->id,
            'requested_by' => auth()->id(),
            'overdue_reason' => $request->overdue_reason,
            'original_end_date' => $task->end_date,
            'requested_extended_date' => $request->requested_extended_date,
            'status' => 'pending',
        ]);


        if (is_null($task->original_end_date)) {
            $task->update([
                'original_end_date' => $task->end_date,
            ]);
        }


        $approvers = $this->getApprovers($task);
        foreach ($approvers as $approver) {
            OverdueApproval::create([
                'overdue_request_id' => $overdueRequest->id,
                'task_id' => $task->id,
                'approver_id' => $approver->id,
                'status' => 'pending',
            ]);
        }


        return response()->json([
            'success' => true,
            'message' => 'Request submitted successfully.',
            'data' => [
                'task_id' => $task->id,
                'reason' => $request->overdue_reason,
                'has_pending_request' => true,
            ],
        ]);
    }



    protected function getApprovers(Task $task)
    {
        // Get all assigners (assign_by) from task assignments, ordered by assignment time
        $approverIds = $task->taskAssignments()
            ->whereNotNull('assign_by')
            ->orderBy('created_at')
            ->pluck('assign_by')
            ->unique(); // Remove duplicates

        return User::whereIn('id', $approverIds)->get();
    }



    public function firstApprove(Request $request, OverdueApproval $approval)
    {
        $approval->update([
            'status' => 'approved',
            'acted_at' => now(),
            'comments' => $request->input('comments'),
        ]);

        // return response()->json(['success' => true, 'message' => 'Approved and forwarded to final approver.']);

        return response()->json([
            'success' => true,
            'message' => 'Approved and forwarded to final approver.',
            'data' => [
                'task_id' => $approval->task_id ,
                'has_pending_request' => true,
            ],
        ]);

    }



   public function finalApprove(Request $request, OverdueApproval $approval)
    {
        $request->validate([
            'comments' => 'nullable|string',
            'final_end_date' => 'required|date',
        ]);

        $approval->update([
            'status' => 'approved',
            'acted_at' => now(),
            'comments' => $request->input('comments'),
        ]);

        $task = $approval->task;

        if ($task->original_end_date == null) {
            $task->original_end_date = $task->end_date;
            $task->save();
        }

        $task->update([
            'end_date' => $request->input('final_end_date'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Final approval successful. Task end date updated.',
            'new_end_date' => $task->end_date->format('d M, Y'),
            'task_id' => $task->id,
            'comment' => $request->comments,
        ]);
    }





    // public function approveOverdue(Request $request, OverdueApproval $approval)
    // {
    //     $request->validate([
    //         'status' => 'required|in:approved,rejected',
    //     ]);

    //     $approval->update([
    //         'status' => $request->status,
    //         'comments' => $request->comments,
    //         'acted_at' => now(),
    //     ]);

    //     $overdue = $approval->overdueRequest;

    //     if ($overdue->approvals()->where('status', 'pending')->count() == 0) {
    //         $finalStatus = $overdue->approvals()->where('status', 'rejected')->exists() ? 'rejected' : 'approved';
    //         $overdue->update(['status' => $finalStatus]);
    //     }

    //     return response()->json(['message' => 'Overdue approval updated successfully.']);
    // }


    // public function approveOverdue(Request $request, OverdueApproval $approval)
    // {
    //     $request->validate([
    //         'status' => 'required|in:approved,rejected',
    //         'confirmed_end_date' => 'nullable|date',
    //     ]);

    //     $approval->update([
    //         'status' => $request->status,
    //         'comments' => $request->comments,
    //         'acted_at' => now(),
    //     ]);

    //     $overdue = $approval->overdueRequest;

    //     // If approved and confirmed_end_date is set, update the task's end date
    //     if ($request->status === 'approved' && $request->confirmed_end_date) {
    //         $overdue->task->update([
    //             'end_date' => $request->confirmed_end_date,
    //         ]);
    //     }

    //     // If all approvals are done, update final status
    //     if ($overdue->approvals()->where('status', 'pending')->count() === 0) {
    //         $finalStatus = $overdue->approvals()->where('status', 'rejected')->exists() ? 'rejected' : 'approved';
    //         $overdue->update(['status' => $finalStatus]);
    //     }

    //     return response()->json(['message' => 'Overdue approval updated successfully.']);
    // }




}
