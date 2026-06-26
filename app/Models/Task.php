<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashid;
use App\Models\Workspace;

class Task extends Model
{
    use HasHashid;

    protected $fillable = [
        'workspace_id', 'project_id', 'parent_task_id', 'title', 'description',
        'status', 'priority', 'creator_id', 'start_date', 'due_date',
        'estimated_minutes', 'actual_minutes_spent', 'recurrence_rule',
    ];
    // project_id is nullable — tasks can be standalone (not linked to a project)

    protected $casts = [
        'start_date' => 'datetime',
        'due_date'   => 'datetime',
    ];

    // ── Relationships ─────────────────────────────────────────────────────
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function assignees()
    {
        return $this->belongsToMany(User::class, 'task_assignees')
                    ->withPivot('assigned_at');
    }

    public function subtasks()
    {
        return $this->hasMany(Task::class, 'parent_task_id');
    }

    public function parent()
    {
        return $this->belongsTo(Task::class, 'parent_task_id');
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function logs()
    {
        return $this->hasMany(TaskLog::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'task_tags');
    }

    // ── Helpers ───────────────────────────────────────────────────────────
    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'Done';
    }

    public function isDueToday(): bool
    {
        return $this->due_date && $this->due_date->isToday() && $this->status !== 'Done';
    }

    public function getPriorityColorClass(): string
    {
        $map = [
            'urgent' => 'text-red-600 bg-red-50 border-red-200',
            'high'   => 'text-orange-600 bg-orange-50 border-orange-200',
            'medium' => 'text-yellow-600 bg-yellow-50 border-yellow-200',
            'low'    => 'text-slate-500 bg-slate-50 border-slate-200',
        ];
        return $map[$this->priority] ?? 'text-slate-500 bg-slate-50 border-slate-200';
    }

    public function getStatusColorClass(): string
    {
        $map = [
            'Done'        => 'text-emerald-700 bg-emerald-50 border-emerald-200',
            'In Progress' => 'text-indigo-700 bg-indigo-50 border-indigo-200',
            'In Review'   => 'text-purple-700 bg-purple-50 border-purple-200',
            'Blocked'     => 'text-red-700 bg-red-50 border-red-200',
        ];
        return $map[$this->status] ?? 'text-slate-600 bg-slate-100 border-slate-200';
    }
}
