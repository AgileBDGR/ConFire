<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Presentation;
use App\Models\Conference;
use App\Services\SchedulingService;
use Illuminate\Http\Request;

class PresentationController extends Controller
{
    protected $schedulingService;

    public function __construct(SchedulingService $schedulingService)
    {
        $this->schedulingService = $schedulingService;
    }

    public function index(Request $request)
    {
        $conferenceId = $request->query('conference_id');
        
        $query = Presentation::with(['conference', 'room']);
        
        if ($conferenceId) {
            $query->where('conference_id', $conferenceId);
        }
        
        $presentations = $query->orderBy('start_time')->get();
        
        return response()->json($presentations);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $validated = $request->validate([
            'conference_id' => 'required|exists:conferences,id',
            'room_id' => 'nullable|exists:rooms,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'presenter_name' => 'required|string|max:255',
            'presenter_email' => 'nullable|email',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'expected_attendees' => 'required|integer|min:1',
        ]);

        // Check if conference belongs to user's organization
        $conference = Conference::where('id', $validated['conference_id'])
            ->where('organization_id', $user->organization_id)
            ->firstOrFail();

        // If room_id is provided, validate scheduling
        if (isset($validated['room_id'])) {
            $errors = $this->schedulingService->validateScheduling($validated);
            
            if (!empty($errors)) {
                return response()->json(['errors' => $errors], 422);
            }
        } else {
            // Auto-assign room
            $suitableRooms = $this->schedulingService->findSuitableRooms(
                $user->organization_id,
                $validated['start_time'],
                $validated['end_time'],
                $validated['expected_attendees']
            );

            if ($suitableRooms->isEmpty()) {
                return response()->json([
                    'errors' => ['room_id' => 'Nerasta tinkama laisva auditorija']
                ], 422);
            }

            $validated['room_id'] = $suitableRooms->first()->id;
        }

        $presentation = Presentation::create($validated);

        return response()->json($presentation->load(['conference', 'room']), 201);
    }

    public function show($id)
    {
        $presentation = Presentation::with(['conference', 'room'])->findOrFail($id);
        
        return response()->json($presentation);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $presentation = Presentation::findOrFail($id);
        
        // Check if presentation's conference belongs to user's organization
        $conference = Conference::where('id', $presentation->conference_id)
            ->where('organization_id', $user->organization_id)
            ->firstOrFail();

        $validated = $request->validate([
            'room_id' => 'nullable|exists:rooms,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'presenter_name' => 'required|string|max:255',
            'presenter_email' => 'nullable|email',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'expected_attendees' => 'required|integer|min:1',
        ]);

        // Validate scheduling (excluding current presentation)
        if (isset($validated['room_id'])) {
            $errors = $this->schedulingService->validateScheduling($validated, $id);
            
            if (!empty($errors)) {
                return response()->json(['errors' => $errors], 422);
            }
        }

        $presentation->update($validated);

        return response()->json($presentation->load(['conference', 'room']));
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $presentation = Presentation::findOrFail($id);
        
        // Check if presentation's conference belongs to user's organization
        $conference = Conference::where('id', $presentation->conference_id)
            ->where('organization_id', $user->organization_id)
            ->firstOrFail();

        $presentation->delete();

        return response()->json(['message' => 'Pranešimas sėkmingai ištrintas']);
    }

    public function suggestRooms(Request $request)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $validated = $request->validate([
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'expected_attendees' => 'required|integer|min:1',
        ]);

        $suitableRooms = $this->schedulingService->findSuitableRooms(
            $user->organization_id,
            $validated['start_time'],
            $validated['end_time'],
            $validated['expected_attendees']
        );

        return response()->json($suitableRooms);
    }

    public function checkConflicts(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'presentation_id' => 'nullable|exists:presentations,id',
        ]);

        $conflicts = $this->schedulingService->getConflicts(
            $validated['room_id'],
            $validated['start_time'],
            $validated['end_time'],
            $validated['presentation_id'] ?? null
        );

        return response()->json([
            'has_conflicts' => $conflicts->isNotEmpty(),
            'conflicts' => $conflicts,
        ]);
    }
}
