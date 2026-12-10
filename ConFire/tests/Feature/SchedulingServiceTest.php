<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\Organization;
use App\Models\Presentation;
use App\Models\Room;
use App\Models\User;
use App\Services\SchedulingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchedulingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $schedulingService;
    protected $organization;
    protected $room;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->schedulingService = new SchedulingService();
        
        // Create organization and room for testing
        $this->organization = Organization::create([
            'name' => 'Test University',
            'description' => 'Test organization',
        ]);
        
        $this->room = Room::create([
            'organization_id' => $this->organization->id,
            'name' => 'Test Room',
            'capacity' => 50,
            'description' => 'Test room for unit tests',
        ]);
    }

    /**
     * Test 1: Normal case - Room is available and has sufficient capacity
     * 
     * This test verifies the successful scheduling scenario where:
     * - Room is available during the requested time slot
     * - Room capacity is sufficient for expected attendees
     */
    public function test_successful_scheduling_with_available_room()
    {
        $startTime = now()->addDays(1)->setTime(9, 0);
        $endTime = now()->addDays(1)->setTime(10, 0);
        $expectedAttendees = 30;

        // Check room availability
        $isAvailable = $this->schedulingService->isRoomAvailable(
            $this->room->id,
            $startTime,
            $endTime
        );

        // Check capacity
        $hasCapacity = $this->schedulingService->hasCapacity($this->room, $expectedAttendees);

        $this->assertTrue($isAvailable, 'Room should be available');
        $this->assertTrue($hasCapacity, 'Room should have sufficient capacity');
    }

    /**
     * Test 2: Boundary/Conflict case - Room is already occupied during requested time
     * 
     * This test verifies conflict detection when:
     * - Another presentation already exists in the same time slot
     * - System should detect and prevent double-booking
     */
    public function test_room_conflict_detection()
    {
        $conference = Conference::create([
            'organization_id' => $this->organization->id,
            'name' => 'Test Conference',
            'description' => 'Test',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
        ]);

        $startTime = now()->addDays(1)->setTime(10, 0);
        $endTime = now()->addDays(1)->setTime(11, 0);

        // Create existing presentation
        Presentation::create([
            'conference_id' => $conference->id,
            'room_id' => $this->room->id,
            'title' => 'Existing Presentation',
            'presenter_name' => 'John Doe',
            'start_time' => $startTime,
            'end_time' => $endTime,
            'expected_attendees' => 20,
        ]);

        // Try to check availability for overlapping time
        $conflictStart = now()->addDays(1)->setTime(10, 30);
        $conflictEnd = now()->addDays(1)->setTime(11, 30);

        $isAvailable = $this->schedulingService->isRoomAvailable(
            $this->room->id,
            $conflictStart,
            $conflictEnd
        );

        $this->assertFalse($isAvailable, 'Room should not be available due to conflict');

        // Verify conflicts are detected
        $conflicts = $this->schedulingService->getConflicts(
            $this->room->id,
            $conflictStart,
            $conflictEnd
        );

        $this->assertGreaterThan(0, $conflicts->count(), 'Should detect at least one conflict');
    }

    /**
     * Test 3: Error case - Insufficient room capacity
     * 
     * This test verifies validation when:
     * - Expected attendees exceed room capacity
     * - System should reject the scheduling attempt
     */
    public function test_insufficient_room_capacity()
    {
        $conference = Conference::create([
            'organization_id' => $this->organization->id,
            'name' => 'Large Conference',
            'description' => 'Test',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
        ]);

        $startTime = now()->addDays(1)->setTime(14, 0);
        $endTime = now()->addDays(1)->setTime(15, 0);
        $expectedAttendees = 100; // Exceeds room capacity of 50

        $data = [
            'conference_id' => $conference->id,
            'room_id' => $this->room->id,
            'title' => 'Large Presentation',
            'presenter_name' => 'Jane Smith',
            'start_time' => $startTime,
            'end_time' => $endTime,
            'expected_attendees' => $expectedAttendees,
        ];

        $errors = $this->schedulingService->validateScheduling($data);

        $this->assertArrayHasKey('expected_attendees', $errors, 'Should have capacity error');
        $this->assertStringContainsString('talpa nepakankama', $errors['expected_attendees']);
    }

    /**
     * Test 4: Presenter conflict detection
     * 
     * Additional test verifying that the same presenter cannot have
     * two presentations at the same time
     */
    public function test_presenter_conflict_detection()
    {
        $conference = Conference::create([
            'organization_id' => $this->organization->id,
            'name' => 'Test Conference',
            'description' => 'Test',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
        ]);

        $anotherRoom = Room::create([
            'organization_id' => $this->organization->id,
            'name' => 'Another Room',
            'capacity' => 30,
        ]);

        $startTime = now()->addDays(1)->setTime(13, 0);
        $endTime = now()->addDays(1)->setTime(14, 0);

        // Create existing presentation with presenter
        Presentation::create([
            'conference_id' => $conference->id,
            'room_id' => $this->room->id,
            'title' => 'First Presentation',
            'presenter_name' => 'Dr. John Smith',
            'start_time' => $startTime,
            'end_time' => $endTime,
            'expected_attendees' => 20,
        ]);

        // Try to schedule same presenter in different room at same time
        $data = [
            'conference_id' => $conference->id,
            'room_id' => $anotherRoom->id,
            'title' => 'Second Presentation',
            'presenter_name' => 'Dr. John Smith',
            'start_time' => $startTime,
            'end_time' => $endTime,
            'expected_attendees' => 15,
        ];

        $errors = $this->schedulingService->validateScheduling($data);

        $this->assertArrayHasKey('presenter_name', $errors, 'Should detect presenter conflict');
        $this->assertStringContainsString('jau turi kitą pranešimą', $errors['presenter_name']);
    }

    /**
     * Test 5: Automatic room suggestion
     * 
     * Tests the system's ability to suggest suitable rooms based on:
     * - Availability during requested time
     * - Sufficient capacity
     * - Sorted by capacity (smallest suitable room first)
     */
    public function test_automatic_room_suggestion()
    {
        // Create multiple rooms with different capacities
        $smallRoom = Room::create([
            'organization_id' => $this->organization->id,
            'name' => 'Small Room',
            'capacity' => 20,
        ]);

        $mediumRoom = Room::create([
            'organization_id' => $this->organization->id,
            'name' => 'Medium Room',
            'capacity' => 60,
        ]);

        $largeRoom = Room::create([
            'organization_id' => $this->organization->id,
            'name' => 'Large Room',
            'capacity' => 100,
        ]);

        $startTime = now()->addDays(2)->setTime(10, 0);
        $endTime = now()->addDays(2)->setTime(11, 0);
        $expectedAttendees = 55;

        $suitableRooms = $this->schedulingService->findSuitableRooms(
            $this->organization->id,
            $startTime,
            $endTime,
            $expectedAttendees
        );

        // Should return rooms with capacity >= 55, sorted by capacity
        $this->assertGreaterThan(0, $suitableRooms->count(), 'Should find suitable rooms');
        
        // Small room (20) and test room (50) should not be included
        $this->assertFalse(
            $suitableRooms->contains('id', $smallRoom->id),
            'Small room should be excluded due to insufficient capacity'
        );
        
        $this->assertFalse(
            $suitableRooms->contains('id', $this->room->id),
            'Test room (50) should be excluded due to insufficient capacity'
        );

        // Medium room (60) should be first (smallest suitable)
        $this->assertEquals(
            $mediumRoom->id,
            $suitableRooms->first()->id,
            'Should suggest smallest suitable room first'
        );
        
        // Large room should be second
        $this->assertEquals(
            $largeRoom->id,
            $suitableRooms->last()->id,
            'Larger room should be suggested last'
        );
    }
}
