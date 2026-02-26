<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\User;
use App\Http\Requests\User\UserRequest;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('organizations', 'organizations.roles')->latest()->paginate(10);
        return response()->json($users);
    }

    public function store(UserRequest $request)
    {
        $user = User::create($request->validated());

        if ($request->has('roles')) {
            foreach ($request->roles as $role) {
                $user->roles()->attach($role['role_id'], [
                    'organization_id' => $role['organization_id'] ?? null
                ]);
            }
        }

        return response()->json([
            'message' => 'User created successfully',
            'data' => $user->load('roles', 'organization')
        ], 201);
    }

    public function show(User $user)
    {
        return response()->json($user->load('roles', 'organization'));
    }

    public function update(UserRequest $request, User $user)
    {
        $user->update($request->validated());

        if ($request->has('roles')) {
            $user->roles()->sync([]); 
            foreach ($request->roles as $role) {
                $user->roles()->attach($role['role_id'], [
                    'organization_id' => $role['organization_id'] ?? null
                ]);
            }
        }

        return response()->json([
            'message' => 'User updated successfully',
            'data' => $user->load('roles', 'organization')
        ]);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }
}
