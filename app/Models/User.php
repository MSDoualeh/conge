<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'active', 'department_id'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function getRoleNameAttribute(): string
    {
        $role = $this->roles->first();
        if (!$role) return 'Utilisateur';

        return match ($role->name) {
            'super_admin' => 'Super Administrateur',
            'admin_rh' => 'Administrateur RH',
            'agent_rh' => 'Agent RH',
            'chef_service' => 'Chef de Service / Directeur',
            'chef_rh' => 'Chef de Service RH',
            'daf' => 'DAF',
            'employe' => 'Employé',
            default => ucfirst($role->name),
        };
    }
}
