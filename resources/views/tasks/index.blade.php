@extends('layouts.app')
@section('title', 'Tasks Board')
@section('header_title', 'Tasks Board')

@section('content')
<div class="space-y-6" id="tasks-board-container">

    {{-- ── Stats Row (Monday Style Cards) ────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $stats = [
                ['label'=>'Total Tasks',   'value'=>$totalCount,      'icon'=>'bx-list-ul',       'bg'=>'bg-indigo-50 border-indigo-100', 'text'=>'text-indigo-600'],
                ['label'=>'Working on it', 'value'=>$inProgressCount, 'icon'=>'bx-run',            'bg'=>'bg-blue-50 border-blue-100',  'text'=>'text-blue-600'],
                ['label'=>'Done',          'value'=>$doneCount,       'icon'=>'bx-check-circle',   'bg'=>'bg-emerald-50 border-emerald-100','text'=>'text-emerald-600'],
                ['label'=>'Overdue',       'value'=>$overdueCount,    'icon'=>'bx-error-circle',   'bg'=>'bg-red-50 border-red-100',    'text'=>'text-red-600'],
            ];
        @endphp
        @foreach($stats as $s)
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4 hover:shadow-md transition-all duration-300">
            <div class="w-12 h-12 rounded-xl {{ $s['bg'] }} {{ $s['text'] }} flex items-center justify-center text-2xl shrink-0 border">
                <i class='bx {{ $s['icon'] }}'></i>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 tracking-tight">{{ $s['value'] }}</div>
                <div class="text-xs font-bold text-slate-500 mt-0.5 uppercase tracking-wider">{{ $s['label'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── Monday.com Board Tabs ─────────────────────────────────────────── --}}
    <div class="border-b border-slate-200 flex items-center justify-between pb-px">
        <div class="flex items-center gap-6">
            <button class="flex items-center gap-2 border-b-2 border-blue-600 pb-2 px-1 text-sm font-extrabold text-blue-600 focus:outline-none">
                <i class='bx bx-table text-lg'></i> Main Table
            </button>
            <button class="flex items-center gap-2 pb-2 px-1 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-not-allowed" disabled>
                <i class='bx bx-git-commit text-lg'></i> Kanban View
            </button>
            <button class="flex items-center gap-2 pb-2 px-1 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-not-allowed" disabled>
                <i class='bx bx-calendar-event text-lg'></i> Timeline
            </button>
        </div>
    </div>

    {{-- ── Filter / Actions Toolbar ────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            {{-- Search and filters form --}}
            <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center gap-3" id="filter-form">
                {{-- Search --}}
                <div class="relative min-w-[240px]">
                    <i class='bx bx-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                    <input id="search-input" type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search tasks or files…"
                           class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-slate-50/50 hover:bg-slate-50 transition-colors">
                </div>

                {{-- Space Filter --}}
                <select name="space" onchange="document.getElementById('filter-form').submit()"
                        class="py-2 pl-3 pr-8 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none cursor-pointer">
                    <option value="">Space: All</option>
                    @foreach($spaces as $space)
                        <option value="{{ $space->id }}" @selected(request('space')==(string)$space->id)>Space: {{ $space->name }}</option>
                    @endforeach
                </select>

                {{-- Status Filter --}}
                <select name="status" onchange="document.getElementById('filter-form').submit()"
                        class="py-2 pl-3 pr-8 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none cursor-pointer">
                    <option value="">Status: All</option>
                    @foreach(['To Do','In Progress','In Review','Blocked','Done'] as $st)
                        <option value="{{ $st }}" @selected(request('status')===$st)>Status: {{ $st }}</option>
                    @endforeach
                </select>

                {{-- Priority Filter --}}
                <select name="priority" onchange="document.getElementById('filter-form').submit()"
                        class="py-2 pl-3 pr-8 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none cursor-pointer">
                    <option value="">Priority: All</option>
                    @foreach(['low','medium','high','urgent'] as $p)
                        <option value="{{ $p }}" @selected(request('priority')===$p)>Priority: {{ ucfirst($p) }}</option>
                    @endforeach
                </select>

                {{-- Due Date Filter --}}
                <select name="due" onchange="document.getElementById('filter-form').submit()"
                        class="py-2 pl-3 pr-8 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none cursor-pointer">
                    <option value="">Timeline: Any</option>
                    <option value="today" @selected(request('due')==='today')>Due Today</option>
                    <option value="week"  @selected(request('due')==='week')>Due This Week</option>
                    <option value="overdue" @selected(request('due')==='overdue')>Overdue</option>
                </select>

                {{-- Search submit (hidden) --}}
                <button type="submit" class="hidden">Search</button>
            </form>

            @if(request()->hasAny(['search','status','priority','space','due']))
                <a href="{{ route('tasks.index') }}" class="text-sm font-bold text-slate-400 hover:text-red-500 transition-colors flex items-center gap-1">
                    <i class='bx bx-x-circle text-lg'></i> Clear
                </a>
            @endif
        </div>

        {{-- Add Task Button --}}
        <a href="{{ route('tasks.create') }}"
           class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl text-sm font-extrabold shadow-sm hover:bg-blue-700 transition-all duration-150 shrink-0">
            <i class='bx bx-plus text-lg'></i> New Task
        </a>
    </div>

    @php
        $groupedTasks = $tasks->groupBy('project_id');
    @endphp

    {{-- ── Collapsible Tables grouped by Project ───────────────────────── --}}
    @forelse($groupedTasks as $projectId => $groupTasks)
        @php
            $firstTask = $groupTasks->first();
            $project = $firstTask->project;
            $space = $project ? $project->space : null;

            // Palette of vibrant colors representing project groups
            $groupColors = [
                0 => ['bg' => 'bg-emerald-500', 'text' => 'text-emerald-500', 'border' => 'border-emerald-500', 'bg-light' => 'bg-emerald-50/30', 'hex' => '#00c875'],
                1 => ['bg' => 'bg-blue-500', 'text' => 'text-blue-500', 'border' => 'border-blue-500', 'bg-light' => 'bg-blue-50/30', 'hex' => '#579bfc'],
                2 => ['bg' => 'bg-purple-500', 'text' => 'text-purple-500', 'border' => 'border-purple-500', 'bg-light' => 'bg-purple-50/30', 'hex' => '#a25ddc'],
                3 => ['bg' => 'bg-amber-500', 'text' => 'text-amber-500', 'border' => 'border-amber-500', 'bg-light' => 'bg-amber-50/30', 'hex' => '#fdab3d'],
                4 => ['bg' => 'bg-pink-500', 'text' => 'text-pink-500', 'border' => 'border-pink-500', 'bg-light' => 'bg-pink-50/30', 'hex' => '#ff5e91'],
                5 => ['bg' => 'bg-teal-500', 'text' => 'text-teal-500', 'border' => 'border-teal-500', 'bg-light' => 'bg-teal-50/30', 'hex' => '#17e5e0'],
                6 => ['bg' => 'bg-red-500', 'text' => 'text-red-500', 'border' => 'border-red-500', 'bg-light' => 'bg-red-50/30', 'hex' => '#e2445c'],
            ];
            $colorIndex = ($project ? $project->id : 0) % count($groupColors);
            $color = $groupColors[$colorIndex];
        @endphp

        <div x-data="{ collapsed: false }" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
            {{-- Group Header --}}
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/40 select-none cursor-pointer" @click="collapsed = !collapsed">
                <div class="flex items-center gap-3">
                    <button type="button" class="text-slate-400 hover:text-slate-600 transition-transform duration-200 focus:outline-none" :class="{'rotate-[-90deg]': collapsed}">
                        <i class='bx bx-chevron-down text-xl block'></i>
                    </button>
                    <div class="flex items-baseline">
                        <span class="font-extrabold text-base transition-colors duration-200" :style="{ color: collapsed ? '' : '{{ $color['hex'] }}' }">
                            {{ $project ? $project->name : 'No Project' }}
                        </span>
                        @if($space)
                            <span class="text-xs font-bold text-slate-400 ml-2">in Space: {{ $space->name }}</span>
                        @endif
                    </div>
                    <span class="text-[11px] font-black text-slate-400 bg-slate-200/60 px-2 py-0.5 rounded-full uppercase tracking-wider">
                        {{ $groupTasks->count() }} Task{{ $groupTasks->count() > 1 ? 's':'' }}
                    </span>
                </div>
            </div>

            {{-- Table Wrapper --}}
            <div x-show="!collapsed" x-collapse>
                <div class="overflow-x-auto w-full">
                    <div class="min-w-[850px]">
                        {{-- Spreadsheet Table Headers --}}
                        <div class="flex items-center bg-slate-50 border-b border-slate-200 text-[11px] font-black text-slate-400 uppercase tracking-widest h-10 select-none">
                            <div class="w-[8px]"></div>
                            <div class="w-9 shrink-0 border-r border-slate-200 h-full"></div>
                            <div class="flex-1 px-4 text-left font-black tracking-widest text-slate-400">Task Title</div>
                            <div class="w-[120px] shrink-0 border-l border-slate-200 h-full flex items-center justify-center text-center">Assignees</div>
                            <div class="w-[140px] shrink-0 border-l border-slate-200 h-full flex items-center justify-center text-center">Status</div>
                            <div class="w-[140px] shrink-0 border-l border-slate-200 h-full flex items-center justify-center text-center">Priority</div>
                            <div class="w-[150px] shrink-0 border-l border-slate-200 h-full flex items-center justify-center text-center">Due Date</div>
                            <div class="w-[110px] shrink-0 border-l border-slate-200 h-full flex items-center justify-center text-center">Actions</div>
                        </div>

                        {{-- Table Rows --}}
                        @foreach($groupTasks as $task)
                        <div class="flex items-center h-12 bg-white border-b border-slate-100 hover:bg-slate-50/30 transition-colors group">
                            {{-- Color Strip --}}
                            <div class="w-[8px] self-stretch {{ $color['bg'] }}"></div>
                            
                            {{-- Row index/checkbox mockup --}}
                            <div class="w-9 shrink-0 h-full flex items-center justify-center border-r border-slate-100 text-slate-300 group-hover:text-slate-400 transition-colors">
                                <i class='bx bx-check-square text-lg'></i>
                            </div>

                            {{-- Task Title --}}
                            <div class="flex-1 px-4 truncate flex items-center gap-2 h-full">
                                <a href="{{ route('tasks.show', $task) }}" class="font-bold text-slate-800 hover:text-blue-600 transition-colors truncate">
                                    {{ $task->title }}
                                </a>
                                @if($task->subtasks->count())
                                    <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded flex items-center gap-0.5" title="{{ $task->subtasks->count() }} Subtasks">
                                        <i class='bx bx-subdirectory-right'></i>{{ $task->subtasks->count() }}
                                    </span>
                                @endif
                            </div>

                            {{-- Assignees --}}
                            <div class="w-[120px] shrink-0 border-l border-slate-100 h-full flex items-center justify-center">
                                <div class="flex items-center -space-x-2">
                                    @forelse($task->assignees->take(3) as $assignee)
                                        <img class="w-7 h-7 rounded-full ring-2 ring-white border border-slate-200" 
                                             title="{{ $assignee->first_name }} {{ $assignee->last_name }}"
                                             src="https://ui-avatars.com/api/?name={{ urlencode($assignee->first_name.'+'. $assignee->last_name) }}&background=e0e7ff&color=4f46e5&size=56" alt="">
                                    @empty
                                        <span class="text-xs font-bold text-slate-300">—</span>
                                    @endforelse
                                    @if($task->assignees->count() > 3)
                                        <span class="w-7 h-7 rounded-full ring-2 ring-white bg-slate-200 text-slate-600 text-[9px] font-black flex items-center justify-center">+{{ $task->assignees->count()-3 }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="w-[140px] shrink-0 border-l border-slate-100 h-full relative" 
                                 x-data="{ 
                                     open: false, 
                                     currentStatus: '{{ $task->status }}',
                                     dropdownPosition: { top: '0px', left: '0px', width: '0px' },
                                     toggle(event) {
                                         this.open = !this.open;
                                         if (this.open) {
                                             const rect = event.currentTarget.getBoundingClientRect();
                                             this.dropdownPosition = {
                                                 top: (rect.bottom + window.scrollY) + 'px',
                                                 left: (rect.left + window.scrollX + rect.width/2) + 'px',
                                                 width: '160px'
                                             };
                                         }
                                     }
                                 }">
                                <button type="button" @click="toggle($event)" 
                                        :class="getStatusColor(currentStatus)"
                                        class="w-full h-full text-center text-xs font-bold text-white uppercase tracking-wider transition-opacity hover:opacity-90 flex items-center justify-center select-none focus:outline-none">
                                    <span x-text="currentStatus"></span>
                                </button>
                                
                                <template x-teleport="body">
                                    <div x-show="open" @click.away="open = false" @scroll.window.capture="if ($event.target !== $el && !$el.contains($event.target)) open = false" @resize.window="open = false" x-cloak
                                         :style="{ top: dropdownPosition.top, left: dropdownPosition.left, transform: 'translateX(-50%)', width: dropdownPosition.width }"
                                         class="absolute z-50 bg-white border border-slate-200 rounded-xl shadow-xl p-2 space-y-1 max-h-[140px] overflow-y-auto no-scrollbar">
                                        @foreach(['To Do', 'In Progress', 'In Review', 'Blocked', 'Done'] as $st)
                                            <button type="button"
                                                    @click="updateTaskField('{{ $task->getRouteKey() }}', 'status', '{{ $st }}').then(() => { currentStatus = '{{ $st }}'; open = false; reloadTasksList(); })"
                                                    class="w-full text-center py-2 rounded text-xs font-bold text-white uppercase tracking-wider transition-opacity hover:opacity-95"
                                                    :class="getStatusColor('{{ $st }}')">
                                                {{ $st }}
                                            </button>
                                        @endforeach
                                    </div>
                                </template>
                            </div>

                            {{-- Priority --}}
                            <div class="w-[140px] shrink-0 border-l border-slate-100 h-full relative"
                                 x-data="{ 
                                     open: false, 
                                     currentPriority: '{{ $task->priority }}',
                                     dropdownPosition: { top: '0px', left: '0px', width: '0px' },
                                     toggle(event) {
                                         this.open = !this.open;
                                         if (this.open) {
                                             const rect = event.currentTarget.getBoundingClientRect();
                                             this.dropdownPosition = {
                                                 top: (rect.bottom + window.scrollY) + 'px',
                                                 left: (rect.left + window.scrollX + rect.width/2) + 'px',
                                                 width: '140px'
                                             };
                                         }
                                     }
                                 }">
                                <button type="button" @click="toggle($event)" 
                                        :class="getPriorityColor(currentPriority)"
                                        class="w-full h-full text-center text-xs font-bold text-white uppercase tracking-wider transition-opacity hover:opacity-90 flex items-center justify-center select-none focus:outline-none">
                                    <span x-text="currentPriority === 'none' ? 'None' : currentPriority"></span>
                                </button>

                                <template x-teleport="body">
                                    <div x-show="open" @click.away="open = false" @scroll.window.capture="if ($event.target !== $el && !$el.contains($event.target)) open = false" @resize.window="open = false" x-cloak
                                         :style="{ top: dropdownPosition.top, left: dropdownPosition.left, transform: 'translateX(-50%)', width: dropdownPosition.width }"
                                         class="absolute z-50 bg-white border border-slate-200 rounded-xl shadow-xl p-2 space-y-1 max-h-[120px] overflow-y-auto no-scrollbar">
                                        @foreach(['low', 'medium', 'high', 'urgent'] as $pr)
                                            <button type="button"
                                                    @click="updateTaskField('{{ $task->getRouteKey() }}', 'priority', '{{ $pr }}').then(() => { currentPriority = '{{ $pr }}'; open = false; reloadTasksList(); })"
                                                    class="w-full text-center py-2 rounded text-xs font-bold text-white uppercase tracking-wider transition-opacity hover:opacity-95"
                                                    :class="getPriorityColor('{{ $pr }}')">
                                                {{ ucfirst($pr) }}
                                            </button>
                                        @endforeach
                                    </div>
                                </template>
                            </div>

                            {{-- Due Date --}}
                            <div class="w-[150px] shrink-0 border-l border-slate-100 h-full flex items-center justify-center"
                                 x-data="{ editing: false, date: '{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}', displayDate: '{{ $task->due_date ? $task->due_date->format('M d, Y') : 'No Date' }}' }">
                                
                                <template x-if="!editing">
                                    <button @click="editing = true; $nextTick(() => { $refs.dateInput.showPicker(); })" 
                                            :class="isOverdue('{{ $task->due_date ? $task->due_date->toISOString() : '' }}', '{{ $task->status }}') ? 'text-red-600 bg-red-50 hover:bg-red-100 border border-red-200' : 'text-slate-600 bg-slate-100 hover:bg-slate-200 border border-slate-200'"
                                            class="px-3 py-1 rounded-full text-xs font-bold select-none flex items-center gap-1.5 transition-colors border shadow-sm">
                                        <i class='bx bx-calendar text-sm'></i>
                                        <span x-text="displayDate"></span>
                                    </button>
                                </template>
                                <template x-if="editing">
                                    <input x-ref="dateInput" type="date" x-model="date" 
                                           @change="updateTaskField('{{ $task->getRouteKey() }}', 'due_date', date).then(newDisplay => { displayDate = newDisplay || 'No Date'; editing = false; reloadTasksList(); }).catch(() => editing = false)"
                                           @blur="editing = false"
                                           class="w-full text-xs py-1 px-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 font-bold mx-2">
                                </template>
                            </div>

                            {{-- Actions --}}
                            <div class="w-[110px] shrink-0 border-l border-slate-100 h-full flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-150 bg-slate-50/30">
                                <a href="{{ route('tasks.show', $task) }}" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="View">
                                    <i class='bx bx-show text-base'></i>
                                </a>
                                <a href="{{ route('tasks.edit', $task) }}" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="Edit">
                                    <i class='bx bx-edit text-base'></i>
                                </a>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600 transition-colors" title="Delete">
                                        <i class='bx bx-trash text-base'></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach

                        {{-- Quick Add Task Row --}}
                        <div class="flex items-center h-12 bg-white border-b border-slate-100 group">
                            <div class="w-[8px] self-stretch {{ $color['bg'] }} opacity-40"></div>
                            <div class="w-9 shrink-0 h-full flex items-center justify-center border-r border-slate-100 text-slate-300">
                                <i class='bx bx-plus text-xl'></i>
                            </div>
                            <form @submit.prevent="quickAddTask($event, {{ $projectId }})" class="flex-1 flex items-center h-full">
                                <input type="text" name="title" placeholder="+ Add a task to this project..." required
                                       class="w-full h-full px-4 text-sm font-bold text-slate-700 bg-transparent border-none placeholder-slate-400 focus:outline-none focus:placeholder-slate-300">
                                <button type="submit" class="hidden">Add</button>
                            </form>
                        </div>

                        {{-- Progress Breakdown Summary Row --}}
                        @php
                            $total = $groupTasks->count();
                            $statusCounts = $groupTasks->groupBy('status')->map->count();
                            $doneCount = $statusCounts->get('Done', 0);
                            $inProgressCount = $statusCounts->get('In Progress', 0);
                            $inReviewCount = $statusCounts->get('In Review', 0);
                            $blockedCount = $statusCounts->get('Blocked', 0);
                            $todoCount = $statusCounts->get('To Do', 0);

                            $donePct = $total > 0 ? round(($doneCount / $total) * 100) : 0;
                            $inProgressPct = $total > 0 ? round(($inProgressCount / $total) * 100) : 0;
                            $inReviewPct = $total > 0 ? round(($inReviewCount / $total) * 100) : 0;
                            $blockedPct = $total > 0 ? round(($blockedCount / $total) * 100) : 0;
                            $todoPct = $total > 0 ? round(($todoCount / $total) * 100) : 0;

                            $priorityCounts = $groupTasks->groupBy('priority')->map->count();
                            $urgentCount = $priorityCounts->get('urgent', 0);
                            $highCount = $priorityCounts->get('high', 0);
                            $mediumCount = $priorityCounts->get('medium', 0);
                            $lowCount = $priorityCounts->get('low', 0);

                            $urgentPct = $total > 0 ? round(($urgentCount / $total) * 100) : 0;
                            $highPct = $total > 0 ? round(($highCount / $total) * 100) : 0;
                            $mediumPct = $total > 0 ? round(($mediumCount / $total) * 100) : 0;
                            $lowPct = $total > 0 ? round(($lowCount / $total) * 100) : 0;
                        @endphp
                        <div class="flex items-center h-10 bg-slate-50/50 text-[10px] font-black text-slate-400 select-none">
                            <div class="w-[8px]"></div>
                            <div class="w-9 shrink-0 h-full border-r border-slate-100"></div>
                            <div class="flex-1 px-4 text-right pr-6 uppercase tracking-wider text-slate-400">Project Progress Summary</div>
                            <div class="w-[120px] shrink-0 border-l border-slate-100 h-full"></div>
                            
                            {{-- Status progress bar --}}
                            <div class="w-[140px] shrink-0 border-l border-slate-100 h-full px-2 flex items-center justify-center">
                                <div class="w-full h-3 bg-slate-200/70 rounded overflow-hidden flex shadow-inner" title="Status distribution">
                                    @if($donePct > 0)
                                        <div class="h-full bg-emerald-500" style="width: {{ $donePct }}%" title="Done: {{ $donePct }}%"></div>
                                    @endif
                                    @if($inProgressPct > 0)
                                        <div class="h-full bg-blue-500" style="width: {{ $inProgressPct }}%" title="Working on it: {{ $inProgressPct }}%"></div>
                                    @endif
                                    @if($inReviewPct > 0)
                                        <div class="h-full bg-purple-500" style="width: {{ $inReviewPct }}%" title="In Review: {{ $inReviewPct }}%"></div>
                                    @endif
                                    @if($blockedPct > 0)
                                        <div class="h-full bg-red-500" style="width: {{ $blockedPct }}%" title="Blocked: {{ $blockedPct }}%"></div>
                                    @endif
                                    @if($todoPct > 0)
                                        <div class="h-full bg-slate-400" style="width: {{ $todoPct }}%" title="To Do: {{ $todoPct }}%"></div>
                                    @endif
                                </div>
                            </div>

                            {{-- Priority progress bar --}}
                            <div class="w-[140px] shrink-0 border-l border-slate-100 h-full px-2 flex items-center justify-center">
                                <div class="w-full h-3 bg-slate-200/70 rounded overflow-hidden flex shadow-inner" title="Priority distribution">
                                    @if($urgentPct > 0)
                                        <div class="h-full bg-red-500" style="width: {{ $urgentPct }}%" title="Urgent: {{ $urgentPct }}%"></div>
                                    @endif
                                    @if($highPct > 0)
                                        <div class="h-full bg-orange-400" style="width: {{ $highPct }}%" title="High: {{ $highPct }}%"></div>
                                    @endif
                                    @if($mediumPct > 0)
                                        <div class="h-full bg-amber-400" style="width: {{ $mediumPct }}%" title="Medium: {{ $mediumPct }}%"></div>
                                    @endif
                                    @if($lowPct > 0)
                                        <div class="h-full bg-sky-400" style="width: {{ $lowPct }}%" title="Low: {{ $lowPct }}%"></div>
                                    @endif
                                </div>
                            </div>
                            <div class="w-[150px] shrink-0 border-l border-slate-100 h-full"></div>
                            <div class="w-[110px] shrink-0 border-l border-slate-100 h-full"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="py-20 text-center bg-white rounded-2xl border border-slate-200 shadow-sm">
            <i class='bx bx-task text-6xl text-slate-200'></i>
            <p class="text-slate-400 font-extrabold mt-4 text-lg">No tasks found</p>
            <p class="text-slate-400 text-sm mt-1">Try adjusting your filters or create a new task.</p>
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-extrabold hover:bg-blue-700 transition-colors shadow-sm">
                <i class='bx bx-plus'></i> Create First Task
            </a>
        </div>
    @endforelse

    {{-- ── Pagination ──────────────────────────────────────────────── --}}
    @if($tasks->hasPages())
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm px-5 py-4">
        {{ $tasks->links() }}
    </div>
    @endif

</div>

{{-- ── Board Interaction Scripts ────────────────────────────────────── --}}
<script>
    // Color palettes helpers matching Alpine models
    function getStatusColor(status) {
        const map = {
            'Done': 'bg-emerald-500 hover:bg-emerald-600 text-white',
            'In Progress': 'bg-blue-500 hover:bg-blue-600 text-white',
            'In Review': 'bg-purple-500 hover:bg-purple-600 text-white',
            'Blocked': 'bg-red-500 hover:bg-red-600 text-white',
            'To Do': 'bg-slate-400 hover:bg-slate-500 text-white'
        };
        return map[status] || 'bg-slate-400 hover:bg-slate-500 text-white';
    }

    function getPriorityColor(priority) {
        const map = {
            'urgent': 'bg-red-500 hover:bg-red-600 text-white',
            'high': 'bg-orange-400 hover:bg-orange-500 text-white',
            'medium': 'bg-amber-400 hover:bg-amber-500 text-white',
            'low': 'bg-sky-400 hover:bg-sky-500 text-white'
        };
        return map[priority] || 'bg-slate-300 hover:bg-slate-400 text-white';
    }

    function isOverdue(dateStr, status) {
        if (!dateStr || status === 'Done') return false;
        const d = new Date(dateStr);
        const today = new Date();
        today.setHours(0,0,0,0);
        return d < today;
    }

    // AJAX single field updater
    async function updateTaskField(taskId, field, value) {
        try {
            const response = await fetch(`/tasks/${taskId}/field`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    field: field,
                    value: value
                })
            });
            
            if (response.ok) {
                const data = await response.json();
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: `${field.charAt(0).toUpperCase() + field.slice(1).replace('_', ' ')} updated successfully!`, type: 'success' }
                }));
                return data.display_value;
            } else {
                const data = await response.json();
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: data.message || 'Update failed', type: 'error' }
                }));
                throw new Error('Update failed');
            }
        } catch (err) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: 'Network error occurred.', type: 'error' }
            }));
            throw err;
        }
    }

    // AJAX Quick Task Creation
    async function quickAddTask(event, projectId) {
        const form = event.target;
        const input = form.querySelector('input[name="title"]');
        const title = input.value.trim();
        if (!title) return;
        
        input.disabled = true;
        
        try {
            const response = await fetch("{{ route('tasks.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    project_id: projectId,
                    title: title,
                    status: 'To Do',
                    priority: 'low'
                })
            });
            
            if (response.ok) {
                input.value = '';
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: 'Task added successfully!', type: 'success' }
                }));
                await reloadTasksList();
            } else {
                const data = await response.json();
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: data.message || 'Error creating task', type: 'error' }
                }));
            }
        } catch (err) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: 'Network error occurred.', type: 'error' }
            }));
        } finally {
            input.disabled = false;
            input.focus();
        }
    }

    // Local container PJAX-like reloader
    async function reloadTasksList() {
        const container = document.getElementById('tasks-board-container');
        if (!container) return;
        
        container.classList.add('opacity-60');
        
        try {
            const response = await fetch(window.location.href);
            if (response.ok) {
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContainer = doc.getElementById('tasks-board-container');
                if (newContainer) {
                    container.innerHTML = newContainer.innerHTML;
                }
            }
        } catch (err) {
            console.error('Error reloading task board:', err);
        } finally {
            container.classList.remove('opacity-60');
        }
    }

    // Submit search on enter
    document.getElementById('search-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('filter-form').submit();
        }
    });
</script>
@endsection
