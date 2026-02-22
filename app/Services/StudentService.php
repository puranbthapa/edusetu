<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Exception;

/**
 * StudentService
 * 
 * Handles student profile and document management
 */
class StudentService
{
    /**
     * Update student profile
     */
    public function updateProfile(int $studentId, array $data): Student
    {
        $student = Student::findOrFail($studentId);

        DB::beginTransaction();
        try {
            $student->update($data);

            // Auto-update profile status if all required fields are filled
            if ($this->isProfileComplete($student)) {
                $student->update(['profile_status' => 'complete']);
            }

            DB::commit();
            return $student->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Upload student document
     */
    public function uploadDocument(int $studentId, UploadedFile $file, string $documentType): StudentDocument
    {
        $student = Student::findOrFail($studentId);

        DB::beginTransaction();
        try {
            // Store file in private storage
            $path = $file->store('student_documents/' . $studentId, 'private');

            $document = StudentDocument::create([
                'student_id' => $studentId,
                'document_type' => $documentType,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getMimeType(),
                'file_size' => round($file->getSize() / 1024), // Convert to KB
            ]);

            DB::commit();
            return $document;
        } catch (Exception $e) {
            DB::rollBack();
            // Clean up uploaded file if database operation fails
            if (isset($path)) {
                Storage::disk('private')->delete($path);
            }
            throw $e;
        }
    }

    /**
     * Delete student document
     */
    public function deleteDocument(int $documentId, int $studentId): bool
    {
        $document = StudentDocument::where('id', $documentId)
            ->where('student_id', $studentId)
            ->firstOrFail();

        DB::beginTransaction();
        try {
            // Delete file from storage
            Storage::disk('private')->delete($document->file_path);

            // Delete database record
            $document->delete();

            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Add academic history entry
     */
    public function addAcademicHistory(int $studentId, array $entry): Student
    {
        $student = Student::findOrFail($studentId);

        $history = $student->academic_history ?? [];
        $history[] = array_merge($entry, ['id' => uniqid()]);

        $student->update(['academic_history' => $history]);

        return $student->fresh();
    }

    /**
     * Get student's consultancy status
     */
    public function getConsultancyStatus(int $studentId): ?array
    {
        $student = Student::with('activeConsultancy.consultancy')->findOrFail($studentId);

        if (!$student->activeConsultancy) {
            return null;
        }

        return [
            'consultancy' => $student->activeConsultancy->consultancy,
            'linked_at' => $student->activeConsultancy->responded_at,
            'status' => 'active',
        ];
    }

    /**
     * Get student statistics for dashboard
     */
    public function getStatistics(int $studentId): array
    {
        $student = Student::with(['applications', 'documents', 'activeConsultancy'])->findOrFail($studentId);

        return [
            'profile_completion' => $this->calculateProfileCompletion($student),
            'total_applications' => $student->applications()->count(),
            'documents_uploaded' => $student->documents()->count(),
            'has_consultancy' => $student->activeConsultancy !== null,
            'applications_by_status' => [
                'submitted' => $student->applications()->where('status', 'submitted')->count(),
                'under_review' => $student->applications()->where('status', 'under_review')->count(),
                'offer_issued' => $student->applications()->where('status', 'offer_issued')->count(),
                'rejected' => $student->applications()->where('status', 'rejected')->count(),
            ],
        ];
    }

    /**
     * Check if profile is complete
     */
    private function isProfileComplete(Student $student): bool
    {
        $required = [
            'phone',
            'date_of_birth',
            'gender',
            'address',
            'city',
        ];

        foreach ($required as $field) {
            if (empty($student->$field)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Calculate profile completion percentage
     */
    private function calculateProfileCompletion(Student $student): int
    {
        $fields = [
            'phone', 'date_of_birth', 'gender', 'address', 
            'city', 'passport_number', 'academic_history'
        ];

        $completed = 0;
        foreach ($fields as $field) {
            if (!empty($student->$field)) {
                $completed++;
            }
        }

        return round(($completed / count($fields)) * 100);
    }
}
