<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'threads');

        if (!$query) {
            return view('search.index', [
                'query' => '',
                'threads' => collect(),
                'users' => collect(),
            ]);
        }

        $results = [];

        if ($type === 'threads' || $type === 'all') {
            $threads = Thread::where('title', 'like', "%{$query}%")
                ->orWhere('body', 'like', "%{$query}%")
                ->with(['user', 'category'])
                ->withCount('posts')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
            
            $results['threads'] = $threads;
        }

        if ($type === 'users' || $type === 'all') {
            $users = User::where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->withCount(['threads', 'posts'])
                ->orderBy('name')
                ->paginate(20);
            
            $results['users'] = $users;
        }

        return view('search.index', array_merge([
            'query' => $query,
            'type' => $type,
        ], $results));
    }
}
