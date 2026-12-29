<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class OpenSeatDynamicTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_public_pages_render_dynamically(): void
    {
        $this->get('/')->assertOk()->assertSee('OPEN SEAT');

        $this->get('/activities')
            ->assertOk()
            ->assertSee('Sunrise Hike at Mount Bromo')
            ->assertSee('Pine Forest Weekend Camp');

        $activity = Activity::firstOrFail();
        $this->get("/activities/{$activity->activity_id}")
            ->assertOk()
            ->assertSee($activity->title)
            ->assertSee($activity->location);
    }

    public function test_public_api_endpoints_return_dynamic_json(): void
    {
        $this->getJson('/api/activities')
            ->assertOk()
            ->assertJsonStructure(['activities']);

        $this->getJson('/api/activities?category=Hiking')
            ->assertOk()
            ->assertJsonFragment(['category' => 'Hiking']);

        $activity = Activity::firstOrFail();
        $this->getJson("/api/activities/{$activity->activity_id}")
            ->assertOk()
            ->assertJsonPath('activity.title', $activity->title);

        $this->getJson('/api/quests')
            ->assertOk()
            ->assertJsonCount(6, 'quests');
    }

    public function test_unauthenticated_api_returns_401_json(): void
    {
        $this->getJson('/api/quests/progress')->assertStatus(401);
        $this->getJson('/api/user')->assertStatus(401);
    }

    public function test_authenticated_user_profile_and_activity_lifecycle(): void
    {
        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('Sunrise Hike at Mount Bromo');

        $this->actingAs($user)
            ->get('/activities-create')
            ->assertOk()
            ->assertSee('Create New Activity');

        $createResponse = $this->actingAs($user)->post('/activities', [
            'title' => 'Sunset Kayaking Session',
            'category' => 'Sports',
            'date' => now()->addDays(10)->toDateString(),
            'time' => '16:30',
            'location' => 'Ancol Beach',
            'description' => 'Paddle together at sunset.',
            'benefits' => 'Life jackets included',
            'contact_person' => '@testexplorer',
        ]);

        $created = Activity::where('title', 'Sunset Kayaking Session')->firstOrFail();
        $createResponse->assertRedirect(route('activities.show', $created->activity_id));

        $this->actingAs($user)
            ->postJson("/api/activities/{$created->activity_id}/join")
            ->assertOk()
            ->assertJsonPath('is_participant', true)
            ->assertJsonPath('participants_count', 1);

        $this->actingAs($user)
            ->deleteJson("/api/activities/{$created->activity_id}/leave")
            ->assertOk()
            ->assertJsonPath('is_participant', false)
            ->assertJsonPath('participants_count', 0);

        $this->actingAs($user)
            ->postJson("/api/activities/{$created->activity_id}/report", [
                'reason' => 'Other',
                'description' => 'Test report submission',
            ])
            ->assertStatus(201);

        $this->actingAs($user)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('user.email', 'test@example.com');
    }
}
