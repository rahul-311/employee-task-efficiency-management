<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Support\Facades\Validator;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users =  Auth::user();
        $departments = Department::where('company_id',Auth::user()->company_id)->get();
        return view('dashboard.departments.index',compact('departments','users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $dept = $request->validate([
            'name'=>'required|max:255|unique:departments,name'
        ]);

        $insert = Department::create([
            'company_id'=>Auth::user()->company_id,
            'name'=>$dept['name'],
        ]);

        if($insert){

            return redirect()->route('departments.index')->with('success','Department Added Successfully');

        }else{
            return redirect()->back()->with('error','Failed to add new department');
        }


    }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$departmentId)
    {

        $department = Department::find($departmentId);



        if(!$department){

            return redirect()->back()->with('error','Sorry! Department not found');

        }

        $validator = Validator::make($request->all(),[
            'name'=>[
                'required',
                'max:255',
                'unique:departments,name'           ]
        ]);

        // checking error
        if($validator->fails()){

            return redirect()->back()->withErrors($validator)->withInput();
        }

        // updating department
        $department->name = $request->input('name');
        $department->save();

        return redirect()->route('departments.index')->with('success', 'Department updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $department = Department::find($id);

        if($department){


        $department->delete();
        return redirect()->back()->with('success','Department deleted successfully!');

        }


        return redirect()->back()->with('error','Sorry! Department not found');

    }


    // public function getTeamLeads(Request $request)
    // {
    //     $departmentId = $request->input('department_id');

    //     // You might already have a way to get department name using the ID
    //     $department = Department::find($departmentId); // Assuming you have a Department model

    //     if (!$department) {
    //         return response()->json(['message' => 'Department not found'], 404);
    //     }

    //     $departmentName = $department->name;
    //     $teamLeads = collect(); // Default empty collection

    //     switch ($departmentName) {
    //         case 'Manager':
    //             $teamLeads = User::where('department_id', $departmentId)
    //                 ->whereHas('role', function ($query) {
    //                     $query->where('name', 'Manager');
    //                 })
    //                 ->get(['id', 'name']);
    //             break;

    //         case 'HR-Admin':
    //             $teamLeads = User::where('department_id', $departmentId)
    //                 ->whereHas('role', function ($query) {
    //                     $query->where('name', 'HR');
    //                 })
    //                 ->get(['id', 'name']);
    //             break;

    //         case 'Accountant':
    //             $teamLeads = User::where('department_id', $departmentId)
    //                 ->where('designation_id', 3 )
    //                 ->get(['id', 'name']);
    //             break;

    //         default:
    //             // Default logic (e.g., fallback to Team Lead)
    //             $teamLeads = User::where('department_id', $departmentId)
    //                 ->whereHas('role', function ($query) {
    //                     $query->where('name', 'Team Lead');
    //                 })
    //                 ->get(['id', 'name']);
    //             break;
    //     }

    //     return response()->json($teamLeads);
    // }


    public function getTeamLeads(Request $request)
    {
        $departmentId = $request->input('department_id');
        $authUser = auth()->user();

        // Check if the department exists
        $department = Department::find($departmentId);
        if (!$department) {
            return response()->json(['message' => 'Department not found'], 404);
        }

        $departmentName = $department->name;
        $teamLeads = collect(); // Default empty collection

        // ✅ If the requested department_id matches the auth user's department_id
        if ($authUser->department_id == $departmentId) {
            $teamLeads = User::where('department_id', $departmentId)->get(['id', 'name']);
        } else {
            // 👇 Existing logic
            switch ($departmentName) {
                case 'Manager':
                    $teamLeads = User::where('department_id', $departmentId)
                        ->whereHas('role', function ($query) {
                            $query->where('name', 'Manager');
                        })
                        ->get(['id', 'name']);
                    break;

                case 'HR-Admin':
                    $teamLeads = User::where('department_id', $departmentId)
                        ->whereHas('role', function ($query) {
                            $query->where('name', 'HR');
                        })
                        ->get(['id', 'name']);
                    break;

                case 'Accountant':
                    $teamLeads = User::where('department_id', $departmentId)
                        ->where('designation_id', 3)
                        ->get(['id', 'name']);
                    break;

                default:
                    $teamLeads = User::where('department_id', $departmentId)
                        ->whereHas('role', function ($query) {
                            $query->where('name', 'Team Lead');
                        })
                        ->get(['id', 'name']);
                    break;
            }
        }

        return response()->json($teamLeads);
    }




}
