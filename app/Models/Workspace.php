<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Models\Traits\HasHashid;

class Workspace extends Model
{
    use HasFactory, HasHashid;

    protected $fillable = [
        'name', 'slug', 'description', 'type', 'logo',
        'join_code', 'allow_space_admin_add_members', 'allow_space_admin_add_guests', 'created_by',
    ];

    protected $casts = [
        'allow_space_admin_add_members' => 'boolean',
        'allow_space_admin_add_guests' => 'boolean',
    ];

    // ── Relationships ────────────────────────────────────────────────────
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'workspace_users')
                    ->withPivot('workspace_role', 'joined_at');
    }

    public function owner()
    {
        return $this->belongsToMany(User::class, 'workspace_users')
                    ->wherePivot('workspace_role', 'owner')
                    ->limit(1);
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'workspace_users')
                    ->withPivot('workspace_role', 'joined_at');
    }

    public function joinRequests()
    {
        return $this->hasMany(WorkspaceJoinRequest::class);
    }

    public function pendingRequests()
    {
        return $this->hasMany(WorkspaceJoinRequest::class)->where('status', 'pending');
    }

    public function spaces()
    {
        return $this->hasMany(Space::class);
    }

    // ── Helpers ──────────────────────────────────────────────────────────
    public function generateSlug(): void
    {
        $this->slug = Str::slug($this->name) . '-' . Str::random(4);
        $this->save();
    }

    public function regenerateJoinCode(): string
    {
        $code = strtoupper(Str::random(8));
        $this->update(['join_code' => $code]);
        return $code;
    }

    public function getOwnerUser(): ?User
    {
        return $this->users()->wherePivot('workspace_role', 'owner')->first();
    }

    public function getUserRole(User $user): ?string
    {
        $member = $this->users()->where('users.id', $user->id)->first();
        return $member?->pivot->workspace_role;
    }

    public function hasUser(User $user): bool
    {
        return $this->users()->where('users.id', $user->id)->exists();
    }
}
