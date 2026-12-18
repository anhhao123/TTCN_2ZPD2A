<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ActivityPointController;
use App\Http\Controllers\ClubFundController;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/clubs/{id}', [ClubController::class, 'show']);
Route::get('/clubs/{clubId}/funds', [ClubFundController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/clubs', [ClubController::class, 'index']);
    Route::post('/clubs', [ClubController::class, 'store']);
    Route::put('/clubs/{id}', [ClubController::class, 'update']);
    Route::delete('/clubs/{id}', [ClubController::class, 'destroy']);
    Route::post('/clubs/{id}/approve', [ClubController::class, 'approveClub']);
    Route::post('/clubs/{id}/join', [ClubController::class, 'join']);

    Route::post('/clubs/{clubId}/members', [ClubController::class, 'addMember']);
    Route::put('/clubs/{clubId}/members/{memberId}', [ClubController::class, 'updateMember']);
    Route::delete('/clubs/{clubId}/members/{memberId}', [ClubController::class, 'removeMember']);

    Route::get('/events', [EventController::class, 'index']);
    Route::post('/events', [EventController::class, 'store']);
    Route::post('/events/{id}/approve', [EventController::class, 'approveEvent']);
    Route::delete('/events/{id}', [EventController::class, 'destroy']);
    Route::post('/events/{id}/register', [EventController::class, 'register']);

    Route::get('/activity-points', [ActivityPointController::class, 'index']);

    Route::post('/clubs/{clubId}/funds', [ClubFundController::class, 'store']);
    Route::post('/events/{eventId}/registrations/{registrationId}/approve', [EventController::class, 'approveRegistration']);
    Route::post('/events/{id}/checkin-code', [EventController::class, 'generateCheckinCode']);
    Route::post('/events/{id}/checkin', [EventController::class, 'checkIn']);
    Route::get('/activity-points/export', [ActivityPointController::class, 'exportCsv']);
});