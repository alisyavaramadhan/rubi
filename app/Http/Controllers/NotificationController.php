<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $notifications = Auth::user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi berhasil di tandai sebagai terbaca');
    }

    public function markAllAsRead()
    {
        Auth::user()->notifications()
            ->where('read', false)
            ->update(['read' => true]);

        return back()->with('success', 'Semua notifikasi berhasil di tandai sebagai terbaca');
    }
}
