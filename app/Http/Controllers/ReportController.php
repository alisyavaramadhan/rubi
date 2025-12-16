<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reportable_type' => 'required|in:App\Models\Thread,App\Models\Post',
            'reportable_id' => 'required|integer',
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $existingReport = Report::where('reporter_id', Auth::id())
            ->where('reportable_type', $validated['reportable_type'])
            ->where('reportable_id', $validated['reportable_id'])
            ->where('status', 'pending')
            ->first();

        if ($existingReport) {
            return back()->with('error', 'Anda sudah melaporkan konten ini.');
        }

        Report::create([
            'reporter_id' => Auth::id(),
            'reportable_type' => $validated['reportable_type'],
            'reportable_id' => $validated['reportable_id'],
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Laporan berhasil dikirim.');
    }

    public function index()
    {
        if (!Auth::user()->isModerator()) {
            abort(403);
        }

        $reports = Report::with(['reporter', 'reportable'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('reports.index', compact('reports'));
    }

    public function update(Request $request, Report $report)
    {
        if (!Auth::user()->isModerator()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,resolved,dismissed',
        ]);

        $report->update($validated);
        
        if ($report->status == 'resolved') {
            $contribution = Contribution::firstOrCreate(
                ['user_id' => Auth::id(), 'created_at' => Carbon::now()->format('Y-m-d H:i:s')],
                ['value' => 0]
            );
            $contribution->increment('value');
        }

        return back()->with('success', 'Status laporan berhasil diubah.');
    }
}