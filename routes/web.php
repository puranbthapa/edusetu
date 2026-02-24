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
    $colleges = \App\Models\College::where('verification_status', 'verified')
        ->withCount('courses')
        ->orderBy('name')
        ->take(6)
        ->get();

    $courses = \App\Models\Course::where('is_active', true)
        ->with('college')
        ->orderBy('created_at', 'desc')
        ->take(6)
        ->get();

    $countries = \App\Models\College::where('verification_status', 'verified')
        ->select('country')
        ->distinct()
        ->pluck('country')
        ->filter()
        ->values();

    return view('welcome', compact('colleges', 'courses', 'countries'));
})->name('home');

// Public Course Search API (AJAX)
Route::get('/api/courses/search', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Course::where('is_active', true)
        ->with(['college' => function ($q) {
            $q->where('verification_status', 'verified');
        }])
        ->whereHas('college', function ($q) {
            $q->where('verification_status', 'verified');
        });

    if ($request->filled('q')) {
        $search = $request->q;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhereHas('college', function ($cq) use ($search) {
                  $cq->where('name', 'like', "%{$search}%")
                      ->where('verification_status', 'verified');
              });
        });
    }

    if ($request->filled('level') && $request->level !== 'all') {
        $query->where('level', $request->level);
    }

    if ($request->filled('college_id')) {
        $query->where('college_id', $request->college_id);
    }

    if ($request->filled('city')) {
        $query->whereHas('college', function ($q) use ($request) {
            $q->where('city', 'like', "%{$request->city}%");
        });
    }

    if ($request->filled('fee_min')) {
        $query->where('tuition_fee', '>=', $request->fee_min);
    }
    if ($request->filled('fee_max')) {
        $query->where('tuition_fee', '<=', $request->fee_max);
    }

    if ($request->filled('duration')) {
        $query->where('duration', 'like', "%{$request->duration}%");
    }

    $sort = $request->get('sort', 'newest');
    switch ($sort) {
        case 'name_asc': $query->orderBy('name', 'asc'); break;
        case 'name_desc': $query->orderBy('name', 'desc'); break;
        case 'fee_low': $query->orderBy('tuition_fee', 'asc'); break;
        case 'fee_high': $query->orderBy('tuition_fee', 'desc'); break;
        default: $query->orderBy('created_at', 'desc');
    }

    $courses = $query->paginate(12);

    return response()->json([
        'data' => $courses->map(function ($course) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'level' => $course->level,
                'description' => $course->description,
                'duration' => $course->duration,
                'tuition_fee' => $course->tuition_fee,
                'currency' => $course->currency ?? 'NPR',
                'available_seats' => $course->available_seats,
                'college_name' => $course->college->name ?? 'N/A',
                'college_slug' => $course->college->slug ?? '',
                'college_city' => $course->college->city ?? '',
            ];
        }),
        'total' => $courses->total(),
        'current_page' => $courses->currentPage(),
        'last_page' => $courses->lastPage(),
    ]);
})->name('courses.search.api');

// Public Courses Search Page
Route::get('/courses', function () {
    $colleges = \App\Models\College::where('verification_status', 'verified')
        ->orderBy('name')
        ->get(['id', 'name', 'city']);

    $cities = \App\Models\College::where('verification_status', 'verified')
        ->select('city')
        ->distinct()
        ->pluck('city')
        ->filter()
        ->sort()
        ->values();

    $levels = ['certificate', 'diploma', 'bachelor', 'master', 'phd'];

    return view('courses-search', compact('colleges', 'cities', 'levels'));
})->name('courses.index');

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

    // Commission earnings
    Route::get('/commissions', [ConsultancyController::class, 'commissions'])->name('commissions');
    Route::post('/commissions/{id}/dispute', [ConsultancyController::class, 'disputeCommission'])->name('commissions.dispute');

    // Profile settings
    Route::get('/profile', [ConsultancyController::class, 'profileSettings'])->name('profile');
    Route::put('/profile', [ConsultancyController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/logo', [ConsultancyController::class, 'updateLogo'])->name('profile.logo');
    Route::post('/profile/thumbnail', [ConsultancyController::class, 'updateThumbnail'])->name('profile.thumbnail');
    Route::post('/profile/youtube', [ConsultancyController::class, 'addYoutubeVideo'])->name('profile.youtube.add');
    Route::delete('/profile/youtube/{index}', [ConsultancyController::class, 'removeYoutubeVideo'])->name('profile.youtube.remove');
    Route::post('/profile/document', [ConsultancyController::class, 'uploadDocument'])->name('profile.document.upload');
    Route::delete('/profile/document/{index}', [ConsultancyController::class, 'removeDocument'])->name('profile.document.remove');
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

    // Commission management
    Route::get('/commissions', [CollegeController::class, 'commissions'])->name('commissions');
    Route::post('/commissions/structure', [CollegeController::class, 'saveCommissionStructure'])->name('commissions.structure.save');
    Route::delete('/commissions/structure/{id}', [CollegeController::class, 'deleteCommissionStructure'])->name('commissions.structure.delete');
    Route::get('/commissions/payments', [CollegeController::class, 'commissionPayments'])->name('commissions.payments');
    Route::post('/commissions/payments/{id}/approve', [CollegeController::class, 'approveCommissionPayment'])->name('commissions.payments.approve');
    Route::post('/commissions/payments/{id}/pay', [CollegeController::class, 'markCommissionPaid'])->name('commissions.payments.pay');

    // Profile settings
    Route::get('/profile', [CollegeController::class, 'profileSettings'])->name('profile');
    Route::put('/profile', [CollegeController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/logo', [CollegeController::class, 'updateLogo'])->name('profile.logo');
    Route::post('/profile/thumbnail', [CollegeController::class, 'updateThumbnail'])->name('profile.thumbnail');
    Route::post('/profile/youtube', [CollegeController::class, 'addYoutubeVideo'])->name('profile.youtube.add');
    Route::delete('/profile/youtube/{index}', [CollegeController::class, 'removeYoutubeVideo'])->name('profile.youtube.remove');
    Route::post('/profile/document', [CollegeController::class, 'uploadDocument'])->name('profile.document.upload');
    Route::delete('/profile/document/{index}', [CollegeController::class, 'removeDocument'])->name('profile.document.remove');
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

    // Settings - Minimum Commission
    Route::get('/settings/commission', [\App\Http\Controllers\AdminSettingsController::class, 'editCommission'])->name('settings.commission.edit');
    Route::post('/settings/commission', [\App\Http\Controllers\AdminSettingsController::class, 'updateCommission'])->name('settings.commission.update');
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

// Public College Detail Page (must be after the auth-protected college routes
// to prevent {slug} from capturing paths like /college/dashboard)
Route::get('/college/{slug}', function ($slug) {
    $college = \App\Models\College::where('slug', $slug)
        ->where('verification_status', 'verified')
        ->withCount('courses')
        ->firstOrFail();

    $courses = $college->courses()->where('is_active', true)->orderBy('name')->get();

    return view('college-detail', compact('college', 'courses'));
})->name('college.show');

// Public Consultancy Detail Page (must be after the auth-protected consultancy routes)
Route::get('/consultancy/{slug}', function ($slug) {
    $consultancy = \App\Models\Consultancy::where('slug', $slug)
        ->where('verification_status', 'verified')
        ->firstOrFail();

    return view('consultancy-detail', compact('consultancy'));
})->name('consultancy.show');
