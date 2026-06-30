<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashid;

class Project extends Model
{
    use HasHashid;

    protected $fillable = ['workspace_id', 'space_id', 'name', 'description', 'is_public', 'status', 'created_by', 'approval_status', 'rejection_reason', 'due_date', 'thumbnail'];

    protected $casts = [
        'is_public'  => 'boolean',
        'due_date'   => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // space_id is nullable — projects can exist without a space

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Is this project waiting for workspace owner approval? */
    public function isPending(): bool
    {
        return $this->approval_status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    public function space()
    {
        return $this->belongsTo(Space::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function openTasks()
    {
        return $this->hasMany(Task::class)->whereNull('parent_task_id')
                    ->whereNotIn('status', ['Done', 'Cancelled']);
    }
}
