<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConsultancyStaff extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'consultancy_staff';

    protected $fillable = [
        'consultancy_id',
        'user_id',
        'position',
        'role',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function consultancy()
    {
        return $this->belongsTo(Consultancy::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
