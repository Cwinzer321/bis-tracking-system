<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SupirController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublicController;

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

// Health check endpoint (for testing connectivity)
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Backend API is running',
        'timestamp' => now()->toDateTimeString(),
        'server' => request()->server('SERVER_NAME', 'unknown'),
        'ip' => request()->ip(),
        'host' => request()->getHost()
    ]);
});

// Public routes (with CORS support)
Route::middleware('cors')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register-supir', [AuthController::class, 'registerSupir']);
});

// Public API routes (no auth required) - with CORS
Route::middleware('cors')->group(function () {
    Route::get('/supir/status', [PublicController::class, 'getFirstSopirStatus']);
    // Protected sopir routes - require authentication
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/supir/activate-gps', [PublicController::class, 'activateGPS']);
        Route::post('/supir/update-location', [PublicController::class, 'updateLocation']);
        Route::post('/supir/deactivate-gps', [PublicController::class, 'deactivateGPS']);
        Route::put('/supir/profile', [PublicController::class, 'updateProfile']);
    });
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Supir routes (authenticated - not used for now since we use public routes)
    // Route::prefix('supir')->group(function () {
    //     Route::get('/status', [SupirController::class, 'getStatus']);
    //     Route::put('/profile', [SupirController::class, 'updateProfile']);
    //     Route::post('/activate-gps', [SupirController::class, 'activateGPS']);
    //     Route::post('/update-location', [SupirController::class, 'updateLocation']);
    //     Route::post('/deactivate-gps', [SupirController::class, 'deactivateGPS']);
    // });

    // Admin routes
    Route::middleware('admin')->group(function () {
        Route::prefix('admin')->group(function () {
            Route::get('/dashboard', [AdminController::class, 'dashboard']);
            Route::get('/sopir-locations', [AdminController::class, 'getSopirLocations']);
            Route::get('/violations', [AdminController::class, 'getViolations']);
            Route::post('/send-violation-warning', [AdminController::class, 'sendViolationWarning']);
            Route::post('/resolve-violation', [AdminController::class, 'resolveViolation']);
            Route::get('/admin-logs', [AdminController::class, 'getAdminLogs']);
            Route::get('/sopir/{id}', [AdminController::class, 'getSopirDetails']);
        });
    });
});