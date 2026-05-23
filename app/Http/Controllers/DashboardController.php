<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\TaskAssignment;
use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{



    public function index(){
         // Verify if the user is authenticated
         if (Auth::check()) {
            // User is logged in
            $users = Auth::user();
            $all_total_projects = Project::count();
            $all_inprocess_projects = Project::whereIn('Status',['Not Started','In Progress','On Hold'])->count();
            $all_completed_projects = Project::where('Status','Completed')->count();

            $feeds = Feed::where('company_id', Auth::user()->company_id)
            ->orderBy('id','desc')
            ->take(2)
            ->with('user', 'tagMembers.user','comments.user')
            ->get();

            $projects = Project::with(['task.taskAssignments','client'])->whereIn('Status',['Not Started','In Progress','On Hold'])->get();



            $departments = Department::with('employees')->get();


            return view('dashboard.home', compact('users','all_total_projects','all_inprocess_projects','all_completed_projects','feeds','projects','departments'));

        } else {

            return redirect()->route('register.company')->with('error', 'You must be logged in to access the dashboard.');
        }


    }





}
