<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityReportController extends Controller
{
    // Menyimpan laporan baru yang dikirim user
    public function store(Request $request, $activity_id)
    {
        $activity = Activity::findOrFail($activity_id);

        $validated = $request->validate([
            'reason' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $report = ActivityReport::create([
            'user_id' => Auth::id(),
            'activity_id' => $activity->activity_id,
            'reason' => $validated['reason'],
            'description' => $validated['description'],
            'status' => 'pending', // Default status laporan baru
        ]);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Laporan berhasil dikirim. Tim kami akan segera meninjaunya.',
                'report' => $report,
            ], 201);
        }

        return back()->with('success', 'Laporan berhasil dikirim. Tim kami akan segera meninjaunya.');
    }
}
