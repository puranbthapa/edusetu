<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * CommissionPayment: Tracks actual commission amounts owed/paid per application
 * 
 * Generated when an application reaches 'fees_paid' or 'registered' status.
 * College approves and marks as paid when payment is made.
 */
class CommissionPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'college_id',
        'consultancy_id',
        'commission_structure_id',
        'tuition_fee',
        'commission_type',
        'commission_rate',
        'commission_amount',
        'currency',
        'status',
        'payment_reference',
        'payment_method',
        'paid_at',
        'paid_by',
        'college_notes',
        'consultancy_notes',
    ];

    protected $casts = [
        'tuition_fee' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'paid_at' => 'date',
    ];

    // Relationships
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function consultancy()
    {
        return $this->belongsTo(Consultancy::class);
    }

    public function commissionStructure()
    {
        return $this->belongsTo(CommissionStructure::class);
    }

    public function paidByUser()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeDisputed($query)
    {
        return $query->where('status', 'disputed');
    }

    // Helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isDisputed(): bool
    {
        return $this->status === 'disputed';
    }

    /**
     * Get status badge info
     */
    public function getStatusBadge(): array
    {
        return match($this->status) {
            'pending' => ['label' => 'Pending', 'class' => 'badge-warning', 'icon' => '⏳'],
            'approved' => ['label' => 'Approved', 'class' => 'badge-info', 'icon' => '✓'],
            'paid' => ['label' => 'Paid', 'class' => 'badge-success', 'icon' => '💰'],
            'disputed' => ['label' => 'Disputed', 'class' => 'badge-danger', 'icon' => '⚠️'],
            'cancelled' => ['label' => 'Cancelled', 'class' => 'badge-secondary', 'icon' => '✕'],
            default => ['label' => ucfirst($this->status), 'class' => 'badge-secondary', 'icon' => '•'],
        };
    }
}
