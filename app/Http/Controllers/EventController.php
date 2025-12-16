<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Thread $thread)
    {
        if ($thread->type !== 'event') {
            return back()->with('error', 'Thread ini bukan acara.');
        }

        $validated = $request->validate([
            'event_date' => 'required|date|after:now',
            'location' => 'nullable|string|max:255',
            'max_attendees' => 'nullable|integer|min:1',
        ]);

        Event::create([
            'thread_id' => $thread->id,
            'event_date' => $validated['event_date'],
            'location' => $validated['location'] ?? null,
            'max_attendees' => $validated['max_attendees'] ?? null,
        ]);

        return redirect()->route('threads.show', $thread->slug)
            ->with('success', 'Acara berhasil dibuat!');
    }

    public function rsvp(Request $request, Event $event)
    {
        $validated = $request->validate([
            'status' => 'required|in:going,maybe,not_going',
        ]);

        // Check max attendees if status is "going"
        if ($validated['status'] === 'going' && $event->max_attendees) {
            $currentAttendees = $event->rsvps()->where('status', 'going')->count();
            if ($currentAttendees >= $event->max_attendees) {
                // Check if user already has an RSVP
                $existingRsvp = EventRsvp::where('event_id', $event->id)
                    ->where('user_id', Auth::id())
                    ->where('status', 'going')
                    ->first();
                
                if (!$existingRsvp) {
                    return back()->with('error', 'Acara penuh!');
                }
            }
        }

        $existingRsvp = EventRsvp::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingRsvp) {
            $existingRsvp->update(['status' => $validated['status']]);
        } else {
            EventRsvp::create([
                'event_id' => $event->id,
                'user_id' => Auth::id(),
                'status' => $validated['status'],
            ]);
        }

        return back()->with('success', 'RSVP berhasil diperbarui!');
    }
}
