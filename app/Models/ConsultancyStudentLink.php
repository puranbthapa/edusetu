<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * CRITICAL MODEL: Enforces student-consultancy relationship
 * 
 * Students MUST have an accepted link before applications can be submitted
 */
class ConsultancyStudentLink extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'consultancy_id',
        'status',
        'requested_at',
        'responded_at',
        'responded_by',
        'student_message',
        'consultancy_notes',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function consultancy()
    {
        return $this->belongsTo(Consultancy::class);
    }

    public function respondedBy()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    // Scopes
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Helper methods
    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
