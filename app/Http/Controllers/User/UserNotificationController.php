<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class UserNotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        
        // Mark all as read when visited
        auth()->user()->notifications()->where('is_read', false)->update(['is_read' => true]);

        return view('user.notifications.index', compact('notifications'));
    }

    public function check()
    {
        $user = auth()->user();
        $unreadCount = $user->notifications()->where('is_read', false)->count();
        $recent = $user->notifications()->latest()->take(5)->get();
        
        $html = view('user.notifications.dropdown_items', ['recentNotifications' => $recent])->render();

        return response()->json([
            'unreadCount' => $unreadCount,
            'html' => $html
        ]);
    }

    public function markAsRead(UserNotification $notification)
    {
        if ($notification->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->update(['is_read' => true]);

        return back();
    }
}
