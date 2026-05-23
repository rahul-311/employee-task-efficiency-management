<?php

namespace App\Http\Controllers;

use Storage;
use App\Models\Feed;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\Client;
use App\Models\Company;
use App\Models\Project;
use App\Models\MainTask;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;

class EmployeeController extends Controller
{


    public function index(){


        $users =  Auth::user();

        $roles = DB::table('roles')->where('name','Owner')->first();
        $employees = User::with('department','designation','role')->where('role_id','!=', $roles->id)->where('company_id',Auth::user()->company_id)->orderBy('department_id','Asc')->get();
        $emp_roles = DB::table('roles')->get();
        $departments = Department::with('employees')->where('company_id',Auth::user()->company_id)->get();
        $designations = DB::table('designations')->where('company_id',Auth::user()->company_id)->get();

        return view('dashboard.employees.index',compact('employees','emp_roles','departments','designations','users'));

    }

    public function toggleStatus($id)
    {
        $employee = User::where('company_id', Auth::user()->company_id)->findOrFail($id);
        $employee->status = $employee->status === 'active' ? 'inactive' : 'active';
        $employee->save();

        return response()->json([
            'success' => true,
            'status' => $employee->status,
            'message' => 'Employee ' . ($employee->status === 'active' ? 'activated' : 'deactivated') . ' successfully.'
        ]);
    }



    public function pendingTasks($id, \Illuminate\Http\Request $request)
    {
        $employee = User::where('company_id', Auth::user()->company_id)->findOrFail($id);

        $selectedDate = $request->query('date', now()->timezone('Asia/Kolkata')->format('Y-m-d'));
        $today = now()->timezone('Asia/Kolkata')->format('Y-m-d');
        $isToday = ($selectedDate === $today);

        $taskIds = \App\Models\TaskAssignment::where('assign_to', $employee->id)
            ->pluck('task_id');

        $query = Task::with('department', 'project', 'client', 'taskAssignments.assignBy')
            ->whereIn('id', $taskIds)
            ->where('company_id', Auth::user()->company_id);

        if ($isToday) {
            $query->where(function ($q) {
                $q->whereIn('status', ['Not Started', 'In Process', 'On Hold'])
                  ->orWhere(function ($q2) {
                      $q2->where('is_recurring', 1)
                         ->whereIn('status', ['Not Started', 'In Process', 'On Hold']);
                  });
            });
        } else {
            $query->where('status', 'Completed')
                  ->whereDate('task_completion_date', $selectedDate);
        }

        $tasks = $query->orderBy('end_date', 'asc')
            ->get()
            ->map(function ($task) use ($employee) {
                $assignment = $task->taskAssignments
                    ->where('assign_to', $employee->id)
                    ->first();

                // Build assignment chain by walking up parent_assignment_id via DB
                $chain = [];
                $seen = [];
                $current = $assignment;
                while ($current) {
                    if (in_array($current->id, $seen)) break;
                    $seen[] = $current->id;

                    if ($current->assignBy) {
                        $chain[] = $current->assignBy->name;
                    }

                    if ($current->parent_assignment_id) {
                        $current = \App\Models\TaskAssignment::with('assignBy')
                            ->find($current->parent_assignment_id);
                    } else {
                        $current = null;
                    }
                }

                // Check if this employee delegated the task to someone else
                $delegatedTo = null;
                if ($assignment) {
                    $childAssignment = \App\Models\TaskAssignment::with('assignTo')
                        ->where('parent_assignment_id', $assignment->id)
                        ->first();
                    if ($childAssignment && $childAssignment->assignTo) {
                        $delegatedTo = $childAssignment->assignTo->name;
                    }
                }

                return [
                    'id' => $task->id,
                    'name' => $task->name,
                    'status' => $task->status,
                    'priority' => $task->priority,
                    'start_date' => $task->start_date,
                    'end_date' => $task->end_date?->format('d M Y'),
                    'department' => $task->department->name ?? '-',
                    'project' => $task->project->name ?? '-',
                    'client' => $task->client->name ?? '-',
                    'is_overdue' => $task->status !== 'Completed' && $task->end_date && $task->end_date < now(),
                    'assignment_chain' => $chain,
                    'delegated_to' => $delegatedTo,
                    'estimate_time' => $task->estimate_time ?? '-',
                    'time_consumed' => $task->time_consumed ?? '-',
                ];
            });

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'profile_picture' => $employee->profile_picture,
                'designation' => $employee->designation->name ?? '-',
            ],
            'tasks' => $tasks,
            'total' => $tasks->count(),
            'is_today' => $isToday,
        ]);
    }


    // invite new employee
    public function inviteEmployee(Request $request){

        $request->validate([
            'email'=>'required|max:255|unique:users,email',
            'department'=>'required|exists:departments,id',
            'designation'=>'required|exists:designations,id',
            'role'=>'required|exists:roles,id'
        ]);

        $invite_token = Str::random(32);

        $users = User::create([
            'company_id'=>Auth::user()->company_id,
            'role_id'=>$request->role,
            'department_id'=>$request->department,
            'designation_id'=>$request->designation,
            'name'=>'',
            'email'=>$request->email,
            'password'=>bcrypt(Str::random(8)),
            'invite_token'=>$invite_token,
            'created_at'=>now(),
            'profile_picture'=>'',
            'forget_pass_code'=>'',
            'is_verified'=>false,

        ]);

        $companies = Company::where('id',Auth::user()->company_id)->first();

        $inviteLink = route('employee.register', ['token' => $invite_token]);

$message_to_send= "
Hello,
We’re excited to invite you to our company portal! Register to access key features like:
1) Team collaboration
2) Latest company news and posts
3) Task management

