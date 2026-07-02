<?php
// =====================================
// web.php
// Main web routes for the application (UI, auth, student, admin, docs, password, etc.)
// Sections:
// - Authentication (login, register, logout)
// - Student routes (dashboard, activities, profile, report)
// - Admin routes (dashboard, activities, profile, auth)
// - Documentation routes
// - Email verification
// - Password reset/identify
// - Middleware groups for auth/admin
// =====================================

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DocumentationController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\IdentifyController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use App\Http\Controllers\StudentActivitiesController;

// =====================
// Password and Welcome Pages
// =====================

// Show password reset form
Route::get('/password', function () {
    return view('auth.password');
})->name('password');

// Show welcome page
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// =====================
// Student Dashboard (requires authentication)
// =====================

// Student dashboard home
Route::get('/student', [App\Http\Controllers\StudentController::class, 'dashboard'])
    ->middleware('auth')
    ->name('student');

// =====================
// Authentication Routes
// =====================

// Show login form
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Handle login POST
Route::post('/login', [AuthController::class, 'login']);
// Show registration form
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
// Handle registration POST
Route::post('/register', [AuthController::class, 'register']);
// Handle logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================
// Student Routes (UI pages)
// =====================

// Show student activities page
Route::get('/student/activities', function () {
    return view('student.studentActivities');
});
// Show student profile page
Route::get('/student/profile', function () {
    return view('student.studentProfile');
});
// Show student report page
Route::get('/student/report', function () {
    return view('student.studentReport');
});

// =====================
// Admin Routes (UI pages and dashboard)
// =====================

// Show admin profile page
Route::get('/admin/profile', function () {
    return view('admin.adminProfile');
})->name('admin.profile');

// Admin dashboard (requires admin authentication)
Route::get('/admin', [App\Http\Controllers\AuthController::class, 'dashboard'])
    ->middleware('auth:admin')
    ->name('admin');

// =====================
// Admin Authentication Routes
// =====================

// Show admin login form
Route::get('admin/login', function () {
    return view('auth.admin-login');
})->name('admin.login');
// Handle admin login POST
Route::post('admin/login', [App\Http\Controllers\AuthController::class, 'adminLogin']);
// Show admin registration form
Route::get('admin/register', [App\Http\Controllers\AuthController::class, 'showAdminRegisterForm'])->name('admin.register');
// Handle admin registration POST
Route::post('admin/register', [App\Http\Controllers\AuthController::class, 'adminRegister']);
// Handle admin logout
Route::post('admin/logout', [App\Http\Controllers\AuthController::class, 'adminLogout'])->name('admin.logout');

// =====================
// Admin-Only Routes (grouped by middleware)
// =====================

Route::middleware(['auth:admin'])->group(function () {
    // Admin dashboard
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    // CRUD for admin activities
    Route::resource('admin/activities', App\Http\Controllers\AdminActivityController::class)
        ->names('admin.activities')
        ->parameters(['admin/activities' => 'activity']);
    // Get participant count for an activity
    Route::get('/admin/activities/{id}/participant-count', [App\Http\Controllers\AdminActivityController::class, 'getParticipantCount'])->name('admin.activities.participant-count');
    // Mark activity as completed
    Route::post('/admin/activities/{id}/complete', [App\Http\Controllers\AdminActivityController::class, 'markAsCompleted'])->name('admin.activities.complete');
    // ... more admin routes ...
});

// =====================
// Documentation Routes
// =====================

// Show documentation index
Route::get('/docs', [DocumentationController::class, 'index'])->name('docs.index');
// Generate documentation (POST)
Route::post('/generate-docs', [DocumentationController::class, 'generate'])->name('docs.generate');
// Download documentation as PDF
Route::get('/docs/pdf', [DocumentationController::class, 'downloadPdf'])->name('docs.pdf');

// =====================
// Email Verification Routes
// =====================

// Show email verification notice
Route::get('email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

// Handle email verification link
Route::get('email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/home'); // Change '/home' to your desired redirect path
})->middleware(['auth', 'signed'])->name('verification.verify');

// Resend verification notification
Route::post('email/verification-notification', function () {
    request()->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.resend');

// Handle accidental GET to verification notification
Route::get('email/verification-notification', function () {
    return redirect()->back()->with('error', 'This page cannot be accessed directly.');
});

// =====================
// Identify and Password Reset Routes
// =====================

// Show identify form (forgot password)
Route::get('/identify', [IdentifyController::class, 'showForm'])->name('identify');
// Handle identify form POST
Route::post('/identify', [IdentifyController::class, 'handleForm'])->name('identify.check');

// Show password reset form (after identify)
Route::get('/password/form', function () {
    $email = session('reset_email');
    $name = session('reset_name');
    $role = session('reset_role');
    if (!$email || !$name || !$role) {
        dd([
            'reset_email' => $email,
            'reset_name' => $name,
            'reset_role' => $role,
            'all_session' => session()->all(),
        ]);
        return redirect()->route('identify')->withErrors(['email' => 'Session expired. Please try again.']);
    }
    return view('auth.password', ['email' => $email, 'name' => $name, 'role' => $role]);
})->name('password.form');

// Handle password update POST
Route::post('/password/update', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'role' => 'required|in:student,admin',
        'name' => 'required|string|max:255|regex:/^[A-Za-z\s\t\n\r]+$/',
        'password' => 'required|confirmed|min:8',
    ], [
        'name.regex' => 'The name field may only contain letters and spaces.',
    ]);

    if ($request->role === 'admin') {
        // Remove from users table if exists
        User::where('email', $request->email)->delete();
        // Create or update in admins table
        $admin = Admin::updateOrCreate(
            ['email' => $request->email],
            ['name' => $request->name, 'password' => Hash::make($request->password)]
        );
    } else {
        // Remove from admins table if exists
        Admin::where('email', $request->email)->delete();
        // Create or update in users table
        $user = User::updateOrCreate(
            ['email' => $request->email],
            ['name' => $request->name, 'password' => Hash::make($request->password)]
        );
    }

    return redirect()->route('login')->with('status', 'Data updated and moved to the selected role! Please log in.');
})->name('password.update');

// =====================
// Student Authenticated Routes (grouped by middleware)
// =====================

Route::middleware(['auth'])->group(function () {
    // Show all student activities
    Route::get('/student/activities', [StudentActivitiesController::class, 'index'])->name('student.activities');
    // Respond to an activity (accept/reject)
    Route::post('/student/activities/{activity}/respond', [StudentActivitiesController::class, 'respond'])->name('student.activities.respond');
    // Check for activity updates (AJAX)
    Route::get('/student/activities/check-updates', [StudentActivitiesController::class, 'checkUpdates'])->name('student.activities.check-updates');
    // Check for dashboard updates (AJAX)
    Route::get('/student/dashboard/check-updates', [App\Http\Controllers\StudentController::class, 'checkDashboardUpdates'])->name('student.dashboard.check-updates');
    // Mark activity as achieved (AJAX)
    Route::post('/student/activities/achieve', [StudentActivitiesController::class, 'achieve'])->name('student.activities.achieve');
    // Show student profile
    Route::get('/student/profile', [App\Http\Controllers\StudentController::class, 'profile'])->name('student.profile');
    // Show student report
    Route::get('/student/report', [App\Http\Controllers\StudentController::class, 'report'])->name('student.report');
});

Route::get('/', function () {
    return view('welcome');
});





