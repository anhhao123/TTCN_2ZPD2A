<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ActivityPointController;
use App\Http\Controllers\ClubFundController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

Route::get('/clubs', [ClubController::class, 'index']);
Route::get('/clubs/{id}', [ClubController::class, 'show']);
Route::get('/events', [EventController::class, 'index']);
Route::get('/clubs/{clubId}/funds', [ClubFundController::class, 'index']);

// Protected routes (Cần truyền Token Sanctum qua Header: Authorization: Bearer <token>)
Route::middleware('auth:sanctum')->group寿司(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Clubs
    Route::post('/clubs', [ClubController::class, 'store']);
    Route::post('/clubs/{id}/join', [ClubController::class, 'join']);

    // Events
    Route::post('/events', [EventController::class, 'store']);
    Route::post('/events/{id}/register', [EventController::class, 'register']);

    // Activity Points
    Route::get('/activity-points', [ActivityPointController::class, 'index']);

    // Club Funds
    Route::post('/clubs/{clubId}/funds', [ClubFundController::class, 'store']);
});
