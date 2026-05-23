<?php

namespace App\Http\Controllers;

use Log;
use App\Models\Feed;
use App\Models\User;
use App\Models\Department;
use App\Models\FeedComment;
use Illuminate\Http\Request;
use App\Models\FeedTagMembers;
use App\Models\AppNotification;
use Illuminate\Support\Carbon;
use PhpParser\Builder\Function_;
use PhpParser\Node\Stmt\Return_;
use Illuminate\Support\Facades\Auth;

class FeedController extends Controller
{

    public function index(){

        $users = Auth::user();

        $employees = User::where('company_id',Auth::user()->company_id)->get();


        $feeds = Feed::where('company_id', Auth::user()->company_id)
        ->orderBy('id','desc')
        ->take(2)
        ->with('user', 'tagMembers.user','comments.user')
        ->get();

        $departments = Department::with('employees')->get();

        return view('dashboard.feed.index',compact('users','employees','feeds','departments'));

    }

    public function store(Request $request)
    {


        // dd($request->file());

        // Validate the incoming request
        $data = $request->validate([
            'feedcontent' => 'required|string',
            'imageInput' => 'nullable|array',
            'imageInput.*' => 'nullable|mimes:jpeg,png,jpg,gif,svg,avif|max:2048',
            'docInput' => 'nullable|mimes:docx,doc,txt,pdf|max:2048',
            'pdfInput' => 'nullable|mimes:pdf|max:2048',
            'tagmember' => 'nullable|array',
            'tagmember.*' => 'exists:users,id',
        ]);


        $feedTime = Carbon::now('Asia/Kolkata')->format('d F Y, h:i A');
        // Create the feed
        $feed = Feed::create([
            'company_id' => Auth::user()->company_id,
            'user_id' => Auth::id(),
            'content' => $request->input('feedcontent'),
            'feed_time' => $feedTime,
        ]);

        // Notify all active employees in the same company (except the creator)
        $companyEmployees = User::where('company_id', Auth::user()->company_id)
            ->where('id', '!=', Auth::id())
            ->where('status', 'active')
            ->pluck('id');

        $notifications = $companyEmployees->map(fn($userId) => [
            'company_id' => Auth::user()->company_id,
            'user_id'    => $userId,
            'type'       => 'feed',
            'title'      => 'New Feed Post',
            'message'    => Auth::user()->name . ' posted a new update',
            'url'        => route('dashboard.feed'),
            'is_read'    => false,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        if (!empty($notifications)) {
            AppNotification::insert($notifications);
        }

        // Handle image uploads
        if ($request->hasFile('imageInput')) {
            $images = [];
            foreach ($request->file('imageInput') as $image) {
                // Check if image is valid
                if ($image->isValid()) {
                    // Store the file in the public storage folder
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $path = $image->storeAs('images', $filename , 'public');

                    if ($path) {
                        $images[] = basename($path); // Store the image filenames
                    } else {
                        \Log::error('Image upload failed for: ' . $image->getClientOriginalName());
                    }
                } else {
                    \Log::error('Invalid image file: ' . $image->getClientOriginalName());
                }
            }

            // Save the images to the feed if uploaded
            if (!empty($images)) {
                $feed->images = implode(',', $images);
                $feed->save();
            }
        }

        // Handle document upload
        if ($request->hasFile('docInput')) {
            $doc = $request->file('docInput');
            if ($doc->isValid()) {
                $filename = time() . '_' . $doc->getClientOriginalName();
                $path = $doc->storeAs('docs', $filename, 'public');

                if ($path) {
                    $feed->docs = basename($path);
                    $feed->save();
                } else {
                    \Log::error('Document upload failed: ' . $doc->getClientOriginalName());
                }
            } else {
                \Log::error('Invalid document file: ' . $doc->getClientOriginalName());
            }
        }

        // Handle PDF upload
        if ($request->hasFile('pdfInput')) {
            $pdf = $request->file('pdfInput');
            if ($pdf->isValid()) {
                $filename = time() . '_' . $pdf->getClientOriginalName();
                $path = $pdf->storeAs('pdfs', $filename, 'public');

                if ($path) {
                    $feed->pdfs = basename($path);
                    $feed->save();
                } else {
                    \Log::error('PDF upload failed: ' . $pdf->getClientOriginalName());
                }
            } else {
                \Log::error('Invalid PDF file: ' . $pdf->getClientOriginalName());
            }
        }

        // Handle tag members (storing them in the 'feed_tag_members' table)
        if ($request->has('tagmember')) {
            $taggedMembers = $request->input('tagmember');
            foreach ($taggedMembers as $memberId) {
                FeedTagMembers::create([
                    'company_id' => Auth::user()->company_id,
                    'user_id' => $memberId,
                    'feed_id' => $feed->id,
                ]);
            }
        }

        // Redirect or return success response
        return redirect()->route('dashboard.feed')->with('success', 'Feed created successfully!');
    }


    public function destroy($id)
    {
        $feed = Feed::findOrFail($id);
        $feed->delete();

        return response()->json(['status' => 'success']);
    }


    public function commentStore(Request $request){

        $validated = $request->validate([
            'content' => 'required|string|max:500',
            'feed_id' => 'required|exists:feeds,id',
        ]);

        // Check if the user has already commented on this feed
        $existingComment = FeedComment::where('feed_id', $validated['feed_id'])
                                      ->where('user_id', Auth::id())
                                      ->first();

        // If a comment already exists from the user, return an error
        if ($existingComment) {
            return response()->json([
                'error' => 'You have already commented on this feed.',
            ], 400);
        }

        $commentTime = Carbon::now('Asia/Kolkata')->format('d F Y, h:i A');

        // If no existing comment, proceed to save the new comment
        $comment = new FeedComment();
        $comment->content = $validated['content'];
        $comment->feed_id = $validated['feed_id'];
        $comment->user_id = Auth::id();  // Authenticated user
        $comment->comment_time = $commentTime; // You can use your preferred format

        $comment->save();

        return response()->json([
            'content' => $comment->content,
            'user_name' => Auth::user()->name,
            'comment_time' => $comment->comment_time,
        ]);
    }


    public function allFeeds(){

        $users= Auth::user();
        $feeds = Feed::where('company_id', Auth::user()->company_id)
        ->orderBy('id','desc')
        ->with('user', 'tagMembers.user','comments.user')
        ->get();

        $employees = User::with('department','designation','role')->where('role_id','!=',1)->OrderBy('department_id','Asc')->get();

        $departments = Department::with('employees')->get();
        return view('dashboard.feed.all-feeds',compact('users','feeds','employees','departments'));

    }



    public function storeComment(Request $request)
    {


        $request->validate([
            'feed_id' => 'required|exists:feeds,id',
            'content' => 'required|string',
        ]);

        $existingComment = FeedComment::where('feed_id', $request->feed_id)
            ->where('user_id', auth()->id())
            ->first();


        if ($existingComment) {
            return response()->json([
                'success' => false,
                'message' => 'Duplicate comment detected.',
            ]);
        }

        $commentTime = Carbon::now('Asia/Kolkata')->format('d F Y, h:i A');

        $comment = FeedComment::create([
            'feed_id' => $request->feed_id,
            'user_id' => auth()->id(),
            'content' => $request->content,
            'comment_time' => $commentTime,
        ]);

        $user = auth()->user();

        return response()->json([
            'success' => true,
            'username' => $user->name,
            'content' => $comment->content,
            'time' => $comment->comment_time,
            'profile_picture' => $user->profile_picture
                ? asset('storage/employees/' . $user->profile_picture)
                : asset('dashboard/assets/img/avatar-9.jpg'),
        ]);

    }


    public function getFeedsByEmployee($id)
    {
        $feeds = Feed::with(['user', 'comments.user', 'tagMembers.user'])
                    ->where('user_id', $id)
                    ->latest()
                    ->get();



        $view = view('dashboard.feed.feed_cards', compact('feeds'))->render();

        return response()->json(['html' => $view]);
    }






}
