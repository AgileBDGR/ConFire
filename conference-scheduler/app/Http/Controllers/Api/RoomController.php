<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = Room::with('organization');
        
        if ($user && $user->isAdmin()) {
            $query->where('organization_id', $user->organization_id);
        }
        
        $rooms = $query->orderBy('name')->get();
        
        return response()->json($rooms);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $room = Room::create([
            'organization_id' => $user->organization_id,
            'name' => $validated['name'],
            'capacity' => $validated['capacity'],
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json($room->load('organization'), 201);
    }

    public function show($id)
    {
        $room = Room::with('organization')->findOrFail($id);
        
        return response()->json($room);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $room = Room::where('organization_id', $user->organization_id)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $room->update($validated);

        return response()->json($room->load('organization'));
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $room = Room::where('organization_id', $user->organization_id)
            ->findOrFail($id);

        $room->delete();

        return response()->json(['message' => 'Auditorija sėkmingai ištrinta']);
    }
}
