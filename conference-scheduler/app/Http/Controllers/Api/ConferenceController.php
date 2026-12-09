<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conference;
use Illuminate\Http\Request;

class ConferenceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // If guest, show all conferences
        // If admin, show only their organization's conferences
        $query = Conference::with(['organization', 'presentations.room']);
        
        if ($user && $user->isAdmin()) {
            $query->where('organization_id', $user->organization_id);
        }
        
        $conferences = $query->orderBy('start_date', 'desc')->get();
        
        return response()->json($conferences);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $conference = Conference::create([
            'organization_id' => $user->organization_id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);

        return response()->json($conference->load(['organization', 'presentations']), 201);
    }

    public function show($id)
    {
        $conference = Conference::with(['organization', 'presentations.room'])->findOrFail($id);
        
        return response()->json($conference);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $conference = Conference::where('organization_id', $user->organization_id)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $conference->update($validated);

        return response()->json($conference->load(['organization', 'presentations']));
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Neautorizuota'], 403);
        }

        $conference = Conference::where('organization_id', $user->organization_id)
            ->findOrFail($id);

        $conference->delete();

        return response()->json(['message' => 'Konferencija sėkmingai ištrinta']);
    }
}
