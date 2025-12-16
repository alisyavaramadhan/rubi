<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {   
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(90);
        
        $contributions = Contribution::where('user_id', Auth::id())
            ->whereDate('created_at', '>=', $startDate)
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->created_at->format('Y-m-d') => $item->value];
            });

        $calendar = [];
        
        for ($i = 0; $i <= 90; $i++) {
            $date = $startDate->copy()->addDays($i)->format('Y-m-d');
            $calendar[] = $contributions[$date] ?? 0;
        }

        return view('dashboard', compact('calendar'));
    }
}