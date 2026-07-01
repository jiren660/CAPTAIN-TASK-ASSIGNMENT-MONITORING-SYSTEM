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
    public function index(Request $request)
    {
        $query = Workspace::with('creator');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('join_code', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $sort = $request->get('sort', 'created_at');
        $dir  = $request->get('dir', 'desc');
        $allowedSorts = ['name', 'created_at', 'type'];

        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $dir === 'asc' ? 'asc' : 'desc');
        }
        
        if ($sort !== 'created_at') {
            $query->orderBy('created_at', 'desc');
        }

        $workspaces = $query->paginate(15)->withQueryString();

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

    public function update(Request $request, Workspace $workspace)
    {
        $request->validate([
            'name'        => 'required|string|max:150',
            'type'        => 'required|in:company,team,personal',
            'description' => 'nullable|string|max:500',
        ]);

        $workspace->update([
            'name'        => $request->name,
            'type'        => $request->type,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Workspace "' . $workspace->name . '" updated by system admin.');
    }

    public function destroy(Workspace $workspace)
    {
        $name = $workspace->name;
        $workspace->delete();
        return back()->with('success', 'Workspace "' . $name . '" has been permanently deleted.');
    }
}
