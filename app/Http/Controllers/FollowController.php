<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengikuti diri sendiri.');
        }

        $existingFollow = Follow::where('follower_id', Auth::id())
            ->where('followed_id', $user->id)
            ->first();

        if ($existingFollow) {
            return back()->with('error', 'Anda sudah mengikuti ' . $user->name . '.');
        }

        Follow::create([
            'follower_id' => Auth::id(),
            'followed_id' => $user->id,
        ]);

        return back()->with('success', 'Anda sekarang mengikuti ' . $user->name);
    }

    public function destroy(User $user)
    {
        $follow = Follow::where('follower_id', Auth::id())
            ->where('followed_id', $user->id)
            ->first();

        if ($follow) {
            $follow->delete();
            return back()->with('success', 'Anda berhenti mengikuti ' . $user->name);
        }

        return back()->with('error', 'Anda tidak mengikuti ' . $user->name . '.');
    }
}
