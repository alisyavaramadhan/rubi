<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use App\Models\Thread;
use App\Models\Post;
use App\Models\Notification;
use Illuminate\Http\Request;

class ModeratorController extends Controller
{
    public function index()
    {
        $pendingReports = Report::where('status', 'pending')->count();
        $bannedUsers = User::whereNotNull('banned_at')->count();
        $completedReports = Report::whereIn('status', ['resolved', 'dismissed'])->count();
        
        return view('moderator.dashboard', compact('pendingReports', 'bannedUsers', 'completedReports'));
    }

    public function banUser(User $user)
    {
        if ($user->isModerator() || $user->isAdmin()) {
            return back()->with('error', 'Anda tidak bisa mem-ban sesama moderator/admin.');
        }
        
        $user->update(['banned_at' => now()]);
        
        Report::where('reportable_type', 'App\Models\User')
              ->where('reportable_id', $user->id)
              ->update(['status' => 'resolved']);

        return back()->with('success', 'User berhasil di-ban.');
    }

    public function unbanUser(User $user)
    {
        $user->update(['banned_at' => null]);
        return back()->with('success', 'Status Ban user telah dicabut.');
    }

    public function deleteThread(Thread $thread)
    {
        Notification::create([
            'user_id' => $thread->user_id,
            'type' => 'system', 
            'notifiable_type' => 'System', 
            'notifiable_id' => 0,
            'message' => 'Thread Anda berjudul "' . $thread->title . '" telah dihapus oleh Moderator karena melanggar aturan.',
            'action_url' => route('dashboard'),
        ]);

        Report::where('reportable_type', 'App\Models\Thread')->where('reportable_id', $thread->id)->update(['status' => 'resolved']);
        $thread->delete();
        return back()->with('success', 'Thread berhasil dihapus.');
    }

    public function deletePost(Post $post)
    {
        Notification::create([
            'user_id' => $post->user_id,
            'type' => 'system',
            'notifiable_type' => 'System',
            'notifiable_id' => 0,
            'message' => 'Komentar Anda di thread "' . $post->thread->title . '" telah dihapus oleh Moderator.',
            'action_url' => route('threads.show', $post->thread->slug),
        ]);

        Report::where('reportable_type', 'App\Models\Post')->where('reportable_id', $post->id)->update(['status' => 'resolved']);
        $post->delete();
        return back()->with('success', 'Postingan berhasil dihapus.');
    }
}