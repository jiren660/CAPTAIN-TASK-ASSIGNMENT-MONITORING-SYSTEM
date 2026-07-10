<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Space;
use App\Models\Task;
use App\Models\TaskLog;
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
        $allVisibleProjectIdsArr = $allVisibleProjectIds->toArray();

        // Build task query — project tasks + standalone workspace tasks
        $query = Task::whereNull('parent_task_id')
                     ->where(function ($q) use ($allVisibleProjectIdsArr, $workspaceId) {
                         $q->whereIn('project_id', $allVisibleProjectIdsArr)
                           ->orWhere(function ($q2) use ($workspaceId) {
                               $q2->whereNull('project_id')
                                  ->where('workspace_id', $workspaceId);
                           });
                     })
                     ->with(['project.space', 'assignees', 'tags', 'subtasks']);

        // Role-based visibility filtering:
        // - Owner: all tasks
        // - Space Admin: tasks created by them OR tasks where they are assigned
        // - Member: tasks where they are assigned
        if ($userRole === 'owner') {
            // Owner sees all tasks
        } elseif ($userRole === 'space_admin') {
            $query->where(function ($q) use ($user) {
                $q->where('creator_id', $user->id)
                  ->orWhereHas('assignees', fn($aq) => $aq->where('users.id', $user->id));
            });
        } else {
            $query->whereHas('assignees', fn($aq) => $aq->where('users.id', $user->id));
        }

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

        // Stats — include standalone tasks
        $allTasksQuery = Task::whereNull('parent_task_id')
            ->where('delete_requested', false)
            ->where(function ($q) use ($allVisibleProjectIdsArr, $workspaceId) {
                $q->whereIn('project_id', $allVisibleProjectIdsArr)
                  ->orWhere(function ($q2) use ($workspaceId) {
                      $q2->whereNull('project_id')
                         ->where('workspace_id', $workspaceId);
                  });
            });

        if ($userRole === 'owner') {
            // Owner sees all tasks
        } elseif ($userRole === 'space_admin') {
            $allTasksQuery->where(function ($q) use ($user) {
                $q->where('creator_id', $user->id)
                  ->orWhereHas('assignees', fn($aq) => $aq->where('users.id', $user->id));
            });
        } else {
            $allTasksQuery->whereHas('assignees', fn($aq) => $aq->where('users.id', $user->id));
        }

        $allTasks       = clone $allTasksQuery;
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
        $user = Auth::user();
        
        if ($workspace->getUserRole($user) === 'guest') {
            return redirect()->route('tasks.index')->with('error', 'Guests cannot create tasks.');
        }

        $userRole = $workspace->getUserRole($user);
        $isOwnerOrAdmin = in_array($userRole, ['owner', 'admin']);

        $projectFilter = function ($q) use ($isOwnerOrAdmin, $user) {
            $q->where('approval_status', 'approved');
            if (!$isOwnerOrAdmin) {
                // Users can only add tasks to projects they created
                $q->where('created_by', $user->id);
            }
        };

        $spaces = Space::where('workspace_id', $workspaceId)
            ->with(['projects' => $projectFilter])
            ->get();
            
        $standaloneProjects = Project::where('workspace_id', $workspaceId)
            ->whereNull('space_id')
            ->where($projectFilter)
            ->get();
        $members     = $this->getAssignableMembers($workspace, Auth::user());
        
        $selectedProjectId = $request->get('project_id');
        if ($selectedProjectId) {
            $decoded = \Vinkla\Hashids\Facades\Hashids::decode($selectedProjectId);
            $selectedProjectId = $decoded[0] ?? $selectedProjectId;
        }

        return view('tasks.create', compact('spaces', 'standaloneProjects', 'members', 'selectedProjectId', 'workspace'));
    }

    /**
     * Store a new task.
     */
    public function store(Request $request)
    {
        $workspaceId = session('active_workspace_id');
        $workspace   = Workspace::findOrFail($workspaceId);
        
        if ($workspace->getUserRole(Auth::user()) === 'guest') {
            return redirect()->route('tasks.index')->with('error', 'Guests cannot create tasks.');
        }

        $projectId = $request->input('project_id');
        if ($projectId) {
            $project = \App\Models\Project::find($projectId);
            if ($project) {
                $userRole = $workspace->getUserRole(Auth::user());
                $isOwnerOrAdmin = in_array($userRole, ['owner', 'admin']);
                $isProjectCreator = $project->created_by === Auth::id();

                if (!$isOwnerOrAdmin && !$isProjectCreator) {
                    return redirect()->back()->with('error', 'Only the project creator and workspace admins can add tasks to this project.');
                }
            }
        }

        if ($request->filled('due_date') && $request->filled('due_time')) {
            $request->merge([
                'due_date' => $request->input('due_date') . ' ' . $request->input('due_time')
            ]);
        }

        $rules = [
            'project_id'  => 'nullable|exists:projects,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high,urgent',
            'due_date'    => 'nullable|date|after_or_equal:today',
            'estimated_minutes' => 'nullable|integer|min:0',
            'assignees'   => 'nullable|array',
            'assignees.*' => 'exists:users,id',
        ];

        $validated = $request->validate($rules);

        $task = Task::create([
            ...$validated,
            'status'       => 'To Do',
            'workspace_id' => $workspaceId,
            'creator_id'   => Auth::id(),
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
        $task->load([
            'project.space', 'creator', 'assignees',
            'subtasks.assignees',
            'comments.user', 'comments.replies.user',
            'tags',
            'logs' => function ($query) {
                $query->with('user')->orderBy('created_at', 'desc');
            }
        ]);
        $workspaceId = session('active_workspace_id');
        $workspace   = Workspace::findOrFail($workspaceId);
        $user        = Auth::user();
        $members     = $this->getAssignableMembers($workspace, $user);

        // Gather all attachments from comments (including replies) for Media & Files section
        $allAttachments = $task->comments
            ->flatMap(fn($c) => collect([$c])->merge($c->replies))
            ->filter(fn($c) => $c->attachment_path)
            ->values();

        $pinnedAttachments = $allAttachments->filter(fn($c) => $c->is_pinned)->values();

        // Check if current user is an assignee, creator, or workspace owner/space_admin
        $userRole       = $workspace->getUserRole($user);
        $isAssignee     = $task->assignees->contains('id', $user->id);
        $isTaskCreator  = $task->creator_id === $user->id;
        $isPrivileged   = in_array($userRole, ['owner', 'space_admin']) || $user->is_system_admin;
        $canInteract    = ($userRole !== 'guest') && ($isAssignee || $isTaskCreator || $isPrivileged);

        // Build comment author role labels: for each unique user in comments, get their role
        $commentUserIds = $task->comments
            ->flatMap(fn($c) => collect([$c->user_id])->merge($c->replies->pluck('user_id')))
            ->unique()->filter()->values();

        $commentAuthorRoles = [];
        foreach ($commentUserIds as $uid) {
            $wu = $workspace->users()->where('users.id', $uid)->first();
            if ($wu) {
                $wsRole = $wu->pivot->workspace_role;
                // Check space role if applicable
                $spaceRole = null;
                if ($task->project && $task->project->space_id) {
                    $spaceMember = $task->project->space->members()
                        ->where('users.id', $uid)->first();
                    $spaceRole = $spaceMember?->pivot?->role;
                }
                $commentAuthorRoles[$uid] = [
                    'workspace_role' => $wsRole,
                    'space_role'     => $spaceRole,
                    'space_name'     => $task->project?->space?->name ?? null,
                ];
            }
        }

        return view('tasks.show', compact(
            'task', 'members', 'allAttachments', 'pinnedAttachments',
            'canInteract', 'isAssignee', 'userRole', 'commentAuthorRoles'
        ));
    }

    /**
     * Update task assignees directly from the task detail page.
     */
    public function updateAssignees(Request $request, Task $task)
    {
        $request->validate([
            'assignees'   => 'nullable|array',
            'assignees.*' => 'exists:users,id',
        ]);

        $task->assignees()->sync($request->input('assignees', []));

        return back()->with('success', 'Assignees updated successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Task $task)
    {
        $workspaceId = session('active_workspace_id');
        $workspace   = Workspace::findOrFail($workspaceId);
        $user        = Auth::user();
        $userRole    = $workspace->getUserRole($user);

        $isOwnerOrAdmin = in_array($userRole, ['owner', 'space_admin']) || $user->is_system_admin;
        $isTaskCreator = $task->creator_id === $user->id;
        $isProjectCreator = $task->project && $task->project->created_by === $user->id;

        if (!$isOwnerOrAdmin && !$isTaskCreator && !$isProjectCreator) {
            abort(403, 'Unauthorized action.');
        }

        $projectFilter = function ($q) use ($isOwnerOrAdmin, $user) {
            $q->where('approval_status', 'approved');
            if (!$isOwnerOrAdmin) {
                $q->where(function($sq) use ($user) {
                    $sq->where('is_public', true)
                       ->orWhere('created_by', $user->id)
                       ->orWhereHas('tasks.assignees', fn($aq) => $aq->where('users.id', $user->id));
                });
            }
        };

        $spaces = Space::where('workspace_id', $workspaceId)
            ->with(['projects' => $projectFilter])
            ->get();
            
        $standaloneProjects = Project::where('workspace_id', $workspaceId)
            ->whereNull('space_id')
            ->where($projectFilter)
            ->get();
        $members     = $this->getAssignableMembers($workspace, Auth::user());
        $task->load(['assignees', 'project']);

        return view('tasks.edit', compact('task', 'spaces', 'standaloneProjects', 'members'));
    }

    /**
     * Update task.
     */
    public function update(Request $request, Task $task)
    {
        $workspaceId = session('active_workspace_id');
        $workspace   = Workspace::findOrFail($workspaceId);
        $user        = Auth::user();
        $userRole    = $workspace->getUserRole($user);

        $isOwnerOrAdmin = in_array($userRole, ['owner', 'space_admin']) || $user->is_system_admin;
        $isTaskCreator = $task->creator_id === $user->id;
        $isProjectCreator = $task->project && $task->project->created_by === $user->id;

        if (!$isOwnerOrAdmin && !$isTaskCreator && !$isProjectCreator) {
            abort(403, 'Unauthorized action.');
        }

        if ($request->filled('due_date') && $request->filled('due_time')) {
            $request->merge([
                'due_date' => $request->input('due_date') . ' ' . $request->input('due_time')
            ]);
        }

        $rules = [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:To Do,In Progress,In Review,Blocked,Done',
            'priority'    => 'required|in:low,medium,high,urgent',
            'due_date'    => 'nullable|date',
            'estimated_minutes' => 'nullable|integer|min:0',
            'assignees'   => 'nullable|array',
            'assignees.*' => 'exists:users,id',
            'project_id'  => 'nullable|exists:projects,id',
        ];

        $validated = $request->validate($rules);

        $oldStatus = $task->status;
        $task->update($validated);
        
        if (isset($validated['status']) && $oldStatus !== $validated['status']) {
            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'action' => 'Status Changed',
                'description' => 'Changed status from ' . $oldStatus . ' to ' . $validated['status'],
            ]);
            $this->notifyTaskSubscribers($task, 'updated the status to ' . $validated['status'] . ' for task', 'status');
        }

        $task->assignees()->sync($validated['assignees'] ?? []);

        return redirect()->route('tasks.show', $task)
                         ->with('success', 'Task updated successfully!');
    }

    /**
     * Quick status update via AJAX/form.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $workspace = Workspace::findOrFail(session('active_workspace_id'));
        if ($workspace->getUserRole(Auth::user()) === 'guest') {
            abort(403, 'Guests cannot modify tasks.');
        }
        $request->validate(['status' => 'required|in:To Do,In Progress,In Review,Blocked,Done']);
        
        $oldStatus = $task->status;
        $newStatus = $request->status;

        $task->update(['status' => $newStatus]);

        if ($oldStatus !== $newStatus) {
            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'action' => 'Status Changed',
                'description' => 'Changed status from ' . $oldStatus . ' to ' . $newStatus,
            ]);
            $this->notifyTaskSubscribers($task, 'updated the status to ' . $newStatus . ' for task', 'status');
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $task->status]);
        }
        return back()->with('success', 'Status updated.');
    }

    /**
     * Quick field update (status, priority, due_date) via AJAX.
     */
    public function updateField(Request $request, Task $task)
    {
        $workspace = Workspace::findOrFail(session('active_workspace_id'));
        if ($workspace->getUserRole(Auth::user()) === 'guest') {
            abort(403, 'Guests cannot modify tasks.');
        }
        $validated = $request->validate([
            'field' => 'required|string|in:status,priority,due_date',
            'value' => 'nullable',
        ]);

        $field = $validated['field'];
        $value = $validated['value'];

        if ($field === 'status') {
            $request->validate(['value' => 'required|in:To Do,In Progress,In Review,Blocked,Done']);
        } elseif ($field === 'priority') {
            $request->validate(['value' => 'required|in:low,medium,high,urgent']);
        } elseif ($field === 'due_date') {
            $request->validate(['value' => 'nullable|date']);
        }

        $oldValue = $task->$field;
        $task->update([$field => $value]);

        if ($field === 'status' && $oldValue !== $value) {
            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'action' => 'Status Changed',
                'description' => 'Changed status from ' . $oldValue . ' to ' . $value,
            ]);
            $this->notifyTaskSubscribers($task, 'updated the status to ' . $value . ' for task', 'status');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'field' => $field,
                'value' => $value,
                'display_value' => ($field === 'due_date' && $task->due_date) ? $task->due_date->format('M d, Y') : $value
            ]);
        }
        return back()->with('success', ucfirst($field) . ' updated.');
    }

    /**
     * Store a comment on a task.
     * SECURITY: Only assignees, task creator, owners, and space admins may comment.
     */
    public function storeComment(Request $request, Task $task)
    {
        $user        = Auth::user();
        $workspace   = Workspace::findOrFail(session('active_workspace_id'));
        $userRole    = $workspace->getUserRole($user);
        $isAssignee  = $task->assignees()->where('users.id', $user->id)->exists();
        $isCreator   = $task->creator_id === $user->id;
        $isPrivileged = in_array($userRole, ['owner', 'space_admin']) || $user->is_system_admin;

        if (!$isAssignee && !$isCreator && !$isPrivileged) {
            abort(403, 'You must be an assignee of this task to add comments or files.');
        }

        $request->validate([
            'content'    => 'required|string',
            'attachment' => 'nullable|file|max:10240',
            'parent_id'  => 'nullable|exists:task_comments,id',
        ]);

        $commentData = [
            'user_id'   => $user->id,
            'content'   => $request->content,
            'parent_id' => $request->parent_id,
        ];

        if ($request->hasFile('attachment')) {
            $file     = $request->file('attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/comments'), $fileName);

            $commentData['attachment_path'] = '/uploads/comments/' . $fileName;
            $commentData['attachment_name'] = $file->getClientOriginalName();
        }

        $task->comments()->create($commentData);

        // Determine action message based on attachment
        $actionMessage = 'sent a comment on task';
        if ($request->hasFile('attachment')) {
            $ext = strtolower($file->getClientOriginalExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'])) {
                $actionMessage = 'sent an image on task';
            } else {
                $actionMessage = 'sent a file on task';
            }
        }
        $this->notifyTaskSubscribers($task, $actionMessage);

        return back()->with('success', 'Comment posted successfully.');
    }

    public function updateComment(Request $request, \App\Models\TaskComment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'content' => 'required|string',
            'attachment' => 'nullable|file|max:10240', // Max 10MB
            'delete_attachment' => 'nullable|boolean',
        ]);

        $commentData = [
            'content' => $request->content,
        ];

        // If user requested deleting the existing attachment
        if ($request->boolean('delete_attachment')) {
            if ($comment->attachment_path && file_exists(public_path($comment->attachment_path))) {
                @unlink(public_path($comment->attachment_path));
            }
            $commentData['attachment_path'] = null;
            $commentData['attachment_name'] = null;
        }

        if ($request->hasFile('attachment')) {
            // Delete old file if exists
            if ($comment->attachment_path && file_exists(public_path($comment->attachment_path))) {
                @unlink(public_path($comment->attachment_path));
            }
            
            $file = $request->file('attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/comments'), $fileName);
            
            $commentData['attachment_path'] = '/uploads/comments/' . $fileName;
            $commentData['attachment_name'] = $file->getClientOriginalName();
        }

        $comment->update($commentData);

        return back()->with('success', 'Comment updated successfully.');
    }

    /**
     * Toggle pin status on a comment attachment.
     */
    public function togglePinComment(\App\Models\TaskComment $comment)
    {
        $newPinnedStatus = !$comment->is_pinned;
        $comment->update(['is_pinned' => $newPinnedStatus]);

        if ($comment->attachment_name) {
            TaskLog::create([
                'task_id' => $comment->task_id,
                'user_id' => Auth::id(),
                'action' => $newPinnedStatus ? 'File Pinned' : 'File Unpinned',
                'description' => ($newPinnedStatus ? 'Pinned' : 'Unpinned') . ' file: ' . $comment->attachment_name,
            ]);
        }

        return back()->with('success', $comment->is_pinned ? 'File pinned.' : 'File unpinned.');
    }

    /**
     * Delete a comment.
     */
    public function destroyComment(\App\Models\TaskComment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete attachment if exists
        if ($comment->attachment_path && file_exists(public_path($comment->attachment_path))) {
            @unlink(public_path($comment->attachment_path));
        }

        // Delete child replies and their attachments
        foreach ($comment->replies as $reply) {
            if ($reply->attachment_path && file_exists(public_path($reply->attachment_path))) {
                @unlink(public_path($reply->attachment_path));
            }
            $reply->delete();
        }

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }

    public function destroy(Task $task)
    {
        $workspaceId = session('active_workspace_id');
        $workspace   = Workspace::findOrFail($workspaceId);
        $user        = Auth::user();
        $userRole    = $workspace->getUserRole($user);

        $isOwnerOrAdmin = in_array($userRole, ['owner', 'space_admin']) || $user->is_system_admin;
        $isTaskCreator = $task->creator_id === $user->id;
        $isProjectCreator = $task->project && $task->project->created_by === $user->id;

        if ($isOwnerOrAdmin || $isTaskCreator || $isProjectCreator) {
            $title = $task->title;
            $task->delete();
            return redirect()->route('tasks.index')->with('success', 'Task "' . $title . '" has been permanently deleted.');
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Get valid assignees based on user role.
     */
    private function getAssignableMembers(Workspace $workspace, User $user)
    {
        $ownerId = $workspace->users()->wherePivot('workspace_role', 'owner')->value('users.id');

        if ($user->is_system_admin || $workspace->getUserRole($user) === 'owner') {
            $query = $workspace->users();
        } else {
            // Space admins and regular members can only assign users who share a space with them
            $userSpaceIds = $user->spaces()->where('workspace_id', $workspace->id)->pluck('spaces.id');
            
            $query = User::whereHas('spaces', function($q) use ($userSpaceIds) {
                $q->whereIn('spaces.id', $userSpaceIds);
            });
        }

        if ($ownerId) {
            $query->where('users.id', '!=', $ownerId);
        }

        return $query->get();
    }

    /**
     * Notify task subscribers (assignees and space admins/owner).
     */
    private function notifyTaskSubscribers(Task $task, string $actionMessage, string $type = 'general')
    {
        $user = Auth::user();
        if (!$user) return;

        $recipients = collect();

        if ($type === 'status') {
            // Only notify project creator and assignees if they have notify_task_status enabled
            if ($task->project && $task->project->creator) {
                if ($task->project->creator->id !== $user->id && $task->project->creator->notify_task_status) {
                    $recipients->push($task->project->creator);
                }
            }
            foreach ($task->assignees as $assignee) {
                if ($assignee->id !== $user->id && $assignee->notify_task_status) {
                    $recipients->push($assignee);
                }
            }
        } else {
            $workspaceId = session('active_workspace_id');
            if ($workspaceId) {
                $workspace = Workspace::find($workspaceId);
                if ($workspace) {
                    $owner = $workspace->users()->wherePivot('workspace_role', 'owner')->first();
                    if ($owner && $owner->id !== $user->id) {
                        $recipients->push($owner);
                    }
                    foreach ($task->assignees as $assignee) {
                        if ($assignee->id !== $user->id) {
                            $recipients->push($assignee);
                        }
                    }
                    if ($task->project && $task->project->space) {
                        $spaceAdmins = $task->project->space->members()->wherePivot('role', 'space_admin')->get();
                        foreach ($spaceAdmins as $admin) {
                            if ($admin->id !== $user->id) {
                                $recipients->push($admin);
                            }
                        }
                    }
                }
            }
        }

        $recipients = $recipients->unique('id');

        foreach ($recipients as $recipient) {
            $recipient->notify(new \App\Notifications\TaskUpdatedNotification($task, $user, $actionMessage));
        }
    }
}
