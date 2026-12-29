<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    /**
     * Build a filtered activities query with host and participant count.
     */
    private function filteredQuery(Request $request)
    {
        $query = Activity::with('user')
            ->withCount('participants')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->input('category') !== 'All') {
            $query->where('category', $request->input('category'));
        }

        return $query;
    }

    // 1. Nampilin daftar semua aktivitas
    public function index(Request $request)
    {
        $activities = $this->filteredQuery($request)->get();
        $categories = Activity::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('activities.index', compact('activities', 'categories'));
    }

    // API: List activities as JSON
    public function apiIndex(Request $request)
    {
        $activities = $this->filteredQuery($request)->get();

        return response()->json([
            'activities' => $activities,
        ]);
    }

    // 2. Nampilin form buat bikin aktivitas baru
    public function create()
    {
        return view('activities.create');
    }

    // 3. Nyimpen data aktivitas baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'benefits' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,docx|max:2048',
        ]);

        // Handle file attachment kalau ada yang di-upload
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
            $validated['attachment'] = $path;
        } else {
            // Preserve NOT NULL column constraint on activities.attachment
            $validated['attachment'] = '';
        }

        // Masukin user_id dari yang lagi login
        $validated['user_id'] = Auth::id();

        $activity = Activity::create($validated);
        $activity->load('user')->loadCount('participants');

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Activity created successfully.',
                'activity' => $activity,
            ], 201);
        }

        return redirect()->route('activities.show', $activity->activity_id)
            ->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    // 4. Nampilin detail satu aktivitas
    public function show($id)
    {
        $activity = Activity::with(['user', 'participants'])
            ->withCount('participants')
            ->findOrFail($id);

        $isParticipant = Auth::check()
            ? $activity->participants->contains('user_id', Auth::id())
            : false;

        return view('activities.show', compact('activity', 'isParticipant'));
    }

    // API: Show single activity as JSON
    public function apiShow($id)
    {
        $activity = Activity::with(['user', 'participants'])
            ->withCount('participants')
            ->findOrFail($id);

        $isParticipant = Auth::check()
            ? $activity->participants->contains('user_id', Auth::id())
            : false;

        return response()->json([
            'activity' => $activity,
            'is_participant' => $isParticipant,
        ]);
    }
}
