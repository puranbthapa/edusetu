<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\Course;
use App\Services\ConsultancyService;
use App\Services\ApplicationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultancyController extends Controller
{
    protected $consultancyService;
    protected $applicationService;

    public function __construct(
        ConsultancyService $consultancyService,
        ApplicationService $applicationService
    ) {
        $this->middleware('auth');
        $this->consultancyService = $consultancyService;
        $this->applicationService = $applicationService;
    }

    /**
     * Display consultancy dashboard
     */
    public function dashboard()
    {
        $consultancy = Auth::user()->consultancy;
        $this->authorize('view', $consultancy);

        $statistics = $this->consultancyService->getStatistics($consultancy->id);
        $pendingRequests = $this->consultancyService->getPendingRequests($consultancy->id);
        $allApplications = $this->applicationService->getConsultancyApplications($consultancy->id);
        $recentApplications = $allApplications->take(10);

        // Application pipeline counts
        $pipeline = [
            'submitted' => $allApplications->where('status', 'submitted')->count(),
            'under_review' => $allApplications->where('status', 'under_review')->count(),
            'documents_requested' => $allApplications->where('status', 'documents_requested')->count(),
            'interview_scheduled' => $allApplications->where('status', 'interview_scheduled')->count(),
            'offer_issued' => $allApplications->where('status', 'offer_issued')->count(),
            'accepted_by_student' => $allApplications->where('status', 'accepted_by_student')->count(),
            'rejected' => $allApplications->where('status', 'rejected')->count(),
            'fees_paid' => $allApplications->where('status', 'fees_paid')->count(),
            'registered' => $allApplications->where('status', 'registered')->count(),
        ];

        // Accepted students with recent info
        $acceptedStudents = $this->consultancyService->getAcceptedStudents($consultancy->id);

        // Success rate
        $totalDecided = $allApplications->whereIn('status', ['offer_issued','accepted_by_student','fees_paid','registered','rejected'])->count();
        $successCount = $allApplications->whereIn('status', ['offer_issued','accepted_by_student','fees_paid','registered'])->count();
        $successRate = $totalDecided > 0 ? round(($successCount / $totalDecided) * 100) : 0;

        return view('consultancy.dashboard', compact(
            'consultancy', 'statistics', 'pendingRequests', 'recentApplications',
            'pipeline', 'acceptedStudents', 'successRate', 'allApplications'
        ));
    }

    /**
     * View student requests
     */
    public function studentRequests()
    {
        $consultancy = Auth::user()->consultancy;
        $this->authorize('manageStudents', $consultancy);

        $pendingRequests = $this->consultancyService->getPendingRequests($consultancy->id);

        return view('consultancy.student-requests', compact('pendingRequests'));
    }

    /**
     * Accept or reject student request
     */
    public function respondToRequest(Request $request, $linkId)
    {
        $consultancy = Auth::user()->consultancy;
        $this->authorize('manageStudents', $consultancy);

        $validated = $request->validate([
            'status' => 'required|in:accepted,rejected',
            'notes' => 'nullable|string|max:500',
        ]);

        $this->consultancyService->respondToStudentRequest(
            $linkId,
            $validated['status'],
            Auth::id(),
            $validated['notes'] ?? null
        );

        return redirect()->back()->with('success', 'Request ' . $validated['status']);
    }

    /**
     * View assigned students
     */
    public function students()
    {
        $consultancy = Auth::user()->consultancy;
        $this->authorize('manageStudents', $consultancy);

        $students = $this->consultancyService->getAcceptedStudents($consultancy->id);

        return view('consultancy.students', compact('students'));
    }

    /**
     * Show form to submit application for a student
     */
    public function createApplication($studentId)
    {
        $consultancy = Auth::user()->consultancy;
        $this->authorize('submitApplications', $consultancy);

        // Verify consultancy can submit for this student
        if (!$this->consultancyService->canSubmitApplication($consultancy->id, $studentId)) {
            abort(403, 'You do not have permission to submit applications for this student.');
        }

        $student = \App\Models\Student::with('user', 'documents')->findOrFail($studentId);
        $colleges = \App\Models\College::where('verification_status', 'verified')->get();

        return view('consultancy.create-application', compact('student', 'colleges'));
    }

    /**
     * Submit application on behalf of student
     * 
     * 🚨 CRITICAL: This is the ONLY way applications can be created
     */
    public function submitApplication(Request $request)
    {
        $consultancy = Auth::user()->consultancy;
        
        // Enforce policy: Only consultancies can create applications
        $this->authorize('create', \App\Models\Application::class);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'college_id' => 'required|exists:colleges,id',
            'course_id' => 'required|exists:courses,id',
            'cover_letter' => 'required|string',
            'consultancy_remarks' => 'nullable|string',
        ]);

        // Verify consultancy can submit for this student
        if (!$this->consultancyService->canSubmitApplication($consultancy->id, $validated['student_id'])) {
            abort(403, 'You do not have permission to submit applications for this student.');
        }

        $application = $this->applicationService->submitApplication(
            $validated,
            $consultancy->id,
            Auth::id()
        );

        return redirect()->route('consultancy.applications')
            ->with('success', 'Application submitted successfully. Application Number: ' . $application->application_number);
    }

    /**
     * View all applications submitted by consultancy
     */
    public function applications()
    {
        $consultancy = Auth::user()->consultancy;
        $this->authorize('view', $consultancy);

        $applications = $this->applicationService->getConsultancyApplications($consultancy->id);

        return view('consultancy.applications', compact('applications'));
    }

    /**
     * View single application
     */
    public function viewApplication($id)
    {
        $application = \App\Models\Application::with(['student.user', 'college', 'course', 'statusLogs'])
            ->findOrFail($id);

        $this->authorize('view', $application);

        return view('consultancy.view-application', compact('application'));
    }

    /**
     * View student profile details (before accept/reject or from students list)
     */
    public function viewStudentProfile($studentId)
    {
        $consultancy = Auth::user()->consultancy;
        $this->authorize('manageStudents', $consultancy);

        $student = \App\Models\Student::with(['user', 'documents'])->findOrFail($studentId);

        // Check this consultancy has a link (pending or accepted) with this student
        $link = \App\Models\ConsultancyStudentLink::where('consultancy_id', $consultancy->id)
            ->where('student_id', $student->id)
            ->latest()
            ->first();

        if (!$link) {
            abort(403, 'No relationship found with this student.');
        }

        // Get statistics
        $statistics = app(\App\Services\StudentService::class)->getStatistics($student->id);

        // Get applications submitted by this consultancy for this student
        $applications = \App\Models\Application::where('student_id', $student->id)
            ->where('consultancy_id', $consultancy->id)
            ->with(['course', 'college'])
            ->latest()
            ->get();

        return view('consultancy.view-student', compact('student', 'link', 'statistics', 'applications', 'consultancy'));
    }

    /**
     * Browse all verified colleges (College Directory)
     */
    public function colleges(Request $request)
    {
        $consultancy = Auth::user()->consultancy;

        $query = College::where('verification_status', 'verified')
            ->withCount(['courses' => function ($q) {
                $q->where('is_active', true);
            }, 'applications']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        $colleges = $query->orderBy('name')->get();

        // Get distinct cities and countries for filter dropdowns
        $cities = College::where('verification_status', 'verified')->distinct()->pluck('city')->sort()->values();
        $countries = College::where('verification_status', 'verified')->distinct()->pluck('country')->sort()->values();

        // Summary stats
        $totalColleges = College::where('verification_status', 'verified')->count();
        $totalCourses = Course::whereHas('college', fn($q) => $q->where('verification_status', 'verified'))->where('is_active', true)->count();
        $totalCities = College::where('verification_status', 'verified')->distinct('city')->count('city');

        return view('consultancy.colleges', compact(
            'colleges', 'cities', 'countries', 'totalColleges', 'totalCourses', 'totalCities', 'consultancy'
        ));
    }

    /**
     * View single college profile with courses
     */
    public function viewCollege($id)
    {
        $consultancy = Auth::user()->consultancy;

        $college = College::where('verification_status', 'verified')
            ->withCount(['courses' => function ($q) {
                $q->where('is_active', true);
            }, 'applications'])
            ->findOrFail($id);

        $courses = $college->courses()
            ->where('is_active', true)
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        // Get applications submitted by this consultancy to this college
        $myApplications = \App\Models\Application::where('consultancy_id', $consultancy->id)
            ->where('college_id', $college->id)
            ->with(['student.user', 'course'])
            ->latest()
            ->get();

        // Course level summary
        $levelCounts = $courses->groupBy('level')->map->count();

        // Fee range
        $fees = $courses->pluck('tuition_fee')->filter();
        $feeRange = $fees->count() > 0
            ? ['min' => $fees->min(), 'max' => $fees->max(), 'currency' => $courses->first()->currency ?? 'NPR']
            : null;

        // Accepted students from this consultancy
        $acceptedStudents = $this->consultancyService->getAcceptedStudents($consultancy->id);

        return view('consultancy.view-college', compact(
            'college', 'courses', 'myApplications', 'levelCounts', 'feeRange', 'consultancy', 'acceptedStudents'
        ));
    }
}
