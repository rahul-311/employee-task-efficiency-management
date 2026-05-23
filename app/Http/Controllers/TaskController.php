<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use App\Models\MainTask;
use App\Models\Department;
use App\Models\Subtask;
use Illuminate\Http\Request;
use App\Models\TaskAssignment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TasksExport;


class TaskController extends Controller
{


    public function index(Request $request){

        $authUserId = Auth::id();
        $users = Auth::user();
        $client = Client::where('status','active')->orderBy('name','asc')->get();
        $edit_client = Client::where('status','active')->orderBy('name','asc')->get();
        $departments = Department::where('company_id',Auth::user()->company_id)->get();


        $recursive_tasks = Task::with('department', 'taskAssignments.assignTo','taskAssignments.assignBy','client')->where('company_id', Auth::user()->company_id)->where('is_recurring',1)->where('created_by',$users->id)->orderBy('created_at','desc')->paginate(10);


        $tasks = Task::with('department', 'taskAssignments.assignTo','taskAssignments.assignBy')
        ->where('company_id', Auth::user()->company_id)
        ->where('status','!=','Completed')
        ->orderBy('created_at','desc')->paginate(10);

        //   task assign to me
        $assigntome_tasks = Task::with(['department', 'taskAssignments.assignTo'])
        ->whereHas('taskAssignments', function ($query) {
            $query->where('assign_to', auth()->id()); // Fetch tasks where the authenticated user is assigned
        })
        ->where('company_id', Auth::user()->company_id) // Filter by company ID
        ->whereIn('status', ['Not Started', 'In Process', 'On Hold'])
        ->orderBy('created_at','desc')
        ->paginate(10);
        //   task assign to me end

        // Ongoing Task
        $ongoing_tasks = Task::with(['department', 'taskAssignments.assignTo'])
        ->where('company_id', Auth::user()->company_id)
        ->whereIn('status', ['Not Started', 'In Process', 'On Hold','Under View'])
        ->orderBy('created_at','desc')
        ->paginate(10);;
        // Ongoing Task end


        $completed_tasks = Task::with('department', 'taskAssignments.assignTo','taskAssignments.assignBy')
            ->where('company_id', Auth::user()->company_id)
            ->where('status', 'Completed')
            ->orderBy('created_at', 'desc');

        $user = Auth::user();

        if (in_array($user->role_id, [1, 2])) {
            $completed_tasks = $completed_tasks->paginate(10);
        } elseif (in_array($user->role_id, [3, 4, 5, 6])) {
            $completed_tasks = $completed_tasks->whereHas('taskAssignments', function ($query) use ($user) {
                $query->where('assign_to', $user->id);
            })->paginate(10);
        } else {
            $completed_tasks = collect();
        }


        //  completed Task end




        //  assign Task by me
        $assignbyme_tasks = Task::with('department','taskAssignments.assignTo')
        ->Where('company_id',Auth::user()->company_id)
        ->where('created_by',auth()->id())
        ->whereIn('status', ['Not Started', 'In Process', 'On Hold', 'Overdue', 'Under View'])
        ->orderBy('created_at','desc')
        ->paginate(10);
        //  assign Task by me end

        //  Underview Task
        $underview_tasks = Task::with(['department', 'taskAssignments.assignTo','user'])
        ->whereHas('taskAssignments', function ($query) {
            $query->where('assign_to', auth()->id()); // Fetch tasks where the authenticated user is assigned
        })
        ->where('company_id', Auth::user()->company_id) // Filter by company ID
        ->where('status', 'Under View')
        ->whereIn('confirmation_status', ['Pending','Rejected'])
        ->orderBy('created_at','desc')
        ->paginate(10);
         //  Underview Task end



        //  pending approval tasks
        $pending_approval_tasks = Task::whereHas('taskApprovals', function ($query) {
            $query->where('approver_id', auth()->id())
                   ->where('status', 'Pending');
        })->where('confirmation_status', 'Pending')->where('status','Under View')->orderBy('created_at','desc')->paginate(10);
         //  pending approval tasks end



        $authUser = Auth::user();

        $overdue_tasks = Task::with([
                'department',
                'taskAssignments.assignTo',
                'taskAssignments.assignBy',
                'pendingOverdueRequest.approvals',
                'overdueReq.approvals.approver'
            ])
            ->where('company_id', $authUser->company_id)
            ->where('status', 'Overdue')
            ->when(!in_array($authUser->role_id, [1, 2]), function ($query) use ($authUser) {
                $query->whereHas('taskAssignments', function (Builder $q) use ($authUser) {
                    $q->where(function ($subQ) use ($authUser) {
                        $subQ->where('assign_by', $authUser->id)
                            ->orWhere('assign_to', $authUser->id);
                    });
                });
            })
            ->orderBy('created_at','desc')
            ->paginate(10);


        //   task overdue



        return view('dashboard.tasks.index',compact('users','client','edit_client','departments','tasks','completed_tasks','ongoing_tasks','assignbyme_tasks','assigntome_tasks','underview_tasks','pending_approval_tasks','overdue_tasks','recursive_tasks'));

    }



