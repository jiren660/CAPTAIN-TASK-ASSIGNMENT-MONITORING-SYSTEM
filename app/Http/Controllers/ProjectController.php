<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Space;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $workspaceId = session('active_workspace_id');
        $spaces = Space::where('workspace_id', $workspaceId)->with('projects')->get();
        return view('projects.index', compact('spaces'));
    }

    public function create()
    {
        $workspaceId = session('active_workspace_id');
        $spaces = Space::where('workspace_id', $workspaceId)->get();
        return view('projects.create', compact('spaces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'space_id' => 'required|exists:spaces,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Project::create([
            'space_id' => $request->space_id,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project created successfully!');
    }
}
