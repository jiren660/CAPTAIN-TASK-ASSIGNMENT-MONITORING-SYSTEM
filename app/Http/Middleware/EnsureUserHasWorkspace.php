<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasWorkspace
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // System admins never need a workspace
        if ($user->is_system_admin) {
            return $next($request);
        }

        // If user has no workspaces, redirect to the setup page
        if ($user->workspaces()->count() === 0) {
            return redirect()->route('workspace.setup');
        }

        // Ensure active_workspace_id is set in session and valid for the user
        if (!session()->has('active_workspace_id')) {
            $workspace = $user->workspaces()->first();
            if ($workspace) {
                session(['active_workspace_id' => $workspace->id]);
            }
        } else {
            $activeWorkspaceId = session('active_workspace_id');
            if (!$user->workspaces()->where('workspaces.id', $activeWorkspaceId)->exists()) {
                $workspace = $user->workspaces()->first();
                if ($workspace) {
                    session(['active_workspace_id' => $workspace->id]);
                }
            }
        }

        return $next($request);
    }
}
