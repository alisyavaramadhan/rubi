<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            auth()->user()->touch(); 
        }

        $threads = Thread::with(['user', 'category'])
            ->withCount(['posts', 'votes'])
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $categories = Category::withCount('threads')->get()->map(function($cat) {
            $slug = $cat->slug;
            if (in_array($slug, ['tech', 'gaming', 'komputer'])) {
                $cat->group = 'Teknologi';
            } elseif (in_array($slug, ['food', 'travel', 'fashion', 'otomotif'])) {
                $cat->group = 'Gaya Hidup';
            } else {
                $cat->group = 'Umum';
            }
            return $cat;
        });

        $totalMembers = User::count();
        $totalPosts = Post::count();
        $totalThreads = Thread::count();
        $newestUser = User::latest()->first();

        $onlineUsers = User::where('last_seen', '>=', now()->subMinutes(10))
            ->orderBy('last_seen', 'desc')
            ->get();
        
        if (auth()->check()) {
            $currentUser = auth()->user();
            if (!$onlineUsers->contains('id', $currentUser->id)) {
                $onlineUsers->push($currentUser);
            }
        }
        
        $staffOnline = $onlineUsers->filter(function ($user) {
            return in_array(strtolower($user->role), ['admin', 'moderator']);
        });

        $membersOnline = $onlineUsers->filter(function ($user) {
            return strtolower($user->role) === 'user';
        });

        return view('home', compact(
            'threads',
            'categories',
            'totalMembers',
            'totalPosts',
            'totalThreads',
            'newestUser',
            'staffOnline',
            'membersOnline'
        ));
    }
}