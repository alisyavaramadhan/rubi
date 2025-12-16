<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Thread;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('threads')
            ->orderBy('threads_count', 'desc')
            ->orderBy('name')
            ->get();

        return view('tags.index', compact('tags'));
    }

    public function show(Tag $tag)
    {
        $threads = $tag->threads()
            ->with(['user', 'category'])
            ->withCount(['posts', 'votes'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('tags.show', compact('tag', 'threads'));
    }
}
