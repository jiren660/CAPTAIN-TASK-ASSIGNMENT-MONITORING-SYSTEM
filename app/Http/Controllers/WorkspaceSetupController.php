<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use App\Models\WorkspaceJoinRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WorkspaceSetupController extends Controller
{
    public function show()
    {
        $workspaces = Workspace::select('id', 'name', 'type', 'description')
                               ->whereNotNull('name')
                               ->get();
        $hasWorkspaces = auth()->user()->workspaces()->count() > 0;
        return view('workspace.setup', compact('workspaces', 'hasWorkspaces'));
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:150',
            'type'        => 'required|in:company,team,personal',
            'description' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $workspace = Workspace::create([
                'name'        => $data['name'],
                'slug'        => Str::slug($data['name']) . '-' . Str::random(4),
                'description' => $data['description'] ?? null,
                'type'        => $data['type'],
                'join_code'   => strtoupper(Str::random(8)),
                'created_by'  => auth()->id(),
            ]);

            $workspace->users()->attach(auth()->id(), [
                'workspace_role' => 'owner',
            ]);

            DB::commit();
            return redirect()->route('dashboard')
                             ->with('success', 'Workspace "' . $workspace->name . '" created!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create workspace: ' . $e->getMessage());
        }
    }

    public function joinByCode(Request $request)
    {
        $request->validate([
            'join_code' => 'required|string|size:8',
        ]);

        $workspace = Workspace::where('join_code', strtoupper($request->join_code))->first();

        if (!$workspace) {
            return back()->withErrors(['join_code' => 'Invalid or expired invite code.'])->withInput();
        }

        $user = auth()->user();

        if ($workspace->hasUser($user)) {
            return back()->withErrors(['join_code' => 'You are already a member of this workspace.'])->withInput();
        }

        $workspace->users()->attach($user->id, [
            'workspace_role' => 'guest',
        ]);

        return redirect()->route('dashboard')
                         ->with('success', 'You joined "' . $workspace->name . '" as a guest!');
    }

    public function requestJoin(Request $request)
    {
        $request->validate([
            'workspace_id' => 'required|exists:workspaces,id',
            'message'      => 'nullable|string|max:300',
        ]);

        $workspace = Workspace::findOrFail($request->workspace_id);
        $user = auth()->user();

        if ($workspace->hasUser($user)) {
            return back()->with('error', 'You are already a member of this workspace.');
        }

        $existing = WorkspaceJoinRequest::where('workspace_id', $workspace->id)
                                        ->where('user_id', $user->id)
                                        ->first();

        if ($existing) {
            if ($existing->status === 'pending') {
                return back()->with('error', 'You already have a pending request for this workspace.');
            }
            // Allow re-request if rejected
            $existing->update(['status' => 'pending', 'message' => $request->message]);
        } else {
            WorkspaceJoinRequest::create([
                'workspace_id' => $workspace->id,
                'user_id'      => $user->id,
                'message'      => $request->message,
            ]);
        }

        return back()->with('success', 'Join request sent! The workspace owner will review it.');
    }

    public function switch(Workspace $workspace)
    {
        $user = auth()->user();

        if (!$workspace->hasUser($user)) {
            abort(403, 'You do not have access to this workspace.');
        }

        session(['active_workspace_id' => $workspace->id]);

        return redirect()->route('dashboard');
    }
}
