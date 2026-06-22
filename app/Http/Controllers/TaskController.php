<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Space;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Task Overview — all tasks the user can see in their active workspace.
     */
    public function index(Request $request)
    {
        $user             = Auth::user();
        $workspaceId      = session('active_workspace_id');
        $workspace        = Workspace::findOrFail($workspaceId);

        // Spaces that belong to this workspace and that the user is a member of
        // (owners / admins see all spaces)
        $userRole = $workspace->getUserRole($user);
        $isPrivileged = in_array($userRole, ['owner', 'space_admin']);

        $spaceQuery = Space::where('workspace_id', $workspaceId);
        if (!$isPrivileged) {
            $spaceQuery->whereHas('members', fn($q) => $q->where('users.id', $user->id));
        }
        $spaces = $spaceQuery->with('projects')->get();

        $projectIds = $spaces->flatMap(fn($s) => $s->projects->pluck('id'));
        $standaloneProjectIds = Project::where('workspace_id', $workspaceId)->whereNull('space_id')->pluck('id');
        $allVisibleProjectIds = $projectIds->concat($standaloneProjectIds);

        // Build task query — include tasks in visible projects AND standalone tasks
        $query = Task::where('workspace_id', $workspaceId)
                     ->where(function($q) use ($allVisibleProjectIds) {
                        $q->whereIn('project_id', $allVisibleProjectIds)
                          ->orWhereNull('project_id');
                     })
                     ->whereNull('parent_task_id') // top-level only
                     ->with(['project.space', 'assignees', 'tags', 'subtasks']);

        // --- Filters ---
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('assignee')) {
            $query->whereHas('assignees', fn($q) => $q->where('users.id', $request->assignee));
        }
        if ($request->filled('space')) {
            $query->whereHas('project.space', fn($q) => $q->where('spaces.id', $request->space));
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('due')) {
            match($request->due) {
                'today'    => $query->whereDate('due_date', today()),
                'overdue'  => $query->where('due_date', '<', now())->where('status', '!=', 'Done'),
                'week'     => $query->whereBetween('due_date', [today(), today()->addDays(7)]),
                default    => null,
            };
        }

        $sort = $request->get('sort', 'due_date');
        $dir  = $request->get('dir', 'asc');
        $allowedSorts = ['title', 'due_date', 'priority', 'status', 'created_at'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $dir === 'desc' ? 'desc' : 'asc')
                  ->orderBy('id', 'asc');
        }

        $tasks = $query->paginate(20)->withQueryString();

        // Stats — include standalone tasks in counts
        $allTasks       = Task::where('workspace_id', $workspaceId)
                          ->where(function($q) use ($allVisibleProjectIds) {
                              $q->whereIn('project_id', $allVisibleProjectIds)->orWhereNull('project_id');
                          })->whereNull('parent_task_id');
        $totalCount     = (clone $allTasks)->count();
        $doneCount      = (clone $allTasks)->where('status', 'Done')->count();
        $inProgressCount= (clone $allTasks)->where('status', 'In Progress')->count();
        $overdueCount   = (clone $allTasks)->where('due_date', '<', now())->where('status', '!=', 'Done')->count();

        $members = $this->getAssignableMembers($workspace, $user);

        return view('tasks.index', compact(
            'tasks', 'spaces', 'workspace', 'members',
            'totalCount', 'doneCount', 'inProgressCount', 'overdueCount'
        ));
    }

    /**
     * Show create task form.
     */
    public function create(Request $request)
    {
        $workspaceId = session('active_workspace_id');
        $workspace   = Workspace::findOrFail($workspaceId);
        $spaces      = Space::where('workspace_id', $workspaceId)->with('projects')->get();
        $standaloneProjects = Project::where('workspace_id', $workspaceId)->whereNull('space_id')->get();
        $members     = $this->getAssignableMembers($workspace, Auth::user());
        $selectedProjectId = $request->get('project_id');

        return view('tasks.create', compact('spaces', 'standaloneProjects', 'members', 'selectedProjectId', 'workspace'));
    }

    /**
     * Store a new task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'  => 'nullable|exists:projects,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:To Do,In Progress,In Review,Blocked,Done',
            'priority'    => 'required|in:low,medium,high,urgent',
            'due_date'    => 'nullable|date',
            'start_date'  => 'nullable|date',
            'estimated_minutes' => 'nullable|integer|min:0',
            'assignees'   => 'nullable|array',
            'assignees.*' => 'exists:users,id',
        ]);

        $task = Task::create([
            ...$validated,
            'workspace_id' => session('active_workspace_id'),
            'project_id' => $validated['project_id'] ?? null,
            'creator_id' => Auth::id(),
        ]);

        if (!empty($validated['assignees'])) {
            $task->assignees()->sync($validated['assignees']);
        }

        return redirect()->route('tasks.show', $task)
                         ->with('success', 'Task "' . $task->title . '" created successfully!');
    }

    /**
     * Show a single task with subtasks and comments.
     */
    public function show(Task $task)
    {
        $task->load(['project.space', 'creator', 'assignees', 'subtasks.assignees', 'comments.user', 'tags']);
        $workspaceId = session('active_workspace_id');
        $members     = $this->getAssignableMembers(Workspace::findOrFail($workspaceId), Auth::user());

        return view('tasks.show', compact('task', 'members'));
    }

    /**
     * Show edit form.
     */
    public function edit(Task $task)
    {
        $workspaceId = session('active_workspace_id');
        $workspace   = Workspace::findOrFail($workspaceId);
        $spaces      = Space::where('workspace_id', $workspaceId)->with('projects')->get();
        $standaloneProjects = Project::where('workspace_id', $workspaceId)->whereNull('space_id')->get();
        $members     = $this->getAssignableMembers($workspace, Auth::user());
        $task->load(['assignees', 'project']);

        return view('tasks.edit', compact('task', 'spaces', 'standaloneProjects', 'members'));
    }

    /**
     * Update task.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:To Do,In Progress,In Review,Blocked,Done',
            'priority'    => 'required|in:low,medium,high,urgent',
            'due_date'    => 'nullable|date',
            'start_date'  => 'nullable|date',
            'estimated_minutes' => 'nullable|integer|min:0',
            'assignees'   => 'nullable|array',
            'assignees.*' => 'exists:users,id',
            'project_id'  => 'nullable|exists:projects,id',
        ]);

        $task->update($validated);
        $task->assignees()->sync($validated['assignees'] ?? []);

        return redirect()->route('tasks.show', $task)
                         ->with('success', 'Task updated successfully!');
    }

    /**
     * Quick status update via AJAX/form.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate(['status' => 'required|in:To Do,In Progress,In Review,Blocked,Done']);
        $task->update(['status' => $request->status]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $task->status]);
        }
        return back()->with('success', 'Status updated.');
    }

    /**
     * Store a comment on a task.
     */
    public function storeComment(Request $request, Task $task)
    {
        $request->validate(['content' => 'required|string|max:5000']);
        $task->comments()->create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);
        return back()->with('success', 'Comment added.');
    }

    /**
     * Delete a task.
     */
    public function destroy(Task $task)
    {
        $title = $task->title;
        $task->delete();
        return redirect()->route('tasks.index')->with('success', '"' . $title . '" deleted.');
    }

    /**
     * Get valid assignees based on user role.
     */
    private function getAssignableMembers(Workspace $workspace, User $user)
    {
        if ($user->is_system_admin || $workspace->getUserRole($user) === 'owner') {
            return $workspace->users()->get();
        }

        // Space admins and regular members can only assign users who share a space with them
        $userSpaceIds = $user->spaces()->where('workspace_id', $workspace->id)->pluck('spaces.id');
        
        return User::whereHas('spaces', function($q) use ($userSpaceIds) {
            $q->whereIn('spaces.id', $userSpaceIds);
        })->get();
    }
}
