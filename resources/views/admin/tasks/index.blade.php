@extends('layouts.admin')
@section('title', 'Tasks Overview')
@section('header_title', 'Tasks Overview')

@section('content')

    
{{-- Admin Warning Banner --}}
<div class="bg-amber-50 border border-amber-200 rounded-2xl px-5 py-3.5 mb-5 flex items-center gap-3">
    <i class='bx bx-shield-quarter text-amber-500 text-xl shrink-0'></i>
    <p class="text-sm font-bold text-amber-700">
        <span class="font-black">System Admin Mode:</span> Changes to tasks here are privileged overrides affecting workspace users.
    </p>
</div>

{{-- ─── Stat Cards Row ─────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        {{-- Total Tasks --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Total Tasks</div>
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                    <i class='bx bx-task'></i>
                </div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ $totalTasks }}</div>
            <div class="text-sm text-slate-400 font-bold mt-2">Across all workspaces</div>
        </div>

        {{-- In Progress --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">In Progress</div>
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl">
                    <i class='bx bx-run'></i>
                </div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ $inProgressTasks }}</div>
            <div class="text-sm text-indigo-600 font-bold mt-2 flex items-center">
                <i class='bx bx-trending-up mr-1'></i> Active right now
            </div>
        </div>

        {{-- Done --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Completed</div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">
                    <i class='bx bx-check-circle'></i>
                </div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ $doneTasks }}</div>
            <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center">
                <i class='bx bx-trending-up mr-1'></i> {{ $completionRate }}% completion rate
            </div>
        </div>

        {{-- Overdue --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Overdue / Blocked</div>
                <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-xl">
                    <i class='bx bx-error-circle'></i>
                </div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ $overdueTasks + $blockedTasks }}</div>
            <div class="text-sm text-red-500 font-bold mt-2">Needs attention</div>
        </div>
    </div>

    {{-- ── Two-Column: Breakdown + Top Assignees ─────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

        {{-- Status Breakdown --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h2 class="font-extrabold text-lg text-slate-800">Status Breakdown</h2>
                <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    <i class='bx bx-bar-chart-alt-2'></i>
                </div>
            </div>
            @php
                $statusColors = [
                    'To Do'       => ['bar'=>'bg-slate-300',   'text'=>'text-slate-600',   'dot'=>'bg-slate-400'],
                    'In Progress' => ['bar'=>'bg-indigo-500',  'text'=>'text-indigo-700',  'dot'=>'bg-indigo-500'],
                    'In Review'   => ['bar'=>'bg-purple-400',  'text'=>'text-purple-700',  'dot'=>'bg-purple-400'],
                    'Blocked'     => ['bar'=>'bg-orange-400',  'text'=>'text-orange-700',  'dot'=>'bg-orange-400'],
                    'Done'        => ['bar'=>'bg-emerald-400', 'text'=>'text-emerald-700', 'dot'=>'bg-emerald-400'],
                ];
            @endphp
            <div class="px-6 py-5 space-y-4">
                @foreach($statusColors as $status => $colors)
                @php $count = $statusBreakdown[$status] ?? 0; $pct = $totalTasks > 0 ? round($count/$totalTasks*100) : 0; @endphp
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <span class="text-sm font-bold text-slate-700 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $colors['dot'] }}"></span>{{ $status }}
                        </span>
                        <span class="text-sm font-black text-slate-600">{{ $count }} <span class="text-slate-400 font-medium text-xs">({{ $pct }}%)</span></span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full {{ $colors['bar'] }} rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Top Assignees --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h2 class="font-extrabold text-lg text-slate-800">Top Assignees</h2>
                <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center">
                    <i class='bx bx-user-check'></i>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($topAssignees->where('tasks_count','>',0) as $i => $assignee)
                <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors">
                    <span class="text-xs font-black text-slate-300 w-5 shrink-0 text-center">#{{ $i+1 }}</span>
                    <x-avatar :user="$assignee" size="w-9 h-9 border border-slate-200" />
                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-slate-900 truncate">{{ $assignee->first_name }} {{ $assignee->last_name }}</div>
                        <div class="text-sm font-bold text-slate-500 truncate">{{ $assignee->email }}</div>
                    </div>
                    <div class="shrink-0 text-right">
                        <div class="text-lg font-black text-slate-900">{{ $assignee->tasks_count }}</div>
                        <div class="text-xs font-bold text-slate-400">tasks</div>
                    </div>
                </div>
                @empty
                <div class="px-6 py-10 text-center text-slate-400 font-bold text-sm">
                    <i class='bx bx-user-x text-3xl block mb-2'></i> No assignments yet.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Task Directory Table ─────────────────────────────────────────── --}}
    <div x-data="{ showEdit: false, editId: '', editTitle: '', editStatus: '', editPriority: '', showDelete: false, deleteId: '', deleteName: '' }" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Table Header / Filter bar --}}
        <div class="px-6 py-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 bg-slate-50/50">
            <h2 class="font-extrabold text-lg text-slate-800">All Tasks</h2>
            <span class="text-sm font-bold text-slate-500">{{ number_format($tasks->total()) }} task{{ $tasks->total() !== 1 ? 's' : '' }}</span>
        </div>

        {{-- Filters Row --}}
        <div class="px-6 py-4 border-b border-slate-100">
            <form method="GET" action="{{ route('admin.tasks.index') }}" id="admin-task-filter-form" class="flex flex-col lg:flex-row flex-wrap gap-3">

                {{-- Search --}}
                <div class="relative flex-1 min-w-[250px]">
                    <i class='bx bx-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                    <input id="admin-task-search" type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search tasks..."
                           class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-slate-50">
                </div>

                <div class="flex flex-wrap gap-3">
                    {{-- Workspace --}}
                    <select name="workspace" onchange="document.getElementById('admin-task-filter-form').submit()"
                            class="px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                        <option value="">All Workspaces</option>
                        @foreach($workspaces as $ws)
                            <option value="{{ $ws->id }}" @selected(request('workspace')==(string)$ws->id)>{{ $ws->name }}</option>
                        @endforeach
                    </select>

                    {{-- Status --}}
                    <select name="status" onchange="document.getElementById('admin-task-filter-form').submit()"
                            class="px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                        <option value="">All Statuses</option>
                        @foreach(['To Do','In Progress','In Review','Done','Blocked'] as $st)
                            <option value="{{ $st }}" @selected(request('status')===$st)>{{ $st }}</option>
                        @endforeach
                    </select>

                    {{-- Priority --}}
                    <select name="priority" onchange="document.getElementById('admin-task-filter-form').submit()"
                            class="px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                        <option value="">All Priorities</option>
                        @foreach(['low','medium','high','urgent'] as $p)
                            <option value="{{ $p }}" @selected(request('priority')===$p)>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>

                    {{-- Due Date --}}
                    <select name="due" onchange="document.getElementById('admin-task-filter-form').submit()"
                            class="px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                        <option value="">Any Due Date</option>
                        <option value="today"   @selected(request('due')==='today')>Due Today</option>
                        <option value="week"    @selected(request('due')==='week')>Due This Week</option>
                        <option value="overdue" @selected(request('due')==='overdue')>Overdue</option>
                    </select>

                    {{-- Clear --}}
                    @if(request()->hasAny(['search','workspace','status','priority','due']))
                    <a href="{{ route('admin.tasks.index') }}"
                       class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors flex items-center gap-1">
                        <i class='bx bx-x'></i> Clear
                    </a>
                    @endif
                </div>
                
                <button type="submit" class="hidden">Go</button>
            </form>
        </div>

        {{-- Task Rows --}}
        <div class="divide-y divide-slate-100">
            @forelse($tasks as $task)
            @php
                $statusBadge = match($task->status) {
                    'Done'        => 'bg-emerald-100 text-emerald-700',
                    'In Progress' => 'bg-indigo-100 text-indigo-700',
                    'In Review'   => 'bg-purple-100 text-purple-700',
                    'Blocked'     => 'bg-orange-100 text-orange-700',
                    default       => 'bg-slate-100 text-slate-600',
                };
                $priorityBadge = match($task->priority) {
                    'urgent' => 'bg-red-100 text-red-700',
                    'high'   => 'bg-orange-100 text-orange-700',
                    'medium' => 'bg-yellow-100 text-yellow-700',
                    default  => 'bg-slate-100 text-slate-500',
                };
                $isOverdue = $task->due_date && $task->due_date->isPast() && $task->status !== 'Done';
            @endphp
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-default group">

                {{-- Task icon --}}
                <div class="w-8 h-8 rounded-full border border-slate-200 bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                    <i class='bx bx-task text-sm'></i>
                </div>

                {{-- Title + breadcrumb --}}
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors truncate">
                        {{ $task->title }}
                    </div>
                    <div class="text-sm font-bold text-slate-500 mt-0.5 flex items-center gap-1 truncate">
                        <span>{{ $task->project->space->workspace->name ?? '—' }}</span>
                        <span class="text-slate-300">›</span>
                        <span>{{ $task->project->space->name ?? '—' }}</span>
                        <span class="text-slate-300">›</span>
                        <span>{{ $task->project->name ?? '—' }}</span>
                    </div>
                </div>

                {{-- Status badge --}}
                <span class="hidden sm:inline-flex shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold {{ $statusBadge }}">
                    {{ $task->status }}
                </span>

                {{-- Priority badge --}}
                <span class="hidden md:inline-flex shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold {{ $priorityBadge }}">
                    {{ ucfirst($task->priority) }}
                </span>

                {{-- Assignees --}}
                <div class="hidden lg:flex items-center -space-x-2 shrink-0">
                    @forelse($task->assignees->take(3) as $assignee)
                        <div title="{{ $assignee->first_name }} {{ $assignee->last_name }}">
                            <x-avatar :user="$assignee" size="w-7 h-7 ring-2 ring-white border border-slate-200" textSize="text-[10px]" />
                        </div>
                    @empty
                        <span class="text-xs font-bold text-slate-300">—</span>
                    @endforelse
                    @if($task->assignees->count() > 3)
                        <span class="w-7 h-7 rounded-full ring-2 ring-white bg-slate-200 text-slate-600 text-[10px] font-black flex items-center justify-center">
                            +{{ $task->assignees->count()-3 }}
                        </span>
                    @endif
                </div>

                {{-- Due date --}}
                <div class="hidden sm:block w-28 text-right shrink-0">
                    @if($task->due_date)
                        <span class="text-sm font-bold {{ $isOverdue ? 'text-red-600' : ($task->due_date->isToday() ? 'text-amber-600' : 'text-slate-500') }}">
                            {{ $task->due_date->format('M d, Y') }}
                        </span>
                        @if($isOverdue)
                            <div class="text-xs font-bold text-red-400">Overdue</div>
                        @endif
                    @else
                        <span class="text-sm font-bold text-slate-300">—</span>
                    @endif
                </div>

                {{-- Admin Actions --}}
                <div class="flex items-center gap-1 shrink-0">
                    <button @click="editId = '{{ $task->getRouteKey() }}'; editTitle = {{ json_encode($task->title) }}; editStatus = '{{ $task->status }}'; editPriority = '{{ $task->priority }}'; showEdit = true"
                            class="p-1.5 rounded-lg text-slate-300 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit Task">
                        <i class='bx bx-edit text-sm'></i>
                    </button>
                    <button @click="deleteId = '{{ $task->getRouteKey() }}'; deleteName = {{ json_encode($task->title) }}; showDelete = true"
                            class="p-1.5 rounded-lg text-slate-300 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete Task">
                        <i class='bx bx-trash text-sm'></i>
                    </button>
                    <a href="{{ route('admin.tasks.view', $task) }}"
                       class="p-1.5 rounded-lg text-slate-300 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="View Task">
                        <i class='bx bx-show text-sm'></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="px-6 py-16 text-center">
                <i class='bx bx-task text-5xl text-slate-200 block mb-3'></i>
                <p class="font-bold text-slate-500 text-base">No tasks found</p>
                <p class="font-bold text-slate-400 text-sm mt-1">Try adjusting your filters.</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($tasks->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $tasks->links() }}
        </div>
        @endif
    </div>

{{-- ─── ADMIN EDIT TASK MODAL ──────────────────────────────────── --}}
<div x-show="showEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showEdit=false">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showEdit=false" x-show="showEdit" x-transition.opacity></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md z-10" x-show="showEdit" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
        <div class="bg-amber-50 border-b border-amber-200 px-6 py-4 rounded-t-2xl flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 text-xl shrink-0"><i class='bx bx-shield-quarter'></i></div>
            <div>
                <div class="font-black text-amber-800">System Admin Override</div>
                <div class="text-xs font-bold text-amber-600">This change will affect all assignees of this task.</div>
            </div>
        </div>
        <form method="POST" :action="`/admin/tasks/${editId}`" class="p-6 space-y-4">
            @csrf @method('PATCH')
            <div>
                <label class="block text-sm font-black text-slate-700 mb-1.5">Task Title</label>
                <input type="text" name="title" :value="editTitle" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-bold text-slate-800 outline-none transition-all">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Status</label>
                    <select name="status" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700 outline-none text-sm">
                        @foreach(['To Do','In Progress','In Review','Done','Blocked'] as $st)
                        <option value="{{ $st }}" x-bind:selected="editStatus === '{{ $st }}'">{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Priority</label>
                    <select name="priority" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700 outline-none text-sm">
                        @foreach(['low','medium','high','urgent'] as $p)
                        <option value="{{ $p }}" x-bind:selected="editPriority === '{{ $p }}'">{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showEdit=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-colors">Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- ─── ADMIN DELETE TASK MODAL ──────────────────────────────────── --}}
<div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showDelete=false">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showDelete=false" x-show="showDelete" x-transition.opacity></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 z-10 text-center" x-show="showDelete" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
        <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-red-500 text-3xl mx-auto mb-4"><i class='bx bx-trash'></i></div>
        <h3 class="text-lg font-black text-slate-900 mb-1">Delete Task?</h3>
        <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 mb-4 text-left">
            <p class="text-xs font-black text-amber-700 flex items-center gap-1.5 mb-1"><i class='bx bx-error'></i> System Admin Warning</p>
            <p class="text-xs font-bold text-amber-600">Deleting "<span x-text="deleteName" class="font-black"></span>" will permanently remove it and all its subtasks. This cannot be undone.</p>
        </div>
        <form method="POST" :action="`/admin/tasks/${deleteId}`">
            @csrf @method('DELETE')
            <div class="flex gap-3">
                <button type="button" @click="showDelete=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition-colors">Delete Permanently</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function taskAdminManager() {
    return {
        showEdit: false, editId: '', editTitle: '', editStatus: '', editPriority: '',
        showDelete: false, deleteId: '', deleteName: '',
        openEdit(id, title, status, priority) {
            this.editId = id; this.editTitle = title; this.editStatus = status; this.editPriority = priority;
            this.showEdit = true;
        },
        openDelete(id, name) {
            this.deleteId = id; this.deleteName = name;
            this.showDelete = true;
        },
    };
}
</script>
@endpush

<script>
    document.getElementById('admin-task-search').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') document.getElementById('admin-task-filter-form').submit();
    });
</script>
@endsection
