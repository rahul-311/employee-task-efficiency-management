<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Task;
use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\TaskAssignment;
use App\Models\ClientCredentials;
use App\Models\SocialMediaTracker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{






    public function index(Request $request)
    {


        $users = Auth::user();

        $active_clients = Client::where('status', 'active')->paginate(10);
        $old_clients = Client::where('status', 'deactive')->paginate(10);
        $all_clients = Client::paginate(10);

        $departments = Department::with('employees')->get();

        return view('dashboard.clients.index', compact('users', 'active_clients', 'old_clients', 'all_clients','departments'));
    }




     public function store(Request $request)
     {
         $data = $request->validate([
             'client_name' => 'required|max:255|string',
             'client_des' => 'required',
             'contact_person' => 'required|max:255|string',
             'client_email' => 'required|email',
             'contact_number' => 'required|min:10',
             'client_logo' => 'required|max:2048',
             'instagram' => 'nullable|url',
             'facebook' => 'nullable|url',
             'linkedin' => 'nullable|url',
         ]);

         $client_logo = $request->file('client_logo');

         try {
             $logo = time() . '_' . $client_logo->getClientOriginalName();
             $client_logo->storeAs('clients', $logo, 'public');

             $insert = Client::create([
                 'name' => $data['client_name'],
                 'contact_person' => $data['contact_person'],
                 'contact_email' => $data['client_email'],
                 'contact_number' => $data['contact_number'],
                 'description' => $data['client_des'],
                 'logo' => $logo,
                 'instagram' => $data['instagram'],
                 'facebook' => $data['facebook'],
                 'linkedin' => $data['linkedin'],
                 'status' => 'active'
             ]);

             return $insert
                 ? redirect()->back()->with('success', 'Successfully Client Created')
                 : redirect()->back()->with('error', 'Failed to create client');

         } catch (\Exception $e) {
             return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
         }
     }



     public function editClient($id){

        $client = Client::find($id);

        $departments = Department::with('employees')->get();

        return view('dashboard.clients.edit-client', compact('client','departments'));

     }


     public function updateClient(Request $request){

           $request->validate([
            'client_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:15',
            'instagram_link' => 'nullable|url',
            'facebook_link' => 'nullable|url',
            'linkedIn_link' => 'nullable|url',
            'client_status' => 'required',
            'description' => 'required',
            'new_client_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'services' => 'nullable|array',
            'services.*' => 'in:Social Media,Ads,Web Development',
        ]);

        $client = Client::findOrFail($request->client_id);

        // Handle profile picture update
        if ($request->hasFile('new_client_logo')) {
            $file = $request->file('new_client_logo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('clients', $filename,'public');

            // Delete old picture if needed
            if ($client->logo && \Storage::exists('public/clients/'.$client->logo)) {
                Storage::delete('public/clients/'.$client->logo);
            }

            $client->logo = $filename;
        }

        // Update other fields
        $client->name = $request->client_name;
        $client->contact_person = $request->contact_person;
        $client->contact_email  = $request->email;
        $client->contact_number = $request->mobile;
        $client->description = $request->description;
        $client->instagram = $request->instagram_link;
        $client->facebook = $request->facebook_link;
        $client->linkedin = $request->linkedIn_link;
        $client->status = $request->client_status;
        $client->services = $request->services;
        $client->save();

        return redirect()->route('client.details',$request->client_id)->with('success', 'Employee details updated successfully.');



     }


     public function destroy($id)
    {
        $hasProjects = DB::table('projects')->where('client_id', $id)->exists();
        $hasTasks = DB::table('tasks')->where('client_id', $id)->exists();

        if ($hasProjects || $hasTasks) {
            return response()->json([
                'status' => 'error',
                'message' => 'Client cannot be deleted. It is linked with existing tasks or projects.',
            ]);
        }

        DB::table('clients')->where('id', $id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Client deleted successfully.',
        ]);
    }





    public function clientDetails($client_id, Request $request)
    {
        $users = Auth::user();

        $clients = Client::findOrFail($client_id);

        $client_credentials = ClientCredentials::where('client_id', $client_id)->paginate(5);

        foreach ($client_credentials as $credential) {
            $credential->password = decrypt($credential->password);
        }

        if ($request->ajax()) {
            return response()->json([
                'table' => view('dashboard.clients.partials.credentials_table', compact('client_credentials'))->render(),
                'pagination' => $client_credentials->links('vendor.pagination.tailwind')->toHtml()
            ]);
        }


        if ($users->role_id == 1) {
            $projects = Project::where('client_id', $client_id)->get();
            $tasks = Task::where('client_id', $client_id)->get();
        } else {
            $assignedTaskIds = TaskAssignment::where('assign_to', $users->id)->pluck('task_id');

            $projectIds = Task::where('client_id', $client_id)
                ->whereIn('id', $assignedTaskIds)
                ->pluck('project_id')
                ->unique();

            $projects = Project::where('client_id', $client_id)
                ->whereIn('id', $projectIds)
                ->get();

            $tasks = Task::with('taskAssignments.assignTo', 'department')->where('client_id', $client_id)
                ->whereIn('id', $assignedTaskIds)
                ->get();
        }

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $totalMinutes = $tasks->filter(function ($task) use ($currentMonth, $currentYear) {
            return $task->created_at->month == $currentMonth && $task->created_at->year == $currentYear;
        })->sum('time_consumed');


        $departments = Department::with('employees')->get();

        return view('dashboard.clients.client-details', compact('clients', 'users', 'projects', 'tasks', 'totalMinutes', 'client_credentials','departments'));
    }





    public function credentailsStore(Request $request)
    {
        // Validate incoming request
    $validator = Validator::make($request->all(), [
        'platform' => 'required|string|max:255',
        'username' => 'required|string|max:255',
        'password' => 'required|string|max:255',
        'meassage'  => 'nullable|max:255',
    ]);


    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    // Create new Credential
    $credential = ClientCredentials::create([
        'client_id' => $request->client_id,
        'platform' => $request->platform,
        'username' => $request->username,
        'password' => encrypt($request->password),
        'ref_url'  => $request->meassage,
        'e_date' => date('Y-m-d'),
    ]);

    return response()->json([
        'status' => 'success',
        'data' => [
            'id' => $credential->id,
            'platform' => $credential->platform,
            'username' => $credential->username,
            'password' => decrypt($credential->password),
            'ref_url' => $credential->ref_url,

        ]
    ]);


    }


    public function destroyCredential(Request $request)
        {
            $credential = ClientCredentials::find($request->id);

            if (!$credential) {
                return response()->json(['success' => false, 'message' => 'Credential not found.']);
            }

            $credential->delete();

            return response()->json(['success' => true, 'message' => 'Credential deleted successfully.']);
        }








    public function activeClients(Request $request)
    {
       $search = $request->input('search');

        $active_clients = Client::where('status','active')->when($search, function ($query, $search) {
               return $query->where('name', 'like', "%{$search}%")
                            ->orWhere('contact_person', 'like', "%{$search}%")
                            ->orWhere('contact_email', 'like', "%{$search}%")
                            ->orWhere('contact_number', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10);



         if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.clients.partials.active_client_cards', compact('active_clients'))->render(),
                'pagination' => view('dashboard.clients.partials.active_client_cards_pagination', ['paginator' => $active_clients])->render(),
            ]);
        }

        return view('dashboard.clients.index', compact('active_clients'));

    }


    public function oldClients(Request $request)
    {
       $search = $request->input('search');

        $old_clients = Client::where('status','deactive')->when($search, function ($query, $search) {
               return $query->where('name', 'like', "%{$search}%")
                            ->orWhere('contact_person', 'like', "%{$search}%")
                            ->orWhere('contact_email', 'like', "%{$search}%")
                            ->orWhere('contact_number', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10);

          if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.clients.partials.old_client_cards', compact('old_clients'))->render(),
                'pagination' => view('dashboard.clients.partials.old_client_cards_pagination', ['paginator' => $old_clients])->render(),
            ]);
        }

        return view('dashboard.clients.index', compact('old_clients'));

    }


  public function allClients(Request $request)
    {
       $search = $request->input('search');

        $all_clients = Client::when($search, function ($query, $search) {
               return $query->where('name', 'like', "%{$search}%")
                            ->orWhere('contact_person', 'like', "%{$search}%")
                            ->orWhere('contact_email', 'like', "%{$search}%")
                            ->orWhere('contact_number', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10);



         if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard.clients.partials.all_client_cards', compact('all_clients'))->render(),
                'pagination' => view('dashboard.clients.partials.all_client_cards_pagination', ['paginator' => $all_clients])->render(),
            ]);
        }

        return view('dashboard.clients.index', compact('all_clients'));

    }

    public function morningDiscussion()
    {
        $departments = Department::with('employees')->get();
        $employees = User::with('department', 'designation')
            ->where('company_id', auth()->user()->company_id)
            ->where('role_id', '!=', 1)
            ->where('status', 'active')
            ->orderBy('department_id')
            ->get()
            ->groupBy(fn($e) => $e->department->name ?? 'Unassigned');

        return view('dashboard.clients.morning-discussion', compact('departments', 'employees'));
    }

    public function socialMediaTracker(Request $request)
    {
        $departments = Department::all();
        $companyId = Auth::user()->company_id;

        $selectedMonth = $request->query('month', now()->format('Y-m'));
        $monthDate     = Carbon::parse($selectedMonth . '-01');

        $clients = Client::where('status', 'active')->orderBy('name')->get();

        $entries = SocialMediaTracker::with('client')
            ->where('company_id', $companyId)
            ->where('type', 'social_media')
            ->whereYear('created_at', $monthDate->year)
            ->whereMonth('created_at', $monthDate->month)
            ->orderBy('created_at', 'desc')
            ->get();

        // Auto-carry: if this month is empty, seed from most recent month with data
        if ($entries->isEmpty()) {
            $lastEntry = SocialMediaTracker::where('company_id', $companyId)
                ->where('type', 'social_media')
                ->where('created_at', '<', $monthDate)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($lastEntry) {
                $srcYear  = $lastEntry->created_at->year;
                $srcMonth = $lastEntry->created_at->month;
                $clientIds = SocialMediaTracker::where('company_id', $companyId)
                    ->where('type', 'social_media')
                    ->whereYear('created_at', $srcYear)
                    ->whereMonth('created_at', $srcMonth)
                    ->pluck('client_id')
                    ->unique();
            } else {
                $clientIds = $clients->pluck('id');
            }

            $now = $monthDate->toDateTimeString();
            foreach ($clientIds as $clientId) {
                DB::table('social_media_trackers')->insert([
                    'type'            => 'social_media',
                    'client_id'       => $clientId,
                    'no_of_post'      => 0,
                    'content_count'   => 0,
                    'design_count'    => 0,
                    'approval_count'  => 0,
                    'scheduled_count' => 0,
                    'company_id'      => $companyId,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]);
            }

            $entries = SocialMediaTracker::with('client')
                ->where('company_id', $companyId)
                ->where('type', 'social_media')
                ->whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $contentSummary = $entries->groupBy('client_id')->map(function ($rows) {
            return [
                'client_name' => $rows->first()->client->name ?? '-',
                'total' => $rows->sum('no_of_post'),
                'content' => $rows->sum('content_count'),
                'design' => $rows->sum('design_count'),
                'approval' => $rows->sum('approval_count'),
                'scheduled' => $rows->sum('scheduled_count'),
            ];
        })->values();

        return view('dashboard.clients.social-media-tracker', compact('clients', 'departments', 'entries', 'contentSummary', 'selectedMonth'));
    }

    public function storeTrackerEntry(Request $request)
    {
        $request->validate([
            'client_id'      => 'required|exists:clients,id',
            'month'          => 'nullable|date_format:Y-m',
            'no_of_post'     => 'nullable|integer|min:0',
            'content_count'  => 'nullable|integer|min:0',
            'design_count'   => 'nullable|integer|min:0',
            'approval_count' => 'nullable|integer|min:0',
            'scheduled_count'=> 'nullable|integer|min:0',
        ]);

        $month     = $request->input('month', now()->format('Y-m'));
        $entryDate = Carbon::parse($month . '-01')->startOfMonth()->toDateTimeString();

        $entry = new SocialMediaTracker([
            'type'            => 'social_media',
            'client_id'       => $request->client_id,
            'no_of_post'      => $request->no_of_post ?? 0,
            'content_count'   => $request->content_count ?? 0,
            'design_count'    => $request->design_count ?? 0,
            'approval_count'  => $request->approval_count ?? 0,
            'scheduled_count' => $request->scheduled_count ?? 0,
            'company_id'      => Auth::user()->company_id,
        ]);
        $entry->created_at = $entryDate;
        $entry->updated_at = $entryDate;
        $entry->save();

        return redirect()->route('social-media-tracker', ['month' => $month])
            ->with('success', 'Entry added successfully.');
    }

    public function updateTrackerEntry(Request $request, $id)
    {
        $entry = SocialMediaTracker::where('company_id', Auth::user()->company_id)->findOrFail($id);

        $entry->update($request->only([
            'client_id', 'no_of_post',
            'content_count', 'design_count', 'approval_count', 'scheduled_count',
        ]));

        return response()->json(['success' => true, 'message' => 'Entry updated successfully.']);
    }

    public function deleteTrackerEntry($id)
    {
        $entry = SocialMediaTracker::where('company_id', Auth::user()->company_id)->findOrFail($id);
        $type = $entry->type;
        $entry->delete();

        return redirect()->route('social-media-tracker')->with('success', 'Entry deleted successfully.');
    }

}
