<?php

namespace App\Services;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\CommissionPayment;
use App\Models\CommissionStructure;
use Illuminate\Support\Facades\DB;
use Exception;

/**
 * CommissionService
 * 
 * Handles commission structure management (college side) and
 * commission payment tracking (both college and consultancy sides).
 */
class CommissionService
{
    // ─────────────────────────────────────────────
    // COMMISSION STRUCTURE MANAGEMENT (College)
    // ─────────────────────────────────────────────

    /**
     * Create or update a commission structure for a college
     */
    public function setCommissionStructure(int $collegeId, array $data): CommissionStructure
    {
        $courseId = $data['course_id'] ?? null;

        // Enforce minimum commission (from settings or config)
        $minSetting = \App\Models\Setting::getValue('commission_minimum');
        if ($minSetting) {
            $min = json_decode($minSetting, true);
            // Handle old single-type format
            if (isset($min['type'])) {
                $min = [
                    'percentage' => $min['type'] === 'percentage' ? $min['value'] : 0,
                    'flat' => $min['type'] === 'flat' ? $min['value'] : 0,
                    'currency' => $min['currency'] ?? 'NPR',
                ];
            }
        } else {
            $min = config('commission.minimum');
        }
        $type = $data['type'];
        $value = $data['value'];
        if ($type === 'percentage' && $min['percentage'] > 0 && $value < $min['percentage']) {
            throw new Exception('Commission percentage cannot be less than the minimum allowed: ' . $min['percentage'] . '%');
        }
        if ($type === 'flat' && $min['flat'] > 0 && $value < $min['flat']) {
            throw new Exception('Commission flat amount cannot be less than the minimum allowed: ' . ($min['currency'] ?? 'NPR') . ' ' . number_format($min['flat']));
        }

        $structure = CommissionStructure::updateOrCreate(
            [
                'college_id' => $collegeId,
                'course_id' => $courseId,
            ],
            [
                'type' => $type,
                'value' => $value,
                'currency' => $data['currency'] ?? 'NPR',
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]
        );

        AuditLog::logAction('commission_structure.updated', $structure, [], [
            'college_id' => $collegeId,
            'course_id' => $courseId,
            'type' => $type,
            'value' => $value,
        ]);

        return $structure;
    }

    /**
     * Delete a commission structure
     */
    public function deleteCommissionStructure(int $structureId, int $collegeId): void
    {
        $structure = CommissionStructure::where('id', $structureId)
            ->where('college_id', $collegeId)
            ->firstOrFail();

        AuditLog::logAction('commission_structure.deleted', $structure);
        $structure->delete();
    }

