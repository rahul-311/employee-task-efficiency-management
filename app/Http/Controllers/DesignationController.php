<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users =  Auth::user();
        $departments_data = Department::where('company_id',Auth::user()->company_id)->get();
        $designations = Designation::with('department')->where('company_id',Auth::user()->company_id)->get();
        $departments = Department::with('employees')->get();
        return view('dashboard.designations.index',compact('designations','departments_data','users','departments'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $designations= $request->validate([
            'name'=>'required|max:255|unique:designations,name',
            'department_id'=>'required',
        ]);

        $insert = Designation::create([
            'company_id'=>Auth::user()->company_id,
            'department_id'=>$designations['department_id'],
            'name'=>$designations['name']
        ]);

        if($insert){

            return redirect()->route('designations.index')->with('success','Designation Added Successfully');

        }else{
            return redirect()->back()->with('error','Failed to add new department');
        }



    }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
         $designations = Designation::find($id);

         if(!$designations){

            return redirect()->back()->with('error','Designation not found');

         }


         $validator = Validator::make($request->all(),[
            'name'=>[
                'required',
                'max:255',
                'unique:designations,name,'.$id
            ],
            'department_id' => 'required|exists:departments,id',
         ]);


          // checking error
        if($validator->fails()){

            return redirect()->back()->withErrors($validator)->withInput();
        }

        // updating department
        $designations->name = $request->input('name');
        $designations->department_id = $request->department_id;
        $designations->save();

        return redirect()->route('designations.index')->with('success', 'Designation updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $designation = Designation::find($id);

        if($designation){


        $designation->delete();
        return redirect()->back()->with('success','Department deleted successfully!');

        }


        return redirect()->back()->with('error','Sorry! Department not found');
    }



    public function getDesignations(Request $request)
    {
        $designations = Designation::where('department_id', $request->department_id)->get();
        return response()->json($designations);
    }


}
