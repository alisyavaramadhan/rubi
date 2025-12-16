<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $request->validate([
            'votable_type' => 'required|in:AppModelsThread,AppModelsPost',
            'votable_id' => 'required|integer',
            'value' => 'required|in:1,-1',
        ]);
        
        $votableType = $request->votable_type;
        $votableId = $request->votable_id;
        $value = (int) $request->value;

        // Give backslash for the votable_type
        if ($votableType === "AppModelsThread") {
            $votableType = "App\Models\Thread";
        }else{
            $votableType = "App\Models\Post";
        }

        // Check if user already voted
        $existingVote = Vote::where('user_id', Auth::id())
            ->where('votable_type', $votableType)
            ->where('votable_id', $votableId)
            ->first();

        if ($existingVote) {
            if ($existingVote->value === $value) {
                // Same vote, remove it (toggle off)
                $existingVote->delete();
                $action = 'removed';
            } else {
                // Different vote, update it
                $existingVote->update(['value' => $value]);
                $action = 'updated';
            }
        } else {
            // New vote
            Vote::create([
                'user_id' => Auth::id(),
                'votable_type' => $votableType,
                'votable_id' => $votableId,
                'value' => $value,
            ]);
            $action = 'created';
        }

        // Get updated vote score
        $votable = $votableType::find($votableId);
        $voteScore = $votable->votes()->sum('value');
        $userVote = $votable->votes()->where('user_id', Auth::id())->first();

        return response()->json([
            'success' => true,
            'action' => $action,
            'vote_score' => $voteScore,
            'user_vote' => $userVote ? $userVote->value : null,
        ]);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'votable_type' => 'required|in:App\Models\Thread,App\Models\Post',
            'votable_id' => 'required|integer',
        ]);

        $vote = Vote::where('user_id', Auth::id())
            ->where('votable_type', $request->votable_type)
            ->where('votable_id', $request->votable_id)
            ->first();

        if ($vote) {
            $vote->delete();

            $votable = $request->votable_type::find($request->votable_id);
            $voteScore = $votable->votes()->sum('value');

            return response()->json([
                'success' => true,
                'vote_score' => $voteScore,
                'user_vote' => null,
            ]);
        }

        return response()->json(['success' => false], 404);
    }
}
