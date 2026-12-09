<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::withCount(['conferences', 'users', 'rooms'])
            ->orderBy('name')
            ->get();
        
        return response()->json($organizations);
    }

    public function show($id)
    {
        $organization = Organization::withCount(['conferences', 'users', 'rooms'])
            ->findOrFail($id);
        
        return response()->json($organization);
    }
}
