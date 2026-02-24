<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ConsultancyStudentLink;
use App\Models\Student;
use App\Models\AuditLog;
use App\Services\CommissionService;
use Illuminate\Support\Facades\DB;
use Exception;

/**
 * ApplicationService
 * 
 * CRITICAL: Enforces the business rule that applications can ONLY be submitted
 * by verified consultancies, never by students directly.
 */
class ApplicationService
{
    /**
     * Submit application on behalf of a student
     * 
     * This is the ONLY way to create an application.
     * Students cannot call this - only consultancies can.
     */
    public function submitApplication(array $data, int $consultancyId, int $submittedBy): Application
    {
        // Validate that consultancy has accepted this student
        $link = ConsultancyStudentLink::where('student_id', $data['student_id'])
            ->where('consultancy_id', $consultancyId)
            ->where('status', 'accepted')
            ->first();

        if (!$link) {
            throw new Exception('Consultancy does not have an active relationship with this student.');
        }

        // Check if student profile is complete
        $student = Student::find($data['student_id']);
        if (!$student->isProfileComplete()) {
            throw new Exception('Student profile must be complete before submitting applications.');
        }

        // Check for duplicate application
        $existing = Application::where('student_id', $data['student_id'])
            ->where('course_id', $data['course_id'])
            ->where('consultancy_id', $consultancyId)
            ->whereNotIn('status', ['rejected'])
            ->first();

        if ($existing) {
            throw new Exception('An application for this course already exists.');
        }

        DB::beginTransaction();
        try {
            $application = Application::create([
                'student_id' => $data['student_id'],
                'consultancy_id' => $consultancyId,
                'college_id' => $data['college_id'],
                'course_id' => $data['course_id'],
                'submitted_by' => $submittedBy,
                'cover_letter' => $data['cover_letter'] ?? null,
                'consultancy_remarks' => $data['consultancy_remarks'] ?? null,
                'status' => 'submitted',
            ]);

            // Log the action
            AuditLog::logAction('application.submitted', $application, [], [
                'consultancy_id' => $consultancyId,
                'student_id' => $data['student_id'],
            ]);

            DB::commit();
            return $application;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update application status (College or Admin only)
     */
    public function updateStatus(Application $application, string $newStatus, ?string $notes = null, ?int $userId = null): Application
    {
        $oldStatus = $application->status;
        
        DB::beginTransaction();
        try {
            $application->update([
                'status' => $newStatus,
                'decision_made_at' => now(),
                'decided_by' => $userId ?? auth()->id(),
            ]);

            if ($notes) {
                $application->college_remarks = $notes;
                $application->save();
            }

            AuditLog::logAction('application.status_updated', $application, 
                ['status' => $oldStatus], 
                ['status' => $newStatus]
            );

            // Auto-generate commission payment when reaching qualifying status
            if (in_array($newStatus, ['fees_paid', 'registered']) && !in_array($oldStatus, ['fees_paid', 'registered'])) {
                $commissionService = app(CommissionService::class);
                $commissionService->generateCommissionPayment($application->fresh()->load('course'));
            }

            DB::commit();
            return $application->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get applications for a consultancy
     */
    public function getConsultancyApplications(int $consultancyId, ?string $status = null)
    {
        $query = Application::where('consultancy_id', $consultancyId)
            ->with(['student.user', 'college', 'course', 'statusLogs']);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->latest()->get();
    }

    /**
     * Get applications for a college
     */
    public function getCollegeApplications(int $collegeId, ?string $status = null)
    {
        $query = Application::where('college_id', $collegeId)
            ->with(['student.user', 'consultancy', 'course', 'statusLogs']);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->latest()->get();
    }

    /**
     * Get application statistics for dashboard
     */
    public function getStatistics(int $entityId, string $entityType): array
    {
        $query = Application::query();

        if ($entityType === 'consultancy') {
            $query->where('consultancy_id', $entityId);
        } elseif ($entityType === 'college') {
            $query->where('college_id', $entityId);
        }

        return [
            'total' => $query->count(),
            'submitted' => $query->clone()->where('status', 'submitted')->count(),
            'under_review' => $query->clone()->where('status', 'under_review')->count(),
            'offer_issued' => $query->clone()->where('status', 'offer_issued')->count(),
            'rejected' => $query->clone()->where('status', 'rejected')->count(),
        ];
    }
}
