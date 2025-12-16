<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Thread;
use App\Models\Notification;
use App\Models\User;
use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Thread $thread)
    {
        if ($thread->is_locked) {
            return back()->with('error', 'Thread ini terkunci.');
        }

        $validated = $request->validate([
            'body' => 'required|string',
            'parent_id' => 'nullable|exists:posts,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create([
            'thread_id' => $thread->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'parent_id' => $validated['parent_id'] ?? null,
            'image_path' => $imagePath,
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

        if ($thread->user_id !== Auth::id()) {
            Notification::create([
                'user_id' => $thread->user_id,
                'type' => 'reply',
                'notifiable_type' => Post::class,
                'notifiable_id' => $post->id,
                'message' => Auth::user()->name . ' membalas thread: ' . $thread->title,
                'action_url' => route('threads.show', $thread->slug),
            ]);
        }

        preg_match_all('/@(\w+)/', $validated['body'], $mentions);
        if (!empty($mentions[1])) {
            foreach ($mentions[1] as $username) {
                $mentionedUser = User::where('name', $username)->first();
                if ($mentionedUser && $mentionedUser->id !== Auth::id() && $mentionedUser->id !== $thread->user_id) {
                    Notification::create([
                        'user_id' => $mentionedUser->id,
                        'type' => 'mention',
                        'notifiable_type' => Post::class,
                        'notifiable_id' => $post->id,
                        'message' => Auth::user()->name . ' me-mention Anda dalam sebuah post',
                        'action_url' => route('threads.show', $thread->slug),
                    ]);
                }
            }
        }

        return redirect()->route('threads.show', $thread->slug)->with('success', 'Reply posted successfully!');
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);
        
        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        $post->update($validated);

        return redirect()->route('threads.show', $post->thread->slug)
            ->with('success', 'Post berhasil diperbarui!');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $thread = $post->thread;
        
        $contribution = Contribution::where('user_id', Auth::id())
             ->whereDate('created_at', $post->created_at)
             ->first();

        if ($contribution) {
             if($contribution->value > 1) {
                 $contribution->decrement('value');
             } else {
                 $contribution->delete();
             }
        }   
        
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();

        return redirect()->route('threads.show', $thread->slug)->with('success', 'Post berhasil dihapus!');
    }
}