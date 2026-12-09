<?php

namespace App\Services;

use App\Models\Presentation;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class SchedulingService
{
    /**
     * Check if a room is available for the given time slot
     */
    public function isRoomAvailable(int $roomId, string $startTime, string $endTime, ?int $excludePresentationId = null): bool
    {
        $query = Presentation::where('room_id', $roomId)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q2) use ($startTime, $endTime) {
                        $q2->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            });

        if ($excludePresentationId) {
            $query->where('id', '!=', $excludePresentationId);
        }

        return $query->count() === 0;
    }

    /**
     * Check if a presenter is available for the given time slot
     */
    public function isPresenterAvailable(string $presenterName, string $startTime, string $endTime, ?int $excludePresentationId = null): bool
    {
        $query = Presentation::where('presenter_name', $presenterName)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q2) use ($startTime, $endTime) {
                        $q2->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            });

        if ($excludePresentationId) {
            $query->where('id', '!=', $excludePresentationId);
        }

        return $query->count() === 0;
    }

    /**
     * Check if room capacity is sufficient
     */
    public function hasCapacity(Room $room, int $expectedAttendees): bool
    {
        return $room->capacity >= $expectedAttendees;
    }

    /**
     * Find suitable rooms for a presentation
     */
    public function findSuitableRooms(int $organizationId, string $startTime, string $endTime, int $expectedAttendees)
    {
        return Room::where('organization_id', $organizationId)
            ->where('capacity', '>=', $expectedAttendees)
            ->get()
            ->filter(function ($room) use ($startTime, $endTime) {
                return $this->isRoomAvailable($room->id, $startTime, $endTime);
            })
            ->sortBy('capacity')
            ->values();
    }

    /**
     * Validate presentation scheduling
     */
    public function validateScheduling(array $data, ?int $excludePresentationId = null): array
    {
        $errors = [];

        // Check room availability
        if (isset($data['room_id'])) {
            if (!$this->isRoomAvailable($data['room_id'], $data['start_time'], $data['end_time'], $excludePresentationId)) {
                $errors['room_id'] = 'Auditorija šiuo metu jau užimta';
            }

            // Check room capacity
            $room = Room::find($data['room_id']);
            if ($room && !$this->hasCapacity($room, $data['expected_attendees'])) {
                $errors['expected_attendees'] = 'Auditorijos talpa nepakankama planuojamam dalyvių skaičiui';
            }
        }

        // Check presenter availability
        if (!$this->isPresenterAvailable($data['presenter_name'], $data['start_time'], $data['end_time'], $excludePresentationId)) {
            $errors['presenter_name'] = 'Pranešėjas tuo pačiu metu jau turi kitą pranešimą';
        }

        return $errors;
    }

    /**
     * Get conflicts for a presentation
     */
    public function getConflicts(int $roomId, string $startTime, string $endTime, ?int $excludePresentationId = null)
    {
        $query = Presentation::with(['conference', 'room'])
            ->where('room_id', $roomId)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q2) use ($startTime, $endTime) {
                        $q2->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            });

        if ($excludePresentationId) {
            $query->where('id', '!=', $excludePresentationId);
        }

        return $query->get();
    }
}