Click here to register:
".$inviteLink."

If you have any questions, feel free to reach out.

Best regards,
".$companies->name;

        Mail::raw( $message_to_send, function ($message) use ($request) {
            $message->to($request->email)->subject('Join Our Company Portal - Registration Invitation');
        });

        return back()->with('success', 'Invitation sent successfully.');



    }

    // employeee registration form
    public function showRegistrationForm($token)
    {

        $employee = User::where('invite_token', $token)->where('name','')->first();

        if ($employee) {

            return view('auth.employees.employee-register', compact('employee'));

        } else {

            return redirect()->route('login')
                             ->with('error', 'Account is already created or invalid token');
        }
    }



    public function registerEmployee(Request $request, $token){

        $users = User::where('invite_token',$token)->first();

        $request->validate([
            'name'=>'required|max:255|unique:users,name',
            'password'=>'required|max:8|confirmed'
        ]);

        if(!$users){

            return redirect()->back()->with('error','Sorry! Token is not valid.');

        }

        $users->name=$request->name;
        $users->password=bcrypt($request->password);
        $users->is_verified=true;
        $users->save();

        return redirect()->route('login')->with('success','Registration Done Successfully ! Use Your Email and Password To Access');


    }



    public function addEmployee(Request $request){

      $data =   $request->validate([
            'name'=>'required|unique:users,name|max:255|string',
            'email'=>'required|unique:users,name|max:255',
            'mobile_num'=>'required|min:10|numeric',
            'employee_id'=>'required|unique:users,employee_id',
            'department'=>'required|exists:departments,id',
            'designation'=>'required|exists:designations,id',
            'role_id'=>'required|exists:roles,id',
            'joining_date'=>'nullable',
            'dob'=>'nullable',
            'blood_group'=>'nullable',
            'gender'=>'required',
            'profile_picture'=>'required'

        ]);


        $profile_picture = $request->file('profile_picture');
        if(!empty($profile_picture)){

            $profile = time().'_'.$profile_picture->getClientOriginalExtension();
            $profile_picture->storeAs('employees', $profile,'public');

        }else{

            $profile = '';

        }

       $users =   User::create([

            'company_id'=>Auth::user()->company_id,
            'role_id'=>$data['role_id'],
            'department_id'=>$data['department'],
            'designation_id'=>$data['designation'],
            'name'=>$data['name'],
            'email'=>$data['email'],
            'mobile_num'=>$data['mobile_num'],
            'employee_id'=>$data['employee_id'],
            'password'=>bcrypt(123456),
            'profile_picture'=>$profile,
            'birth_date'=>$data['dob'],
            'joining_date'=>$data['joining_date'],
            'blood_group'=>$data['blood_group'],
            'gender'=>$data['gender'],
            'is_verified'=>true

        ]);


        if($users){

             return redirect()->route('employee.list')->with('success','Employee Added Successfully');

        }else{

            return redirect()->route('employee.list')->with('error','Sorry! Failed To Add Employee');

        }



    }

    public function edit($id)
    {
        $employee = User::with(['department', 'designation', 'role']) // load relationships if needed
            ->findOrFail($id);

        // Get designations for the department
        $designations = Designation::where('department_id', $employee->department_id)->get();

        return response()->json([
            'id' => $employee->id,
            'name' => $employee->name,
            'employee_id' => $employee->employee_id,
            'email' => $employee->email,
            'mobile' => $employee->mobile_num,
            'department_id' => $employee->department_id,
            'designation_id' => $employee->designation_id,
            'role_id' => $employee->role_id,
            'joining_date' => $employee->joining_date,
            'birthday' => $employee->birth_date,
            'blood_group' => $employee->blood_group,
            'gender' => $employee->gender,
            'designations' => $designations,
        ]);
    }


    public function update(Request $request, $id)
    {
        $employee = User::findOrFail($id);

        $employee->name = $request->emp_username;
        $employee->employee_id = $request->employeeId;
        $employee->email = $request->emp_email;
        $employee->mobile_num = $request->emp_mobile;
        $employee->department_id = $request->emp_department;
        $employee->designation_id = $request->emp_designation;
        $employee->role_id = $request->emp_roles;
        $employee->joining_date = $request->joining_date;
        $employee->birth_date = $request->birth_date;
        $employee->gender = $request->emp_gender;
        $employee->blood_group = $request->blood_group;

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('employees', $filename,'public');
            $employee->profile_picture = $filename;
        }

        $employee->save();

        return response()->json([
            'success' => true,
            'employee' => [
                'id' => $employee->id,
                'employee_id' => $employee->employee_id,
                'name' => $employee->name,
                'email' => $employee->email,
                'mobile_num' => $employee->mobile_num,
                'designation_name' => $employee->designation->name,
                'gender' => $employee->gender,
                'birth_date' => $employee->birth_date,
                'joining_date' => $employee->joining_date,
                'blood_group' => $employee->blood_group,
                'profile_picture' => $employee->profile_picture,
            ]
        ]);
    }


    public function employeeDetails($emp_id){

        $users =  Auth::user();

        $employees =  User::with('department','designation','role')->find($emp_id);
        $feeds = Feed::with('user')->where('user_id',$employees->id)->get();

        $projects = Project::whereHas('task.taskAssignments', function ($query) use ($emp_id) {
            $query->where('assign_to', $emp_id);
        })->with(['task.taskAssignments','client'])->get();

        $tasks = Task::whereHas('taskAssignments', function ($query) use ($emp_id) {
            $query->where('assign_to',$emp_id);
        })->with(['taskAssignments' => function ($q) use ($emp_id) {
            $q->where('assign_to', $emp_id);
        }, 'project','client'])->get();

        $teammembers = User::with('department','designation')->where('department_id',$employees->department_id)->where('id','!=',$emp_id)->get();

        $departments = Department::with('employees')->get();

        return view('dashboard.employees.employee-details',compact('employees','users','feeds','projects','tasks','teammembers','departments'));

    }


    public function editEmployeeDetails($emp_id){

        $users = Auth::user()->load('designation');

        $employeeDetail = User::with('department','designation','role')->find($emp_id);
        $departments = Department::all();
        $designations = Designation::all();
        $roles = Role::all();

        $departments = Department::with('employees')->get();

        return view('dashboard.employees.edit-employee',compact('users','employeeDetail','departments','designations','roles','departments'));

    }


    public function updateEmployeeDetails(Request $request){

        $request->validate([
            'username' => 'required|string|max:255',
            'employeeId' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:15',
            'department' => 'required|exists:departments,id',
            'designation' => 'required|exists:designations,id',
            'emp_roles' => 'required|exists:roles,id',
            'joining_date' => 'required|date',
            'birth_date' => 'required|date',
            'blood_group' => 'required|string|max:5',
            'gender' => 'required|in:Male,Female',
            'new_profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $employee = User::findOrFail($request->emp_id);

        // Handle profile picture update
        if ($request->hasFile('new_profile_picture')) {
            $file = $request->file('new_profile_picture');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('employees', $filename,'public');

            // Delete old picture if needed
            if ($employee->profile_picture && \Storage::exists('public/employees/'.$employee->profile_picture)) {
                Storage::delete('public/employees/'.$employee->profile_picture);
            }

            $employee->profile_picture = $filename;
        }

        // Update other fields
        $employee->name = $request->username;
        $employee->employee_id = $request->employeeId;
        $employee->email = $request->email;
        $employee->mobile_num = $request->mobile;
        $employee->department_id = $request->department;
        $employee->designation_id = $request->designation;
        $employee->role_id = $request->emp_roles;
        $employee->joining_date = $request->joining_date;
        $employee->birth_date = $request->birth_date;
        $employee->blood_group = $request->blood_group;
        $employee->gender = $request->gender;

        $employee->save();

        return redirect()->route('employee.details',$request->emp_id)->with('success', 'Employee details updated successfully.');
    }



    public function updateEmployeePassword(Request $request){


        // Validate the form data
    $validated = $request->validate([
        'new_password' => 'required|string|min:6|confirmed',
        'new_password_confirmation' => 'required|string|min:6',
    ]);

    // Find the employee by the emp_id
    $employee = User::find($request->emp_id);

    // Check if employee exists
    if (!$employee) {
        // Set error message and redirect back
        return back()->with('error', 'Employee not found.');
    }

    // Update the password
    $employee->password = Hash::make($request->new_password);
    $employee->save();

    // Set success message and redirect back
    return redirect()->route('employee.details',$request->emp_id)->with('success', 'Employee password updated successfully!');

    }



    public function allMembers(){
        // Get the currently authenticated user
        $users = Auth::user();

        // Fetch the employee details along with their department, designation, and role
        $employeeDetail = User::with('department', 'designation', 'role')->where('id','!=',auth()->id())->where('role_id','!=',1)->orderBy('department_id','Asc')->get();

        $departments = Department::with('employees')->get();

        // Pass the grouped data to the view
        return view('dashboard.employees.all-member', compact('employeeDetail','users','departments'));
    }


    public function employeeTaskReport(){

        $all_employees = User::where('role_id','!=',1)->orderBy('department_id','ASC')->get();
        $all_clients = Client::where('status','active')->get();
        $subtasks = new LengthAwarePaginator([], 0, 10);

        $departments = Department::with('employees')->get();

        return view('dashboard.employees.everyday-task-report',compact('all_clients','all_employees','subtasks','departments'));
    }



}
