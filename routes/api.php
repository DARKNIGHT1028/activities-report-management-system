<?php
// =====================================
// api.php
// API routes for the application (public, student, admin)
// Sections:
// - Public API (login, register)
// - Student API (activities, profile, achievements)
// - Admin API (activities, participants, dashboard)
// =====================================

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminActivityController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// =====================
// Public API Routes
// =====================

// API login (returns token)
Route::post('/login', [AuthController::class, 'apiLogin']);
// API register (returns token)
Route::post('/register', [AuthController::class, 'apiRegister']);

// =====================
// Protected API Routes (requires auth:sanctum)
// =====================

Route::middleware('auth:sanctum')->group(function () {
    // Student API routes
    Route::prefix('student')->group(function () {
        // Get all activities for student
        Route::get('/activities', [StudentController::class, 'getActivities']);
        // Get student profile
        Route::get('/profile', [StudentController::class, 'getProfile']);
        // Join an activity
        Route::post('/join-activity/{id}', [StudentController::class, 'joinActivity']);
        // Get student achievements
        Route::get('/achievements', [StudentController::class, 'getAchievements']);
    });
});

// =====================
// Admin API Routes (requires auth:sanctum + admin middleware)
// =====================

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // CRUD for admin activities
    Route::apiResource('activities', AdminActivityController::class);
    // Get participants for an activity
    Route::get('/activities/{id}/participants', [AdminActivityController::class, 'getParticipants']);
    // Mark activity as completed
    Route::post('/activities/{id}/complete', [AdminActivityController::class, 'markAsCompleted']);
    // Get dashboard statistics
    Route::get('/dashboard-stats', [AdminActivityController::class, 'getDashboardStats']);
}); 