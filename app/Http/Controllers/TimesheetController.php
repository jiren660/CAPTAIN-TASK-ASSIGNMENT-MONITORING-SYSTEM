<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Space;
use Illuminate\Http\Request;

class TimesheetController extends Controller
{
    public function index()
    {
        $workspaceId = session('active_workspace_id');

        if (!$workspaceId) {
            return redirect()->route('dashboard')->with('error', 'Please select a workspace first.');
        }

        // Fetch all tasks in the active workspace that have a due date
        // Includes both project tasks and standalone tasks
        $tasks = Task::whereNotNull('due_date')
            ->where(function ($query) use ($workspaceId) {
                $query->whereHas('project.space', function ($q) use ($workspaceId) {
                    $q->where('workspace_id', $workspaceId);
                })->orWhere(function ($q) use ($workspaceId) {
                    $q->whereNull('project_id')
                      ->where('workspace_id', $workspaceId);
                });
            })
            ->with(['project', 'assignees'])
            ->get();

        // Map tasks into a simplified array for the Alpine calendar
        $formattedTasks = $tasks->map(function ($task) {
            return [
                'id' => $task->id,
                'hashid' => $task->getRouteKey(),
                'title' => $task->title,
                'due_date' => $task->due_date ? $task->due_date->format('Y-m-d') : null,
                'status' => $task->status,
                'priority' => $task->priority,
                'priority_color' => $task->getPriorityColorClass(),
                'status_color' => $task->getStatusColorClass(),
                'project_name' => $task->project ? $task->project->name : 'Standalone Task',
                'description' => $task->description ?? '',
                'view_url' => route('tasks.show', $task),
            ];
        });

        // Compute Overdue Tasks (due date in past and status not Done)
        $overdueTasks = $tasks->filter(function ($task) {
            return $task->due_date && $task->due_date->isPast() && $task->status !== 'Done';
        })->sortBy('due_date');

        // Compute Upcoming Tasks (due date in next 7 days and status not Done)
        $today = now()->startOfDay();
        $sevenDaysLater = now()->addDays(7)->endOfDay();
        $upcomingTasks = $tasks->filter(function ($task) use ($today, $sevenDaysLater) {
            return $task->due_date && 
                   $task->due_date->between($today, $sevenDaysLater) && 
                   $task->status !== 'Done';
        })->sortBy('due_date');

        return view('timesheets.index', [
            'tasksJson' => $formattedTasks->toJson(),
            'overdueTasks' => $overdueTasks,
            'upcomingTasks' => $upcomingTasks,
        ]);
    }
}
