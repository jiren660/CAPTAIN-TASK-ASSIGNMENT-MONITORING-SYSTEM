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
                               $q->where(function ($sq) use ($user) {
                                   $sq->where(function ($appQ) use ($user) {
                                       $appQ->where('approval_status', 'approved')
                                            ->where(function ($visQ) use ($user) {
                                                $visQ->where('is_public', true)
                                                     ->orWhere('created_by', $user->id)
                                                     ->orWhereHas('tasks.assignees', fn($aq) => $aq->where('users.id', $user->id));
                                            });
                                   })->orWhere('created_by', $user->id);
                               });
                           }
                       }])
                       ->get();

        $standaloneProjects = Project::where('workspace_id', $workspace->id)
                                     ->whereNull('space_id')
                                     ->when(!$isOwner, fn($q) => $q->where(function ($sq) use ($user) {
                                         $sq->where('approval_status', 'approved')
                                            ->where(function($ssq) use ($user) {
                                                $ssq->where('is_public', true)
                                                    ->orWhere('created_by', $user->id)
                                                    ->orWhereHas('tasks.assignees', fn($aq) => $aq->where('users.id', $user->id));
                                            });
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
        $user = Auth::user();
        $userRole = $workspace->getUserRole($user);
        
        if ($userRole === 'guest') {
            return redirect()->route('projects.index')->with('error', 'Guests cannot create projects.');
        }

        if ($userRole === 'owner') {
            $spaces = Space::where('workspace_id', $workspace->id)->get();
        } else {
            $spaces = $user->spaces()->where('workspace_id', $workspace->id)->get();
        }

        return view('projects.create', compact('spaces', 'workspace'));
    }

    public function store(Request $request)
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();
        $userRole  = $workspace->getUserRole($user);

        if ($userRole === 'guest') {
            return redirect()->route('projects.index')->with('error', 'Guests cannot create projects.');
        }

        if ($request->filled('due_date') && $request->filled('due_time')) {
            $request->merge([
                'due_date' => $request->input('due_date') . ' ' . $request->input('due_time')
            ]);
        }

        $spaceValidation = 'nullable|exists:spaces,id';
        if ($userRole !== 'owner') {
            $allowedSpaces = $user->spaces()->where('workspace_id', $workspace->id)->pluck('spaces.id')->toArray();
            if (empty($allowedSpaces)) {
                return redirect()->back()->with('error', 'You must belong to at least one space to create a project.');
            }
            $spaceValidation = 'required|in:' . implode(',', $allowedSpaces);
        }

        $request->validate([
            'space_id'    => $spaceValidation,
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date|after_or_equal:today',
            'thumbnail'   => 'nullable|image|max:10240',
        ]);

        // Space admins get pending status; owners get approved automatically
        $approvalStatus = ($userRole === 'owner') ? 'approved' : 'pending';

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $request->merge(['is_public' => $request->has('is_public')]);

        $project = Project::create([
            'workspace_id'    => $workspace->id,
            'space_id'        => $request->space_id ?: null,
            'name'            => $request->name,
            'description'     => $request->description,
            'is_public'       => $request->is_public,
            'due_date'        => $request->due_date,
            'created_by'      => Auth::id(),
            'approval_status' => $approvalStatus,
            'thumbnail'       => $thumbnailPath,
        ]);

        if ($approvalStatus === 'pending') {
            $owner = $workspace->users()->wherePivot('workspace_role', 'owner')->first();
            if ($owner) {
                $owner->notify(new \App\Notifications\ProjectCreatedNotification($project, $user));
            }
        }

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
        $isCreator = $project->created_by === $user->id;

        // Block non-owners from seeing pending/rejected projects (unless they created it)
        if (in_array($project->approval_status, ['pending', 'rejected']) && !$isOwner && !$isCreator) {
            abort(403, 'This project is not accessible.');
        }

        // Visibility Check for Approved Projects
        if ($project->approval_status === 'approved' && !$isOwner && !$isCreator) {
            $isAssignee = $project->tasks()->whereHas('assignees', fn($q) => $q->where('users.id', $user->id))->exists();
            if (!$project->is_public && !$isAssignee) {
                abort(403, 'You do not have permission to view this private project.');
            }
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

        $pinnedAttachments = $project->tasks->flatMap(function ($task) {
            return $task->comments->filter(fn($c) => $c->is_pinned && $c->attachment_path);
        })->values();

        $collaborators = $project->tasks->flatMap(function ($task) {
            return $task->assignees;
        })->unique('id')->values();

        $workspaceMembers = $isOwner
            ? $workspace->users()->where('users.id', '!=', $project->created_by)->get()
            : collect();

        $spaces = Space::where('workspace_id', $workspace->id)->get();

        return view('projects.show', compact(
            'project', 'progressPercentage', 'totalTasks', 'completedTasks',
            'pinnedAttachments', 'isOwner', 'isCreator', 'userRole', 'workspaceMembers',
            'collaborators', 'spaces'
        ));
    }

    public function update(Request $request, Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();
        $userRole  = $workspace->getUserRole($user);
        $isOwner   = $userRole === 'owner';

        if (!$isOwner && $project->created_by !== $user->id) {
            abort(403, 'Only the owner or project creator can edit this project.');
        }

        if ($request->filled('due_date') && $request->filled('due_time')) {
            $request->merge([
                'due_date' => $request->input('due_date') . ' ' . $request->input('due_time')
            ]);
        }

        $spaceValidation = 'nullable|exists:spaces,id';
        if (!$isOwner) {
            $allowedSpaces = $user->spaces()->where('workspace_id', $workspace->id)->pluck('spaces.id')->toArray();
            if (empty($allowedSpaces)) {
                return redirect()->back()->with('error', 'You must belong to at least one space to edit this project.');
            }
            $spaceValidation = 'required|in:' . implode(',', $allowedSpaces);
        }

        $request->validate([
            'space_id'    => $spaceValidation,
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
        ]);

        $request->merge(['is_public' => $request->has('is_public')]);

        $project->update([
            'space_id'    => $request->space_id ?: null,
            'name'        => $request->name,
            'description' => $request->description,
            'is_public'   => $request->is_public,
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

        if (!$isOwner && $project->created_by !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'thumbnail' => 'required|image|max:10240', 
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

        $project->update([
            'approval_status' => 'approved',
            'rejection_reason' => null
        ]);

        if ($project->creator && $project->creator->id !== Auth::id()) {
            $project->creator->notify(new \App\Notifications\ProjectStatusUpdatedNotification($project, Auth::user(), 'approved'));
        }

        return back()->with('success', 'Project "' . $project->name . '" has been approved!');
    }

    /**
     * Reject a pending project (owner only).
     */
    public function reject(Request $request, Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $userRole  = $workspace->getUserRole(Auth::user());

        if ($userRole !== 'owner') {
            abort(403, 'Only the workspace owner can reject projects.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $project->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        if ($project->creator && $project->creator->id !== Auth::id()) {
            $project->creator->notify(new \App\Notifications\ProjectStatusUpdatedNotification($project, Auth::user(), 'rejected'));
        }

        return back()->with('success', 'Project "' . $project->name . '" has been rejected.');
    }

    /**
     * Resubmit a rejected project for approval (creator only).
     */
    public function resubmit(Project $project)
    {
        $workspace = $this->getActiveWorkspace();
        $user      = Auth::user();

        if ($project->created_by !== $user->id) {
            abort(403, 'Only the creator can resubmit this project.');
        }

        $project->update([
            'approval_status' => 'pending',
            'rejection_reason' => null
        ]);

        // Notify owner
        $owner = $workspace->users()->wherePivot('workspace_role', 'owner')->first();
        if ($owner) {
            $owner->notify(new \App\Notifications\ProjectCreatedNotification($project, $user));
        }

        return redirect()->route('projects.show', $project)->with('success', 'Project resubmitted for approval!');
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

        // Find a space the new creator belongs to within this workspace.
        // Prefer a space where they are an admin, otherwise take any space they belong to.
        $newSpaceId = null;
        $creatorSpaces = $newCreator->spaces()
            ->whereHas('workspace', fn($q) => $q->where('workspaces.id', $workspace->id))
            ->get();

        if ($creatorSpaces->isNotEmpty()) {
            // Prefer admin role, otherwise pick the first one
            $adminSpace = $creatorSpaces->firstWhere(fn($s) => $s->pivot->role === 'space_admin');
            $newSpaceId = $adminSpace ? $adminSpace->id : $creatorSpaces->first()->id;
        }

        // Update creator and space
        $project->update([
            'created_by' => $newCreator->id,
            'space_id'   => $newSpaceId,
        ]);

        // Remove all assignees from every task in this project
        $project->tasks()->each(function ($task) {
            $task->assignees()->detach();
        });

        return back()->with('success', 'Project transferred to ' . $newCreator->first_name . ' ' . $newCreator->last_name . '. Space updated and all task assignees have been cleared.');
    }
}
