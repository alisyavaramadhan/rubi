<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::withCount('users')->get();
        return view('badges.index', compact('badges'));
    }

    public function show(Badge $badge)
    {
        $users = $badge->users()->withCount(['threads', 'posts'])->paginate(20);
        return view('badges.show', compact('badge', 'users'));
    }
}
