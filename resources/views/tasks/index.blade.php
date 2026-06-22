@extends('layouts.app')
@section('title', 'Task Overview')
@section('header_title', 'Task Overview')

@section('content')
<div class="space-y-6">

    {{-- ── Stats Row ──────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $stats = [
                ['label'=>'Total Tasks',   'value'=>$totalCount,      'icon'=>'bx-list-ul',       'bg'=>'bg-indigo-100', 'text'=>'text-indigo-600'],
                ['label'=>'In Progress',   'value'=>$inProgressCount, 'icon'=>'bx-run',            'bg'=>'bg-amber-100',  'text'=>'text-amber-600'],
                ['label'=>'Completed',     'value'=>$doneCount,       'icon'=>'bx-check-circle',   'bg'=>'bg-emerald-100','text'=>'text-emerald-600'],
                ['label'=>'Overdue',       'value'=>$overdueCount,    'icon'=>'bx-error-circle',   'bg'=>'bg-red-100',    'text'=>'text-red-600'],
            ];
        @endphp
        @foreach($stats as $s)
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl {{ $s['bg'] }} {{ $s['text'] }} flex items-center justify-center text-2xl shrink-0">
                <i class='bx {{ $s['icon'] }}'></i>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900">{{ $s['value'] }}</div>
                <div class="text-xs font-bold text-slate-500 mt-0.5">{{ $s['label'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── Toolbar ─────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center gap-3">

            {{-- Search --}}
            <form method="GET" action="{{ route('tasks.index') }}" class="contents" id="filter-form">
                <div class="relative flex-1 min-w-[200px]">
                    <i class='bx bx-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                    <input id="search-input" type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search tasks…"
                           class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                {{-- Status --}}
                <select name="status" onchange="document.getElementById('filter-form').submit()"
                        class="py-2 pl-3 pr-8 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white appearance-none">
                    <option value="">All Statuses</option>
                    @foreach(['To Do','In Progress','In Review','Blocked','Done'] as $st)
                        <option value="{{ $st }}" @selected(request('status')===$st)>{{ $st }}</option>
                    @endforeach
                </select>

                {{-- Priority --}}
                <select name="priority" onchange="document.getElementById('filter-form').submit()"
                        class="py-2 pl-3 pr-8 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white appearance-none">
                    <option value="">All Priorities</option>
                    @foreach(['low','medium','high','urgent'] as $p)
                        <option value="{{ $p }}" @selected(request('priority')===$p)>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>

                {{-- Space --}}
                <select name="space" onchange="document.getElementById('filter-form').submit()"
                        class="py-2 pl-3 pr-8 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white appearance-none">
                    <option value="">All Spaces</option>
                    @foreach($spaces as $space)
                        <option value="{{ $space->id }}" @selected(request('space')==(string)$space->id)>{{ $space->name }}</option>
                    @endforeach
                </select>

                {{-- Due Filter --}}
                <select name="due" onchange="document.getElementById('filter-form').submit()"
                        class="py-2 pl-3 pr-8 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white appearance-none">
                    <option value="">Any Due Date</option>
                    <option value="today" @selected(request('due')==='today')>Due Today</option>
                    <option value="week"  @selected(request('due')==='week')>Due This Week</option>
                    <option value="overdue" @selected(request('due')==='overdue')>Overdue</option>
                </select>

                {{-- Search submit (hidden) --}}
                <button type="submit" class="hidden">Search</button>
            </form>

            @if(request()->hasAny(['search','status','priority','space','due']))
                <a href="{{ route('tasks.index') }}" class="text-sm font-bold text-slate-500 hover:text-red-600 transition-colors flex items-center gap-1">
                    <i class='bx bx-x-circle'></i> Clear
                </a>
            @endif

            {{-- Create Task --}}
            <a href="{{ route('tasks.create') }}"
               class="ml-auto flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-sm hover:bg-indigo-700 transition-colors shrink-0">
                <i class='bx bx-plus text-lg'></i> New Task
            </a>
        </div>

        {{-- ── Table Header ───────────────────────────────────────────── --}}
        <div class="hidden sm:grid grid-cols-[2fr_1fr_1fr_1fr_1fr_100px] gap-4 px-5 py-3 bg-slate-50 border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-widest">
            <span>Task</span>
            <span>Status</span>
            <span>Priority</span>
            <span>Assignees</span>
            <span>Due Date</span>
            <span></span>
        </div>

        {{-- ── Task Rows ───────────────────────────────────────────────── --}}
        @forelse($tasks as $task)
        <div class="grid grid-cols-1 sm:grid-cols-[2fr_1fr_1fr_1fr_1fr_100px] gap-4 items-center px-5 py-4 border-b border-slate-100 hover:bg-slate-50/70 transition-colors group">

            {{-- Title + Meta --}}
            <div class="min-w-0">
                <a href="{{ route('tasks.show', $task) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition-colors truncate block leading-tight">
                    {{ $task->title }}
                </a>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    @if($task->subtasks->count())
                    <span class="text-[11px] font-bold text-slate-400 flex items-center gap-1">
                        <i class='bx bx-subdirectory-right'></i> {{ $task->subtasks->count() }} subtask{{ $task->subtasks->count()>1?'s':'' }}
                    </span>
                    @endif
                    <span class="text-[11px] font-bold text-slate-400 truncate">
                        @if($task->project)
                            {{ $task->project->space->name ?? 'No Space' }} › {{ $task->project->name }}
                        @else
                            <span class="italic text-slate-300">Standalone Task</span>
                        @endif
                    </span>
                </div>
            </div>

            {{-- Status Badge --}}
            <div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-black border uppercase tracking-wide {{ $task->getStatusColorClass() }}">
                    {{ $task->status }}
                </span>
            </div>

            {{-- Priority Badge --}}
            <div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-black border uppercase tracking-wide {{ $task->getPriorityColorClass() }}">
                    @if($task->priority === 'urgent') <i class='bx bxs-hot'></i>
                    @elseif($task->priority === 'high') <i class='bx bx-up-arrow-alt'></i>
                    @elseif($task->priority === 'low') <i class='bx bx-down-arrow-alt'></i>
                    @else <i class='bx bx-minus'></i>
                    @endif
                    {{ ucfirst($task->priority) }}
                </span>
            </div>

            {{-- Assignees --}}
            <div class="flex items-center -space-x-2">
                @forelse($task->assignees->take(4) as $assignee)
                    <img class="w-7 h-7 rounded-full ring-2 ring-white" title="{{ $assignee->first_name }} {{ $assignee->last_name }}"
                         src="https://ui-avatars.com/api/?name={{ urlencode($assignee->first_name.'+'. $assignee->last_name) }}&background=e0e7ff&color=4f46e5&size=56" alt="">
                @empty
                    <span class="text-xs font-bold text-slate-400">—</span>
                @endforelse
                @if($task->assignees->count() > 4)
                    <span class="w-7 h-7 rounded-full ring-2 ring-white bg-slate-200 text-slate-600 text-[10px] font-black flex items-center justify-center">+{{ $task->assignees->count()-4 }}</span>
                @endif
            </div>

            {{-- Due Date --}}
            <div>
                @if($task->due_date)
                    <span class="text-sm font-bold {{ $task->isOverdue() ? 'text-red-600' : ($task->isDueToday() ? 'text-amber-600' : 'text-slate-500') }}">
                        @if($task->isOverdue()) <i class='bx bx-error-circle mr-1'></i>@endif
                        {{ $task->due_date->format('M d, Y') }}
                    </span>
                @else
                    <span class="text-sm font-bold text-slate-300">No date</span>
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('tasks.show', $task) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors" title="View">
                    <i class='bx bx-show text-lg'></i>
                </a>
                <a href="{{ route('tasks.edit', $task) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="Edit">
                    <i class='bx bx-edit text-lg'></i>
                </a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600 transition-colors" title="Delete">
                        <i class='bx bx-trash text-lg'></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="py-20 text-center">
            <i class='bx bx-task text-6xl text-slate-200'></i>
            <p class="text-slate-400 font-bold mt-3 text-lg">No tasks found</p>
            <p class="text-slate-400 text-sm mt-1">Try adjusting your filters or create a new task.</p>
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold hover:bg-indigo-700 transition-colors">
                <i class='bx bx-plus'></i> Create First Task
            </a>
        </div>
        @endforelse

        {{-- ── Pagination ──────────────────────────────────────────────── --}}
        @if($tasks->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $tasks->links() }}
        </div>
        @endif
    </div>

</div>

<script>
    // Search on Enter
    document.getElementById('search-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') document.getElementById('filter-form').submit();
    });
</script>
@endsection