    /**
     * Get all commission structures for a college
     */
    public function getCollegeStructures(int $collegeId)
    {
        return CommissionStructure::where('college_id', $collegeId)
            ->with('course')
            ->orderByRaw('course_id IS NULL DESC')  // Default first
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Resolve the applicable commission structure for a given course at a college
     * Returns course-specific structure if exists, otherwise the default
     */
    public function resolveStructure(int $collegeId, int $courseId): ?CommissionStructure
    {
        // Try course-specific first
        $structure = CommissionStructure::where('college_id', $collegeId)
            ->where('course_id', $courseId)
            ->where('is_active', true)
            ->first();

        if ($structure) {
            return $structure;
        }

        // Fall back to college default
        return CommissionStructure::where('college_id', $collegeId)
            ->whereNull('course_id')
            ->where('is_active', true)
            ->first();
    }

    // ─────────────────────────────────────────────
    // COMMISSION PAYMENT MANAGEMENT
    // ─────────────────────────────────────────────

    /**
     * Generate a commission payment for an application
     * Called when application status changes to 'fees_paid' or 'registered'
     */
    public function generateCommissionPayment(Application $application): ?CommissionPayment
    {
        // Don't create duplicate payment
        $existing = CommissionPayment::where('application_id', $application->id)->first();
        if ($existing) {
            return $existing;
        }

        // Resolve commission structure
        $structure = $this->resolveStructure($application->college_id, $application->course_id);
        if (!$structure) {
            return null; // No commission structure defined
        }

        $tuitionFee = $application->course->tuition_fee ?? 0;
        $commissionAmount = $structure->calculateCommission($tuitionFee);

        if ($commissionAmount <= 0) {
            return null;
        }

        DB::beginTransaction();
        try {
            $payment = CommissionPayment::create([
                'application_id' => $application->id,
                'college_id' => $application->college_id,
                'consultancy_id' => $application->consultancy_id,
                'commission_structure_id' => $structure->id,
                'tuition_fee' => $tuitionFee,
                'commission_type' => $structure->type,
                'commission_rate' => $structure->value,
                'commission_amount' => $commissionAmount,
                'currency' => $structure->currency,
                'status' => 'pending',
            ]);

            AuditLog::logAction('commission_payment.generated', $payment, [], [
                'application_id' => $application->id,
                'amount' => $commissionAmount,
                'consultancy_id' => $application->consultancy_id,
            ]);

            DB::commit();
            return $payment;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Approve a pending commission payment (College action)
     */
    public function approvePayment(int $paymentId, int $collegeId, ?string $notes = null): CommissionPayment
    {
        $payment = CommissionPayment::where('id', $paymentId)
            ->where('college_id', $collegeId)
            ->where('status', 'pending')
            ->firstOrFail();

        $payment->update([
            'status' => 'approved',
            'college_notes' => $notes,
        ]);

        AuditLog::logAction('commission_payment.approved', $payment);

        return $payment;
    }

    /**
     * Mark a commission payment as paid (College action)
     */
    public function markAsPaid(int $paymentId, int $collegeId, array $data): CommissionPayment
    {
        $payment = CommissionPayment::where('id', $paymentId)
            ->where('college_id', $collegeId)
            ->whereIn('status', ['pending', 'approved'])
            ->firstOrFail();

        $payment->update([
            'status' => 'paid',
            'payment_reference' => $data['payment_reference'] ?? null,
            'payment_method' => $data['payment_method'] ?? null,
            'paid_at' => $data['paid_at'] ?? now(),
            'paid_by' => auth()->id(),
            'college_notes' => $data['college_notes'] ?? $payment->college_notes,
        ]);

        AuditLog::logAction('commission_payment.paid', $payment, [], [
            'amount' => $payment->commission_amount,
            'payment_reference' => $payment->payment_reference,
        ]);

        return $payment;
    }

    /**
     * Dispute a commission payment (Consultancy action)
     */
    public function disputePayment(int $paymentId, int $consultancyId, string $reason): CommissionPayment
    {
        $payment = CommissionPayment::where('id', $paymentId)
            ->where('consultancy_id', $consultancyId)
            ->whereIn('status', ['pending', 'approved'])
            ->firstOrFail();

        $payment->update([
            'status' => 'disputed',
            'consultancy_notes' => $reason,
        ]);

        AuditLog::logAction('commission_payment.disputed', $payment, [], [
            'reason' => $reason,
        ]);

        return $payment;
    }

    // ─────────────────────────────────────────────
    // STATISTICS & QUERIES
    // ─────────────────────────────────────────────

    /**
     * Get commission statistics for a college
     */
    public function getCollegeStats(int $collegeId): array
    {
        $payments = CommissionPayment::where('college_id', $collegeId);

        return [
            'total_owed' => (clone $payments)->whereIn('status', ['pending', 'approved'])->sum('commission_amount'),
            'total_paid' => (clone $payments)->where('status', 'paid')->sum('commission_amount'),
            'total_disputed' => (clone $payments)->where('status', 'disputed')->sum('commission_amount'),
            'pending_count' => (clone $payments)->where('status', 'pending')->count(),
            'approved_count' => (clone $payments)->where('status', 'approved')->count(),
            'paid_count' => (clone $payments)->where('status', 'paid')->count(),
            'disputed_count' => (clone $payments)->where('status', 'disputed')->count(),
            'total_count' => (clone $payments)->count(),
        ];
    }

    /**
     * Get commission statistics for a consultancy
     */
    public function getConsultancyStats(int $consultancyId): array
    {
        $payments = CommissionPayment::where('consultancy_id', $consultancyId);

        return [
            'total_earned' => (clone $payments)->where('status', 'paid')->sum('commission_amount'),
            'total_pending' => (clone $payments)->whereIn('status', ['pending', 'approved'])->sum('commission_amount'),
            'total_disputed' => (clone $payments)->where('status', 'disputed')->sum('commission_amount'),
            'pending_count' => (clone $payments)->where('status', 'pending')->count(),
            'approved_count' => (clone $payments)->where('status', 'approved')->count(),
            'paid_count' => (clone $payments)->where('status', 'paid')->count(),
            'disputed_count' => (clone $payments)->where('status', 'disputed')->count(),
            'total_count' => (clone $payments)->count(),
        ];
    }

    /**
     * Get college commission payments with filters
     */
    public function getCollegePayments(int $collegeId, ?string $status = null)
    {
        $query = CommissionPayment::where('college_id', $collegeId)
            ->with(['application.student.user', 'application.course', 'consultancy', 'paidByUser']);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get consultancy commission payments with filters
     */
    public function getConsultancyPayments(int $consultancyId, ?string $status = null)
    {
        $query = CommissionPayment::where('consultancy_id', $consultancyId)
            ->with(['application.student.user', 'application.course', 'college', 'paidByUser']);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}