    public function store(Request $request)
    {
        try {
            // Validate Request Data
            $validatedData = $request->validate([
                // 'project_id' => 'required|integer',
                'department_id' => 'required|integer',
                'main_task' => 'required|integer|exists:main_tasks,id',
                'client_id' => 'required|exists:clients,id',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required',
                'priority' => 'required',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'assign_to' => 'required|integer', // Add this to validate assignment
                'estimated_minutes'=>'required',
                'estimated_hours'=>'required'

            ]);


            $isRecurring = $request->is_recurring == '1';
            $recurrenceType = $isRecurring ? $request->recurrence_type : null;

            $nextRecurrenceDate = null;
           if ($isRecurring && $recurrenceType) {
                $start = Carbon::parse($request->end_date);

                switch ($recurrenceType) {
                    case 'daily':
                        $nextRecurrenceDate = $start->copy(); // for daily, next start = current end
                        break;
                    case 'weekly':
                        $nextRecurrenceDate = $start->copy()->addWeek();
                        break;
                    case 'monthly':
                        $nextRecurrenceDate = $start->copy()->addMonth();
                        break;
                }

                // Skip Sunday
                if ($nextRecurrenceDate->isSunday()) {
                    $nextRecurrenceDate->addDay();
                }
            }


            $totalMinutes = ($request->estimated_hours * 60) + $request->estimated_minutes;

            // Insert into tasks table
            $task = Task::create([
                'company_id'=>Auth::user()->company_id,
                'project_id'=> $request->project_id,
                'department_id' => $request->department_id,
                'main_task_id' => $request->main_task,
                'name'=> $request->name,
                'desc'=> $request->description,
                'created_by'=> auth()->id(),
                'status'=> $request->status,
                'priority'=> $request->priority,
                'start_date'=> $request->start_date,
                'end_date'=> $request->end_date,
                'time_consumed'=> 0,
                'estimate_time'=>$totalMinutes,
                'client_id' => $request->client_id,


                // recurrence of task
                'is_recurring'          => $isRecurring,
                'recurrence_type'       => $recurrenceType,
                'next_recurrence_date'  => $nextRecurrenceDate,
            ]);

            if (!empty($request->project_id) && $request->status != 'Not Started') {
                $project = Project::find($request->project_id);

                if ($project) {
                    $project->update(['status' => 'In Progress']);
                }
            }

            // Get role and user information of the assigned user
            $assignToUser = User::find($request->assign_to);

            $assignByUser = User::find(auth()->id());


            // Ensure the user exists before continuing
            if (!$assignToUser) {
                return response()->json([
                    'success' => false,
                    'error' => 'Assigned user not found.'
                ], 404);
            }

            $role = $assignToUser->role->id ?? 'Unknown'; // Assuming a 'role' relationship exists

            // Insert into task_assignments table
            TaskAssignment::create([
                'company_id' => Auth::user()->company_id,
                'task_id' => $task['id'],
                'assign_by' => auth()->id(),
                'assign_to' => $request->assign_to,
                'role_at_assignment' => $role,
                'assigned_at' => now(),
            ]);

            $department = Department::find($task['department_id']);

            // Prepare the response with task details and assigned user info
            $responseData = [
                'success' => true,
                'task' => $task,
                'assigned_user' => [
                    'id' => $assignToUser->id,
                    'name' => $assignToUser->name,
                    'profile_picture' => $assignToUser->profile_picture,

                ],
                'assign_by_user'=>[
                    'id' => $assignByUser->id,
                    'name' => $assignByUser->name,
                    'profile_picture' => $assignByUser->profile_picture,
                ],
                'department' => $department,
            ];

            return response()->json($responseData);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function stopRecursion(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        // Update fields to stop recursion
        $task->is_recurring = 0;
        $task->recurrence_type = null;
        $task->next_recurrence_date = null;
        $task->save();

        return response()->json([
            'success' => true,
            'message' => 'Task recurrence stopped successfully.'
        ]);
    }



    public function getTaskDetails($taskId){

        $task = Task::with(['project', 'assignedMembers.user','subtasks.user','client'])->findOrFail($taskId);

        return response()->json([
            'task' => $task,
            // 'project' => $task->project,
            'assigned_members' => $task->assignedMembers->map(function ($assign) {
                return [
                    'id' => $assign->user->id,
                    'name' => $assign->user->name,
                    'avatar' => $assign->user->profile_picture ? asset('storage/employees/'.$assign->user->profile_picture):asset('dashboard/assets/img/avatar-9.jpg'),
                ];
            }),
            'subtasks' => $task->subtasks->map(function ($subtask) {
                return [
                    'id' => $subtask->id,
                    'comment' => $subtask->comment,
                    'status' => $subtask->status,
                    'time_spent' => $subtask->time_spent,
                    'created_time' => $subtask->created_time,
                    'user' => [
                        'name' => $subtask->user->name,
                        'avatar' => $subtask->user->profile_picture
                            ? asset('storage/employees/' . $subtask->user->profile_picture)
                            : asset('dashboard/assets/img/avatar-9.jpg'),
                    ]
                ];
            }),
        ]);

    }


    public function teamMembers($taskId)
    {
        $task = Task::findOrFail($taskId);

        // All users already assigned to this task
        $alreadyAssignedUserIds = TaskAssignment::where('company_id', $task->company_id)
            ->where('task_id', $task->id)
            ->pluck('assign_to');

        // Current team lead (already assigned)
        $teamLeadAssignment = TaskAssignment::where('task_id', $task->id)
            ->where('assign_to', auth()->id())
            ->first();

        if (!$teamLeadAssignment) {
            return response()->json([], 403);
        }

        // Get team members from same department who are NOT already assigned
        $teamMembers = User::where('department_id', $task->department_id)
            ->whereNotIn('id', $alreadyAssignedUserIds)
            ->get(['id', 'name'])
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => optional($user->role)->name ?? 'Member',
                ];
            });

