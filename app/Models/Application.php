<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * CRITICAL MODEL: Enforces consultancy-mediated application submission
 * 
 * The consultancy_id field is REQUIRED (NOT NULL in migration)
 * This ensures students CANNOT apply directly without a consultancy
 */
class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'consultancy_id',        // REQUIRED FIELD - enforces business rule
        'college_id',
        'course_id',
        'application_number',
        'status',
        'submitted_by',          // Consultancy staff user ID
        'submitted_at',
        'cover_letter',
        'consultancy_remarks',
        'college_remarks',
        'decision_made_at',
        'decided_by',
        'offer_letter_path',
        'offer_valid_until',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'decision_made_at' => 'datetime',
        'offer_valid_until' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        // Auto-generate application number
        static::creating(function ($application) {
            if (empty($application->application_number)) {
                $application->application_number = 'APP-' . strtoupper(uniqid());
            }
        });

        // Log status changes
        static::updated(function ($application) {
            if ($application->isDirty('status')) {
                ApplicationStatusLog::create([
                    'application_id' => $application->id,
                    'old_status' => $application->getOriginal('status'),
                    'new_status' => $application->status,
                    'changed_by' => auth()->id(),
                ]);
            }
        });
    }

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function consultancy()
    {
        return $this->belongsTo(Consultancy::class);
    }

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function decidedBy()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function statusLogs()
    {
        return $this->hasMany(ApplicationStatusLog::class)->orderBy('changed_at', 'desc');
    }

    public function documents()
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function commissionPayment()
    {
        return $this->hasOne(CommissionPayment::class);
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }

    // Helper methods
    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }

    public function isUnderReview(): bool
    {
        return $this->status === 'under_review';
    }

    public function isOfferIssued(): bool
    {
        return $this->status === 'offer_issued';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function canBeEditedBy(User $user): bool
    {
        // Only consultancy that submitted can edit (before college reviews)
        return $user->isConsultancy() 
            && $this->consultancy_id === $user->consultancy->id
            && in_array($this->status, ['submitted']);
    }
}
