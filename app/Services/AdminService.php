<?php

namespace App\Services;

use App\Models\Consultancy;
use App\Models\College;
use App\Models\VerificationRequest;
use App\Models\AdminAction;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Exception;

/**
 * AdminService
 * 
 * Handles admin operations: verification, suspension, audit
 */
class AdminService
{
    /**
     * Verify a consultancy
     */
    public function verifyConsultancy(int $consultancyId, int $adminId, ?string $notes = null): Consultancy
    {
        $consultancy = Consultancy::findOrFail($consultancyId);

        if ($consultancy->isVerified()) {
            throw new Exception('Consultancy is already verified.');
        }

        DB::beginTransaction();
        try {
            $consultancy->update([
                'verification_status' => 'verified',
                'verified_at' => now(),
                'verified_by' => $adminId,
            ]);

            AdminAction::create([
                'admin_id' => $adminId,
                'action_type' => 'verify_consultancy',
                'target_type' => Consultancy::class,
                'target_id' => $consultancyId,
                'reason' => $notes,
            ]);

            AuditLog::logAction('admin.consultancy_verified', $consultancy);

            DB::commit();
            return $consultancy->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reject consultancy verification
     */
    public function rejectConsultancy(int $consultancyId, int $adminId, string $reason): Consultancy
    {
        $consultancy = Consultancy::findOrFail($consultancyId);

        DB::beginTransaction();
        try {
            $consultancy->update([
                'verification_status' => 'rejected',
                'rejection_reason' => $reason,
            ]);

            AdminAction::create([
                'admin_id' => $adminId,
                'action_type' => 'verify_consultancy',
                'target_type' => Consultancy::class,
                'target_id' => $consultancyId,
                'reason' => $reason,
                'details' => ['action' => 'rejected'],
            ]);

            AuditLog::logAction('admin.consultancy_rejected', $consultancy);

            DB::commit();
            return $consultancy->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Verify a college
     */
    public function verifyCollege(int $collegeId, int $adminId, ?string $notes = null): College
    {
        $college = College::findOrFail($collegeId);

        if ($college->isVerified()) {
            throw new Exception('College is already verified.');
        }

        DB::beginTransaction();
        try {
            $college->update([
                'verification_status' => 'verified',
                'verified_at' => now(),
                'verified_by' => $adminId,
            ]);

            AdminAction::create([
                'admin_id' => $adminId,
                'action_type' => 'verify_college',
                'target_type' => College::class,
                'target_id' => $collegeId,
                'reason' => $notes,
            ]);

            AuditLog::logAction('admin.college_verified', $college);

            DB::commit();
            return $college->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Suspend an account (consultancy or college)
     */
    public function suspendAccount(string $entityType, int $entityId, int $adminId, string $reason): void
    {
        $model = $entityType === 'consultancy' ? Consultancy::class : College::class;
        $entity = $model::findOrFail($entityId);

        DB::beginTransaction();
        try {
            $entity->update(['verification_status' => 'suspended']);

            AdminAction::create([
                'admin_id' => $adminId,
                'action_type' => 'suspend_account',
                'target_type' => $model,
                'target_id' => $entityId,
                'reason' => $reason,
            ]);

            AuditLog::logAction('admin.account_suspended', $entity);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Activate a suspended account
     */
    public function activateAccount(string $entityType, int $entityId, int $adminId, string $reason): void
    {
        $model = $entityType === 'consultancy' ? Consultancy::class : College::class;
        $entity = $model::findOrFail($entityId);

        DB::beginTransaction();
        try {
            $entity->update(['verification_status' => 'verified']);

            AdminAction::create([
                'admin_id' => $adminId,
                'action_type' => 'activate_account',
                'target_type' => $model,
                'target_id' => $entityId,
                'reason' => $reason,
            ]);

            AuditLog::logAction('admin.account_activated', $entity);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get verification queue
     */
    public function getVerificationQueue(string $type = 'all')
    {
        $data = [];

        if ($type === 'all' || $type === 'consultancy') {
            $data['consultancies'] = Consultancy::where('verification_status', 'pending')
                ->with('user')
                ->latest()
                ->get();
        }

        if ($type === 'all' || $type === 'college') {
            $data['colleges'] = College::where('verification_status', 'pending')
                ->with('user')
                ->latest()
                ->get();
        }

        return $data;
    }

    /**
     * Get admin dashboard statistics
     */
    public function getDashboardStatistics(): array
    {
        return [
            'pending_verifications' => [
                'consultancies' => Consultancy::where('verification_status', 'pending')->count(),
                'colleges' => College::where('verification_status', 'pending')->count(),
            ],
            'verified' => [
                'consultancies' => Consultancy::where('verification_status', 'verified')->count(),
                'colleges' => College::where('verification_status', 'verified')->count(),
            ],
            'suspended' => [
                'consultancies' => Consultancy::where('verification_status', 'suspended')->count(),
                'colleges' => College::where('verification_status', 'suspended')->count(),
            ],
            'recent_actions' => AdminAction::with('admin')
                ->latest()
                ->limit(10)
                ->get(),
        ];
    }

    /**
     * Get audit logs with filters
     */
    public function getAuditLogs(array $filters = [])
    {
        $query = AuditLog::with('user');

        if (!empty($filters['action'])) {
            $query->where('action', 'like', '%' . $filters['action'] . '%');
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['entity_type'])) {
            $query->where('entity_type', $filters['entity_type']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->paginate(50);
    }
}
