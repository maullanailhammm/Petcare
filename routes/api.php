<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

});

// Public routes - anyone can view
Route::get('/pets', [PetController::class, 'index']);
Route::get('/pets/{uuid}', [PetController::class, 'show']);

// Protected routes - authenticated users
Route::middleware('auth:api')->group(function () {
    Route::post('/pets', [PetController::class, 'store']);
    Route::patch('/pets/{uuid}', [PetController::class, 'update']);
    Route::delete('/pets/{uuid}', [PetController::class, 'destroy']);

    // Appointments CRUD (protected)
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::get('/appointments/{uuid}', [AppointmentController::class, 'show']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::patch('/appointments/{uuid}', [AppointmentController::class, 'update']);
    Route::delete('/appointments/{uuid}', [AppointmentController::class, 'destroy']);
});

// Admin only routes - services management
Route::middleware(['auth:api', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/services/{uuid}', [ServiceController::class, 'show']);
    Route::post('/services', [ServiceController::class, 'store']);
    Route::patch('/services/{uuid}', [ServiceController::class, 'update']);
    Route::delete('/services/{uuid}', [ServiceController::class, 'destroy']);

    // Team management
    Route::get('/teams', [TeamController::class, 'index']);
    Route::get('/teams/{uuid}', [TeamController::class, 'show']);
    Route::post('/teams', [TeamController::class, 'store']);
    Route::post('/teams/{uuid}', [TeamController::class, 'update']); // POST for file upload
    Route::delete('/teams/{uuid}', [TeamController::class, 'destroy']);
});

// Public route for users to view services (read-only)
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{uuid}', [ServiceController::class, 'show']);

// Public route for users to view team members (read-only)
Route::get('/teams', [TeamController::class, 'index']);
Route::get('/teams/{uuid}', [TeamController::class, 'show']);
