<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * CommissionStructure: Defines how a college compensates consultancies
 * 
 * - If course_id is NULL → default commission for ALL courses at this college
 * - If course_id is set → override commission for that specific course
 * - Type can be 'percentage' (of tuition fee) or 'flat' (fixed amount)
 */
class CommissionStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'college_id',
        'course_id',
        'type',
        'value',
        'currency',
        'description',
        'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function payments()
    {
        return $this->hasMany(CommissionPayment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->whereNull('course_id');
    }

    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    /**
     * Calculate commission amount for a given tuition fee
     */
    public function calculateCommission(float $tuitionFee): float
    {
        if ($this->type === 'percentage') {
            return round(($this->value / 100) * $tuitionFee, 2);
        }

        return (float) $this->value;
    }

    /**
     * Get human-readable commission label
     */
    public function getDisplayLabel(): string
    {
        if ($this->type === 'percentage') {
            return $this->value . '%';
        }

        return $this->currency . ' ' . number_format($this->value);
    }
}
