<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use App\Models\WorkspaceJoinRequest;
use Illuminate\Http\Request;

class WorkspaceMemberController extends Controller
{
    /** Show workspace members and team settings */
    public function index(Workspace $workspace)
    {
        $role = $workspace->getUserRole(auth()->user());
        
        $members = $workspace->users()->with(['spaces' => function ($query) use ($workspace) {
            $query->where('workspace_id', $workspace->id);
        }])->orderBy('first_name')->get();

        $spaces = $workspace->spaces()->with(['members' => function ($q) {
            $q->orderBy('first_name');
        }])->get();
        
        $pendingRequests = $role === 'owner' ? $workspace->joinRequests()->where('status', 'pending')->count() : 0;

        return view('workspace.members', compact('workspace', 'members', 'spaces', 'role', 'pendingRequests'));
    }

    /** Show pending join requests for a workspace (owner only) */
    public function requests(Workspace $workspace)
    {
        $this->authorizeOwner($workspace);

        $requests = $workspace->joinRequests()
                              ->with('user')
                              ->where('status', 'pending')
                              ->latest()
                              ->get();

        return view('workspace.requests', compact('workspace', 'requests'));
    }

    /** Accept a join request */
    public function accept(Workspace $workspace, WorkspaceJoinRequest $joinRequest)
    {
        $this->authorizeOwner($workspace);

        $workspace->users()->attach($joinRequest->user_id, [
            'workspace_role' => 'guest',
        ]);

        $joinRequest->update(['status' => 'accepted']);

        return back()->with('success', $joinRequest->user->first_name . ' has been added as a guest.');
    }

    /** Reject a join request */
    public function reject(Workspace $workspace, WorkspaceJoinRequest $joinRequest)
    {
        $this->authorizeOwner($workspace);
        $joinRequest->update(['status' => 'rejected']);

        return back()->with('success', 'Request rejected.');
    }

    /** Regenerate the workspace join code */
    public function regenerateCode(Workspace $workspace)
    {
        $this->authorizeOwner($workspace);
        $code = $workspace->regenerateJoinCode();

        return back()->with('success', 'New join code: ' . $code);
    }

    /** Update a member's role */
    public function updateRole(Request $request, Workspace $workspace)
    {
        $this->authorizeOwner($workspace);

        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'workspace_role' => 'required|in:space_admin,member,guest',
        ]);

        $workspace->users()->updateExistingPivot($request->user_id, [
            'workspace_role' => $request->workspace_role,
        ]);

        return back()->with('success', 'Member role updated.');
    }

    /** Remove a member from the workspace */
    public function removeMember(Request $request, Workspace $workspace, \App\Models\User $user)
    {
        $this->authorizeOwner($workspace);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot remove yourself from the workspace.');
        }

        if (!$workspace->hasUser($user)) {
            abort(404);
        }

        // Remove from all spaces in this workspace first
        $spaceIds = $workspace->spaces()->pluck('id');
        $user->spaces()->detach($spaceIds);

        // Remove from workspace
        $workspace->users()->detach($user->id);

        return back()->with('success', 'Member removed from workspace successfully.');
    }

    /** Update workspace settings */
    public function updateSettings(Request $request, Workspace $workspace)
    {
        $this->authorizeOwner($workspace);

        $request->validate([
            'allow_space_admin_add_members' => 'boolean',
            'allow_space_admin_add_guests' => 'boolean',
        ]);

        $workspace->update([
            'allow_space_admin_add_members' => $request->has('allow_space_admin_add_members'),
            'allow_space_admin_add_guests' => $request->has('allow_space_admin_add_guests'),
        ]);

        return back()->with('success', 'Workspace settings updated.');
    }

    /** Transfer a member to a different space (drag-and-drop) */
    public function transferSpace(Request $request, Workspace $workspace, \App\Models\User $user)
    {
        $this->authorizeOwner($workspace);

        $request->validate([
            'space_id' => 'nullable',
            'role'     => 'required|in:space_admin,member,guest,unassigned',
        ]);

        // Remove from all spaces in this workspace first
        $spaceIds = $workspace->spaces()->pluck('id');
        $user->spaces()->detach($spaceIds);

        // Attach to new space only if a valid space_id was supplied
        $spaceId = $request->space_id;
        $workspaceUser = $workspace->users()->where('user_id', $user->id)->first();

        if ($spaceId && $spaceId !== 'null') {
            $space = $workspace->spaces()->find((int) $spaceId);
            if (!$space) {
                return response()->json(['message' => 'Space not found in this workspace.'], 404);
            }
            $space->members()->attach($user->id, ['role' => $request->role]);

            // If the user was a guest, upgrade them to a member since they now have space access
            if ($workspaceUser && $workspaceUser->pivot->workspace_role === 'guest') {
                $workspace->users()->updateExistingPivot($user->id, ['workspace_role' => 'member']);
            }
        } else {
            // Dragged to Unassigned or Guest pool
            if ($request->role === 'guest' || $request->role === 'unassigned') {
                $newWorkspaceRole = $request->role === 'guest' ? 'guest' : 'member';
                if ($workspaceUser && $workspaceUser->pivot->workspace_role !== 'owner' && $workspaceUser->pivot->workspace_role !== $newWorkspaceRole) {
                    $workspace->users()->updateExistingPivot($user->id, ['workspace_role' => $newWorkspaceRole]);
                }
            }
        }

        return response()->json(['success' => true]);
    }

    public function uploadLogo(Request $request, Workspace $workspace)
    {
        $this->authorizeOwner($workspace);

        $request->validate([
            'logo' => 'required|image|max:10240', // 10MB max
        ]);

        if ($workspace->logo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($workspace->logo);
        }

        $path = $request->file('logo')->store('workspaces/logos', 'public');
        $workspace->update(['logo' => $path]);

        return response()->json([
            'success' => true,
            'url'     => \Illuminate\Support\Facades\Storage::url($path),
            'message' => 'Workspace profile picture updated successfully!'
        ]);
    }

    private function authorizeOwner(Workspace $workspace): void
    {
        $role = $workspace->getUserRole(auth()->user());
        abort_if($role !== 'owner', 403, 'Only the workspace owner can do this.');
    }
}
