<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Task;
use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\TaskAssignment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{


    public function index(Request $request)
    {

        $client = Client::where('status', 'active')->orderBy('name', 'asc')->get();
        $editclient = Client::where('status', 'active')->orderBy('name', 'asc')->get();
        $users = Auth::user();


        $projects = Project::with('client')
            ->whereIn('status', ['Not Started', 'In Progress', 'On Hold'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $completed_projects = Project::with('client')
            ->where('status', 'Completed')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $all_projects = Project::with('client')
            ->orderBy('created_at', 'desc')->where('status','!=','Completed')
            ->paginate(10);


        $recursive_projects = Project::with('client')->where('is_recurring',1)->where('created_by',$users->id)->orderBy('created_at', 'desc')->paginate(10);


        $departments = Department::with('employees')->get();

        // ✅ Otherwise, render full view
        return view('dashboard.projects.index', compact('users', 'editclient', 'client', 'projects', 'completed_projects', 'all_projects','recursive_projects','departments'));
    }





    public function store(Request $request){

        $data = $request->validate([

            'project_name'=>'required',
            'client_id'=>'required|exists:clients,id',
            'start_date'=>'required',
            'end_date'=>'required',
            'project_des'=>'required'

        ]);


        $insert =   Project::create([
                'company_id'=>Auth::user()->company_id,
                'client_id'=>$data['client_id'],
                'created_by'=>auth()->id(),
                'project_title'=>$data['project_name'],
                'desc'=>$data['project_des'],
                'start_date'=>$data['start_date'],
                'end_date'=>$data['end_date'],
                'is_recurring'=> $request->projectRecursion ? true : false ,
                'recurring_type'=>$request->projectRecursion ? $request->recurrence_type : null,
            ]);



            if($insert){
                return redirect()->back()->with('success','New Project Created Successfully');
            }else{
                return redirect()->back()->with('error','Faild create new project');
            }

    }


    public function projectDetails(Request $request,$projectId){

        $users = Auth::user();
        $projects = Project::with('client')->find($projectId);
        $departments = Department::where('company_id',Auth::user()->company_id)->get();

        $tasks = Task::with('department','taskAssignments.assignTo')->where('project_id',$projectId)->where('company_id',Auth::user()->company_id)->paginate(10);


           if ($request->ajax()) {
            $html = view('dashboard.projects.partials.all-project-details-task-table', compact('tasks'))->render();
            $pagination = view('dashboard.projects.partials.all-project-details-task-pagination', compact('tasks'))->render();

                return response()->json([
                    'html' => $html,
                    'pagination' => $pagination,
                ]);
            }




//    $taskData = DB::table('tasks')
//         ->leftJoin('task_assignments', 'tasks.id', '=', 'task_assignments.task_id')
//         ->leftJoin('users', 'task_assignments.assign_to', '=', 'users.id') // For task assignee
//         ->leftJoin('subtasks', 'tasks.id', '=', 'subtasks.task_id')
//         ->leftJoin('users as comment_user', 'subtasks.user_id', '=', 'comment_user.id') // For subtask commenter
//         ->select(
//             'tasks.id as task_id',
//             'tasks.name as task_name',
//             'subtasks.id as subtask_id',
//             'subtasks.comment as subtask_name',
//             'subtasks.created_time as subtask_start',
//             'subtasks.time_spent as subtask_minutes',
//             'comment_user.name as commenter_name'
//         )
//         ->where('tasks.project_id', $projectId)
//         ->orderBy('tasks.name')
//         ->get();

//     $groupedData = [];

//     foreach ($taskData as $item) {
//         $taskLabel = $item->task_name ?? 'Untitled Task';

//         if ($item->subtask_id) {
//             $start = Carbon::parse($item->subtask_start);
//             $hoursSpent = round(($item->subtask_minutes ?? 0) / 60, 2); // minutes to hours
//             $groupedData[$taskLabel][] = [
//                 'x' => $taskLabel,
//                 'y' => [
//                     $start->timestamp * 1000,
//                     $start->copy()->addHours($hoursSpent)->timestamp * 1000
//                 ],
//                 'description' => $item->subtask_name ?? 'No comment',
//                 'created_time' => $start->toDateTimeString(),
//                 'hours_spent' => $hoursSpent,
//                 'user_name' => $item->commenter_name ?? 'Unknown'
//             ];
//         }
//     }

//     // Format series
//     $series = [];
//     foreach ($groupedData as $task => $bars) {
//         $series[] = [
//             'name' => $task,
//             'data' => $bars
//         ];
//     }


$taskData = DB::table('tasks')
        ->leftJoin('task_assignments', 'tasks.id', '=', 'task_assignments.task_id')
        ->leftJoin('users', 'task_assignments.assign_to', '=', 'users.id') // For task assignee
        ->leftJoin('subtasks', 'tasks.id', '=', 'subtasks.task_id')
        ->leftJoin('users as comment_user', 'subtasks.user_id', '=', 'comment_user.id') // For subtask commenter
        ->select(
            'tasks.id as task_id',
            'tasks.name as task_name',
            'tasks.start_date as task_start',
            'subtasks.id as subtask_id',
            'subtasks.comment as subtask_name',
            'subtasks.created_time as subtask_start',
            'subtasks.time_spent as subtask_minutes',
            'comment_user.name as commenter_name'
        )
        ->where('tasks.project_id', $projectId)
        ->orderBy('tasks.name')
        ->get();

    $groupedData = [];

    foreach ($taskData as $item) {
        $taskLabel = $item->task_name ?? 'Untitled Task';

        if (!isset($groupedData[$taskLabel])) {
            $groupedData[$taskLabel] = [];
        }

        if ($item->subtask_id) {
            $start = Carbon::parse($item->subtask_start);
            $hoursSpent = round(($item->subtask_minutes ?? 0) / 60, 2); // minutes to hours
            $groupedData[$taskLabel][] = [
                'x' => $taskLabel,
                'y' => [
                    $start->timestamp * 1000,
                    $start->copy()->addHours($hoursSpent)->timestamp * 1000
                ],
                'description' => $item->subtask_name ?? 'No comment',
                'created_time' => $start->toDateTimeString(),
                'hours_spent' => $hoursSpent,
                'user_name' => $item->commenter_name ?? 'Unknown'
            ];
        }
    }

    // Add dummy bars for tasks with no subtasks
    $allTasks = DB::table('tasks')
        ->where('project_id', $projectId)
        ->pluck('name');

    foreach ($allTasks as $taskName) {
        if (!isset($groupedData[$taskName])) {
            $groupedData[$taskName][] = [
                'x' => $taskName,
                'y' => [
                    now()->timestamp * 1000,
                    now()->addMinutes(10)->timestamp * 1000 // dummy 10 mins
                ],
                'description' => 'No subtasks/comments',
                'created_time' => now()->toDateTimeString(),
                'hours_spent' => 0,
                'user_name' => '-'
            ];
        }
    }

    $series = [];
    foreach ($groupedData as $task => $bars) {
        $series[] = [
            'name' => $task,
            'data' => $bars
        ];
    }

    return view('dashboard.projects.projectdetails',compact('projects','users','departments','tasks','series','projectId'));

    }


   public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'client_id' => 'required|exists:clients,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'projectRecursion' => 'required|string',  // We'll parse it below
            'recurrence_type' => 'nullable|string|in:daily,weekly,monthly',
            'project_des' => 'required|string',
        ]);

        // Convert projectRecursion to boolean
        $isRecurring = filter_var($validated['projectRecursion'], FILTER_VALIDATE_BOOLEAN);

        // If recursion is false, force recurrence_type to null
        $recurrenceType = $isRecurring ? $validated['recurrence_type'] : null;

        $project->project_title = $validated['project_name'];
        $project->client_id = $validated['client_id'];
        $project->start_date = $validated['start_date'];
        $project->end_date = $validated['end_date'];
        $project->is_recurring = $isRecurring;
        $project->recurring_type = $recurrenceType;
        $project->desc = $validated['project_des'];

        $project->save();

        return response()->json([
            'project_title' => $project->project_title,
            'client_name' => $project->client->name,
            'status' => $project->status,
            'start_date' => $project->start_date,
            'end_date' => $project->end_date,
            'projectRecursion' => $project->is_recurring,
            'recurrence_type' => $project->recurring_type,
            'project_des' => $project->desc,
            'client_logo'=> $project->client->logo,
        ]);
    }



    public function destroyProject($id)
    {
        $project = Project::findOrFail($id);

        // Check if there are tasks associated
        if ($project->task()->exists()) {
            return response()->json([
                'message' => 'You cannot delete this project because tasks are associated with it.'
            ], 403);
        }

        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully.'
        ]);
    }




    public function activeProjects(Request $request)
    {

        $search = $request->input('search');

        $projects = Project::with('client')
            ->whereIn('status', ['Not Started', 'In Progress', 'On Hold'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('project_title', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($q3) use ($search) {
                        $q3->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);



        if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.projects.partials.on-going-project', compact('projects'))->render(),
                'pagination' => view('dashboard.projects.partials.on-going-project-pagination', ['paginator' => $projects])->render(),
            ]);
        }


        return view('dashboard.projects.index', compact('projects','departments'));

    }


    public function allProjects(Request $request)
    {


        $search = $request->input('search');

        $all_projects = Project::with('client')
                            ->when($search, function ($query, $search) {
                                $query->where(function ($q) use ($search) {
                                    $q->where('project_title', 'like', "%{$search}%")
                                    ->orWhere('status', 'like', "%{$search}%")
                                    ->orWhereHas('client', function ($q3) use ($search) {
                                        $q3->where('name', 'like', "%{$search}%");
                                    });
                                });
                            })
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);

          if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.projects.partials.all-projects', compact('all_projects'))->render(),
                'pagination' => view('dashboard.projects.partials.all-project-pagination', ['paginator' => $all_projects])->render(),
            ]);
           }



        return view('dashboard.projects.index', compact('all_projects'));
    }


    public function completedProjects(Request $request)
    {


        $search = $request->input('search');

        $completed_projects = Project::with('client')
                            ->where('status', 'Completed')
                            ->when($search, function ($query, $search) {
                                $query->where(function ($q) use ($search) {
                                    $q->where('project_title', 'like', "%{$search}%")
                                    ->orWhere('status', 'like', "%{$search}%")
                                    ->orWhereHas('client', function ($q3) use ($search) {
                                        $q3->where('name', 'like', "%{$search}%");
                                    });
                                });
                            })
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);




        if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.projects.partials.completed-projects', compact('completed_projects'))->render(),
                'pagination' => view('dashboard.projects.partials.completed-project-pagination', ['paginator' => $completed_projects])->render(),
            ]);
        }

        return view('dashboard.projects.index', compact('completed_projects'));
    }



    public function recursiveProjects(Request $request)
    {

        $users = Auth::user();

        $search = $request->input('search');

        $recursive_projects = Project::with('client')->where('is_recurring',1)->where('created_by',$users->id)->when($search, function ($query, $search) {
                                $query->where(function ($q) use ($search) {
                                    $q->where('project_title', 'like', "%{$search}%")
                                    ->orWhere('status', 'like', "%{$search}%")
                                    ->orWhereHas('client', function ($q3) use ($search) {
                                        $q3->where('name', 'like', "%{$search}%");
                                    });
                                });
                            })
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);




        if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.projects.partials.recursive-project', compact('recursive_projects'))->render(),
                'pagination' => view('dashboard.projects.partials.recursive-project-pagination', ['paginator' => $recursive_projects])->render(),
            ]);
        }

        return view('dashboard.projects.index', compact('recursive_projects'));

    }





    public function projectsTasks(Request $request)
    {
        $projectId = $request->input('project_id'); // get project_id from query param

        $users = Auth::user();
        $projects = Project::with('client')->find($projectId);
        $departments = Department::where('company_id', Auth::user()->company_id)->get();

        $search = $request->input('search');

        $tasks = Task::with('department','taskAssignments.assignTo')
            ->where('project_id', $projectId)
            ->where('company_id', Auth::user()->company_id)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($q3) use ($search) {
                        $q3->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $tasks->appends($request->only('search', 'project_id'));

        if ($request->ajax()) {
            $html = view('dashboard.projects.partials.all-project-details-task-table', compact('tasks'))->render();
            $pagination = view('dashboard.projects.partials.all-project-details-task-pagination', compact('tasks'))->render();

            return response()->json([
                'html' => $html,
                'pagination' => $pagination,
            ]);
        }

        return view('dashboard.projects.projectdetails', compact('projects', 'users', 'departments', 'tasks'));
    }




    public function stopRecursion(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        // Update fields to stop recursion
        $project->is_recurring = 0;
        $project->recurring_type = null;
        $project->last_recurring_date = null;
        $project->recurring_source_id = null;
        $project->save();

        return response()->json([
            'success' => true,
            'message' => 'Project recurrence stopped successfully.'
        ]);
    }



}
