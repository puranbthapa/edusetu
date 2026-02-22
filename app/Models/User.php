<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function consultancy()
    {
        return $this->hasOne(Consultancy::class);
    }

    public function college()
    {
        return $this->hasOne(College::class);
    }

    // Role checks
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function isConsultancy(): bool
    {
        return $this->role === 'consultancy';
    }

    public function isCollege(): bool
    {
        return $this->role === 'college';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
