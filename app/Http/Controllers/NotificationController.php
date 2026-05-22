<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $filter = $request->get('filter', 'all'); // all | unread

        $query = ActivityLog::with('user')->visibleTo($user)->latest();

        if ($filter === 'unread') {
            $query->unread();
        }

        $logs = $query->paginate(25)->withQueryString();

        // Marquer tout comme lu quand on consulte la page
        ActivityLog::visibleTo($user)->unread()->update(['is_read' => true]);

        $unreadCount = 0; // déjà tous lus après la mise à jour

        return view('notifications.index', compact('logs', 'filter', 'unreadCount'));
    }

    public function markAllRead()
    {
        $user = auth()->user();
        ActivityLog::visibleTo($user)->unread()->update(['is_read' => true]);
        return back()->with('success', 'Toutes les notifications sont marquées comme lues.');
    }

    /** Endpoint AJAX pour le badge de la cloche */
    public function unreadCount()
    {
        $count = ActivityLog::visibleTo(auth()->user())->unread()->count();
        return response()->json(['count' => $count]);
    }
}
