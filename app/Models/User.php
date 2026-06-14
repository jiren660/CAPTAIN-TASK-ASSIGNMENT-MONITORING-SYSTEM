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
        'first_name', 'last_name', 'email', 'password_hash',
        'status', 'verification_token', 'email_verified_at', 'is_system_admin',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_hash'     => 'hashed',
            'is_system_admin'   => 'boolean',
        ];
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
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
