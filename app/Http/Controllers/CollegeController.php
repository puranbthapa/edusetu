<?php

namespace App\Http\Controllers;

use App\Services\ApplicationService;
use App\Services\CommissionService;
use App\Models\College;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CollegeController extends Controller
{
    protected $applicationService;
    protected $commissionService;

    public function __construct(ApplicationService $applicationService, CommissionService $commissionService)
    {
        $this->middleware('auth');
        $this->applicationService = $applicationService;
        $this->commissionService = $commissionService;
    }

    /**
     * Resolve the college for the authenticated user, abort if not found.
     */
    private function resolveCollege(): College
    {
        $college = Auth::user()->college;
        if (!$college) {
            abort(404, 'No college profile found for this account.');
        }
        return $college;
    }

    /**
     * Display college dashboard
     */
    public function dashboard()
    {
        $college = $this->resolveCollege();
        $this->authorize('view', $college);

        $statistics = $this->applicationService->getStatistics($college->id, 'college');
        $recentApplications = $this->applicationService->getCollegeApplications($college->id)
            ->take(10);

        // Additional dashboard metrics
        $totalCourses = $college->courses()->count();
        $activeCourses = $college->courses()->where('is_active', true)->count();
        $totalSeats = $college->courses()->where('is_active', true)->sum('available_seats');

        // Application status breakdown for chart data
        $statusBreakdown = \App\Models\Application::where('college_id', $college->id)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Recent activity — last 7 days applications
        $weeklyApps = \App\Models\Application::where('college_id', $college->id)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        // Top courses by application count
        $topCourses = \App\Models\Course::where('college_id', $college->id)
            ->withCount('applications')
            ->orderByDesc('applications_count')
            ->take(5)
            ->get();

        return view('college.dashboard', compact(
            'college', 'statistics', 'recentApplications',
            'totalCourses', 'activeCourses', 'totalSeats',
            'statusBreakdown', 'weeklyApps', 'topCourses'
        ));
    }

    /**
     * View all applications to college
     */
    public function applications(Request $request)
    {
        $college = $this->resolveCollege();
        $this->authorize('reviewApplications', $college);

        $status = $request->query('status');
        $applications = $this->applicationService->getCollegeApplications($college->id, $status);

        return view('college.applications', compact('applications', 'status'));
    }

    /**
     * View single application details
     */
    public function viewApplication($id)
    {
        $application = \App\Models\Application::with([
            'student.user',
            'student.documents',
            'consultancy',
            'course',
            'statusLogs.changedBy',
            'documents'
        ])->findOrFail($id);

        $this->authorize('view', $application);

        return view('college.view-application', compact('application'));
    }

    /**
     * Update application status
     */
    public function updateApplicationStatus(Request $request, $id)
    {
        $application = \App\Models\Application::findOrFail($id);
        $this->authorize('updateStatus', $application);

        $validated = $request->validate([
            'status' => 'required|in:under_review,documents_requested,interview_scheduled,offer_issued,rejected,waitlisted',
            'notes' => 'nullable|string|max:1000',
        ]);

        $this->applicationService->updateStatus(
            $application,
            $validated['status'],
            $validated['notes'] ?? null
        );

        return redirect()->back()->with('success', 'Application status updated successfully');
    }

    /**
     * Manage courses
     */
    public function courses()
    {
        $college = $this->resolveCollege();
        $this->authorize('manageCourses', $college);

        $courses = $college->courses()->latest()->get();

        // Load commission info for each course
        $courseCommissions = [];
        $defaultStructure = \App\Models\CommissionStructure::where('college_id', $college->id)
            ->whereNull('course_id')
            ->where('is_active', true)
            ->first();

        foreach ($courses as $course) {
            $structure = $this->commissionService->resolveStructure($college->id, $course->id);
            if ($structure) {
                $courseCommissions[$course->id] = [
                    'structure' => $structure,
                    'amount' => $structure->calculateCommission($course->tuition_fee ?? 0),
                    'display' => $structure->getDisplayLabel(),
                    'is_default' => $structure->course_id === null,
                ];
            }
        }

        return view('college.courses', compact('courses', 'courseCommissions', 'defaultStructure'));
    }

    /**
     * Create course
     */
    public function createCourse(Request $request)
    {
        $college = $this->resolveCollege();
        $this->authorize('manageCourses', $college);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'level' => 'required|in:certificate,diploma,bachelor,master,phd',
            'description' => 'nullable|string',
            'duration' => 'required|string',
            'tuition_fee' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'intake_start' => 'nullable|date',
            'intake_end' => 'nullable|date',
            'available_seats' => 'nullable|integer|min:0',
        ]);

        Course::create(array_merge($validated, [
            'college_id' => $college->id,
        ]));

        return redirect()->route('college.courses')
            ->with('success', 'Course created successfully');
    }

    /**
     * Show edit form for a course
     */
    public function editCourse($id)
    {
        $college = $this->resolveCollege();
        $this->authorize('manageCourses', $college);

        $course = Course::where('college_id', $college->id)->findOrFail($id);

        return view('college.edit-course', compact('course'));
    }

    /**
     * Update an existing course
     */
    public function updateCourse(Request $request, $id)
    {
        $college = $this->resolveCollege();
        $this->authorize('manageCourses', $college);

        $course = Course::where('college_id', $college->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'level' => 'required|in:certificate,diploma,bachelor,master,phd',
            'description' => 'nullable|string',
            'duration' => 'required|string',
            'tuition_fee' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'intake_start' => 'nullable|date',
            'intake_end' => 'nullable|date',
            'available_seats' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $course->update($validated);

        return redirect()->route('college.courses')
            ->with('success', 'Course "' . $course->name . '" updated successfully');
    }

    /**
     * Delete a course (soft delete)
     */
    public function deleteCourse($id)
    {
        $college = $this->resolveCollege();
        $this->authorize('manageCourses', $college);

        $course = Course::where('college_id', $college->id)->findOrFail($id);

        // Prevent deletion if course has active applications
        $activeApps = $course->applications()
            ->whereNotIn('status', ['rejected', 'registered'])
            ->count();

        if ($activeApps > 0) {
            return redirect()->route('college.courses')
                ->with('error', 'Cannot delete "' . $course->name . '" — it has ' . $activeApps . ' active application(s). Deactivate it instead.');
        }

        $courseName = $course->name;
        $course->delete();

        return redirect()->route('college.courses')
            ->with('success', 'Course "' . $courseName . '" deleted successfully');
    }

    /**
     * Toggle course active/inactive status
     */
    public function toggleCourseStatus($id)
    {
        $college = $this->resolveCollege();
        $this->authorize('manageCourses', $college);

        $course = Course::where('college_id', $college->id)->findOrFail($id);
        $course->is_active = !$course->is_active;
        $course->save();

        $status = $course->is_active ? 'activated' : 'deactivated';

        return redirect()->route('college.courses')
            ->with('success', 'Course "' . $course->name . '" ' . $status . ' successfully');
    }

    // ─────────────────────────────────────────────
    // COMMISSION MANAGEMENT
    // ─────────────────────────────────────────────

    /**
     * View commission structures and manage them
     */
    public function commissions()
    {
        $college = $this->resolveCollege();
        $structures = $this->commissionService->getCollegeStructures($college->id);
        $courses = $college->courses()->where('is_active', true)->orderBy('name')->get();
        $stats = $this->commissionService->getCollegeStats($college->id);

        return view('college.commissions', compact('structures', 'courses', 'stats', 'college'));
    }

    /**
     * Create or update a commission structure
     */
    public function saveCommissionStructure(Request $request)
    {
        $college = $this->resolveCollege();

        $validated = $request->validate([
            'course_id' => 'nullable|exists:courses,id',
            'type' => 'required|in:percentage,flat',
            'value' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'description' => 'nullable|string|max:255',
        ]);

        // If course_id provided, verify it belongs to this college
        if (!empty($validated['course_id'])) {
            $course = Course::where('id', $validated['course_id'])
                ->where('college_id', $college->id)
                ->firstOrFail();
        }

        // Validate percentage is within 0-100
        if ($validated['type'] === 'percentage' && $validated['value'] > 100) {
            return redirect()->back()->with('error', 'Percentage value cannot exceed 100%.');
        }

        try {
            $this->commissionService->setCommissionStructure($college->id, $validated);
            return redirect()->route('college.commissions')
                ->with('success', 'Commission structure saved successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete a commission structure
     */
    public function deleteCommissionStructure($id)
    {
        $college = $this->resolveCollege();
        $this->commissionService->deleteCommissionStructure($id, $college->id);

        return redirect()->route('college.commissions')
            ->with('success', 'Commission structure deleted.');
    }

    /**
     * View commission payments (payable to consultancies)
     */
    public function commissionPayments(Request $request)
    {
        $college = $this->resolveCollege();
        $status = $request->query('status');
        $payments = $this->commissionService->getCollegePayments($college->id, $status);
        $stats = $this->commissionService->getCollegeStats($college->id);

        return view('college.commission-payments', compact('payments', 'stats', 'status', 'college'));
    }

    /**
     * Approve a pending commission payment
     */
    public function approveCommissionPayment(Request $request, $id)
    {
        $college = $this->resolveCollege();
        $notes = $request->input('notes');

        $this->commissionService->approvePayment($id, $college->id, $notes);

        return redirect()->back()->with('success', 'Commission payment approved.');
    }

    /**
     * Mark a commission payment as paid
     */
    public function markCommissionPaid(Request $request, $id)
    {
        $college = $this->resolveCollege();

        $validated = $request->validate([
            'payment_reference' => 'nullable|string|max:255',
            'payment_method' => 'required|in:bank_transfer,cheque,cash,online',
            'paid_at' => 'nullable|date',
            'college_notes' => 'nullable|string|max:500',
        ]);

        $this->commissionService->markAsPaid($id, $college->id, $validated);

        return redirect()->back()->with('success', 'Commission marked as paid.');
    }

    // ─────────────────────────────────────────────
    // PROFILE SETTINGS
    // ─────────────────────────────────────────────

    /**
     * Show college profile settings page
     */
    public function profileSettings()
    {
        $college = $this->resolveCollege();

        return view('college.profile-settings', compact('college'));
    }

    /**
     * Update college basic profile information
     */
    public function updateProfile(Request $request)
    {
        $college = $this->resolveCollege();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:colleges,slug,' . $college->id],
            'description' => 'nullable|string|max:5000',
            'email' => 'required|email|unique:colleges,email,' . $college->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'website' => 'nullable|url|max:255',
            'established_year' => 'nullable|string|max:10',
            'affiliation' => 'nullable|string|max:255',
            'college_type' => 'nullable|string|max:100',
            'facilities' => 'nullable|string',
        ], [
            'slug.regex' => 'The slug must contain only lowercase letters, numbers, and hyphens.',
            'slug.unique' => 'This slug is already taken by another college.',
        ]);

        // Parse facilities from comma-separated string to array
        if (!empty($validated['facilities'])) {
            $validated['facilities'] = array_map('trim', explode(',', $validated['facilities']));
        } else {
            $validated['facilities'] = [];
        }

        $college->update($validated);

        return redirect()->route('college.profile')
            ->with('success', 'College profile updated successfully.');
    }

    /**
     * Update college logo
     */
    public function updateLogo(Request $request)
    {
        $college = $this->resolveCollege();

        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // Delete old logo
        if ($college->logo && Storage::disk('public')->exists($college->logo)) {
            Storage::disk('public')->delete($college->logo);
        }

        $path = $request->file('logo')->store('colleges/logos', 'public');
        $college->update(['logo' => $path]);

        return redirect()->route('college.profile')
            ->with('success', 'Logo updated successfully.');
    }

    /**
     * Update college thumbnail photo
     */
    public function updateThumbnail(Request $request)
    {
        $college = $this->resolveCollege();

        $request->validate([
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Delete old thumbnail
        if ($college->thumbnail && Storage::disk('public')->exists($college->thumbnail)) {
            Storage::disk('public')->delete($college->thumbnail);
        }

        $path = $request->file('thumbnail')->store('colleges/thumbnails', 'public');
        $college->update(['thumbnail' => $path]);

        return redirect()->route('college.profile')
            ->with('success', 'Thumbnail photo updated successfully.');
    }

    /**
     * Add a YouTube video URL
     */
    public function addYoutubeVideo(Request $request)
    {
        $college = $this->resolveCollege();

        $request->validate([
            'youtube_url' => ['required', 'url', 'regex:/^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+$/i'],
            'video_title' => 'nullable|string|max:255',
        ]);

        $videos = $college->youtube_videos ?? [];
        $videos[] = [
            'url' => $request->youtube_url,
            'title' => $request->video_title ?? 'Untitled Video',
            'added_at' => now()->toDateTimeString(),
        ];

        $college->update(['youtube_videos' => $videos]);

        return redirect()->route('college.profile')
            ->with('success', 'YouTube video added successfully.');
    }

    /**
     * Remove a YouTube video
     */
    public function removeYoutubeVideo($index)
    {
        $college = $this->resolveCollege();

        $videos = $college->youtube_videos ?? [];
        if (isset($videos[$index])) {
            array_splice($videos, $index, 1);
            $college->update(['youtube_videos' => $videos]);
        }

        return redirect()->route('college.profile')
            ->with('success', 'YouTube video removed.');
    }

    /**
     * Upload a college document
     */
    public function uploadDocument(Request $request)
    {
        $college = $this->resolveCollege();

        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'document_title' => 'required|string|max:255',
            'document_type' => 'nullable|string|max:100',
        ]);

        $path = $request->file('document')->store('colleges/documents', 'public');

        $documents = $college->documents ?? [];
        $documents[] = [
            'path' => $path,
            'title' => $request->document_title,
            'type' => $request->document_type ?? 'General',
            'original_name' => $request->file('document')->getClientOriginalName(),
            'size' => $request->file('document')->getSize(),
            'uploaded_at' => now()->toDateTimeString(),
        ];

        $college->update(['documents' => $documents]);

        return redirect()->route('college.profile')
            ->with('success', 'Document uploaded successfully.');
    }

    /**
     * Remove a college document
     */
    public function removeDocument($index)
    {
        $college = $this->resolveCollege();

        $documents = $college->documents ?? [];
        if (isset($documents[$index])) {
            // Delete file from storage
            if (Storage::disk('public')->exists($documents[$index]['path'])) {
                Storage::disk('public')->delete($documents[$index]['path']);
            }
            array_splice($documents, $index, 1);
            $college->update(['documents' => $documents]);
        }

        return redirect()->route('college.profile')
            ->with('success', 'Document removed.');
    }
}
