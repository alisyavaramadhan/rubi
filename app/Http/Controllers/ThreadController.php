<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Contribution;
use App\Models\Poll;
use App\Models\Event;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

class ThreadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Thread::with(['user', 'category']);

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('body', 'like', '%' . $request->search . '%');
        }

        if ($request->filter == 'popular') {
            $query->orderBy('views_count', 'desc');
        } elseif ($request->filter == 'unanswered') {
            $query->has('replies', '=', 0);
        } else {
            $query->latest();
        }

        $threads = $query->paginate(10)->withQueryString();

        return view('threads.index', compact('threads'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('threads.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'type' => 'nullable|in:discussion,poll,event',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('threads', 'public');
            }

        $thread = Thread::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
            'category_id' => $validated['category_id'],
            'type' => $validated['type'] ?? 'discussion',
            'image_path' => $imagePath,
            'slug' => Str::slug($validated['title']) . '-' . time(),
        ]);

        $contribution = Contribution::where('user_id', Auth::id())
            ->whereDate('created_at', Carbon::now())
            ->first();

        if ($contribution) {
            $contribution->increment('value');
        } else {
            Contribution::create([
                'user_id' => Auth::id(),
                'value' => 1,
            ]);
        }

        if (isset($validated['tags'])) {
            $thread->tags()->attach($validated['tags']);
        }

        $message = 'Thread created successfully!';
        if ($thread->type === 'poll') {
            $message = 'Thread dibuat! Silakan lengkapi opsi Polling di bawah.';
        } elseif ($thread->type === 'event') {
            $message = 'Thread dibuat! Silakan lengkapi detail Event di bawah.';
        }

        return redirect()->route('threads.show', $thread->slug)->with('success', $message);
    }

    public function show(Thread $thread)
    {
        $thread->increment('views_count');
        $thread->load(['tags', 'votes', 'poll.options.votes', 'poll.votes', 'event.rsvps']);
        
        $posts = Post::where('thread_id', $thread->id)
            ->whereNull('parent_id')
            ->with(['user', 'replies.user', 'votes'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        $userVote = null;
        $userPollVote = null;
        $userRsvp = null;

        if (auth()->check()) {
            $userVote = $thread->votes()->where('user_id', auth()->id())->first();
            if ($thread->poll) {
                $userPollVote = $thread->poll->votes()->where('user_id', auth()->id())->first();
            }
            if ($thread->event) {
                $userRsvp = $thread->event->rsvps()->where('user_id', auth()->id())->first();
            }
        }
        
        return view('threads.show', compact('thread', 'posts', 'userVote', 'userPollVote', 'userRsvp'));
    }

    public function edit(Thread $thread)
    {
        Gate::authorize('update', $thread);
        $categories = Category::all();
        $tags = Tag::all();
        return view('threads.edit', compact('thread', 'categories', 'tags'));
    }

    public function update(Request $request, Thread $thread)
    {
        Gate::authorize('update', $thread);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $thread->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'category_id' => $validated['category_id'],
        ]);

        if (isset($validated['tags'])) {
            $thread->tags()->sync($validated['tags']);
        } else {
            $thread->tags()->detach();
        }

        return redirect()->route('threads.show', $thread->slug)->with('success', 'Thread berhasil diperbarui!');
    }

    public function destroy(Thread $thread)
    {
        Gate::authorize('delete', $thread);
        
        if (Auth::id() !== $thread->user_id) {
            Notification::create([
                'user_id' => $thread->user_id,
                'type' => 'system', 
                'notifiable_type' => 'System', 
                'notifiable_id' => 0,
                'message' => 'Thread Anda berjudul "' . $thread->title . '" telah dihapus oleh Admin/Moderator.',
                'action_url' => route('dashboard'),
            ]);
        }

        $contribution = Contribution::where('user_id', Auth::id())
            ->whereDate('created_at', $thread->created_at)
            ->first();

        if ($contribution) {
            if ($contribution->value > 1) {
                $contribution->decrement('value');
            } else {
                $contribution->delete();
            }
        }

        $thread->delete();

        return redirect()->route('home')->with('success', 'Thread berhasil dihapus!');
    }
}