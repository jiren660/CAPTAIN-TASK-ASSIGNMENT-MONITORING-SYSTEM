<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Models\User;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    private function getActiveWorkspace()
    {
        $activeWorkspaceId = session('active_workspace_id');
        if (!$activeWorkspaceId) {
            $activeWorkspaceId = auth()->user()->workspaces()->first()->id;
        }

        return auth()->user()->workspaces()->where('workspaces.id', $activeWorkspaceId)->firstOrFail();
    }

    public function index()
    {
        $workspace = $this->getActiveWorkspace();
        $spaces = $workspace->spaces()->withCount('members')->with('projects')->get();
        $userSpaceIds = auth()->user()->spaces()->where('workspace_id', $workspace->id)->pluck('spaces.id')->toArray();

        return view('spaces.index', compact('workspace', 'spaces', 'userSpaceIds'));
    }

    public function store(Request $request)
    {
        $workspace = $this->getActiveWorkspace();

        if ($workspace->pivot->workspace_role !== 'owner') {
            abort(403, 'Only workspace owners can create spaces.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
        ]);

        $workspace->spaces()->create([
            'name' => $data['name'],
            'description' => $data['description'],
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Space "' . $data['name'] . '" created successfully.');
    }

    public function show(Space $space)
    {
        $workspace = $this->getActiveWorkspace();

        if ($space->workspace_id !== $workspace->id) {
            abort(403, 'Unauthorized access to this space.');
        }
        
        $space->load('members', 'creator');

        $isOwner = $workspace->pivot->workspace_role === 'owner';
        $availableMembersQuery = $workspace->users()
            ->wherePivot('workspace_role', '!=', 'owner')
            ->whereDoesntHave('spaces', function ($q) use ($workspace) {
                $q->where('workspace_id', $workspace->id);
            });

        if (!$isOwner && !$workspace->allow_space_admin_add_guests) {
            $availableMembersQuery->wherePivot('workspace_role', '!=', 'guest');
        }

        $availableMembers = $availableMembersQuery->get();

        return view('spaces.show', compact('workspace', 'space', 'availableMembers'));
    }

    public function update(Request $request, Space $space)
    {
        $workspace = $this->getActiveWorkspace();

        if ($workspace->pivot->workspace_role !== 'owner') {
            abort(403, 'Only workspace owners can update spaces.');
        }

        if ($space->workspace_id !== $workspace->id) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
        ]);

        $space->update($data);

        return back()->with('success', 'Space updated successfully.');
    }

    public function addMember(Request $request, Space $space)
    {
        $workspace = $this->getActiveWorkspace();

        if ($space->workspace_id !== $workspace->id) {
            abort(403);
        }

        $isOwner = $workspace->pivot->workspace_role === 'owner';

        if (!$isOwner) {
            if (!$workspace->allow_space_admin_add_members) {
                abort(403, 'Space Admins are currently not allowed to manage members in this workspace.');
            }

            $isSpaceAdmin = $space->admins()->where('users.id', auth()->id())->exists();
            if (!$isSpaceAdmin) {
                abort(403, 'You do not have permission to add members to this space.');
            }
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:member,space_admin'
        ]);

        $user = User::findOrFail($request->user_id);
        
        // Get the target workspace member
        $workspaceUser = $workspace->users()->where('users.id', $user->id)->first();
        if (!$workspaceUser) {
            abort(403, 'User is not in this workspace.');
        }

        $isGuest = $workspaceUser->pivot->workspace_role === 'guest';
        if ($isGuest && !$isOwner && !$workspace->allow_space_admin_add_guests) {
            abort(403, 'Space Admins are not allowed to add guests to spaces.');
        }

        $space->members()->syncWithoutDetaching([
            $user->id => ['role' => $request->role]
        ]);

        // Upgrade guest to member since they now have space access
        if ($isGuest) {
            $workspace->users()->updateExistingPivot($user->id, ['workspace_role' => 'member']);
        }

        return back()->with('success', 'Member added to space successfully.');
    }

    public function updateRole(Request $request, Space $space, User $user)
    {
        $workspace = $this->getActiveWorkspace();

        if ($space->workspace_id !== $workspace->id) {
            abort(403);
        }

        if ($workspace->pivot->workspace_role !== 'owner') {
            if (!$workspace->allow_space_admin_add_members) {
                abort(403, 'Space Admins are currently not allowed to manage members in this workspace.');
            }

            $isSpaceAdmin = $space->admins()->where('users.id', auth()->id())->exists();
            if (!$isSpaceAdmin) {
                abort(403, 'You do not have permission to manage members in this space.');
            }
        }

        if ($user->id === auth()->id()) {
            abort(403, 'You cannot modify your own space role.');
        }

        $request->validate([
            'role' => 'required|in:member,space_admin'
        ]);

        $space->members()->updateExistingPivot($user->id, [
            'role' => $request->role
        ]);

        return back()->with('success', 'Member role updated.');
    }

    public function removeMember(Space $space, User $user)
    {
        $workspace = $this->getActiveWorkspace();

        if ($space->workspace_id !== $workspace->id) {
            abort(403);
        }

        if ($workspace->pivot->workspace_role !== 'owner') {
            if (!$workspace->allow_space_admin_add_members) {
                abort(403, 'Space Admins are currently not allowed to manage members in this workspace.');
            }

            $isSpaceAdmin = $space->admins()->where('users.id', auth()->id())->exists();
            if (!$isSpaceAdmin) {
                abort(403, 'You do not have permission to remove members from this space.');
            }
        }

        if ($user->id === auth()->id() && $workspace->pivot->workspace_role !== 'owner') {
            abort(403, 'You cannot remove yourself from the space.');
        }

        $space->members()->detach($user->id);

        return back()->with('success', 'Member removed from space.');
    }

    public function destroy(Request $request, Space $space)
    {
        $workspace = $this->getActiveWorkspace();

        if ($space->workspace_id !== $workspace->id) {
            abort(403, 'Unauthorized.');
        }

        if ($workspace->pivot->workspace_role !== 'owner') {
            abort(403, 'Only workspace owners can delete spaces.');
        }

        // Confirmation: owner must type the exact space name
        $request->validate([
            'confirm_name' => 'required|string',
        ]);

        if ($request->confirm_name !== $space->name) {
            return back()->withErrors(['confirm_name' => 'The space name you entered does not match. Please type the exact name to confirm deletion.']);
        }

        // Demote all space members to 'guest' in the workspace
        $spaceUserIds = $space->members()->pluck('users.id');
        foreach ($spaceUserIds as $userId) {
            // Don't demote the workspace owner
            $workspaceUser = $workspace->users()->where('users.id', $userId)->first();
            if ($workspaceUser && $workspaceUser->pivot->workspace_role !== 'owner') {
                $workspace->users()->updateExistingPivot($userId, ['workspace_role' => 'guest']);
            }
        }

        $spaceName = $space->name;
        $space->delete();

        return redirect()->route('spaces.index')
                         ->with('success', 'Space "' . $spaceName . '" has been deleted. All members have been moved to Guest.');
    }

    public function uploadLogo(Request $request, Space $space)
    {
        $workspace = $this->getActiveWorkspace();

        if ($space->workspace_id !== $workspace->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $isOwner = $workspace->pivot->workspace_role === 'owner';
        $isSpaceAdmin = $space->admins()->where('users.id', auth()->id())->exists();

        if (!$isOwner && !$isSpaceAdmin) {
            return response()->json(['success' => false, 'message' => 'Only workspace owners or space admins can upload space profiles.'], 403);
        }

        $request->validate([
            'logo' => 'required|image|max:10240', // 10MB max
        ]);

        if ($space->logo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($space->logo);
        }

        $path = $request->file('logo')->store('spaces/logos', 'public');
        $space->update(['logo' => $path]);

        return response()->json([
            'success' => true,
            'url' => \Illuminate\Support\Facades\Storage::url($path),
            'message' => 'Space profile updated successfully!'
        ]);
    }
}
