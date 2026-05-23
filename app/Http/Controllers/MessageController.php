<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Models\DeletedMessage;
use Illuminate\Support\Facades\Auth;
use Laravel\Reverb\Events\MessageSent;

class MessageController extends Controller
{
    
  

    public function store(Request $request, $chatId)
    {
        // Validate the incoming request
        $request->validate([
            'message' => 'required|string|max:500',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpeg,png,jpg,gif,webp,mp4,mov,pdf,docx,txt',
        ]);

        // Get the logged-in user ID
        $senderId = Auth::id();

        // Find the chat to ensure it exists
        $chat = Chat::findOrFail($chatId);

        // Store the message in the database
        $message = new Message();
        $message->chat_id = $chatId;
        $message->sender_id = $senderId;
        $message->message = $request->message;

        // Handle attachments if there are any
        if ($request->has('attachments')) {
            $attachments = [];
            foreach ($request->attachments as $file) {
                // Store the file and get the file path or URL
                $path = $file->store('attachments', 'public');
                $attachments[] = $path;
            }
            $message->attachments = json_encode($attachments);  // Store attachments as a JSON array
        }

        // Save the message
        $message->save();

        // Return the saved message to the front-end (optional: return full message object with chat data)
        return response()->json([
             'message' => [
                'id' => $message->id,
                'message' => $message->message,
                'message_time' => $message->message_time,
            ],
            'sender_name' => $message->sender->name,  // Assuming you want to return sender's name
            'attachments' => $message->attachments,
        ]);
    }



   


    public function deleteMessage(Request $request, Message $message)
    {
        $user = Auth::user();
        $deletionType = $request->input('deletion_type');

        if (!in_array($deletionType, ['me', 'everyone'])) {
            return response()->json(['error' => 'Invalid deletion type'], 422);
        }

        if ($deletionType == 'everyone') {
            // 🔐 Only sender can delete for everyone
            if ($message->sender_id != $user->id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Mark deletion for everyone by saving sender's ID and type as 'everyone'
            DeletedMessage::updateOrCreate(
                ['message_id' => $message->id, 'user_id' => $user->id],
                ['deletion_type' => 'everyone']
            );

            return response()->json(['success' => true, 'message' => 'Message deleted for everyone']);
        }

        // 👤 Delete for me (sender or receiver)
        DeletedMessage::updateOrCreate(
            ['message_id' => $message->id, 'user_id' => $user->id],
            ['deletion_type' => 'me']
        );

        return response()->json(['success' => true, 'message' => 'Message deleted for you']);
    }




}
