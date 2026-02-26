<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Organization\Organization;
use App\Http\Requests\Organization\OrganizationRequest;

class OrganizationController extends Controller
{
    public function index()
    {
        $orgs = Organization::with('users', 'roles', 'parent')->latest()->paginate(10);
        return response()->json($orgs);
    }

    public function store(OrganizationRequest $request)
    {
        $org = Organization::create($request->validated());

        return response()->json([
            'message' => 'Organization created successfully',
            'data' => $org
        ], 201);
    }

    public function show(Organization $organization)
    {
        return response()->json($organization->load('users', 'roles', 'parent'));
    }

    public function update(OrganizationRequest $request, Organization $organization)
    {
        $organization->update($request->validated());

        return response()->json([
            'message' => 'Organization updated successfully',
            'data' => $organization
        ]);
    }

    public function destroy(Organization $organization)
    {
        $organization->delete();

        return response()->json([
            'message' => 'Organization deleted successfully'
        ]);
    }
}
