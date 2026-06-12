<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WorkspaceController extends Controller
{
    public function index()
    {
        $workspaces = Workspace::with('creator')->get();
        return view('admin.workspaces.index', compact('workspaces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:150',
            'owner_id'    => 'required|exists:users,id',
            'type'        => 'required|in:company,team,personal',
            'description' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $workspace = Workspace::create([
                'name'        => $request->name,
                'slug'        => Str::slug($request->name) . '-' . Str::random(4),
                'description' => $request->description,
                'type'        => $request->type,
                'join_code'   => strtoupper(Str::random(8)),
                'created_by'  => auth()->id(),
            ]);

            $workspace->users()->attach($request->owner_id, [
                'workspace_role' => 'owner',
            ]);

            DB::commit();
            return back()->with('success', 'Workspace created and owner assigned successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create workspace: ' . $e->getMessage());
        }
    }
}
