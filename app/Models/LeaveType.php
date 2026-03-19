<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    protected $fillable = [
        'name', 'code', 'description', 'deductible',
        'justification_required', 'max_days', 'color', 'active'
    ];

    protected $casts = [
        'deductible' => 'boolean',
        'justification_required' => 'boolean',
        'active' => 'boolean',
    ];

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }
}
