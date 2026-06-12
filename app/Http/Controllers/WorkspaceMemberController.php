<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use App\Models\WorkspaceJoinRequest;
use Illuminate\Http\Request;

class WorkspaceMemberController extends Controller
{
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

    private function authorizeOwner(Workspace $workspace): void
    {
        $role = $workspace->getUserRole(auth()->user());
        abort_if($role !== 'owner', 403, 'Only the workspace owner can do this.');
    }
}
