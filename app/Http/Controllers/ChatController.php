<?php

namespace App\Http\Controllers;

use id;
use Log;
use App\Models\Chat;
use App\Models\User;
use App\Models\Message;
use App\Models\Favorite;
use App\Models\Department;
use App\Models\MessageRead;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\ChatParticipant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{

    public function index(){

        $departments = Department::with('employees')->get();

        $user = User::where('id', '!=', Auth::id())->get();

        $users =  Auth::user();


        return view('dashboard.chat.index',compact('users','user','departments'));

    }


    public function create(Request $request)
    {
        $request->validate([
            'group_name' => 'nullable|string|unique:chats,name',
            'participants' => 'required|array|min:1',
        ]);



        try {
            $authUserId = auth()->id();
            $participants = $request->participants;

            // For personal chat: only one participant selected
            if (count($participants) == 1) {
                $otherUserId = $participants[0];

                // Check if a personal chat already exists with exactly these 2 users
                $existingChat = Chat::where('type', 'personal')
                    ->whereHas('participants', function ($q) use ($authUserId) {
                        $q->where('user_id', $authUserId);
                    })
                    ->whereHas('participants', function ($q) use ($otherUserId) {
                        $q->where('user_id', $otherUserId);
                    })
                    ->withCount('participants')
                    ->having('participants_count', 2)
                    ->first();

                if ($existingChat) {
                    $userName = \App\Models\User::find($otherUserId)->name;
                    return response()->json([
                        'success' => false,
                        'message' => "Chat already exists with {$userName}."
                    ]);
                }
            }

            // Create new chat
            $chat = new Chat();
            $chat->type = count($participants) > 1 ? 'group' : 'personal';
            $chat->name = $request->group_name ?? null;
            $chat->created_by = $authUserId;
            $chat->save();

            // Add all participants including the current user
            $allParticipants = array_unique(array_merge([$authUserId], $participants));
            foreach ($allParticipants as $participant) {
                ChatParticipant::create([
                    'chat_id' => $chat->id,
                    'user_id' => $participant,
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Chat created successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error creating chat.'], 500);
        }
    }



    public function destroyChat($id)
    {
            $chat = Chat::findOrFail($id);
            // Delete related favorites
            Favorite::where('chat_id', $chat->id)->delete();
            // Soft delete the chat
            $chat->delete();
            return response()->json(['message' => 'Chat and associated favorites deleted']);
    }



  public function fetchChats()
    {
        $userId = auth()->id();

        $chats = Chat::with(['participants.user', 'latestMessage', 'creator'])
            ->whereHas('participants', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->orWhere('created_by', $userId)
            ->get()
            ->map(function ($chat) use ($userId) {
                // Get cleared_at timestamp
                $clearedAt = DB::table('cleared_chats')
                    ->where('chat_id', $chat->id)
                    ->where('user_id', $userId)
                    ->value('cleared_at');

                // Count unread messages
                $unreadQuery = Message::where('chat_id', $chat->id)
                    ->where('sender_id', '!=', $userId);

                if ($clearedAt) {
                    $unreadQuery->where('created_at', '>', $clearedAt);
                }

                $unreadQuery->whereDoesntHave('reads', function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                });

                $chat->unread_count = $unreadQuery->count();

                // Handle latestMessage visibility
                $latestMessage = $chat->latestMessage;

                if ($latestMessage) {
                    // ✅ Priority 1: Chat was cleared — hide all messages before cleared_at
                    if ($clearedAt && $latestMessage->created_at <= $clearedAt) {
                        $chat->latestMessage = null;
                    } else {
                        // ✅ Priority 2: Individual message was deleted
                        $deletedMessage = DB::table('deleted_messages')
                            ->where('user_id', $userId)
                            ->where('message_id', $latestMessage->id)
                            ->first();

                        if ($deletedMessage) {
                            $chat->latestMessage->message = "This message was deleted";
                            $chat->latestMessage->attachments = null;
                        }
                    }
                }

                // Setup display name & profile picture
                if ($chat->type == 'group') {
                    $chat->display_name = $chat->name;
                    $chat->profile_picture = null; // Or set a default group image
                } else {
                    if ($chat->created_by == $userId) {
                        $otherParticipant = $chat->participants->where('user_id', '!=', $userId)->first();
                        $chat->display_name = $otherParticipant ? $otherParticipant->user->name : "Unknown";
                        $chat->profile_picture = $otherParticipant ? asset('storage/employees/' . $otherParticipant->user->profile_picture) : null;
                    } else {
                        $chat->display_name = $chat->creator ? $chat->creator->name : "Unknown";
                        $chat->profile_picture = $chat->creator ? asset('storage/employees/' . $chat->creator->profile_picture) : null;
                    }
                }

                return $chat;
            })
            ->sortByDesc(function ($chat) {
                return optional($chat->latestMessage)->created_at ?? $chat->updated_at;
            })
            ->values();

        return response()->json($chats);
    }








    public function getChatMessages($chatId)
    {
        try {
            $loggedInUserId = auth()->id();

            $chat = Chat::with([
                'participants.user.designation:id,name',
            ])->findOrFail($chatId);

            $isGroupChat = $chat->type == 'group';

            $clearedAt = DB::table('cleared_chats')
                ->where('chat_id', $chatId)
                ->where('user_id', $loggedInUserId)
                ->value('cleared_at');

            $participants = [];

            if (!$isGroupChat) {
                $other = $chat->participants->firstWhere('user_id', '!=', $loggedInUserId);
                $participants[] = [
                    'user_name' => $other->user->name,
                    'designation' => $other->user->designation?->name ?? 'Owner',
                    'profile_picture_url' => $other->user->profile_picture,
                    'user_id' => $other->user->id,
                ];
            } else {
                $participants = $chat->participants->map(function ($participant) {
                    return [
                        'user_name' => $participant->user->name,
                        'designation' => $participant->user->designation?->name ?? 'Owner',
                        'profile_picture_url' => $participant->user->profile_picture,
                        'user_id' => $participant->user->id,
                    ];
                })->toArray();
            }

            $messages = Message::where('chat_id', $chatId)
                ->when($clearedAt, function ($query) use ($clearedAt) {
                    $query->where('created_at', '>', $clearedAt);
                })
                ->with([
                    'sender:id,name,profile_picture',
                    'deletedMessages',
                ])
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($msg) use ($loggedInUserId) {




                    $attachments = json_decode($msg->attachments, true);

                    $msg->attachments = collect($attachments)->map(function ($attachment) {
                        return [
                            'url' => asset('storage/' . $attachment['path']),
                            'original_name' => $attachment['original_name'],
                        ];
                    });



                    $userDeleted = $msg->deletedMessages->firstWhere('user_id', $loggedInUserId);
                    $everyoneDeleted = $msg->deletedMessages->firstWhere('deletion_type', 'everyone');

                    // Show all messages but mark deleted type
                    if ($everyoneDeleted) {
                        $msg->deleted_message_type = 'everyone';
                    } elseif ($userDeleted) {
                        $msg->deleted_message_type = 'me';
                    } else {
                        $msg->deleted_message_type = null;
                    }

                    return $msg;
                });

            return response()->json([
                'is_group_chat' => $isGroupChat,
                'chat_header' => $isGroupChat ? $chat->name : $participants[0]['user_name'],
                'participants' => $participants,
                'messages' => $messages,
                'logged_in_user_id' => $loggedInUserId,
            ]);
        } catch (\Exception $e) {
            \Log::error("Error fetching chat messages for chat ID: $chatId", [
                'error_message' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString(),
                'chat_id' => $chatId,
                'logged_in_user_id' => auth()->id(),
            ]);

            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }









    public function sendMessage(Request $request, $chatId)
    {
        // Validate message and file inputs
        $validated = $request->validate([
            'message' => 'nullable|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,avif,gif,pdf,doc,docx,xls,xlsx,ppt,pptx,mp4,mp3,zip', // Customize file types
        ]);

        $messageTime = Carbon::now('Asia/Kolkata')->format('h:i A');
        $attachments = [];



        if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $originalName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
                    $uniqueName = time() . '_' . uniqid() . '_' . $originalName;
                    $storedPath = $file->storeAs('attachments', $uniqueName, 'public');

                    $attachments[] = [
                        'path' => $storedPath,
                        'original_name' => $originalName
                    ];
                }
            }

        // Create and save the message
        $message = new Message();
        $message->chat_id = $chatId;
        $message->sender_id = auth()->id(); // Assuming user is authenticated
        $message->message = $validated['message'] ?? null; // Optional message
        $message->attachments = json_encode($attachments); // Save attachments as JSON
        $message->message_time = $messageTime;
        $message->save();

        MessageRead::create([
            'message_id' => $message->id,
            'user_id' => auth()->id(),
        ]);

        // Return the message response including attachments
        return response()->json([
            'message' => [
                'sender_name' => auth()->user()->name,
                'message' => $validated['message'] ?? '',
                'message_time' => $messageTime,
                'id'=>$message->id,
            ],
            'attachments' => $attachments, // Include the attachment paths
        ]);
    }



    public function markAsRead($chatId)
    {
        $userId = auth()->id();

        $messages = Message::where('chat_id', $chatId)
            ->whereDoesntHave('reads', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->get();

        foreach ($messages as $message) {
            MessageRead::create([
                'message_id' => $message->id,
                'user_id' => $userId,
            ]);
        }

        return response()->json(['status' => 'marked as read']);
    }



    public function clearChat(Request $request)
    {
        $request->validate(['chat_id' => 'required|exists:chats,id']);

        DB::table('cleared_chats')->updateOrInsert(
            [
                'chat_id' => $request->chat_id,
                'user_id' => auth()->id(),
            ],
            [
                'cleared_at' => now(),
                'updated_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }



    public function addFavorite(Request $request)
    {
        $request->validate([
            'chat_id' => 'required|exists:chats,id',
        ]);

        $userId = Auth::id();
        $chatId = $request->chat_id;

        // Check if the chat is already in favorites
        $exists = Favorite::where('user_id', $userId)->where('chat_id', $chatId)->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Chat is already a favorite.']);
        }

        // Add to favorites
        Favorite::create([
            'user_id' => $userId,
            'chat_id' => $chatId,
        ]);

        return response()->json(['success' => true, 'message' => 'Chat added to favorites.']);
    }




    public function getFavoriteChats()
    {
        try {
            $userId = auth()->id();

            // Get all favorite entries (chat_id and id as favorite_id)
            $favorites = Favorite::where('user_id', $userId)->get(); // not pluck!

            $favoriteChats = [];

            foreach ($favorites as $favorite) {
                $chat = Chat::find($favorite->chat_id);

                if (!$chat) continue;

                if ($chat->type == 'group') {
                    $favoriteChats[] = [
                        'favorite_id' => $favorite->id,
                        'chat_id' => $chat->id,
                        'chat_name' => $chat->name,
                        'chat_image' => asset('dashboard/assets/img/chat.png'),
                    ];
                } else {
                    $participant = ChatParticipant::where('chat_id', $chat->id)
                        ->where('user_id', '!=', $userId)
                        ->with('user')
                        ->first();

                    if ($participant) {
                        $favoriteChats[] = [
                            'favorite_id' => $favorite->id,
                            'chat_id' => $chat->id,
                            'chat_name' => $participant->user->name,
                            'chat_image' => $participant->user->profile_picture
                                ? asset('storage/employees/' . $participant->user->profile_picture)
                                : asset('dashboard/assets/img/chat.png'),
                        ];
                    }
                }
            }

            return response()->json([
                'success' => true,
                'favorite_chats' => $favoriteChats
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }


    public function getChatDetails(Request $request)
    {
        $chatId = $request->chat_id;
        $userId = auth()->id(); // Logged-in user

        // Get the chat details
        $chat = Chat::find($chatId);

        if (!$chat) {
            return response()->json(['success' => false, 'message' => 'Chat not found']);
        }

        // Check if it's already in favorites or create a new one
        $favorite = Favorite::firstOrCreate(
            ['user_id' => $userId, 'chat_id' => $chatId]
        );

        if ($chat->type == 'group') {
            return response()->json([
                'success' => true,
                'favorite_id' => $favorite->id,
                'chat_id' => $chat->id,
                'chat_name' => $chat->name,
                'chat_image' => asset('dashboard/assets/img/chat.png')
            ]);
        }

        // If it's a personal chat, find the other participant
        $participant = ChatParticipant::where('chat_id', $chatId)
            ->where('user_id', '!=', $userId)
            ->with('user')
            ->first();

        if (!$participant) {
            return response()->json(['success' => false, 'message' => 'Participant not found']);
        }

        return response()->json([
            'success' => true,
            'favorite_id' => $favorite->id,
            'chat_id' => $chat->id,
            'chat_name' => $participant->user->name,
            'chat_image' => $participant->user->profile_picture
                ? asset('storage/employees/'.$participant->user->profile_picture)
                : asset('dashboard/assets/img/chat.png'),
        ]);
    }


    public function favoriteList()
    {
        $userId = Auth::id();

        $favorites = DB::table('favorites')
        ->join('chats', 'favorites.chat_id', '=', 'chats.id')
        ->join('chat_participants', 'chat_participants.chat_id', '=', 'chats.id')
        ->join('users', 'users.id', '=', 'chat_participants.user_id')
        ->where('favorites.user_id', $userId)
        ->where('chat_participants.user_id', $userId)
        ->select([
            'favorites.id as favorite_id',
            'chats.id as chat_id',
            'chats.type',
            'chats.name',
            'users.name as user_name',
            'users.profile_picture',
        ])
        ->get()
        ->map(function ($fav) use ($userId) {
            if ($fav->type == 'group') {
                $fav->name = $fav->name;
                $fav->image = asset('dashboard/assets/img/chat.png');
            } else {
                // Assume personal chat is between 2 users — get the other user's name and picture
                $otherUser = DB::table('chat_participants')
                    ->join('users', 'users.id', '=', 'chat_participants.user_id')
                    ->where('chat_participants.chat_id', $fav->chat_id)
                    ->where('chat_participants.user_id', '!=', $userId)
                    ->select('users.name', 'users.profile_picture')
                    ->first();

                $fav->name = $otherUser->name ?? 'Unknown';
                $fav->image =  asset('storage/employees/' . $otherUser->profile_picture) ?? asset('dashboard/assets/img/chat.png');
            }
            return $fav;
        });

        return response()->json($favorites);

    }


  public function deleteFavorites(Request $request)
    {
        $ids = $request->input('ids');

        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No IDs provided.'], 400);
        }

        DB::table('favorites')
            ->where('user_id', Auth::id())
            ->whereIn('id', $ids)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Favorites deleted successfully.'
        ]);
    }



}
