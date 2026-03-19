<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveApproval extends Model
{
    protected $fillable = ['leave_request_id', 'user_id', 'step', 'action', 'comment', 'acted_at'];

    protected $casts = [
        'acted_at' => 'datetime',
    ];

    public function leaveRequest(): BelongsTo
    {
        return $this->belongsTo(LeaveRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStepLabelAttribute(): string
    {
        return match ($this->step) {
            'chef' => 'Chef de Service / Direction',
            'rh_chef' => 'Chef de Service RH',
            'daf' => 'DAF',
            default => ucfirst($this->step),
        };
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'returned' => 'Retourné pour correction',
            default => ucfirst($this->action),
        };
    }

    public function getActionBadgeAttribute(): string
    {
        return match ($this->action) {
            'approved' => 'success',
            'rejected' => 'danger',
            'returned' => 'info',
            default => 'secondary',
        };
    }
}
