<?php

namespace App\Http\Controllers;

use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskApproval;
use Illuminate\Http\Request;

class TaskApprovalController extends Controller
{


    public function approve(Task $task)
    {
        $approval = $task->taskApprovals()
            ->where('approver_id', auth()->id())
            ->where('status', 'Pending')
            ->first();

        if (!$approval) {
            return response()->json(['message' => 'Not authorized or already approved.'], 403);
        }

        $approval->update([
            'status' => 'Approved',
            'approved_at' => now(),
        ]);

        if (!$task->taskApprovals()->where('status', 'Pending')->exists()) {
            $task->update([

                'task_completion_date' => now(),
                'confirmation_status' => 'Confirmed',
                'confirmed_by' => auth()->id(),
                'status' => 'Completed',

            ]);
        }

        // Load related data
        $task->load(['department', 'taskAssignments.assignTo', 'taskAssignments.assignBy']);

        return response()->json([
            'message' => 'Task approved successfully!',
            'task' => $task
        ]);


    }




    // public function reject(Task $task, Request $request)
    // {
    //     $request->validate(['reason' => 'required|string']);

    //     $approval = $task->taskApprovals()->where('approver_id', auth()->id())->where('status', 'Pending')->first();

    //     TaskApproval::where('task_id',$task->id)->update([
    //                                                         'status'=>'Pending',
    //                                                         'approved_at'=>null,
    //                                                         'rejection_reason'=>null
    //                                                          ]);

    //     Subtask::where('task_id',$task->id)->where('status','Completed')->update(['status'=>'In Process']);

    //     if (!$approval) {
    //         return response()->json(['message' => 'Not authorized or already handled.'], 403);
    //     }

    //     $approval->update([
    //         'status' => 'Pending',
    //         'rejection_reason' => $request->reason,
    //     ]);

    //     $task->update([
    //         'confirmation_status' => 'Rejected',
    //         'rejection_reason' => $request->reason,
    //         'confirmed_by' => auth()->id(),
    //         'status' => 'Under View',
    //     ]);

    //     return response()->json([
    //         'message' => 'Task rejected successfully.',
    //         'task' => $task->load(['department', 'taskAssignments.assignTo','taskAssignments.assignBy' ]),
    //     ]);
    // }


     public function reject(Task $task, Request $request)
    {
        $request->validate(['reason' => 'required|string']);

        $approval = $task->taskApprovals()->where('approver_id', auth()->id())->where('status', 'Pending')->first();

        TaskApproval::where('task_id',$task->id)->update([
                                                            'status'=>'Pending',
                                                            'approved_at'=>null,
                                                            'rejection_reason'=>null
                                                             ]);

        Subtask::where('task_id',$task->id)->where('status','Completed')->update(['status'=>'In Process']);

        if (!$approval) {
            return response()->json(['message' => 'Not authorized or already handled.'], 403);
        }

        $approval->update([
            'status' => 'Pending',
            'rejection_reason' => $request->reason,
        ]);

        $task->update([
            'confirmation_status' => 'Rejected',
            'rejection_reason' => $request->reason,
            'confirmed_by' => auth()->id(),
            'status' => 'Under View',
        ]);

        return response()->json([
            'message' => 'Task rejected successfully.',
            'task' => $task->load(['department', 'taskAssignments.assignTo','taskAssignments.assignBy','taskApprovals','user']),
        ]);


    }







}
