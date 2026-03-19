<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveRequest extends Model
{
    protected $fillable = [
        'reference', 'employee_id', 'leave_type_id', 'start_date', 'end_date',
        'working_days', 'return_date', 'reason', 'status', 'current_step',
        'chef_id', 'created_by', 'qr_token', 'pdf_path', 'generated_at'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'return_date' => 'date',
        'generated_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function chef(): BelongsTo
    {
        return $this->belongsTo(User::class, 'chef_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(LeaveApproval::class)->orderBy('created_at');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(LeaveDocument::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'En attente (Chef de Service)',
            'chef_approved' => 'Approuvé par Chef de Service',
            'chef_rejected' => 'Rejeté par Chef de Service',
            'chef_returned' => 'Retourné pour correction',
            'rh_chef_approved' => 'Approuvé par Chef RH',
            'rh_chef_rejected' => 'Rejeté par Chef RH',
            'rh_chef_returned' => 'Retourné pour correction (Chef RH)',
            'daf_approved' => 'Approuvé par DAF',
            'daf_rejected' => 'Rejeté par DAF',
            'generated' => 'Titre généré',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'chef_approved', 'rh_chef_approved', 'daf_approved', 'generated' => 'success',
            'chef_rejected', 'rh_chef_rejected', 'daf_rejected' => 'danger',
            'chef_returned', 'rh_chef_returned' => 'info',
            default => 'secondary',
        };
    }

    public function isFullyApproved(): bool
    {
        return in_array($this->status, ['daf_approved', 'generated']);
    }

    public function isRejected(): bool
    {
        return in_array($this->status, ['chef_rejected', 'rh_chef_rejected', 'daf_rejected']);
    }
}
