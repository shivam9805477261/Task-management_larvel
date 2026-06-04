<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'task_permission',
])]

#[Hidden([
    'password',
    'remember_token'
])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLES = [
        'super_admin' => 'Super Admin',
        'admin' => 'Admin',
        'team_lead' => 'Team Lead',
        'employee' => 'Employee',
        'client' => 'Client',
    ];

    public const TASK_PERMISSIONS = [
        'read' => 'Read',
        'view' => 'View',
        'edit' => 'Edit',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'creator_id');
    }

    public function ledTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'team_lead_id');
    }

    public function clientTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'client_id');
    }

    public function assignedTasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class)->withTimestamps();
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function hasTaskPermission(string $permission): bool
    {
        $levels = array_keys(self::TASK_PERMISSIONS);
        $currentLevel = array_search($this->task_permission ?? 'edit', $levels, true);
        $requiredLevel = array_search($permission, $levels, true);

        return $currentLevel !== false
            && $requiredLevel !== false
            && $currentLevel >= $requiredLevel;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
