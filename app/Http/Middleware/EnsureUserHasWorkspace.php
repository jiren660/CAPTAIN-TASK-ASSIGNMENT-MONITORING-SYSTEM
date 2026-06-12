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

        return $next($request);
    }
}
