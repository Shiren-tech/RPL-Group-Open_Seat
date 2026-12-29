<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityParticipant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityParticipantController extends Controller
{
    // Aksi ketika user klik tombol "Join / Ikuti"
    public function join(Request $request, $activity_id)
    {
        $activity = Activity::findOrFail($activity_id);
        $userId = Auth::id();

        // Cek apakah user sudah pernah join sebelumnya
        $existing = ActivityParticipant::where('user_id', $userId)
            ->where('activity_id', $activity->activity_id)
            ->first();

        if ($existing) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Kamu sudah terdaftar di kegiatan ini!',
                ], 409);
            }

            return back()->with('error', 'Kamu sudah terdaftar di kegiatan ini!');
        }

        // Daftarkan user ke kegiatan
        ActivityParticipant::create([
            'user_id' => $userId,
            'activity_id' => $activity->activity_id,
            'joined_at' => Carbon::now(),
            'status' => 'joined',
        ]);

        if ($request->expectsJson() || $request->is('api/*')) {
            $activity->load('participants')->loadCount('participants');

            return response()->json([
                'message' => 'Berhasil bergabung ke kegiatan!',
                'is_participant' => true,
                'participants_count' => $activity->participants_count,
                'participants' => $activity->participants->map(fn ($p) => [
                    'user_id' => $p->user_id,
                    'name' => $p->name,
                    'username' => $p->username,
                    'status' => $p->pivot->status,
                ])->values(),
            ]);
        }

        return back()->with('success', 'Berhasil bergabung ke kegiatan!');
    }

    // Aksi ketika user batal / keluar dari kegiatan
    public function leave(Request $request, $activity_id)
    {
        $activity = Activity::findOrFail($activity_id);
        $userId = Auth::id();

        ActivityParticipant::where('user_id', $userId)
            ->where('activity_id', $activity->activity_id)
            ->delete();

        if ($request->expectsJson() || $request->is('api/*')) {
            $activity->load('participants')->loadCount('participants');

            return response()->json([
                'message' => 'Kamu telah keluar dari kegiatan ini.',
                'is_participant' => false,
                'participants_count' => $activity->participants_count,
                'participants' => $activity->participants->map(fn ($p) => [
                    'user_id' => $p->user_id,
                    'name' => $p->name,
                    'username' => $p->username,
                    'status' => $p->pivot->status,
                ])->values(),
            ]);
        }

        return back()->with('success', 'Kamu telah keluar dari kegiatan ini.');
    }
}