        return response()->json($teamMembers);
    }



    public function assignToUser(Request $request, $taskId)
    {
        $request->validate([
            'assign_to' => 'required|exists:users,id',
        ]);

        $task = Task::findOrFail($taskId);

        // Get the assigned user
        $user = User::findOrFail($request->assign_to);

        $previousAssignment = TaskAssignment::where('task_id', $taskId)
                                    ->orderBy('created_at', 'asc') // or 'desc'
                                    ->first();


        // Create assignment entry
      $tsk =   TaskAssignment::create([
            'company_id' => $task->company_id,
            'task_id' => $task->id,
            'assign_by' => auth()->id(),
            'assign_to' => $user->id,
            'role_at_assignment' => auth()->user()->role_id ?? 1, // default fallback
            'assigned_at' => now(),
            'parent_assignment_id' => $previousAssignment->id,
        ]);




        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'profile_picture' => asset('storage/employees/' . $user->profile_picture),
        ]);
    }


    public function reopen(Request $request)
    {
        // Find the task with relationships
        $task = Task::with(['department', 'taskAssignments.assignTo', 'taskAssignments.assignBy'])
            ->findOrFail($request->task_id);

        // Update status and confirmation status
        $task->status = 'In Process';
        $task->confirmation_status = 'Pending';
        $task->save();

        // Optional: If you want to include additional dynamic checks
        $hasPendingOverdueRequest = $task->overdueRequests()
            ->where('status', 'Pending')
            ->exists();

        // Return JSON with relevant task data
        return response()->json([
            'message' => 'Task successfully reopened!',
            'task' => $task->toArray() + [
                'has_pending_overdue_request' => $hasPendingOverdueRequest,
            ],
            'auth_user_role_id' => auth()->user()->role_id,
        ]);
    }



    public function paginate(Request $request)
    {
        if ($request->ajax()) {
            $tasks = Task::with('department', 'taskAssignments.assignTo')
                ->whereNull('project_id')
                ->where('company_id', Auth::user()->company_id)
                ->paginate(2);

            return response()->json([
                'tasks' => view('dashboard.tasks.partials.all-task-rows', compact('tasks'))->render(),
                'pagination' => view('dashboard.tasks.partials.all-tasks-pagination', compact('tasks'))->render(),
            ]);
        }

        return redirect()->route('tasks.index');
    }



    public function overdueReopen(Task $task)
    {
        // Update task status
        $task->status = 'In Process';
        $task->save();

        // Load necessary relationships
        $task->load(['department', 'taskAssignments.assignTo','taskAssignments.assignBy']); // eager load related data

        // Delete pending overdue requests
        $task->overdueRequests()
            ->where('status', 'Pending')
            ->delete();

        // Optional: check if any pending overdue requests remain (should be false after deletion)
        $hasPendingOverdueRequest = $task->overdueRequests()
            ->where('status', 'Pending')
            ->exists();

        return response()->json([
            'success' => true,
            'task' => [
                'id' => $task->id,
                'name' => $task->name,
                'status' => $task->status,
                'priority' => $task->priority,
                'start_date' => $task->start_date,
                'end_date' => $task->end_date,
                'time_consumed' => $task->time_consumed,
                'estimate_time' => $task->estimate_time,
                'hasPendingOverdueRequest' => $hasPendingOverdueRequest,
                'department' => [
                    'name' => $task->department->name,
                ],
                'taskAssignments' => $task->taskAssignments->map(function ($assignment) {
                    return [
                        'assignTo' => [
                            'name' => $assignment->assignTo->name,
                            'profile_picture' => $assignment->assignTo->profile_picture,
                        ],
                        'assignBy' => [
                            'name' => $assignment->assignBy->name,
                            'profile_picture' => $assignment->assignBy->profile_picture,
                        ],

                    ];
                }),
            ],
        ]);
    }



    public function edit($taskId)
    {
        $task = Task::with([
            'client:id,name',
            'department:id,name',
            'mainTask:id,task_name',
            'taskAssignments.assignTo.role'
        ])->findOrFail($taskId);

        $assignedUser = $task->taskAssignments
            ->pluck('assignTo')
            ->filter(fn($user) => $user && $user->role && ( $user->role->name == 'Team Lead' || $user->role->name == 'HR' || $user->role->name == 'Manager') )
            ->first();

        $assignableUsers = collect();
        if ($assignedUser) {
            $assignableUsers = User::with('role')
                ->where('department_id', $assignedUser->department_id)
                ->whereHas('role', fn($q) => $q->whereIn('name', ['Team Lead','Manager','HR']))
                ->select('id', 'name')
                ->get();
        }

        $clients = Client::select('id', 'name')->get();
        $departments = Department::select('id', 'name')->get();

        return response()->json([
            'id' => $task->id,
            'name' => $task->name,
            'desc' => $task->desc,
            'start_date' => $task->start_date,
            'end_date' => $task->end_date,
            'status' => $task->status,
            'priority' => $task->priority,
            'client' => $task->client,
            'department' => $task->department,
            'main_task' => $task->mainTask,
            'assignedUser' => $assignedUser,
            'assignableUsers' => $assignableUsers,
            'clients' => $clients,
            'departments' => $departments,
            'estimate_time' => $task->estimate_time ?? 0,
        ]);
    }


    public function updateTaskDetails(Request $request)
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'task_name' => 'required|string|max:255',
            'task_des' => 'required|string',
            'client_id' => 'nullable|exists:clients,id',
            'department_id' => 'required|exists:departments,id',
            'assign_to' => 'required|exists:users,id',
            'main_task_id' => 'required|exists:main_tasks,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Not Started,In Process,Completed,Under View,On Hold,Overdue',
            'priority' => 'required|in:High,Medium,Low',
            'estimated_hours' => 'required|integer|min:0|max:999',
            'estimated_minutes' => 'required|integer|min:0|max:59',
        ]);

        $task = null;

        DB::transaction(function () use ($validated, &$task) {
            $task = Task::findOrFail($validated['task_id']);
            $task->name = $validated['task_name'];
            $task->desc = $validated['task_des'];
            $task->client_id = $validated['client_id'] ?? null;
            $task->department_id = $validated['department_id'];
            $task->main_task_id = $validated['main_task_id'];
            $task->start_date = $validated['start_date'];
            $task->end_date = $validated['end_date'];
            $task->status = $validated['status'];
            $task->priority = $validated['priority'];
            $task->estimate_time = $validated['estimated_hours'] * 60 + $validated['estimated_minutes'];
            $task->save();

            $assignToId = $validated['assign_to'];
            $assignById = auth()->id();
            $assignedUser = User::findOrFail($assignToId);
            $roleId = $assignedUser->role_id;

            // Check if the assign_to user is already assigned to the task
            $alreadyAssigned = TaskAssignment::where('task_id', $task->id)
                ->where('assign_to', $assignToId)
                ->exists();

            if (!$alreadyAssigned) {
                // Delete all previous assignments for the task
                TaskAssignment::where('task_id', $task->id)->delete();

                // Create new assignment
                TaskAssignment::create([
                    'company_id' => $task->company_id,
                    'task_id' => $task->id,
                    'assign_by' => $assignById,
                    'assign_to' => $assignToId,
                    'role_at_assignment' => $roleId,
                    'assigned_at' => now(),
                    'parent_assignment_id' => null,
                ]);
            }
        });

        // Eager load related models for frontend update
        $task->load(['department', 'taskAssignments.assignTo','taskAssignments.assignBy']);

        return response()->json([
            'success' => true,
            'message' => 'Task and assignment updated successfully.',
            'task' => $task,
        ]);
    }




    public function allTasks(Request $request){


      $search = $request->input('search');

      $tasks = Task::with('department', 'client', 'taskAssignments.assignTo','taskAssignments.assignBy')
                        ->where('company_id', Auth::user()->company_id)
                        ->where('status','!=','Completed')
                        ->when($search, function ($query, $search) {
                            $query->where(function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%")
                                ->orWhere('status', 'like', "%{$search}%")
                                ->orWhereHas('department', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('client', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                });
                            });
                        })
                        ->orderBy('created_at','desc')
                        ->paginate(10);


         if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.tasks.partials.all-task-rows', compact('tasks'))->render(),
                'pagination' => view('dashboard.tasks.partials.all-task-rows-pagination', ['paginator' => $tasks])->render(),
            ]);
        }

        return view('dashboard.tasks.index', compact('tasks'));




    }


    public function assignByMeTasks(Request $request) {

        $search = $request->input('search');

        $assignbyme_tasks = Task::with('department', 'client', 'taskAssignments.assignTo')
            ->where('company_id', Auth::user()->company_id)
            ->where('created_by', auth()->id())
            ->whereIn('status', ['Not Started', 'In Process', 'On Hold', 'Overdue', 'Under View'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('client', function ($q3) use ($search) {
                        $q3->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.tasks.partials.task-created-by-me', compact('assignbyme_tasks'))->render(),
                'pagination' => view('dashboard.tasks.partials.task-created-by-pagination', ['paginator' => $assignbyme_tasks])->render(),
            ]);
        }

        return view('dashboard.tasks.index', compact('assignbyme_tasks'));
    }





    public function onGoingTasks(Request $request){


      $search = $request->input('search');

        $ongoing_tasks = Task::with('department', 'client', 'taskAssignments.assignTo','taskAssignments.assignBy')
                        ->where('company_id', Auth::user()->company_id)
                        ->whereIn('status', ['Not Started', 'In Process', 'On Hold','Under View'])
                        ->when($search, function ($query, $search) {
                            $query->where(function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%")
                                ->orWhere('status', 'like', "%{$search}%")
                                ->orWhereHas('department', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('client', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                });
                            });
                        })
                        ->orderBy('created_at','desc')
                        ->paginate(10);


         if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.tasks.partials.on-going-task', compact('ongoing_tasks'))->render(),
                'pagination' => view('dashboard.tasks.partials.on-going-task-pagination', ['paginator' => $ongoing_tasks])->render(),
            ]);
        }

        return view('dashboard.tasks.index', compact('ongoing_tasks'));

    }


    public function completedTasks(Request $request){


      $search = $request->input('search');

        $completed_tasks = Task::with('department', 'client', 'taskAssignments.assignTo')
            ->where('company_id', Auth::user()->company_id)
            ->where('status', 'Completed')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('client', function ($q3) use ($search) {
                        $q3->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->when(Auth::user()->role_id, function ($query) {
                $user = Auth::user();

                if (in_array($user->role_id, [1, 2])) {
                    // No additional filters needed for roles 1 and 2
                } elseif (in_array($user->role_id, [3, 4, 5, 6])) {
                    // For roles 3, 4, 5, 6, filter tasks based on task assignments
                    $query->whereHas('taskAssignments', function ($q) use ($user) {
                        $q->where('assign_to', $user->id);
                    });
                } else {
                    // If the user does not have a valid role, return no tasks
                    $query->whereRaw('1 = 0');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);






        if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.tasks.partials.completed-task', compact('completed_tasks'))->render(),
                'pagination' => view('dashboard.tasks.partials.completed-task-pagination', ['paginator' => $completed_tasks])->render(),
            ]);
        }

        return view('dashboard.tasks.index', compact('completed_tasks'));

    }

    public function overdueTasks(Request $request){


      $search = $request->input('search');

       $authUser = Auth::user();
                $authUserId = $authUser->id;

                $overdue_tasks = Task::with([
                        'department',
                        'taskAssignments.assignTo',
                        'pendingOverdueRequest.approvals',
                        'overdueReq.approvals.approver'
                    ])
                    ->where('company_id', $authUser->company_id)
                    ->where('status', 'Overdue')

                    // Only apply this filter if the user is NOT role 1 or 2
                    ->when(!in_array($authUser->role_id, [1, 2]), function ($query) use ($authUserId) {
                        $query->whereHas('taskAssignments', function (Builder $q) use ($authUserId) {
                            $q->where(function ($subQ) use ($authUserId) {
                                $subQ->where('assign_by', $authUserId)
                                     ->orWhere('assign_to', $authUserId);
                            });
                        });
                    })

                    ->when($search, function ($query, $search) {
                        $query->where(function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                              ->orWhere('status', 'like', "%{$search}%")
                              ->orWhereHas('department', function ($q2) use ($search) {
                                  $q2->where('name', 'like', "%{$search}%");
                              })
                              ->orWhereHas('client', function ($q3) use ($search) {
                                  $q3->where('name', 'like', "%{$search}%");
                              });
                        });
                    })

                    ->orderBy('created_at', 'desc')
                    ->paginate(10);




        if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.tasks.partials.overdue-task', compact('overdue_tasks'))->render(),
                'pagination' => view('dashboard.tasks.partials.overdue-task-pagination', ['paginator' => $overdue_tasks])->render(),
            ]);
        }

        return view('dashboard.tasks.index', compact('overdue_tasks'));

    }


    public function pendingApprovalTasks(Request $request){


      $search = $request->input('search');

        $pending_approval_tasks = Task::with('department', 'client', 'taskAssignments.assignTo')
                        ->where('company_id', Auth::user()->company_id)
                        ->whereHas('taskApprovals', function ($query) {
                            $query->where('approver_id', auth()->id())
                                ->where('status', 'Pending');
                        })->where('confirmation_status', 'Pending')->where('status','Under View')
                        ->when($search, function ($query, $search) {
                            $query->where(function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%")
                                ->orWhere('status', 'like', "%{$search}%")
                                ->orWhereHas('department', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('client', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                });
                            });
                        })
                        ->orderBy('created_at','desc')
                        ->paginate(10);

        if ($request->ajax()) {
        $html = view('dashboard.tasks.partials.pending-approval-tasks-wrapper', compact('pending_approval_tasks'))->render();
        return response()->json(['html' => $html]);
        }

        return view('dashboard.tasks.index', compact('pending_approval_tasks'));

    }



    public function underviewTasks(Request $request){


      $search = $request->input('search');

      $underview_tasks = Task::with('department', 'client', 'taskAssignments.assignTo')
                        ->whereHas('taskAssignments', function ($query) {
                            $query->where('assign_to', auth()->id());
                        })
                        ->where('company_id', Auth::user()->company_id) // Filter by company ID
                        ->where('status', 'Under View')
                        ->whereIn('confirmation_status', ['Pending','Rejected'])
                        ->when($search, function ($query, $search) {
                            $query->where(function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%")
                                ->orWhere('status', 'like', "%{$search}%")
                                ->orWhereHas('department', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('client', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                });
                            });
                        })
                        ->orderBy('created_at','desc')
                        ->paginate(10);


        if ($request->ajax()) {
        $html = view('dashboard.tasks.partials.under-view-tasks-wrapper', compact('underview_tasks'))->render();
        return response()->json(['html' => $html]);
        }

        return view('dashboard.tasks.index', compact('underview_tasks'));

    }


    public function inProcessTasks(Request $request){


      $search = $request->input('search');

      $assigntome_tasks = Task::with('department', 'client', 'taskAssignments.assignTo','taskAssignments.assignBy')
                        ->whereHas('taskAssignments', function ($query) {
                            $query->where('assign_to', auth()->id());
                        })
                        ->where('company_id', Auth::user()->company_id)
                        ->whereIn('status', ['Not Started', 'In Process', 'On Hold'])
                        ->when($search, function ($query, $search) {
                            $query->where(function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%")
                                ->orWhere('status', 'like', "%{$search}%")
                                ->orWhereHas('department', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('client', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                });
                            });
                        })
                        ->orderBy('created_at','desc')
                        ->paginate(10);

         if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.tasks.partials.assign-task-to-me', compact('assigntome_tasks'))->render(),
                'pagination' => view('dashboard.tasks.partials.assign-task-to-me-pagination', ['paginator' => $assigntome_tasks])->render(),
            ]);
        }

        return view('dashboard.tasks.index', compact('assigntome_tasks'));

    }


    public function recursiveTasks(Request $request){

         $users = Auth::user();

      $search = $request->input('search');

       $recursive_tasks = Task::with('department', 'taskAssignments.assignTo','taskAssignments.assignBy','client')
                        ->where('company_id', Auth::user()->company_id)->where('is_recurring',1)->where('created_by',$users->id)
                        ->when($search, function ($query, $search) {
                            $query->where(function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%")
                                ->orWhere('status', 'like', "%{$search}%")
                                ->orWhereHas('department', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('client', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                });
                            });
                        })
                        ->orderBy('created_at','desc')
                        ->paginate(10);

         if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.tasks.partials.recursive-task', compact('recursive_tasks'))->render(),
                'pagination' => view('dashboard.tasks.partials.recursive-task-pagination', ['paginator' => $recursive_tasks])->render(),
            ]);
        }

        return view('dashboard.tasks.index', compact('recursive_tasks'));

    }




    public function checkSubtasks(Task $task)
    {
        $hasSubtasks = Subtask::where('task_id', $task->id)->exists();
        return response()->json(['hasSubtasks' => $hasSubtasks]);
    }

    public function destroy(Task $task)
    {
        // You may recheck subtask existence here too for safety
        if (Subtask::where('task_id', $task->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Task has subtasks.']);
        }

        $task->delete();
        return response()->json(['success' => true]);
    }


    public function exportTasks(Request $request)
    {
        abort_if(Auth::user()->role_id !== 1, 403);

        $request->validate([
            'from_date' => 'required|date',
            'to_date'   => 'required|date|after_or_equal:from_date',
            'client_id' => 'nullable|integer|exists:clients,id',
        ]);

        $fromDate = $request->from_date;
        $toDate   = $request->to_date;
        $clientId = $request->client_id ?: null;

        $filename = 'tasks-report-' . $fromDate . '-to-' . $toDate . '.xlsx';

        return Excel::download(new TasksExport($fromDate, $toDate, $clientId), $filename);
    }
}
