<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Space;
use App\Models\Task;
use App\Models\Workspace;
use Illuminate\Support\Facades\Auth;

class PreviewController extends Controller
{
    // ── Workspace Preview ────────────────────────────────────────────────
    public function workspace(Workspace $workspace)
    {
        $workspace->load(['creator']);
        $owner = $workspace->users()->wherePivot('workspace_role', 'owner')->first();
        $members = $workspace->users()->withPivot('workspace_role', 'joined_at')->orderBy('workspace_users.joined_at')->get();
        $spaces = Space::where('workspace_id', $workspace->id)
            ->withCount('projects')
            ->get();
        $projectCount = Project::whereHas('space', fn($q) => $q->where('workspace_id', $workspace->id))->count();

        return view('admin.preview.workspace', compact('workspace', 'owner', 'members', 'spaces', 'projectCount'));
    }

    // ── Project Preview ──────────────────────────────────────────────────
    public function project(Project $project)
    {
        $project->load([
            'creator',
            'space.workspace',
            'tasks' => fn($q) => $q->whereNull('parent_task_id')->with('assignees', 'subtasks'),
        ]);

        $totalTasks     = $project->tasks->count();
        $completedTasks = $project->tasks->where('status', 'Done')->count();
        $progressPct    = $totalTasks > 0 ? round($completedTasks / $totalTasks * 100) : 0;
        $collaborators  = $project->tasks->flatMap(fn($t) => $t->assignees)->unique('id')->values();

        return view('admin.preview.project', compact(
            'project', 'totalTasks', 'completedTasks', 'progressPct', 'collaborators'
        ));
    }

    // ── Task Preview ─────────────────────────────────────────────────────
    public function task(Task $task)
    {
        $task->load([
            'creator',
            'assignees',
            'project.space.workspace',
            'subtasks.assignees',
            'comments' => fn($q) => $q->with('user')->orderBy('created_at'),
            'logs',
        ]);

        $allAttachments = $task->comments
            ->flatMap(fn($c) => collect([$c])->merge($c->replies ?? collect()))
            ->filter(fn($c) => $c->attachment_path)
            ->values();

        return view('admin.preview.task', compact('task', 'allAttachments'));
    }
}
