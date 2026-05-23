<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AppNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = AppNotification::where('user_id', Auth::id())
            ->where('company_id', Auth::user()->company_id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(fn($n) => [
                'id'         => $n->id,
                'type'       => $n->type,
                'title'      => $n->title,
                'message'    => $n->message,
                'url'        => $n->url,
                'is_read'    => (bool) $n->is_read,
                'created_at' => $n->created_at->diffForHumans(),
            ]);

        $unread = AppNotification::where('user_id', Auth::id())
            ->where('company_id', Auth::user()->company_id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread'        => $unread,
        ]);
    }

    public function markRead($id)
    {
        AppNotification::where('id', $id)
            ->where('user_id', Auth::id())
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        AppNotification::where('user_id', Auth::id())
            ->where('company_id', Auth::user()->company_id)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}
