<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignRolesRequest;
use App\Http\Requests\Admin\GivePermissionRequest;
use App\Models\User\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminController extends Controller
{
    public function assignRole(AssignRolesRequest $request, User $user)
    {
        $validated = $request->validated();

        $organizationId = $validated['organization_id'];
        $roles = Role::whereIn('id', $validated['roles'])->get();

        app(PermissionRegistrar::class)->setPermissionsTeamId($organizationId);

        $user->syncRoles($roles, $organizationId);

        return response()->json([
            'message' => 'Roles assigned successfully.',
            'user_id' => $user->id,
            'organization_id' => $organizationId,
            'roles' => $roles->pluck('name'),
        ], 200);    }

    public function givePermission(GivePermissionRequest $request, User $user)
    {
        $validated = $request->validated();

        $organizationId = $validated['organization_id'];
        $permissions = Permission::whereIn('id', $validated['permissions'])->get();

        app(PermissionRegistrar::class)->setPermissionsTeamId($organizationId);

        $user->syncPermissions($permissions, $organizationId); 

        return response()->json([
            'message' => 'Permissions assigned successfully.',
            'user_id' => $user->id,
            'organization_id' => $organizationId,
            'permissions' => $permissions->pluck('name'),
        ], 200);    }
}
