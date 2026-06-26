<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Space;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    private function getActiveWorkspace(): Workspace
    {
        $workspaceId = session('active_workspace_id');
        return Workspace::findOrFail($workspaceId);
    }

    public function index()
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();
        $userRole  = $workspace->getUserRole($user);
        $isOwner   = $userRole === 'owner';

        $spaces = Space::where('workspace_id', $workspace->id)
                       ->with(['projects' => function ($q) use ($isOwner, $user) {
                           if (!$isOwner) {
                               // Non-owners see approved projects OR their own pending ones
                               $q->where(function ($sq) use ($user) {
                                   $sq->where('approval_status', 'approved')
                                      ->orWhere('created_by', $user->id);
                               });
                           }
                       }])
                       ->get();

        $standaloneProjects = Project::where('workspace_id', $workspace->id)
                                     ->whereNull('space_id')
                                     ->when(!$isOwner, fn($q) => $q->where(function ($sq) use ($user) {
                                         $sq->where('approval_status', 'approved')
                                            ->orWhere('created_by', $user->id);
                                     }))
                                     ->get();

        // Pending projects for owner review
        $pendingProjects = $isOwner
            ? Project::where('workspace_id', $workspace->id)
                     ->where('approval_status', 'pending')
                     ->with(['creator', 'space'])
                     ->latest()
                     ->get()
            : collect();

        // My own project requests (pending, approved, rejected)
        $myProjectRequests = !$isOwner
            ? Project::where('workspace_id', $workspace->id)
                     ->where('created_by', $user->id)
                     ->with(['space'])
                     ->latest()
                     ->get()
            : collect();

        return view('projects.index', compact(
            'spaces', 'standaloneProjects', 'pendingProjects', 'myProjectRequests',
            'workspace', 'isOwner', 'userRole'
        ));
    }

    public function create()
    {
        $workspace = $this->getActiveWorkspace();
        $spaces    = Space::where('workspace_id', $workspace->id)->get();
        return view('projects.create', compact('spaces', 'workspace'));
    }

    public function store(Request $request)
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();
        $userRole  = $workspace->getUserRole($user);

        if ($request->filled('due_date') && $request->filled('due_time')) {
            $request->merge([
                'due_date' => $request->input('due_date') . ' ' . $request->input('due_time')
            ]);
        }

        $request->validate([
            'space_id'    => 'nullable|exists:spaces,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date|after_or_equal:today',
        ]);

        // Space admins get pending status; owners get approved automatically
        $approvalStatus = ($userRole === 'owner') ? 'approved' : 'pending';

        Project::create([
            'workspace_id'    => $workspace->id,
            'space_id'        => $request->space_id ?: null,
            'name'            => $request->name,
            'description'     => $request->description,
            'due_date'        => $request->due_date,
            'created_by'      => Auth::id(),
            'approval_status' => $approvalStatus,
        ]);

        $message = $approvalStatus === 'pending'
            ? 'Project submitted for owner approval!'
            : 'Project created successfully!';

        return redirect()->route('projects.index')->with('success', $message);
    }

    public function show(Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();
        $userRole  = $workspace->getUserRole($user);
        $isOwner   = $userRole === 'owner';

        // Block non-owners from seeing pending/rejected projects (unless they created it)
        if (in_array($project->approval_status, ['pending', 'rejected']) && !$isOwner && $project->created_by !== $user->id) {
            abort(403, 'This project is not accessible.');
        }

        $project->load(['creator', 'tasks' => function ($q) use ($isOwner, $userRole, $user) {
            if ($isOwner) {
                return;
            } elseif ($userRole === 'space_admin') {
                $q->where(function ($sq) use ($user) {
                    $sq->where('creator_id', $user->id)
                       ->orWhereHas('assignees', fn($aq) => $aq->where('users.id', $user->id));
                });
            } else {
                $q->whereHas('assignees', fn($aq) => $aq->where('users.id', $user->id));
            }
        }, 'tasks.assignees', 'tasks.comments.user', 'space']);

        $totalTasks       = $project->tasks->count();
        $completedTasks   = $project->tasks->where('status', 'Done')->count();
        $progressPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        // Gather pinned attachments from all tasks in this project
        $pinnedAttachments = $project->tasks->flatMap(function ($task) {
            return $task->comments->filter(fn($c) => $c->is_pinned && $c->attachment_path);
        })->values();

        // Gather unique collaborators (assignees) from all tasks in this project
        $collaborators = $project->tasks->flatMap(function ($task) {
            return $task->assignees;
        })->unique('id')->values();

        $isCreator = $project->created_by === $user->id;

        // Workspace members for ownership transfer (only owners can do this)
        $workspaceMembers = $isOwner
            ? $workspace->users()->where('users.id', '!=', $project->created_by)->get()
            : collect();

        return view('projects.show', compact(
            'project', 'progressPercentage', 'totalTasks', 'completedTasks',
            'pinnedAttachments', 'isOwner', 'isCreator', 'userRole', 'workspaceMembers',
            'collaborators'
        ));
    }

    public function update(Request $request, Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();
        $userRole  = $workspace->getUserRole($user);
        $isOwner   = $userRole === 'owner';

        // Only owner or project creator can update
        if (!$isOwner && $project->created_by !== $user->id) {
            abort(403, 'Only the owner or project creator can edit this project.');
        }

        $request->validate([
            'space_id'    => 'nullable|exists:spaces,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date|after_or_equal:today',
        ]);

        $project->update([
            'space_id'    => $request->space_id ?: null,
            'name'        => $request->name,
            'description' => $request->description,
            'due_date'    => $request->due_date,
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Project updated successfully!');
    }

    public function uploadThumbnail(Request $request, Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();
        $userRole  = $workspace->getUserRole($user);
        $isOwner   = $userRole === 'owner';

        // Only owner or project creator can update thumbnail
        if (!$isOwner && $project->created_by !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'thumbnail' => 'required|image|max:10240', // 10MB max
        ]);

        if ($project->thumbnail) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($project->thumbnail);
        }

        $path = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        $project->update(['thumbnail' => $path]);

        return response()->json([
            'success' => true,
            'url'     => \Illuminate\Support\Facades\Storage::url($path),
            'message' => 'Thumbnail updated successfully!'
        ]);
    }

    public function destroy(Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();
        $userRole  = $workspace->getUserRole($user);

        if ($userRole !== 'owner' && $project->created_by !== $user->id) {
            abort(403, 'Only the workspace owner or project creator can delete this project.');
        }

        $name = $project->name;
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project "' . $name . '" deleted successfully!');
    }

    /**
     * Approve a pending project (owner only).
     */
    public function approve(Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $userRole  = $workspace->getUserRole(Auth::user());

        if ($userRole !== 'owner') {
            abort(403, 'Only the workspace owner can approve projects.');
        }

        $project->update(['approval_status' => 'approved']);

        return back()->with('success', 'Project "' . $project->name . '" has been approved!');
    }

    /**
     * Reject a pending project (owner only).
     */
    public function reject(Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $userRole  = $workspace->getUserRole(Auth::user());

        if ($userRole !== 'owner') {
            abort(403, 'Only the workspace owner can reject projects.');
        }

        $project->update(['approval_status' => 'rejected']);

        return back()->with('success', 'Project "' . $project->name . '" has been rejected.');
    }

    /**
     * Transfer project creator/ownership to another user (owner only).
     */
    public function transferOwnership(Request $request, Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $userRole  = $workspace->getUserRole(Auth::user());
        $isOwner   = $userRole === 'owner';

        if (!$isOwner) {
            abort(403, 'Only the workspace owner can transfer project ownership.');
        }

        $request->validate([
            'new_creator_id' => 'required|exists:users,id',
        ]);

        $newCreator = User::findOrFail($request->new_creator_id);

        // Ensure new creator is a workspace member
        if (!$workspace->hasUser($newCreator)) {
            return back()->withErrors(['new_creator_id' => 'The selected user is not a member of this workspace.']);
        }

        $project->update(['created_by' => $newCreator->id]);

        return back()->with('success', 'Project creator transferred to ' . $newCreator->first_name . ' ' . $newCreator->last_name . '.');
    }
}
