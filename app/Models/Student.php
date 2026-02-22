<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'country',
        'passport_number',
        'academic_history',
        'profile_status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'academic_history' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documents()
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function consultancyLinks()
    {
        return $this->hasMany(ConsultancyStudentLink::class);
    }

    public function activeConsultancy()
    {
        return $this->hasOne(ConsultancyStudentLink::class)
            ->where('status', 'accepted')
            ->latest();
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // Helper methods
    public function hasActiveConsultancy(): bool
    {
        return $this->activeConsultancy()->exists();
    }

    public function isProfileComplete(): bool
    {
        return $this->profile_status === 'complete' || $this->profile_status === 'verified';
    }
}
