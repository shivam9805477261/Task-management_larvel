<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\TaskApiController;
use App\Http\Controllers\Api\TaskCommentApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Working Successfully'
    ]);
});

Route::post('register', [AuthApiController::class, 'register']);
Route::post('login', [AuthApiController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [AuthApiController::class, 'logout']);

    // Route::apiResource('tasks', TaskApiController::class);

    Route::get('tasks/{task}/comments', [TaskCommentApiController::class, 'index']);
    Route::post('tasks/{task}/comments', [TaskCommentApiController::class, 'store']);

    Route::get('notifications', [NotificationApiController::class, 'index']);
    Route::patch('notifications/{id}/read', [NotificationApiController::class, 'markRead']);
});