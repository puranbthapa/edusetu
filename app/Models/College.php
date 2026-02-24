<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class College extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'website',
        'logo',
        'thumbnail',
        'facilities',
        'youtube_videos',
        'documents',
        'established_year',
        'affiliation',
        'college_type',
        'verification_status',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'facilities' => 'array',
        'youtube_videos' => 'array',
        'documents' => 'array',
        'verified_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($college) {
            if (empty($college->slug)) {
                $college->slug = Str::slug($college->name);
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function commissionStructures()
    {
        return $this->hasMany(CommissionStructure::class);
    }

    public function commissionPayments()
    {
        return $this->hasMany(CommissionPayment::class);
    }

    /**
     * Get the default commission structure (applies to all courses unless overridden)
     */
    public function defaultCommission()
    {
        return $this->hasOne(CommissionStructure::class)->whereNull('course_id')->where('is_active', true);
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
