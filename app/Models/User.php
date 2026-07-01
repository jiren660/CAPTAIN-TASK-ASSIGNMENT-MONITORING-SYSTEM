<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Traits\HasHashid;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasHashid;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'profile_picture', 'password',
        'status', 'verification_token', 'email_verified_at', 'is_system_admin',
        'profile_updated_at', 'theme', 'week_start',
        'notify_assignment', 'notify_task_status', 'notify_projects',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'  => 'datetime',
            'password'           => 'hashed',
            'is_system_admin'    => 'boolean',
            'profile_updated_at' => 'datetime',
        ];
    }

    // ── Helpers ──────────────────────────────────────────────────────────
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    // ── Relationships ────────────────────────────────────────────────────
    public function workspaces()
    {
        return $this->belongsToMany(Workspace::class, 'workspace_users')
                    ->withPivot('workspace_role', 'joined_at');
    }

    public function ownedWorkspaces()
    {
        return $this->belongsToMany(Workspace::class, 'workspace_users')
                    ->wherePivot('workspace_role', 'owner');
    }

    public function joinRequests()
    {
        return $this->hasMany(WorkspaceJoinRequest::class);
    }

    public function taskAssignees()
    {
        return $this->belongsToMany(\App\Models\Task::class, 'task_assignees');
    }

    public function spaces()
    {
        return $this->belongsToMany(Space::class, 'space_members')
                    ->withPivot('role', 'added_at');
    }
}
