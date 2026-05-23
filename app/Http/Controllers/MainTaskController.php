<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MainTask;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class MainTaskController extends Controller
{

    public function index(){

        $users = Auth::user();
        $departments_data = Department::where('company_id',Auth::user()->company_id)->get();
        $maintasks = MainTask::with('department')->get();
        $departments = Department::with('employees')->get();
       return view('dashboard.maintask.index',compact('maintasks','users','departments_data','departments'));

    }


    public function store(Request $request){

       $validate_data =  $request->validate([
            'department_id'=>'required|exists:departments,id',
            'main_task'=>'required|string',
        ]);

       $maintasks = MainTask::create([
            'department_id'=>$validate_data['department_id'],
            'task_name'=>$validate_data['main_task'],
       ]);

       if($maintasks){
            return redirect()->back()->with('success','Main Task Added Successfully');
       }else{
            return redirect()->back()->with('error','Sorry! There is issue for adding new main task');
       }

    }




    public function update(Request $request,$id)
    {
         $mainTask = MainTask::find($id);

         if(!$mainTask){

            return redirect()->back()->with('error','Main Task  not found');

         }


         $validator = Validator::make($request->all(),[
            'mainTaskName'=>[
                'required',
                'max:255',
                'unique:main_tasks,task_name,'.$id
            ],
            'department_id' => 'required|exists:departments,id',
         ]);


          // checking error
        if($validator->fails()){

            return redirect()->back()->withErrors($validator)->withInput();
        }

        // updating department
        $mainTask->task_name = $request->input('mainTaskName');
        $mainTask->department_id = $request->department_id;
        $mainTask->save();

        return redirect()->route('maintask.index')->with('success', 'Main Task updated successfully!');

    }

    public function destroy($id){

        $mainTask = MainTask::find($id);

        if($mainTask){

        $mainTask->delete();
        return redirect()->back()->with('success','Main Task deleted successfully!');
        }
        return redirect()->back()->with('error','Sorry! Main Task not found');
    }


    public function getMainTasksByDepartment($departmentId)
    {
        $tasks = MainTask::where('department_id', $departmentId)
            ->select('id', 'task_name')
            ->get();

        return response()->json($tasks);
    }


    public function getTasksByEmployee($employeeId)
    {
     $employee = User::with('department')->findOrFail($employeeId);
     $tasks = MainTask::where('department_id', $employee->department_id)->get();
     return response()->json($tasks);
    }
}
