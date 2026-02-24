<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Consultancy extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'company_name',
        'slug',
        'registration_number',
        'phone',
        'email',
        'address',
        'city',
        'website',
        'logo',
        'thumbnail',
        'services_offered',
        'description',
        'destination_countries',
        'youtube_videos',
        'documents',
        'established_year',
        'verification_status',
        'verified_at',
        'verified_by',
        'rejection_reason',
    ];

    protected $casts = [
        'destination_countries' => 'array',
        'youtube_videos' => 'array',
        'documents' => 'array',
        'verified_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($consultancy) {
            if (empty($consultancy->slug)) {
                $consultancy->slug = Str::slug($consultancy->company_name);
            }
        });
    }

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

    public function commissionPayments()
    {
        return $this->hasMany(CommissionPayment::class);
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
