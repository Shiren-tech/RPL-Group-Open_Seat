<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $activities = $user->activities()
            ->with('user')
            ->withCount('participants')
            ->latest('activity_participants.joined_at')
            ->get();

        $joinedActivities = $activities->count();
        $completedQuests = $user->quests()
            ->where('status', 'completed')
            ->count();

        return view('profile.index', compact(
            'user',
            'activities',
            'joinedActivities',
            'completedQuests'
        ));
    }
}
