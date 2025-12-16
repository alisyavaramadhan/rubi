<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollVote;
use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PollController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Thread $thread)
    {
        if ($thread->type !== 'poll') {
            return back()->with('error', 'Thread ini bukan suara.');
        }

        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
            'ends_at' => 'nullable|date|after:now',
        ]);

        $poll = Poll::create([
            'thread_id' => $thread->id,
            'question' => $validated['question'],
            'ends_at' => $validated['ends_at'] ?? null,
        ]);

        foreach ($validated['options'] as $option) {
            $poll->options()->create(['option' => $option]);
        }

        return redirect()->route('threads.show', $thread->slug)
            ->with('success', 'Poll berhasil dibuat!');
    }

    public function vote(Request $request, Poll $poll)
    {
        if (!$poll->isActive()) {
            return back()->with('error', 'Poll ini sudah berakhir.');
        }

        $validated = $request->validate([
            'poll_option_id' => 'required|exists:poll_options,id',
        ]);

        // Verify the option belongs to this poll
        $option = \App\Models\PollOption::where('id', $validated['poll_option_id'])
            ->where('poll_id', $poll->id)
            ->first();

        if (!$option) {
            return back()->with('error', 'Pilihan poll tidak valid.');
        }

        // Check if user already voted
        $existingVote = PollVote::where('poll_id', $poll->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingVote) {
            $existingVote->update(['poll_option_id' => $validated['poll_option_id']]);
        } else {
            PollVote::create([
                'poll_id' => $poll->id,
                'poll_option_id' => $validated['poll_option_id'],
                'user_id' => Auth::id(),
            ]);
        }

        return back()->with('success', 'Vote berhasil direkam!');
    }
}
