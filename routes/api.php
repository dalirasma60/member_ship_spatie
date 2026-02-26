<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Organization\OrganizationController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Role\RoleController;
use App\Http\Controllers\Auth\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'set.active.organization'])->group(function () {

    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])
            ->middleware('permission:view_user');

        Route::post('/', [UserController::class, 'store'])
            ->middleware('permission:create_user');

        Route::get('/{user}', [UserController::class, 'show'])
            ->middleware('permission:view_user');

        Route::put('/{user}', [UserController::class, 'update'])
            ->middleware('permission:update_user');

        Route::delete('/{user}', [UserController::class, 'destroy'])
            ->middleware('permission:delete_user');
    });

    Route::prefix('organizations')->group(function () {
        Route::get('/', [OrganizationController::class, 'index'])
            ->middleware('permission:organization_view');

        Route::post('/', [OrganizationController::class, 'store'])
            ->middleware('permission:create_organization');

        Route::get('/{organization}', [OrganizationController::class, 'show'])
            ->middleware('permission:view_organization');

        Route::put('/{organization}', [OrganizationController::class, 'update'])
            ->middleware('permission:update_organization');

        Route::delete('/{organization}', [OrganizationController::class, 'destroy'])
            ->middleware('permission:delete_organization');
    });

    Route::prefix('admin')->group(function () {
        Route::post('/users/{user}/assign-role', [AdminController::class, 'assignRole']);
        Route::post('/users/{user}/give-permission', [AdminController::class, 'givePermission']);
    });

    Route::apiResource('roles', RoleController::class);
});