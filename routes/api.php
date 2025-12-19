<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth Routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
        
        // Test route
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Workspace Routes
        Route::apiResource('workspaces', \App\Http\Controllers\Api\V1\WorkspaceController::class);
        Route::post('/workspaces/{workspace}/switch', [\App\Http\Controllers\Api\V1\WorkspaceController::class, 'switch']);
        Route::post('/workspaces/{workspace}/invite', [\App\Http\Controllers\Api\V1\WorkspaceController::class, 'invite']);
    });
});
