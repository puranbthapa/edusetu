<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'college_id',
        'name',
        'code',
        'level',
        'description',
        'duration',
        'tuition_fee',
        'currency',
        'eligibility_criteria',
        'intake_start',
        'intake_end',
        'available_seats',
        'is_active',
    ];

    protected $casts = [
        'tuition_fee' => 'decimal:2',
        'eligibility_criteria' => 'array',
        'intake_start' => 'date',
        'intake_end' => 'date',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function commissionStructure()
    {
        return $this->hasOne(CommissionStructure::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }
}
