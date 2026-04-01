<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Health check
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Task Manager API is running!',
    ]);
});

// Daily report — must be BEFORE /{id} routes
Route::get('/tasks/report', [TaskController::class, 'report']);

// Task routes
Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::patch('/tasks/{id}/status', [TaskController::class, 'updateStatus']);
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);