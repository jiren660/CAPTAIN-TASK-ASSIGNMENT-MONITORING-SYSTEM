<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Space;
use App\Models\Task;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $workspaceId = session('active_workspace_id');
        $workspace = Workspace::findOrFail($workspaceId);

        $userRole = $workspace->getUserRole($user);
        $isPrivileged = in_array($userRole, ['owner', 'space_admin']);

        // Fetch spaces the user has access to
        $spaceQuery = Space::where('workspace_id', $workspaceId);
        if (!$isPrivileged) {
            $spaceQuery->whereHas('members', fn($q) => $q->where('users.id', $user->id));
        }
        $spaces = $spaceQuery->with('projects')->get();
        $projectIds = $spaces->flatMap(fn($s) => $s->projects->pluck('id'));

        // 1. Tasks Due Today
        $tasksDueTodayCount = Task::whereIn('project_id', $projectIds)
            ->whereDate('due_date', today())
            ->where('status', '!=', 'Done')
            ->count();

        $tasksDueYesterdayCount = Task::whereIn('project_id', $projectIds)
            ->whereDate('due_date', today()->subDay())
            ->where('status', '!=', 'Done')
            ->count();

        $todayVsYesterday = $tasksDueTodayCount - $tasksDueYesterdayCount;

        // 2. Completed This Week
        $completedThisWeekCount = Task::whereIn('project_id', $projectIds)
            ->where('status', 'Done')
            ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $completedLastWeekCount = Task::whereIn('project_id', $projectIds)
            ->where('status', 'Done')
            ->whereBetween('updated_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])
            ->count();

        $weekVsLastWeek = 0;
        if ($completedLastWeekCount > 0) {
            $weekVsLastWeek = round((($completedThisWeekCount - $completedLastWeekCount) / $completedLastWeekCount) * 100);
        } elseif ($completedThisWeekCount > 0) {
            $weekVsLastWeek = 100;
        }

        // 3. Time Logged
        $taskIds = Task::whereIn('project_id', $projectIds)->pluck('id');
        $totalMinutes = DB::table('time_entries')
            ->whereIn('task_id', $taskIds)
            ->sum('duration_minutes') ?? 0;

        $timeLoggedHours = floor($totalMinutes / 60);
        $timeLoggedMinutes = $totalMinutes % 60;

        $activeProjectsCount = Project::whereIn('id', $projectIds)
            ->where('status', 'active')
            ->count();

        // 4. Recent Tasks (project tasks + standalone tasks)
        $recentTasks = Task::whereNull('parent_task_id')
            ->where(function ($q) use ($projectIds, $workspaceId) {
                $q->whereIn('project_id', $projectIds)
                  ->orWhere(function ($q2) use ($workspaceId) {
                      $q2->whereNull('project_id')
                         ->where('workspace_id', $workspaceId);
                  });
            })
            ->with(['project', 'assignees'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'workspace',
            'tasksDueTodayCount',
            'todayVsYesterday',
            'completedThisWeekCount',
            'weekVsLastWeek',
            'timeLoggedHours',
            'timeLoggedMinutes',
            'activeProjectsCount',
            'recentTasks'
        ));
    }
}
