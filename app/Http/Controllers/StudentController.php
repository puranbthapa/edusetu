<?php

namespace App\Http\Controllers;

use App\Services\StudentService;
use App\Services\ConsultancyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    protected $studentService;
    protected $consultancyService;

    public function __construct(
        StudentService $studentService,
        ConsultancyService $consultancyService
    ) {
        $this->middleware('auth');
        $this->studentService = $studentService;
        $this->consultancyService = $consultancyService;
    }

    /**
     * Display student dashboard
     */
    public function dashboard()
    {
        $student = Auth::user()->student;

        // Create student record if it doesn't exist yet
        if (!$student) {
            $student = \App\Models\Student::create(['user_id' => Auth::id()]);
        }

        $this->authorize('view', $student);

        $applications = $student->applications()
            ->with(['course', 'college', 'consultancy'])
            ->latest()
            ->get();

        $consultancyLinks = $student->consultancyLinks()
            ->with('consultancy')
            ->latest()
            ->get();

        // Rich dashboard data
        $statistics = $this->studentService->getStatistics($student->id);
        $documents = $student->documents()->latest()->get();
        $recentApplications = $applications->take(5);
        $activeConsultancies = $consultancyLinks->where('status', 'accepted');
        $pendingRequests = $consultancyLinks->where('status', 'pending');

        return view('student.dashboard', compact(
            'student', 'applications', 'consultancyLinks', 'statistics',
            'documents', 'recentApplications', 'activeConsultancies', 'pendingRequests'
        ));
    }

    /**
     * Show profile
     */
    public function profile()
    {
        $student = Auth::user()->student;
        $this->authorize('view', $student);

        $statistics = $this->studentService->getStatistics($student->id);

        return view('student.profile', compact('student', 'statistics'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $student = Auth::user()->student;
        $this->authorize('update', $student);

        $validated = $request->validate([
            'phone' => 'required|string',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'required|string',
            'city' => 'required|string',
            'passport_number' => 'nullable|string',
        ]);

        $updated = $this->studentService->updateProfile($student->id, $validated);

        return redirect()->route('student.profile')
            ->with('success', 'Profile updated successfully');
    }

    /**
     * Documents management page
     */
    public function documents()
    {
        $student = Auth::user()->student;
        $this->authorize('view', $student);

        $documents = $student->documents()->latest()->get();

        return view('student.documents', compact('student', 'documents'));
    }

    /**
     * Upload document
     */
    public function uploadDocument(Request $request)
    {
        $student = Auth::user()->student;
        $this->authorize('update', $student);

        $validated = $request->validate([
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'document_type' => 'required|in:passport,citizenship,academic_certificate,transcript,recommendation_letter,personal_statement,ielts,toefl,other',
        ]);

        $this->studentService->uploadDocument(
            $student->id,
            $request->file('document'),
            $validated['document_type']
        );

        return redirect()->back()->with('success', 'Document uploaded successfully');
    }

    /**
     * Delete document
     */
    public function deleteDocument($id)
    {
        $student = Auth::user()->student;
        $this->authorize('update', $student);

        $this->studentService->deleteDocument($id, $student->id);

        return redirect()->back()->with('success', 'Document deleted successfully');
    }

    /**
     * Applications tracking page
     */
    public function applications(Request $request)
    {
        $student = Auth::user()->student;
        $this->authorize('view', $student);

        $status = $request->query('status');
        $query = $student->applications()
            ->with(['course', 'college', 'consultancy', 'statusLogs']);

        if ($status) {
            $query->where('status', $status);
        }

        $applications = $query->latest()->get();

        return view('student.applications', compact('student', 'applications', 'status'));
    }

    /**
     * View single application details
     */
    public function viewApplication($id)
    {
        $student = Auth::user()->student;
        $this->authorize('view', $student);

        $application = \App\Models\Application::with([
            'course', 'college', 'consultancy',
            'statusLogs.changedBy', 'documents'
        ])->where('student_id', $student->id)->findOrFail($id);

        return view('student.view-application', compact('student', 'application'));
    }

    /**
     * Request consultancy
     */
    public function requestConsultancy(Request $request)
    {
        $this->authorize('request-consultancy', Auth::user());

        $validated = $request->validate([
            'consultancy_id' => 'required|exists:consultancies,id',
            'message' => 'nullable|string|max:500',
        ]);

        $student = Auth::user()->student;

        $this->consultancyService->requestStudentLink(
            $student->id,
            $validated['consultancy_id'],
            $validated['message'] ?? null
        );

        return redirect()->back()->with('success', 'Request sent to consultancy');
    }

    /**
     * View available consultancies
     */
    public function consultancies()
    {
        $student = Auth::user()->student;
        $consultancies = \App\Models\Consultancy::where('verification_status', 'verified')->get();
        $existingLinks = $student->consultancyLinks()->pluck('consultancy_id')->toArray();

        return view('student.consultancies', compact('consultancies', 'student', 'existingLinks'));
    }
}
