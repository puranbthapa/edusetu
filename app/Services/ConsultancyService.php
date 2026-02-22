<?php

namespace App\Services;

use App\Models\Consultancy;
use App\Models\ConsultancyStudentLink;
use App\Models\Student;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Exception;

/**
 * ConsultancyService
 * 
 * Handles consultancy operations including student management
 */
class ConsultancyService
{
    /**
     * Handle student request to join consultancy
     */
    public function requestStudentLink(int $studentId, int $consultancyId, ?string $message = null): ConsultancyStudentLink
    {
        // Check if consultancy is verified
        $consultancy = Consultancy::findOrFail($consultancyId);
        if (!$consultancy->isVerified()) {
            throw new Exception('This consultancy is not verified yet.');
        }

        // Check for existing active or pending link
        $existing = ConsultancyStudentLink::where('student_id', $studentId)
            ->where('consultancy_id', $consultancyId)
            ->whereIn('status', ['pending', 'accepted'])
            ->first();

        if ($existing) {
            throw new Exception('You already have a ' . $existing->status . ' request with this consultancy.');
        }

        DB::beginTransaction();
        try {
            $link = ConsultancyStudentLink::create([
                'student_id' => $studentId,
                'consultancy_id' => $consultancyId,
                'status' => 'pending',
                'student_message' => $message,
            ]);

            AuditLog::logAction('consultancy.student_requested', $link);

            DB::commit();
            return $link;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Consultancy accepts or rejects student request
     */
    public function respondToStudentRequest(
        int $linkId, 
        string $status, 
        int $respondedBy, 
        ?string $notes = null
    ): ConsultancyStudentLink {
        if (!in_array($status, ['accepted', 'rejected'])) {
            throw new Exception('Invalid status. Must be accepted or rejected.');
        }

        $link = ConsultancyStudentLink::findOrFail($linkId);
        
        if ($link->status !== 'pending') {
            throw new Exception('This request has already been responded to.');
        }

        DB::beginTransaction();
        try {
            $link->update([
                'status' => $status,
                'responded_at' => now(),
                'responded_by' => $respondedBy,
                'consultancy_notes' => $notes,
            ]);

            AuditLog::logAction('consultancy.student_' . $status, $link);

            DB::commit();
            return $link->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get consultancy's accepted students
     */
    public function getAcceptedStudents(int $consultancyId)
    {
        return ConsultancyStudentLink::where('consultancy_id', $consultancyId)
            ->where('status', 'accepted')
            ->with(['student.user', 'student.documents'])
            ->latest()
            ->get();
    }

    /**
     * Get pending student requests
     */
    public function getPendingRequests(int $consultancyId)
    {
        return ConsultancyStudentLink::where('consultancy_id', $consultancyId)
            ->where('status', 'pending')
            ->with(['student.user', 'student.documents'])
            ->latest()
            ->get();
    }

    /**
     * Get consultancy statistics for dashboard
     */
    public function getStatistics(int $consultancyId): array
    {
        $consultancy = Consultancy::with(['applications', 'studentLinks'])->findOrFail($consultancyId);

        return [
            'total_students' => $consultancy->studentLinks()->where('status', 'accepted')->count(),
            'pending_requests' => $consultancy->studentLinks()->where('status', 'pending')->count(),
            'total_applications' => $consultancy->applications()->count(),
            'applications_under_review' => $consultancy->applications()->where('status', 'under_review')->count(),
            'offers_received' => $consultancy->applications()->where('status', 'offer_issued')->count(),
        ];
    }

    /**
     * Validate consultancy can submit application
     */
    public function canSubmitApplication(int $consultancyId, int $studentId): bool
    {
        $consultancy = Consultancy::findOrFail($consultancyId);
        
        if (!$consultancy->isVerified()) {
            return false;
        }

        $link = ConsultancyStudentLink::where('consultancy_id', $consultancyId)
            ->where('student_id', $studentId)
            ->where('status', 'accepted')
            ->exists();

        return $link;
    }
}
