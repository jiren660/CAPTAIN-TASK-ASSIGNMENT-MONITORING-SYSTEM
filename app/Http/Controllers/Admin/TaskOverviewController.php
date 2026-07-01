<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Project;
use App\Models\Workspace;
use App\Models\Space;
use App\Models\User;
use Illuminate\Http\Request;

class TaskOverviewController extends Controller
{
    public function index(Request $request)
    {
        // --- Global stats ---
        $totalTasks      = Task::whereNull('parent_task_id')->count();
        $doneTasks       = Task::whereNull('parent_task_id')->where('status', 'Done')->count();
        $inProgressTasks = Task::whereNull('parent_task_id')->where('status', 'In Progress')->count();
        $overdueTasks    = Task::whereNull('parent_task_id')
                               ->where('due_date', '<', now())
                               ->where('status', '!=', 'Done')
                               ->count();
        $blockedTasks    = Task::whereNull('parent_task_id')->where('status', 'Blocked')->count();
        $totalProjects   = Project::count();

        // Completion rate
        $completionRate = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;

        // --- Filterable task query ---
        $query = Task::whereNull('parent_task_id')
                     ->with(['project.space.workspace', 'assignees', 'creator']);

        if ($request->filled('workspace')) {
            $query->whereHas('project.space.workspace', fn($q) => $q->where('workspaces.id', $request->workspace));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('due')) {
            match($request->due) {
                'today'   => $query->whereDate('due_date', today()),
                'overdue' => $query->where('due_date', '<', now())->where('status', '!=', 'Done'),
                'week'    => $query->whereBetween('due_date', [today(), today()->addDays(7)]),
                default   => null,
            };
        }

        $sort = $request->get('sort', 'created_at');
        $dir  = $request->get('dir', 'desc');
        $allowedSorts = ['title', 'due_date', 'priority', 'status', 'created_at'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $dir === 'asc' ? 'asc' : 'desc');
        }

        $tasks      = $query->paginate(25)->withQueryString();
        $workspaces = Workspace::orderBy('name')->get();

        // Breakdown by status for mini chart
        $statusBreakdown = Task::whereNull('parent_task_id')
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Priority breakdown
        $priorityBreakdown = Task::whereNull('parent_task_id')
            ->selectRaw('priority, count(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        // Top assignees by task count
        $topAssignees = User::withCount(['taskAssignees as tasks_count' => fn($q) => $q->whereNull('parent_task_id')])
                            ->orderByDesc('tasks_count')
                            ->limit(5)
                            ->get();

        return view('admin.tasks.index', compact(
            'tasks', 'workspaces',
            'totalTasks', 'doneTasks', 'inProgressTasks', 'overdueTasks', 'blockedTasks',
            'totalProjects', 'completionRate',
            'statusBreakdown', 'priorityBreakdown', 'topAssignees'
        ));
    }
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'status'   => 'required|in:To Do,In Progress,In Review,Done,Blocked',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);
        $task->update($request->only('title', 'status', 'priority'));
        return back()->with('success', 'Task updated by system admin.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Task deleted by system admin.');
    }
}
