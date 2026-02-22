<?php

namespace App\Http\Controllers;

use App\Services\ApplicationService;
use App\Models\College;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollegeController extends Controller
{
    protected $applicationService;

    public function __construct(ApplicationService $applicationService)
    {
        $this->middleware('auth');
        $this->applicationService = $applicationService;
    }

    /**
     * Display college dashboard
     */
    public function dashboard()
    {
        $college = Auth::user()->college;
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
        $college = Auth::user()->college;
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
        $college = Auth::user()->college;
        $this->authorize('manageCourses', $college);

        $courses = $college->courses()->latest()->get();

        return view('college.courses', compact('courses'));
    }

    /**
     * Create course
     */
    public function createCourse(Request $request)
    {
        $college = Auth::user()->college;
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
        $college = Auth::user()->college;
        $this->authorize('manageCourses', $college);

        $course = Course::where('college_id', $college->id)->findOrFail($id);

        return view('college.edit-course', compact('course'));
    }

    /**
     * Update an existing course
     */
    public function updateCourse(Request $request, $id)
    {
        $college = Auth::user()->college;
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
        $college = Auth::user()->college;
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
        $college = Auth::user()->college;
        $this->authorize('manageCourses', $college);

        $course = Course::where('college_id', $college->id)->findOrFail($id);
        $course->is_active = !$course->is_active;
        $course->save();

        $status = $course->is_active ? 'activated' : 'deactivated';

        return redirect()->route('college.courses')
            ->with('success', 'Course "' . $course->name . '" ' . $status . ' successfully');
    }
}
