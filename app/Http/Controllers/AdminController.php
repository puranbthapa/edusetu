<?php

namespace App\Http\Controllers;

use App\Services\AdminService;
use App\Models\Application;
use App\Models\Consultancy;
use App\Models\ConsultancyStudentLink;
use App\Models\College;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->middleware(['auth', 'can:admin-access']);
        $this->adminService = $adminService;
    }

    /**
     * Display admin dashboard
     */
    public function dashboard()
    {
        $statistics = $this->adminService->getDashboardStatistics();

        // Extended platform stats
        $statistics['total_users'] = User::count();
        $statistics['total_students'] = Student::count();
        $statistics['total_applications'] = Application::count();
        $statistics['total_courses'] = Course::where('is_active', true)->count();
        $statistics['total_consultancies'] = Consultancy::count();
        $statistics['total_colleges'] = College::count();

        // Application pipeline
        $allApps = Application::all();
        $statistics['app_pipeline'] = [
            'submitted' => $allApps->where('status', 'submitted')->count(),
            'under_review' => $allApps->where('status', 'under_review')->count(),
            'documents_requested' => $allApps->where('status', 'documents_requested')->count(),
            'interview_scheduled' => $allApps->where('status', 'interview_scheduled')->count(),
            'offer_issued' => $allApps->where('status', 'offer_issued')->count(),
            'accepted_by_student' => $allApps->where('status', 'accepted_by_student')->count(),
            'fees_paid' => $allApps->where('status', 'fees_paid')->count(),
            'registered' => $allApps->where('status', 'registered')->count(),
            'rejected' => $allApps->where('status', 'rejected')->count(),
        ];

        // Recent applications
        $statistics['recent_applications'] = Application::with(['student.user', 'consultancy', 'college', 'course'])
            ->latest()
            ->take(5)
            ->get();

        // Users by role
        $statistics['users_by_role'] = [
            'admin' => User::where('role', 'admin')->count(),
            'student' => User::where('role', 'student')->count(),
            'consultancy' => User::where('role', 'consultancy')->count(),
            'college' => User::where('role', 'college')->count(),
        ];

        return view('admin.dashboard', compact('statistics'));
    }

    /**
     * Verification queue
     */
    public function verificationQueue(Request $request)
    {
        $type = $request->query('type', 'all');
        $queue = $this->adminService->getVerificationQueue($type);

        return view('admin.verification-queue', compact('queue', 'type'));
    }

    /**
     * Verify consultancy
     */
    public function verifyConsultancy(Request $request, $id)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $this->adminService->verifyConsultancy($id, Auth::id(), $validated['notes'] ?? null);

        return redirect()->back()->with('success', 'Consultancy verified successfully');
    }

    /**
     * Reject consultancy
     */
    public function rejectConsultancy(Request $request, $id)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $this->adminService->rejectConsultancy($id, Auth::id(), $validated['reason']);

        return redirect()->back()->with('success', 'Consultancy rejected');
    }

    /**
     * Verify college
     */
    public function verifyCollege(Request $request, $id)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $this->adminService->verifyCollege($id, Auth::id(), $validated['notes'] ?? null);

        return redirect()->back()->with('success', 'College verified successfully');
    }

    /**
     * Suspend account
     */
    public function suspendAccount(Request $request)
    {
        $validated = $request->validate([
            'entity_type' => 'required|in:consultancy,college',
            'entity_id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        $this->adminService->suspendAccount(
            $validated['entity_type'],
            $validated['entity_id'],
            Auth::id(),
            $validated['reason']
        );

        return redirect()->back()->with('success', 'Account suspended successfully');
    }

    /**
     * Activate account
     */
    public function activateAccount(Request $request)
    {
        $validated = $request->validate([
            'entity_type' => 'required|in:consultancy,college',
            'entity_id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        $this->adminService->activateAccount(
            $validated['entity_type'],
            $validated['entity_id'],
            Auth::id(),
            $validated['reason']
        );

        return redirect()->back()->with('success', 'Account activated successfully');
    }

    /**
     * View audit logs
     */
    public function auditLogs(Request $request)
    {
        $filters = $request->only(['action', 'user_id', 'entity_type', 'date_from', 'date_to']);
        $logs = $this->adminService->getAuditLogs($filters);

        return view('admin.audit-logs', compact('logs', 'filters'));
    }

    /**
     * View all consultancies
     */
    public function consultancies(Request $request)
    {
        $query = Consultancy::with(['user', 'studentLinks', 'applications']);

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('company_name', 'like', "%{$s}%")
                  ->orWhere('city', 'like', "%{$s}%")
                  ->orWhereHas('user', fn($u) => $u->where('email', 'like', "%{$s}%"));
            });
        }

        $consultancies = $query->latest()->get();

        $statusCounts = [
            'all' => Consultancy::count(),
            'verified' => Consultancy::where('verification_status', 'verified')->count(),
            'pending' => Consultancy::where('verification_status', 'pending')->count(),
            'suspended' => Consultancy::where('verification_status', 'suspended')->count(),
            'rejected' => Consultancy::where('verification_status', 'rejected')->count(),
        ];

        return view('admin.consultancies', compact('consultancies', 'statusCounts'));
    }

    /**
     * View consultancy detail
     */
    public function consultancyDetail($id)
    {
        $consultancy = Consultancy::with(['user', 'studentLinks.student.user', 'applications.student.user', 'applications.college', 'applications.course'])
            ->withCount(['studentLinks as accepted_students_count' => fn($q) => $q->where('status', 'accepted'),
                         'studentLinks as pending_requests_count' => fn($q) => $q->where('status', 'pending'),
                         'applications'])
            ->findOrFail($id);

        return view('admin.consultancy-detail', compact('consultancy'));
    }

    /**
     * View all colleges
     */
    public function colleges(Request $request)
    {
        $query = College::with(['user'])->withCount(['courses' => fn($q) => $q->where('is_active', true), 'applications']);

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('city', 'like', "%{$s}%");
            });
        }

        $colleges = $query->latest()->get();

        $statusCounts = [
            'all' => College::count(),
            'verified' => College::where('verification_status', 'verified')->count(),
            'pending' => College::where('verification_status', 'pending')->count(),
            'suspended' => College::where('verification_status', 'suspended')->count(),
        ];

        return view('admin.colleges', compact('colleges', 'statusCounts'));
    }

    /**
     * View college detail
     */
    public function collegeDetail($id)
    {
        $college = College::with(['user', 'courses', 'applications.student.user', 'applications.consultancy', 'applications.course'])
            ->withCount(['courses' => fn($q) => $q->where('is_active', true), 'applications'])
            ->findOrFail($id);

        return view('admin.college-detail', compact('college'));
    }

    /**
     * View all applications across platform
     */
    public function applications(Request $request)
    {
        $query = Application::with(['student.user', 'consultancy', 'college', 'course']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('application_number', 'like', "%{$s}%")
                  ->orWhereHas('student.user', fn($u) => $u->where('name', 'like', "%{$s}%"))
                  ->orWhereHas('college', fn($c) => $c->where('name', 'like', "%{$s}%"))
                  ->orWhereHas('consultancy', fn($c) => $c->where('company_name', 'like', "%{$s}%"));
            });
        }

        $applications = $query->latest()->get();

        $statusCounts = [
            'all' => Application::count(),
            'submitted' => Application::where('status', 'submitted')->count(),
            'under_review' => Application::where('status', 'under_review')->count(),
            'offer_issued' => Application::where('status', 'offer_issued')->count(),
            'rejected' => Application::where('status', 'rejected')->count(),
            'registered' => Application::where('status', 'registered')->count(),
        ];

        return view('admin.applications', compact('applications', 'statusCounts'));
    }

    /**
     * View single application detail
     */
    public function viewApplication($id)
    {
        $application = Application::with(['student.user', 'student.documents', 'consultancy', 'college', 'course', 'statusLogs'])
            ->findOrFail($id);

        return view('admin.view-application', compact('application'));
    }

    /**
     * View all users
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        $users = $query->latest()->get();

        $roleCounts = [
            'all' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'student' => User::where('role', 'student')->count(),
            'consultancy' => User::where('role', 'consultancy')->count(),
            'college' => User::where('role', 'college')->count(),
        ];

        return view('admin.users', compact('users', 'roleCounts'));
    }
}
