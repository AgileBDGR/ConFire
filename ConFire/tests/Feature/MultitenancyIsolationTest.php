<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\Organization;
use App\Models\Presentation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Multitenancy Isolation Test
 * 
 * This test verifies that organizations cannot access, modify, or see
 * each other's data. This is critical for maintaining data security
 * and privacy in a multi-tenant system.
 */
class MultitenancyIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected $org1;
    protected $org2;
    protected $admin1;
    protected $admin2;

    protected function setUp(): void
    {
        parent::setUp();

        // Create two separate organizations
        $this->org1 = Organization::create([
            'name' => 'Vilnius University',
            'description' => 'Organization 1',
        ]);

        $this->org2 = Organization::create([
            'name' => 'Kaunas University of Technology',
            'description' => 'Organization 2',
        ]);

        // Create admin users for each organization
        $this->admin1 = User::create([
            'name' => 'Admin One',
            'email' => 'admin1@test.com',
            'password' => bcrypt('password'),
            'organization_id' => $this->org1->id,
            'role' => 'admin',
        ]);

        $this->admin2 = User::create([
            'name' => 'Admin Two',
            'email' => 'admin2@test.com',
            'password' => bcrypt('password'),
            'organization_id' => $this->org2->id,
            'role' => 'admin',
        ]);
    }

    /**
     * Test: Organization 1 cannot access Organization 2's conferences
     */
    public function test_organization_cannot_access_other_organizations_conferences()
    {
        // Create conference for Organization 1
        $conference1 = Conference::create([
            'organization_id' => $this->org1->id,
            'name' => 'Conference 1',
            'description' => 'Org 1 Conference',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
        ]);

        // Create conference for Organization 2
        $conference2 = Conference::create([
            'organization_id' => $this->org2->id,
            'name' => 'Conference 2',
            'description' => 'Org 2 Conference',
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(4),
        ]);

        // Admin 1 tries to update Organization 2's conference
        $response = $this->actingAs($this->admin1, 'sanctum')
            ->putJson("/api/conferences/{$conference2->id}", [
                'name' => 'Hacked Conference',
                'description' => 'Should not work',
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(6)->format('Y-m-d'),
            ]);

        // Should return 404 (not found) because scoped to organization
        $response->assertStatus(404);

        // Verify conference 2 was not modified
        $conference2->refresh();
        $this->assertEquals('Conference 2', $conference2->name);
        $this->assertEquals('Org 2 Conference', $conference2->description);
    }

    /**
     * Test: Organization 1 cannot access Organization 2's rooms
     */
    public function test_organization_cannot_access_other_organizations_rooms()
    {
        // Create room for Organization 1
        $room1 = Room::create([
            'organization_id' => $this->org1->id,
            'name' => 'Room A1',
            'capacity' => 50,
        ]);

        // Create room for Organization 2
        $room2 = Room::create([
            'organization_id' => $this->org2->id,
            'name' => 'Room B1',
            'capacity' => 100,
        ]);

        // Admin 1 tries to update Organization 2's room
        $response = $this->actingAs($this->admin1, 'sanctum')
            ->putJson("/api/rooms/{$room2->id}", [
                'name' => 'Hacked Room',
                'capacity' => 10,
            ]);

        // Should return 404 (not found) because scoped to organization
        $response->assertStatus(404);

        // Verify room 2 was not modified
        $room2->refresh();
        $this->assertEquals('Room B1', $room2->name);
        $this->assertEquals(100, $room2->capacity);
    }

    /**
     * Test: Organization 1 cannot modify Organization 2's presentations
     */
    public function test_organization_cannot_modify_other_organizations_presentations()
    {
        // Setup for Organization 2
        $conference2 = Conference::create([
            'organization_id' => $this->org2->id,
            'name' => 'Conference 2',
            'description' => 'Test',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
        ]);

        $room2 = Room::create([
            'organization_id' => $this->org2->id,
            'name' => 'Room B1',
            'capacity' => 50,
        ]);

        $presentation2 = Presentation::create([
            'conference_id' => $conference2->id,
            'room_id' => $room2->id,
            'title' => 'Org 2 Presentation',
            'presenter_name' => 'Speaker Two',
            'start_time' => now()->addDays(1)->setTime(10, 0),
            'end_time' => now()->addDays(1)->setTime(11, 0),
            'expected_attendees' => 30,
        ]);

        // Admin 1 tries to delete Organization 2's presentation
        $response = $this->actingAs($this->admin1, 'sanctum')
            ->deleteJson("/api/presentations/{$presentation2->id}");

        // Should return 404 because presentation belongs to different organization
        $response->assertStatus(404);

        // Verify presentation still exists
        $this->assertDatabaseHas('presentations', [
            'id' => $presentation2->id,
            'title' => 'Org 2 Presentation',
        ]);
    }

    /**
     * Test: Organizations only see their own data in list endpoints
     */
    public function test_organizations_only_see_their_own_data()
    {
        // Create conferences for both organizations
        $conf1 = Conference::create([
            'organization_id' => $this->org1->id,
            'name' => 'Org 1 Conference',
            'description' => 'Test',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
        ]);

        $conf2 = Conference::create([
            'organization_id' => $this->org2->id,
            'name' => 'Org 2 Conference',
            'description' => 'Test',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
        ]);

        // Admin 1 fetches conferences - should only see org1's conferences
        $response = $this->actingAs($this->admin1, 'sanctum')
            ->getJson('/api/conferences');

        $response->assertStatus(200);
        $data = $response->json();

        // Verify only organization 1's conference is returned
        $conferenceIds = collect($data)->pluck('id')->toArray();
        $this->assertContains($conf1->id, $conferenceIds, 'Should see own conference');
        $this->assertNotContains($conf2->id, $conferenceIds, 'Should not see other organization\'s conference');
    }

    /**
     * Test: Room suggestions only include organization's own rooms
     */
    public function test_room_suggestions_scoped_to_organization()
    {
        // Create rooms for both organizations
        $room1 = Room::create([
            'organization_id' => $this->org1->id,
            'name' => 'Org 1 Room',
            'capacity' => 50,
        ]);

        $room2 = Room::create([
            'organization_id' => $this->org2->id,
            'name' => 'Org 2 Room',
            'capacity' => 50,
        ]);

        // Admin 1 requests room suggestions
        $response = $this->actingAs($this->admin1, 'sanctum')
            ->postJson('/api/presentations/suggest-rooms', [
                'start_time' => now()->addDays(1)->setTime(10, 0)->format('Y-m-d H:i:s'),
                'end_time' => now()->addDays(1)->setTime(11, 0)->format('Y-m-d H:i:s'),
                'expected_attendees' => 30,
            ]);

        $response->assertStatus(200);
        $suggestedRooms = $response->json();

        // Verify only organization 1's rooms are suggested
        $roomIds = collect($suggestedRooms)->pluck('id')->toArray();
        $this->assertContains($room1->id, $roomIds, 'Should suggest own room');
        $this->assertNotContains($room2->id, $roomIds, 'Should not suggest other organization\'s room');
    }

    /**
     * Test: Cannot create presentation in another organization's conference
     */
    public function test_cannot_create_presentation_in_other_organizations_conference()
    {
        // Create conference for Organization 2
        $conference2 = Conference::create([
            'organization_id' => $this->org2->id,
            'name' => 'Org 2 Conference',
            'description' => 'Test',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
        ]);

        // Create room for Organization 1
        $room1 = Room::create([
            'organization_id' => $this->org1->id,
            'name' => 'Org 1 Room',
            'capacity' => 50,
        ]);

        // Admin 1 tries to create presentation in Organization 2's conference
        $response = $this->actingAs($this->admin1, 'sanctum')
            ->postJson('/api/presentations', [
                'conference_id' => $conference2->id, // Belongs to org 2
                'room_id' => $room1->id,
                'title' => 'Unauthorized Presentation',
                'presenter_name' => 'John Doe',
                'start_time' => now()->addDays(1)->setTime(10, 0)->format('Y-m-d H:i:s'),
                'end_time' => now()->addDays(1)->setTime(11, 0)->format('Y-m-d H:i:s'),
                'expected_attendees' => 30,
            ]);

        // Should return 404 because conference doesn't belong to admin's organization
        $response->assertStatus(404);

        // Verify presentation was not created
        $this->assertDatabaseMissing('presentations', [
            'conference_id' => $conference2->id,
            'title' => 'Unauthorized Presentation',
        ]);
    }
}
