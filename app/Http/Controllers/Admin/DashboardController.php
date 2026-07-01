<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $startOfMonth = now()->startOfMonth();
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth = now()->subMonth()->endOfMonth();
        $startOfWeek = now()->startOfWeek();

        // Workspaces
        $totalWorkspaces = Workspace::count();
        $workspacesThisMonth = Workspace::where('created_at', '>=', $startOfMonth)->count();

        // Users
        $totalUsers = User::count();
        $usersThisMonth = User::where('created_at', '>=', $startOfMonth)->count();
        $usersLastMonth = User::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        
        $userGrowth = $usersLastMonth > 0 ? round((($usersThisMonth - $usersLastMonth) / $usersLastMonth) * 100) : ($usersThisMonth > 0 ? 100 : 0);
        $userGrowthPrefix = $userGrowth >= 0 ? '+' : '';

        // Projects
        $totalProjects = Project::count();
        $projectsThisWeek = Project::where('created_at', '>=', $startOfWeek)->count();

        // System Activity
        $activities = collect()
            ->concat(Workspace::latest()->take(3)->get()->map(fn($w) => (object)[
                'icon' => 'bx-buildings',
                'bgClass' => 'bg-blue-50 text-blue-600',
                'title' => 'New Workspace Created',
                'desc' => 'Workspace "' . $w->name . '" was provisioned.',
                'date' => $w->created_at
            ]))
            ->concat(User::latest()->take(3)->get()->map(fn($u) => (object)[
                'icon' => 'bx-user-plus',
                'bgClass' => 'bg-emerald-50 text-emerald-600',
                'title' => 'New User Registered',
                'desc' => $u->first_name . ' ' . $u->last_name . ' joined the platform.',
                'date' => $u->created_at
            ]))
            ->concat(Project::latest()->take(3)->get()->map(fn($p) => (object)[
                'icon' => 'bx-briefcase',
                'bgClass' => 'bg-purple-50 text-purple-600',
                'title' => 'New Project Created',
                'desc' => 'Project "' . $p->name . '" was created.',
                'date' => $p->created_at
            ]))
            ->sortByDesc('date')
            ->take(5)
            ->values();

        return view('admin.dashboard', compact(
            'totalWorkspaces', 'workspacesThisMonth',
            'totalUsers', 'userGrowthPrefix', 'userGrowth',
            'totalProjects', 'projectsThisWeek',
            'activities'
        ));
    }
}
