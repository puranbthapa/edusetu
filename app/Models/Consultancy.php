<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consultancy extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'company_name',
        'registration_number',
        'phone',
        'email',
        'address',
        'city',
        'website',
        'services_offered',
        'destination_countries',
        'verification_status',
        'verified_at',
        'verified_by',
        'rejection_reason',
    ];

    protected $casts = [
        'destination_countries' => 'array',
        'verified_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function staff()
    {
        return $this->hasMany(ConsultancyStaff::class);
    }

    public function studentLinks()
    {
        return $this->hasMany(ConsultancyStudentLink::class);
    }

    public function activeStudents()
    {
        return $this->hasMany(ConsultancyStudentLink::class)
            ->where('status', 'accepted');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Helper methods
    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function isPending(): bool
    {
        return $this->verification_status === 'pending';
    }

    public function isSuspended(): bool
    {
        return $this->verification_status === 'suspended';
    }
}
