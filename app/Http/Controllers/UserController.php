<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserQuest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // ==========================
    // HOMEPAGE
    // ==========================

    public function index()
    {
        return view('welcome');
    }


    // ==========================
    // SHOW PROFILE
    // ==========================

    public function showProfile()
    {
        $user = auth()->user();

        $activities = $user->activities()
            ->with('user')
            ->withCount('participants')
            ->latest('activity_participants.joined_at')
            ->get();

        $joinedActivities = $activities->count() + $user->quests()->count();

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

    // ==========================
    // SHOW LOGIN
    // ==========================

    public function showLogin()
    {
        return view('auth.login');
    }


    // ==========================
    // PROCESS LOGIN
    // ==========================

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (auth()->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah.'
            ]);
    }


    // ==========================
    // SHOW REGISTER
    // ==========================

    public function showRegister()
    {
        return view('auth.register');
    }


    // ==========================
    // PROCESS REGISTER
    // ==========================

    
public function register(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', 'unique:users,username'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'dob' => ['required', 'date'],
        'hobby' => ['required', 'string', 'max:255'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    User::create([
        'name' => $validated['name'],
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'pfp' => '',
        'dob' => $validated['dob'],
        'hobby' => $validated['hobby'],
        'total_xp' => 0,
        'orb_level' => 1,
        'role' => 'customer',
    ]);

    return redirect()->route('login')
        ->with('success', 'Account created successfully. Please sign in.');
}


    // ==========================
    // UPDATE PROFILE
    // ==========================

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id'),
            ],

            'interests' => ['nullable', 'array'],

            'interests.*' => [
                'string',
                Rule::in([
                    'Hiking',
                    'Camping',
                    'Travelling',
                    'Photography',
                    'Cooking',
                    'Sports',
                    'Music',
                    'Gaming',
                ]),
            ],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'interests' => $validated['interests'] ?? [],
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }


    // ==========================
    // CHANGE PASSWORD
    // ==========================

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth()->user();

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }


    // ==========================
    // UPDATE PROFILE PICTURE
    // ==========================

    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'pfp' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = auth()->user();

        $oldPicture = $user->pfp;

        $newPicture = $request->file('pfp')->store('profile-pictures', 'public');

        $user->update([
            'pfp' => $newPicture,
        ]);

        if ($oldPicture && Storage::disk('public')->exists($oldPicture)) {
            Storage::disk('public')->delete($oldPicture);
        }

        return back()->with('success', 'Profile picture updated successfully.');
    }


    // ==========================
    // PROCESS LOGOUT
    // ==========================

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }


    // ==========================
    // APPLY QUEST
    // ==========================

    public function applyQuest(Request $request)
    {
        $validated = $request->validate([
            'quest_id' => ['required', 'integer', 'in:1,2,3,4,5,6'],
        ]);

        $user = auth()->user();

        $quest = UserQuest::firstOrCreate(
            [
                'user_id' => $user->user_id,
                'quest_id' => $validated['quest_id'],
            ],
            [
                'status' => 'applied',
            ]
        );

        if ($quest->status === 'completed') {
            return response()->json([
                'message' => 'Quest already completed.',
            ], 409);
        }

        return response()->json([
            'message' => 'Quest applied successfully.',
        ]);
    }


    // ==========================
    // COMPLETE QUEST
    // ==========================

    public function completeQuest(Request $request)
    {
        $validated = $request->validate([
            'quest_id' => ['required', 'integer', 'in:1,2,3,4,5,6'],
        ]);

        $rewards = [
            1 => 100,
            2 => 150,
            3 => 120,
            4 => 80,
            5 => 100,
            6 => 150,
        ];

        $questId = $validated['quest_id'];
        $reward = $rewards[$questId];

        return DB::transaction(function () use ($questId, $reward) {

            $authenticatedUser = auth()->user();

            $user = User::where('user_id', $authenticatedUser->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $quest = UserQuest::where('user_id', $user->user_id)
                ->where('quest_id', $questId)
                ->lockForUpdate()
                ->first();

            if (!$quest) {
                return response()->json([
                    'message' => 'You must apply for this quest first.',
                ], 403);
            }

            if ($quest->status === 'completed') {
                return response()->json([
                    'message' => 'Quest already completed.',
                    'total_xp' => $user->total_xp,
                    'orb_level' => $user->orb_level,
                ], 409);
            }

            $quest->update([
                'status' => 'completed',
            ]);

            $user->total_xp += $reward;

            $user->orb_level = (int) floor($user->total_xp / 500) + 1;

            $user->save();

            return response()->json([
                'message' => 'Quest completed successfully!',
                'reward' => $reward,
                'total_xp' => $user->total_xp,
                'orb_level' => $user->orb_level,
            ]);
        });
    }

    // ==========================
    // GET USER QUEST PROGRESS
    // ==========================

    public function questProgress()
    {
        $user = auth()->user();

        $userQuests = $user->quests()->get();

        return response()->json([
            'xp' => (int) $user->total_xp,

            'applied' => $userQuests
                ->pluck('quest_id')
                ->map(fn ($id) => (int) $id)
                ->values(),

            'completed' => $userQuests
                ->where('status', 'completed')
                ->pluck('quest_id')
                ->map(fn ($id) => (int) $id)
                ->values(),

            'orb_level' => (int) $user->orb_level,
        ]);
    }

    // ==========================
    // API: QUEST CATALOG & USER PROFILE
    // ==========================

    public function apiQuests(Request $request)
    {
        $counts = UserQuest::query()
            ->selectRaw('quest_id, COUNT(*) as total')
            ->groupBy('quest_id')
            ->pluck('total', 'quest_id');

        $catalog = collect([
            [
                'id' => 1,
                'title' => 'Mountain Hiking Adventure',
                'category' => 'Hiking',
                'image' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?w=900',
                'description' => 'Explore beautiful mountain trails with new friends. Enjoy fresh air, amazing scenery, and an unforgettable hiking experience together.',
                'location' => 'Mount Bromo',
                'date' => '12 November 2026',
                'capacity' => 8,
                'reward' => 100,
            ],
            [
                'id' => 2,
                'title' => 'Forest Camping Weekend',
                'category' => 'Camping',
                'image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=900',
                'description' => 'Spend a weekend camping in nature. Enjoy campfires, conversations, and beautiful night skies with other adventurers.',
                'location' => 'Puncak, Bogor',
                'date' => '15 November 2026',
                'capacity' => 10,
                'reward' => 150,
            ],
            [
                'id' => 3,
                'title' => 'Explore Hidden Places',
                'category' => 'Travelling',
                'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900',
                'description' => 'Discover beautiful hidden destinations and explore new places with a group of travel enthusiasts.',
                'location' => 'Bandung',
                'date' => '18 November 2026',
                'capacity' => 6,
                'reward' => 120,
            ],
            [
                'id' => 4,
                'title' => 'Sunset Picnic Together',
                'category' => 'Picnic',
                'image' => 'https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?w=900',
                'description' => 'Enjoy a relaxing sunset picnic, share food, play games, and make new friendships.',
                'location' => 'Situ Patenggang',
                'date' => '20 November 2026',
                'capacity' => 8,
                'reward' => 80,
            ],
            [
                'id' => 5,
                'title' => 'Green Valley Hiking',
                'category' => 'Hiking',
                'image' => 'https://images.unsplash.com/photo-1464278533981-50106e6176b1?w=900',
                'description' => 'Walk through beautiful green valleys and enjoy an outdoor adventure with a friendly community.',
                'location' => 'Sentul',
                'date' => '22 November 2026',
                'capacity' => 8,
                'reward' => 100,
            ],
            [
                'id' => 6,
                'title' => 'Nature Camping Escape',
                'category' => 'Camping',
                'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=900',
                'description' => 'Take a break from daily routines and enjoy peaceful camping surrounded by nature.',
                'location' => 'Lembang',
                'date' => '25 November 2026',
                'capacity' => 10,
                'reward' => 150,
            ],
        ])->map(function ($quest) use ($counts) {
            $joined = (int) ($counts[$quest['id']] ?? 0);
            $quest['participants'] = $joined . ' / ' . $quest['capacity'];

            return $quest;
        });

        if ($request->filled('search')) {
            $keyword = mb_strtolower($request->input('search'));
            $catalog = $catalog->filter(fn ($q) =>
                str_contains(mb_strtolower($q['title']), $keyword) ||
                str_contains(mb_strtolower($q['location']), $keyword)
            );
        }

        if ($request->filled('category') && $request->input('category') !== 'All') {
            $category = $request->input('category');
            $catalog = $catalog->filter(fn ($q) => $q['category'] === $category);
        }

        return response()->json([
            'quests' => $catalog->values(),
        ]);
    }

    public function apiProfile()
    {
        $user = auth()->user();
        $userQuests = $user->quests()->get();

        return response()->json([
            'user' => [
                'user_id' => $user->user_id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'hobby' => $user->hobby,
                'interests' => $user->interests ?? [],
                'total_xp' => (int) $user->total_xp,
                'orb_level' => (int) $user->orb_level,
                'role' => $user->role,
            ],
            'joined_activities_count' => $user->activities()->count(),
            'completed_quests_count' => $userQuests->where('status', 'completed')->count(),
        ]);
    }
}