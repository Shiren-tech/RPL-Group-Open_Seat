<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityParticipant;
use App\Models\User;
use App\Models\UserQuest;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $testUser = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test Explorer',
                'username' => 'testexplorer',
                'pfp' => '',
                'dob' => '2002-05-14',
                'hobby' => 'Hiking',
                'interests' => ['Hiking', 'Camping', 'Photography'],
                'total_xp' => 250,
                'orb_level' => 1,
                'role' => 'customer',
                'password' => Hash::make('password'),
            ]
        );

        $host1 = User::updateOrCreate(
            ['email' => 'nadia@openseat.test'],
            [
                'name' => 'Nadia Pratama',
                'username' => 'nadiapratama',
                'pfp' => '',
                'dob' => '2000-08-21',
                'hobby' => 'Camping',
                'interests' => ['Camping', 'Travelling', 'Cooking'],
                'total_xp' => 620,
                'orb_level' => 2,
                'role' => 'organizer',
                'password' => Hash::make('password'),
            ]
        );

        $host2 = User::updateOrCreate(
            ['email' => 'rafa@openseat.test'],
            [
                'name' => 'Rafa Wijaya',
                'username' => 'rafawijaya',
                'pfp' => '',
                'dob' => '2001-11-03',
                'hobby' => 'Photography',
                'interests' => ['Photography', 'Hiking', 'Sports'],
                'total_xp' => 450,
                'orb_level' => 1,
                'role' => 'organizer',
                'password' => Hash::make('password'),
            ]
        );

        $activitiesData = [
            [
                'user_id' => $host1->user_id,
                'title' => 'Sunrise Hike at Mount Bromo',
                'date' => Carbon::now()->addDays(5)->toDateString(),
                'time' => '04:30:00',
                'category' => 'Hiking',
                'description' => 'Join us for an early morning trek to catch the sunrise over Mount Bromo. Beginner-friendly pace with rest stops and group photos along the ridge.',
                'location' => 'Mount Bromo, East Java',
                'benefits' => 'Guided trail, warm drinks, new hiking buddies',
                'contact_person' => '@nadiapratama (+62 812-3456-7890)',
                'attachment' => '',
            ],
            [
                'user_id' => $host2->user_id,
                'title' => 'Pine Forest Weekend Camp',
                'date' => Carbon::now()->addDays(9)->toDateString(),
                'time' => '14:00:00',
                'category' => 'Camping',
                'description' => 'Two days of unplugging in the pine woods. We will set up tents, cook dinner together over the campfire, and stargaze at night.',
                'location' => 'Puncak, Bogor',
                'benefits' => 'Shared camping gear, campfire dinner, stargazing session',
                'contact_person' => '@rafawijaya (+62 813-9876-5432)',
                'attachment' => '',
            ],
            [
                'user_id' => $host1->user_id,
                'title' => 'Hidden Waterfalls Day Trip',
                'date' => Carbon::now()->addDays(12)->toDateString(),
                'time' => '07:00:00',
                'category' => 'Travelling',
                'description' => 'Explore three scenic waterfalls around Bandung with a small, friendly group. Bring spare clothes and waterproof footwear.',
                'location' => 'Lembang, Bandung',
                'benefits' => 'Local transport coordination, photography spots, snacks',
                'contact_person' => '@nadiapratama (+62 812-3456-7890)',
                'attachment' => '',
            ],
            [
                'user_id' => $host2->user_id,
                'title' => 'Golden Hour Lake Picnic',
                'date' => Carbon::now()->addDays(15)->toDateString(),
                'time' => '16:00:00',
                'category' => 'Picnic',
                'description' => 'Bring your favorite snack to share, board games, and acoustic music for a relaxed afternoon picnic by the lake.',
                'location' => 'Situ Patenggang, Ciwidey',
                'benefits' => 'Potluck snacks, board games, sunset views',
                'contact_person' => '@rafawijaya (+62 813-9876-5432)',
                'attachment' => '',
            ],
            [
                'user_id' => $testUser->user_id,
                'title' => 'Street Photography Walk',
                'date' => Carbon::now()->addDays(18)->toDateString(),
                'time' => '08:00:00',
                'category' => 'Photography',
                'description' => 'A casual morning photo walk through Kota Tua. All cameras and smartphones welcome—let us practice framing and candid storytelling together.',
                'location' => 'Kota Tua, Jakarta',
                'benefits' => 'Peer photo critique, coffee stop, creative prompts',
                'contact_person' => '@testexplorer',
                'attachment' => '',
            ],
            [
                'user_id' => $host1->user_id,
                'title' => 'Morning Trail Run & Stretch',
                'date' => Carbon::now()->subDays(3)->toDateString(),
                'time' => '06:30:00',
                'category' => 'Sports',
                'description' => 'A 5km community trail run followed by guided stretching and healthy breakfast.',
                'location' => 'Sentul Eco Park',
                'benefits' => 'Warm-up session, hydration station, community breakfast',
                'contact_person' => '@nadiapratama',
                'attachment' => '',
            ],
        ];

        $createdActivities = [];
        foreach ($activitiesData as $data) {
            $createdActivities[] = Activity::updateOrCreate(
                ['title' => $data['title'], 'user_id' => $data['user_id']],
                $data
            );
        }

        // Seed activity participants
        $participations = [
            [$testUser->user_id, $createdActivities[0]->activity_id, 'joined'],
            [$testUser->user_id, $createdActivities[1]->activity_id, 'joined'],
            [$testUser->user_id, $createdActivities[5]->activity_id, 'completed'],
            [$host2->user_id, $createdActivities[0]->activity_id, 'joined'],
            [$host1->user_id, $createdActivities[1]->activity_id, 'joined'],
            [$host1->user_id, $createdActivities[4]->activity_id, 'joined'],
        ];

        foreach ($participations as [$userId, $activityId, $status]) {
            ActivityParticipant::updateOrCreate(
                ['user_id' => $userId, 'activity_id' => $activityId],
                [
                    'joined_at' => Carbon::now()->subDays(1),
                    'status' => $status,
                ]
            );
        }

        // Seed user quests for test user (matches total_xp = 250: quest 1 = 100, quest 2 = 150)
        UserQuest::updateOrCreate(
            ['user_id' => $testUser->user_id, 'quest_id' => 1],
            ['status' => 'completed']
        );
        UserQuest::updateOrCreate(
            ['user_id' => $testUser->user_id, 'quest_id' => 2],
            ['status' => 'completed']
        );
        UserQuest::updateOrCreate(
            ['user_id' => $testUser->user_id, 'quest_id' => 3],
            ['status' => 'applied']
        );
    }
}
