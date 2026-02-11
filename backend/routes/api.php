<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VolunteerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);

    // Volunteer routes
    Route::get('/volunteers/statistics', [VolunteerController::class, 'statistics']);
    Route::post('/volunteers/{id}/toggle-status', [VolunteerController::class, 'toggleStatus']);
    
    // Regular users can view, create, update volunteers
    Route::get('/volunteers', [VolunteerController::class, 'index']);
    Route::get('/volunteers/{id}', [VolunteerController::class, 'show']);
    Route::post('/volunteers', [VolunteerController::class, 'store']);
    Route::put('/volunteers/{id}', [VolunteerController::class, 'update']);
    
    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        // User management
        Route::apiResource('users', UserController::class);
        
        // Volunteer management
        Route::delete('/volunteers/{id}', [VolunteerController::class, 'destroy']);
        Route::post('/volunteers/import', [\App\Http\Controllers\Api\ExcelImportController::class, 'import']);
        Route::get('/volunteers/import/template', [\App\Http\Controllers\Api\ExcelImportController::class, 'downloadTemplate']);
    });
});
