<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ConsultancyController;
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - EduSetu Platform
|--------------------------------------------------------------------------
|
| Routes are organized by role with appropriate middleware protection
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes (handled by Laravel Breeze)
require __DIR__.'/auth.php';

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::post('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
    
    // Documents CRUD
    Route::get('/documents', [StudentController::class, 'documents'])->name('documents');
    Route::post('/documents', [StudentController::class, 'uploadDocument'])->name('documents.upload');
    Route::delete('/documents/{id}', [StudentController::class, 'deleteDocument'])->name('documents.delete');
    
    // Applications tracking
    Route::get('/applications', [StudentController::class, 'applications'])->name('applications');
    Route::get('/applications/{id}', [StudentController::class, 'viewApplication'])->name('application.view');
    
    // Consultancy management
    Route::get('/consultancies', [StudentController::class, 'consultancies'])->name('consultancies');
    Route::post('/consultancy/request', [StudentController::class, 'requestConsultancy'])->name('consultancy.request');
});

// Consultancy Routes
Route::middleware(['auth', 'role:consultancy'])->prefix('consultancy')->name('consultancy.')->group(function () {
    Route::get('/dashboard', [ConsultancyController::class, 'dashboard'])->name('dashboard');
    
    // Student management
    Route::get('/student-requests', [ConsultancyController::class, 'studentRequests'])->name('student-requests');
    Route::post('/student-requests/{id}/respond', [ConsultancyController::class, 'respondToRequest'])->name('student-requests.respond');
    Route::get('/students', [ConsultancyController::class, 'students'])->name('students');
    
    // Student profile preview
    Route::get('/students/{id}/profile', [ConsultancyController::class, 'viewStudentProfile'])->name('student.profile');

    // Application submission (CRITICAL: Only consultancies can access)
    Route::get('/students/{id}/apply', [ConsultancyController::class, 'createApplication'])->name('application.create');
    Route::post('/applications/submit', [ConsultancyController::class, 'submitApplication'])->name('application.submit');
    Route::get('/applications', [ConsultancyController::class, 'applications'])->name('applications');
    Route::get('/applications/{id}', [ConsultancyController::class, 'viewApplication'])->name('application.view');

    // College directory (browse colleges & courses)
    Route::get('/colleges', [ConsultancyController::class, 'colleges'])->name('colleges');
    Route::get('/colleges/{id}', [ConsultancyController::class, 'viewCollege'])->name('college.view');
});

// College Routes
Route::middleware(['auth', 'role:college'])->prefix('college')->name('college.')->group(function () {
    Route::get('/dashboard', [CollegeController::class, 'dashboard'])->name('dashboard');
    
    // Application review
    Route::get('/applications', [CollegeController::class, 'applications'])->name('applications');
    Route::get('/applications/{id}', [CollegeController::class, 'viewApplication'])->name('application.view');
    Route::post('/applications/{id}/status', [CollegeController::class, 'updateApplicationStatus'])->name('application.update-status');
    
    // Course management (CRUD)
    Route::get('/courses', [CollegeController::class, 'courses'])->name('courses');
    Route::post('/courses', [CollegeController::class, 'createCourse'])->name('courses.create');
    Route::get('/courses/{id}/edit', [CollegeController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/{id}', [CollegeController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{id}', [CollegeController::class, 'deleteCourse'])->name('courses.delete');
    Route::patch('/courses/{id}/toggle', [CollegeController::class, 'toggleCourseStatus'])->name('courses.toggle');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Verification
    Route::get('/verification-queue', [AdminController::class, 'verificationQueue'])->name('verification-queue');
    Route::post('/consultancy/{id}/verify', [AdminController::class, 'verifyConsultancy'])->name('consultancy.verify');
    Route::post('/consultancy/{id}/reject', [AdminController::class, 'rejectConsultancy'])->name('consultancy.reject');
    Route::post('/college/{id}/verify', [AdminController::class, 'verifyCollege'])->name('college.verify');
    
    // Account management
    Route::post('/account/suspend', [AdminController::class, 'suspendAccount'])->name('account.suspend');
    Route::post('/account/activate', [AdminController::class, 'activateAccount'])->name('account.activate');
    
    // Institution management
    Route::get('/consultancies', [AdminController::class, 'consultancies'])->name('consultancies');
    Route::get('/consultancies/{id}', [AdminController::class, 'consultancyDetail'])->name('consultancy.detail');
    Route::get('/colleges', [AdminController::class, 'colleges'])->name('colleges');
    Route::get('/colleges/{id}', [AdminController::class, 'collegeDetail'])->name('college.detail');

    // Applications overview
    Route::get('/applications', [AdminController::class, 'applications'])->name('applications');
    Route::get('/applications/{id}', [AdminController::class, 'viewApplication'])->name('application.view');

    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');

    // Audit & Monitoring
    Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');
});

// Custom middleware to enforce role-based access
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    return match($user->role) {
        'student' => redirect()->route('student.dashboard'),
        'consultancy' => redirect()->route('consultancy.dashboard'),
        'college' => redirect()->route('college.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        default => abort(403)
    };
})->middleware('auth')->name('dashboard');
