@extends('layouts.app')
@section('title', 'Tasks Board')
@section('header_title', 'My Tasks')

@section('content')
<div class="space-y-6" id="tasks-board-container" 
     x-data="{ 
         deleteConfirmOpen: false, 
         deleteConfirmUrl: '',
         activeTab: localStorage.getItem('tasks_active_tab') || 'table',
         setActiveTab(tab) {
             this.activeTab = tab;
             localStorage.setItem('tasks_active_tab', tab);
         }
     }">

    {{-- ── Premium Hero Header ─────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 p-8 text-white shadow-xl">
        {{-- Glowing Orbs --}}
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
        <div class="absolute -bottom-20 -left-20 h-60 w-60 rounded-full bg-purple-400/30 blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center flex-wrap gap-2 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 text-indigo-50 uppercase tracking-widest backdrop-blur-md border border-white/10">
                        <i class='bx bx-task'></i> Task Center
                    </span>
                    @php
                        $userRole = $workspace->getUserRole(auth()->user());
                    @endphp
                    @if($userRole === 'owner')
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-orange-400 text-orange-950 border border-orange-300 shadow-sm">
                        <i class='bx bx-show-alt text-xs'></i> Observation Mode (Workspace Owner)
                    </span>
                    @endif
                </div>
                <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                    Tasks Board
                </h1>
                <p class="text-indigo-100 font-medium text-sm md:text-base mt-2 max-w-2xl">
                    View, track, and update all tasks in {{ $workspace->name }}. Use drag-and-drop kanban or spreadsheet-like tables to organize your flow.
                </p>
            </div>
            
            <div class="flex items-center gap-3 shrink-0">
                @if($userRole !== 'guest')
                <a href="{{ route('tasks.create') }}" class="group relative inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white text-indigo-600 rounded-2xl font-extrabold text-sm shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-indigo-50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <i class='bx bx-plus text-xl relative z-10'></i>
                    <span class="relative z-10">New Task</span>
                </a>
                @endif
            </div>
        </div>
    </div>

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
    <div class="border-b border-slate-200 flex items-center justify-between pb-px select-none">
        <div class="flex items-center gap-6">
            <button type="button" @click="setActiveTab('table')"
                    :class="activeTab === 'table' ? 'border-b-2 border-blue-600 text-blue-600 font-extrabold' : 'text-slate-400 hover:text-slate-600 font-bold'"
                    class="flex items-center gap-2 pb-2 px-1 text-sm focus:outline-none transition-all duration-150 cursor-pointer">
                <i class='bx bx-table text-lg'></i> Main Table
            </button>
            <button type="button" @click="setActiveTab('kanban')"
                    :class="activeTab === 'kanban' ? 'border-b-2 border-blue-600 text-blue-600 font-extrabold' : 'text-slate-400 hover:text-slate-600 font-bold'"
                    class="flex items-center gap-2 pb-2 px-1 text-sm focus:outline-none transition-all duration-150 cursor-pointer">
                <i class='bx bx-git-commit text-lg'></i> Kanban View
            </button>
            <button type="button" @click="setActiveTab('timeline')"
                    :class="activeTab === 'timeline' ? 'border-b-2 border-blue-600 text-blue-600 font-extrabold' : 'text-slate-400 hover:text-slate-600 font-bold'"
                    class="flex items-center gap-2 pb-2 px-1 text-sm focus:outline-none transition-all duration-150 cursor-pointer">
                <i class='bx bx-calendar-event text-lg'></i> Timeline
            </button>
        </div>
    </div>

    {{-- ── Filter / Actions Toolbar ────────────────────────────────────── --}}
    {{-- ── Filter / Actions Toolbar ────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            {{-- Search and filters form --}}
            <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto" id="filter-form">
                {{-- Search --}}
                <div class="relative w-full sm:w-72">
                    <i class='bx bx-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                    <input id="search-input" type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search tasks or files…"
                           class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-slate-50/50 hover:bg-slate-50 transition-all shadow-sm">
                </div>

                {{-- Space Filter --}}
                <div class="relative">
                    <select name="space" onchange="document.getElementById('filter-form').submit()"
                            class="w-full sm:w-auto py-2 pl-3.5 pr-10 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white appearance-none cursor-pointer hover:border-slate-300 transition-colors shadow-sm">
                        <option value="">Space: All</option>
                        @foreach($spaces as $space)
                            <option value="{{ $space->id }}" @selected(request('space')==(string)$space->id)>Space: {{ $space->name }}</option>
                        @endforeach
                    </select>
                    <i class='bx bx-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-base'></i>
                </div>

                {{-- Status Filter --}}
                <div class="relative">
                    <select name="status" onchange="document.getElementById('filter-form').submit()"
                            class="w-full sm:w-auto py-2 pl-3.5 pr-10 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white appearance-none cursor-pointer hover:border-slate-300 transition-colors shadow-sm">
                        <option value="">Status: All</option>
                        @foreach(['To Do','In Progress','In Review','Done','Blocked'] as $st)
                            <option value="{{ $st }}" @selected(request('status')===$st)>Status: {{ $st }}</option>
                        @endforeach
                    </select>
                    <i class='bx bx-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-base'></i>
                </div>

                {{-- Priority Filter --}}
                <div class="relative">
                    <select name="priority" onchange="document.getElementById('filter-form').submit()"
                            class="w-full sm:w-auto py-2 pl-3.5 pr-10 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white appearance-none cursor-pointer hover:border-slate-300 transition-colors shadow-sm">
                        <option value="">Priority: All</option>
                        @foreach(['low','medium','high','urgent'] as $p)
                            <option value="{{ $p }}" @selected(request('priority')===$p)>Priority: {{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                    <i class='bx bx-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-base'></i>
                </div>

                {{-- Due Date Filter --}}
                <div class="relative">
                    <select name="due" onchange="document.getElementById('filter-form').submit()"
                            class="w-full sm:w-auto py-2 pl-3.5 pr-10 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white appearance-none cursor-pointer hover:border-slate-300 transition-colors shadow-sm">
                        <option value="">Timeline: Any</option>
                        <option value="today" @selected(request('due')==='today')>Due Today</option>
                        <option value="week"  @selected(request('due')==='week')>Due This Week</option>
                        <option value="overdue" @selected(request('due')==='overdue')>Overdue</option>
                    </select>
                    <i class='bx bx-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-base'></i>
                </div>

                {{-- Search submit (hidden) --}}
                <button type="submit" class="hidden">Search</button>
            </form>

            @if(request()->hasAny(['search','status','priority','space','due']))
                <a href="{{ route('tasks.index') }}" class="text-sm font-bold text-slate-400 hover:text-red-500 transition-colors flex items-center gap-1 ml-2">
                    <i class='bx bx-x-circle text-lg'></i> Clear
                </a>
            @endif
        </div>
    </div>

    <div x-show="activeTab === 'table'">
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
                        <div class="flex items-baseline gap-2">
                            @if(!$project)
                                <i class='bx bx-layer-minus text-slate-400 text-base'></i>
                                <span class="font-extrabold text-base transition-colors duration-200 text-slate-700">
                                    Standalone Tasks
                                </span>
                                <span class="text-[10px] font-black text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full uppercase tracking-wider border border-slate-200">No Project</span>
                            @else
                                <span class="font-extrabold text-base transition-colors duration-200" :style="{ color: collapsed ? '' : '{{ $color['hex'] }}' }">
                                    {{ $project->name }}
                                </span>
                                @if($space)
                                    <span class="text-xs font-bold text-slate-400">in Space: {{ $space->name }}</span>
                                @endif
                            @endif
                        </div>
                        <span class="text-[11px] font-black text-slate-400 bg-slate-200/60 px-2 py-0.5 rounded-full uppercase tracking-wider">
                            {{ $groupTasks->count() }} Task{{ $groupTasks->count() > 1 ? 's':'' }}
                        </span>
                    </div>

                    {{-- Add Task Button --}}
                    <div class="flex items-center gap-2" @click.stop>
                        @if($userRole !== 'guest')
                            @if($project)
                                <a href="{{ route('tasks.create', ['project_id' => $project->getRouteKey()]) }}" data-nav-link
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-slate-50 text-indigo-650 hover:text-indigo-750 border border-slate-200 rounded-xl font-extrabold text-xs transition-all shadow-sm select-none hover:-translate-y-0.5">
                                    <i class='bx bx-plus text-sm'></i> Add Task to Project
                                </a>
                            @else
                                <a href="{{ route('tasks.create') }}" data-nav-link
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-slate-50 text-indigo-650 hover:text-indigo-750 border border-slate-200 rounded-xl font-extrabold text-xs transition-all shadow-sm select-none hover:-translate-y-0.5">
                                    <i class='bx bx-plus text-sm'></i> Add Standalone Task
                                </a>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- Table Wrapper --}}
                <div x-show="!collapsed" x-collapse>
                    <div class="overflow-x-auto w-full font-sans">
                        <div style="min-width: 850px;">
                            {{-- Spreadsheet Table Headers --}}
                            <div class="flex items-center bg-slate-50/80 border-b border-slate-200 text-[10px] font-black text-slate-400 uppercase tracking-widest h-10 select-none">
                                <div class="w-[8px]"></div>
                                <div class="w-9 shrink-0 h-full"></div>
                                <div class="flex-1 min-w-0 px-4 text-left font-black tracking-widest text-slate-400">Task Title</div>
                                <div class="w-32 shrink-0 h-full flex items-center justify-center text-center">Assignees</div>
                                <div class="w-36 shrink-0 h-full flex items-center justify-center text-center">Status</div>
                                <div class="w-32 shrink-0 h-full flex items-center justify-center text-center">Priority</div>
                                <div class="w-36 shrink-0 h-full flex items-center justify-center text-center">Due Date</div>
                                <div class="w-28 shrink-0 h-full flex items-center justify-center text-center">Actions</div>
                            </div>

                            {{-- Table Rows --}}
                            @foreach($groupTasks as $task)
                            <div class="flex items-center h-12 bg-white border-b border-slate-100 hover:bg-slate-50/30 transition-colors group">
                                {{-- Color Strip --}}
                                <div class="w-[8px] self-stretch {{ $color['bg'] }}"></div>
                                
                                {{-- Row index/checkbox mockup --}}
                                <div class="w-9 shrink-0 h-full flex items-center justify-center text-slate-350">
                                    <i class='bx bx-check-square text-lg'></i>
                                </div>

                                {{-- Task Title --}}
                                <div class="flex-1 min-w-0 px-4 flex items-center gap-2 h-full">
                                    <a href="{{ route('tasks.show', $task) }}" class="font-bold text-slate-700 hover:text-indigo-650 transition-colors truncate">
                                        {{ $task->title }}
                                    </a>
                                    @if($task->subtasks->count())
                                        <span class="text-[10px] font-bold text-slate-450 bg-slate-100 px-1.5 py-0.5 rounded flex items-center gap-0.5 shrink-0" title="{{ $task->subtasks->count() }} Subtasks">
                                            <i class='bx bx-subdirectory-right'></i>{{ $task->subtasks->count() }}
                                        </span>
                                    @endif

                                    <a href="{{ route('tasks.show', $task) }}" class="ml-auto opacity-0 group-hover:opacity-100 inline-flex items-center gap-1.5 px-2 py-1 rounded bg-indigo-50 hover:bg-indigo-100 text-[10px] font-black text-indigo-600 uppercase tracking-wider transition-all shrink-0 shadow-sm focus:outline-none">
                                        <i class='bx bx-expand-alt text-xs'></i> Open
                                    </a>
                                </div>

                                {{-- Assignees --}}
                                <div class="w-32 shrink-0 h-full flex items-center justify-center">
                                    <div class="flex items-center -space-x-2">
                                        @forelse($task->assignees->take(3) as $assignee)
                                            <div title="{{ $assignee->first_name }} {{ $assignee->last_name }}">
                                                <x-avatar :user="$assignee" size="w-7 h-7 ring-2 ring-white" />
                                            </div>
                                        @empty
                                            <span class="text-xs font-bold text-slate-300">—</span>
                                        @endforelse
                                        @if($task->assignees->count() > 3)
                                            <span class="w-7 h-7 rounded-full ring-2 ring-white bg-slate-200 text-slate-600 text-[9px] font-black flex items-center justify-center">+{{ $task->assignees->count()-3 }}</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Status --}}
                                <div class="w-36 shrink-0 h-full relative border-l border-r border-slate-200" 
                                     x-data="{ 
                                         open: false, 
                                         currentStatus: '{{ $task->status }}',
                                         dropdownPosition: { top: '0px', left: '0px', width: '0px' },
                                         toggle(event) {
                                             this.open = !this.open;
                                             if (this.open) {
                                                 const rect = event.currentTarget.getBoundingClientRect();
                                                 const spaceBelow = window.innerHeight - rect.bottom - 10;
                                                 const spaceAbove = rect.top - 10;
                                                 
                                                 this.dropdownPosition = {
                                                     left: (rect.left + rect.width/2) + 'px',
                                                     width: '180px'
                                                 };
                                                 
                                                 if (spaceBelow >= 250 || spaceBelow > spaceAbove) {
                                                     this.dropdownPosition.top = rect.bottom + 'px';
                                                     this.dropdownPosition.bottom = 'auto';
                                                     this.dropdownPosition.maxHeight = Math.min(300, Math.max(100, spaceBelow)) + 'px';
                                                 } else {
                                                     this.dropdownPosition.bottom = (window.innerHeight - rect.top) + 'px';
                                                     this.dropdownPosition.top = 'auto';
                                                     this.dropdownPosition.maxHeight = Math.min(300, Math.max(100, spaceAbove)) + 'px';
                                                 }
                                             }
                                         }
                                     }">
                                    <div class="h-full w-full p-[2px]">
                                        <button type="button" @click="if('{{ $userRole }}' !== 'guest') toggle($event)" 
                                                :class="getStatusColor(currentStatus)"
                                                class="w-full h-full flex items-center justify-center text-[11px] font-black tracking-widest uppercase transition-opacity hover:opacity-90 active:opacity-100 focus:outline-none">
                                            <span x-text="currentStatus"></span>
                                        </button>
                                    </div>
                                    
                                    <template x-teleport="body">
                                        <div x-show="open" @click.away="open = false" @scroll.window.capture="if ($event.target !== $el && !$el.contains($event.target)) open = false" @resize.window="open = false" x-cloak
                                             :style="{ top: dropdownPosition.top, bottom: dropdownPosition.bottom, left: dropdownPosition.left, transform: 'translateX(-50%)', width: dropdownPosition.width, maxHeight: dropdownPosition.maxHeight }"
                                             class="fixed z-50 bg-white border border-slate-200 shadow-2xl p-1.5 space-y-1 overflow-y-auto">
                                            @foreach(['To Do', 'In Progress', 'In Review', 'Done', 'Blocked'] as $st)
                                                <button type="button"
                                                        @click="updateTaskField('{{ $task->getRouteKey() }}', 'status', '{{ $st }}').then(() => { currentStatus = '{{ $st }}'; open = false; reloadTasksList(); })"
                                                        class="w-full text-center py-2 px-3 text-[11px] font-black uppercase tracking-widest transition-opacity hover:opacity-90 active:opacity-100 cursor-pointer"
                                                        :class="getStatusColor('{{ $st }}')">
                                                    {{ $st }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </template>
                                </div>

                                {{-- Priority --}}
                                <div class="w-32 shrink-0 h-full relative border-r border-slate-200"
                                     x-data="{ 
                                         open: false, 
                                         currentPriority: '{{ $task->priority }}',
                                         dropdownPosition: { top: '0px', left: '0px', width: '0px' },
                                         toggle(event) {
                                             this.open = !this.open;
                                             if (this.open) {
                                                 const rect = event.currentTarget.getBoundingClientRect();
                                                 const spaceBelow = window.innerHeight - rect.bottom - 10;
                                                 const spaceAbove = rect.top - 10;
                                                 
                                                 this.dropdownPosition = {
                                                     left: (rect.left + rect.width/2) + 'px',
                                                     width: '160px'
                                                 };
                                                 
                                                 if (spaceBelow >= 250 || spaceBelow > spaceAbove) {
                                                     this.dropdownPosition.top = rect.bottom + 'px';
                                                     this.dropdownPosition.bottom = 'auto';
                                                     this.dropdownPosition.maxHeight = Math.min(300, Math.max(100, spaceBelow)) + 'px';
                                                 } else {
                                                     this.dropdownPosition.bottom = (window.innerHeight - rect.top) + 'px';
                                                     this.dropdownPosition.top = 'auto';
                                                     this.dropdownPosition.maxHeight = Math.min(300, Math.max(100, spaceAbove)) + 'px';
                                                 }
                                             }
                                         }
                                     }">
                                    <div class="h-full w-full p-[2px]">
                                        <button type="button" @click="if('{{ $userRole }}' !== 'guest') toggle($event)" 
                                                :class="getPriorityColor(currentPriority)"
                                                class="w-full h-full flex items-center justify-center text-[11px] font-black tracking-widest uppercase transition-opacity hover:opacity-90 active:opacity-100 focus:outline-none">
                                            <span x-text="currentPriority === 'none' ? 'None' : currentPriority"></span>
                                        </button>
                                    </div>

                                    <template x-teleport="body">
                                        <div x-show="open" @click.away="open = false" @scroll.window.capture="if ($event.target !== $el && !$el.contains($event.target)) open = false" @resize.window="open = false" x-cloak
                                             :style="{ top: dropdownPosition.top, bottom: dropdownPosition.bottom, left: dropdownPosition.left, transform: 'translateX(-50%)', width: dropdownPosition.width, maxHeight: dropdownPosition.maxHeight }"
                                             class="fixed z-50 bg-white border border-slate-200 shadow-2xl p-1.5 space-y-1 overflow-y-auto">
                                            @foreach(['low', 'medium', 'high', 'urgent'] as $pr)
                                                <button type="button"
                                                        @click="updateTaskField('{{ $task->getRouteKey() }}', 'priority', '{{ $pr }}').then(() => { currentPriority = '{{ $pr }}'; open = false; reloadTasksList(); })"
                                                        class="w-full text-center py-2 px-3 text-[11px] font-black uppercase tracking-widest transition-opacity hover:opacity-90 active:opacity-100 cursor-pointer"
                                                        :class="getPriorityColor('{{ $pr }}')">
                                                    {{ ucfirst($pr) }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </template>
                                </div>

                                {{-- Due Date --}}
                                <div class="w-36 shrink-0 h-full flex items-center justify-center"
                                     x-data="{ editing: false, date: '{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}', displayDate: '{{ $task->due_date ? $task->due_date->format('M d, Y') : 'No Date' }}' }">
                                    
                                    <template x-if="!editing">
                                        <button @click="if('{{ $userRole }}' !== 'guest') { editing = true; $nextTick(() => { $refs.dateInput.showPicker(); }) }"
                                                :class="isOverdue('{{ $task->due_date ? $task->due_date->toISOString() : '' }}', '{{ $task->status }}') ? 'text-red-655 bg-red-50 hover:bg-red-100 border border-red-200' : 'text-slate-655 bg-slate-100 hover:bg-slate-200 border border-slate-200'"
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
                                <div class="w-28 shrink-0 h-full flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-150 bg-slate-50/30">
                                    <a href="{{ route('tasks.show', $task) }}" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="View">
                                        <i class='bx bx-show text-base'></i>
                                    </a>
                                    <a href="{{ route('tasks.edit', $task) }}" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="Edit">
                                        <i class='bx bx-edit text-base'></i>
                                    </a>
                                    @if(in_array($userRole, ['owner', 'space_admin']) || $task->creator_id === auth()->id() || ($task->project && $task->project->creator_id === auth()->id()))
                                    <button type="button" 
                                            @click="deleteConfirmUrl = '{{ route('tasks.destroy', $task) }}'; deleteConfirmOpen = true"
                                            class="p-1 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-655 transition-colors" 
                                            title="Delete">
                                        <i class='bx bx-trash text-base'></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @endforeach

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
                                <div class="w-32 shrink-0 h-full"></div>
                                
                                {{-- Status progress bar --}}
                                <div class="w-36 shrink-0 h-full px-2 flex items-center justify-center">
                                    <div class="w-full h-3 bg-slate-200 rounded overflow-hidden flex shadow-inner" title="Status distribution">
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
                                <div class="w-32 shrink-0 h-full px-2 flex items-center justify-center">
                                    <div class="w-full h-3 bg-slate-200 rounded overflow-hidden flex shadow-inner" title="Priority distribution">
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
                                <div class="w-36 shrink-0 h-full"></div>
                                <div class="w-28 shrink-0 h-full"></div>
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
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm px-5 py-4 mt-6">
            {{ $tasks->links() }}
        </div>
        @endif
    </div>

    {{-- ── Kanban View ────────────────────────────────────────────────── --}}
    <div x-show="activeTab === 'kanban'" x-cloak>
        <div class="flex gap-6 overflow-x-auto pb-6 no-scrollbar">
            @foreach(['To Do', 'In Progress', 'In Review', 'Done', 'Blocked'] as $colStatus)
                @php
                    $colTasks = $tasks->where('status', $colStatus);
                    $colColors = [
                        'To Do'       => ['border' => 'border-t-4 border-t-slate-400', 'bg' => 'bg-slate-50', 'text' => 'text-slate-700', 'bullet' => 'bg-slate-400'],
                        'In Progress' => ['border' => 'border-t-4 border-t-blue-500', 'bg' => 'bg-blue-50/20', 'text' => 'text-blue-700', 'bullet' => 'bg-blue-500'],
                        'In Review'   => ['border' => 'border-t-4 border-t-purple-500', 'bg' => 'bg-purple-50/20', 'text' => 'text-purple-700', 'bullet' => 'bg-purple-500'],
                        'Blocked'     => ['border' => 'border-t-4 border-t-red-500', 'bg' => 'bg-red-50/20', 'text' => 'text-red-700', 'bullet' => 'bg-red-500'],
                        'Done'        => ['border' => 'border-t-4 border-t-emerald-500', 'bg' => 'bg-emerald-50/20', 'text' => 'text-emerald-700', 'bullet' => 'bg-emerald-500'],
                    ][$colStatus];
                @endphp
                <div class="flex-1 min-w-[290px] max-w-[360px] bg-slate-50 border border-slate-200 rounded-2xl p-4 flex flex-col min-h-[600px] transition-all duration-200 {{ $colColors['border'] }}"
                     x-data="{ isOver: false }"
                     x-on:dragover.prevent="if('{{ $userRole }}' !== 'guest') isOver = true"
                     x-on:dragleave="isOver = false"
                     x-on:drop="
                         if('{{ $userRole }}' === 'guest') return;
                         isOver = false;
                         const taskId = $event.dataTransfer.getData('text/plain');
                         if (taskId) {
                             updateTaskField(taskId, 'status', '{{ $colStatus }}').then(() => reloadTasksList());
                         }
                     "
                     :class="isOver ? 'bg-slate-200/70 border-indigo-300 scale-[1.01]' : ''">
                     
                     <!-- Column Header -->
                     <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200/60 select-none">
                         <div class="flex items-center gap-2">
                             <span class="w-2.5 h-2.5 rounded-full {{ $colColors['bullet'] }}"></span>
                             <span class="font-extrabold text-slate-800 text-sm tracking-tight">{{ $colStatus }}</span>
                         </div>
                         <span class="px-2 py-0.5 text-xs font-black text-slate-400 bg-slate-200/50 rounded-full">
                             {{ $colTasks->count() }}
                         </span>
                     </div>
                     
                     <!-- Cards Area -->
                     <div class="space-y-3 flex-1 overflow-y-auto no-scrollbar pb-12">
                         @forelse($colTasks as $task)
                             <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm hover:shadow-md cursor-grab active:cursor-grabbing transition-all duration-200 group relative"
                                  draggable="{{ $userRole !== 'guest' ? 'true' : 'false' }}"
                                  x-on:dragstart="if('{{ $userRole }}' !== 'guest') $event.dataTransfer.setData('text/plain', '{{ $task->getRouteKey() }}')">
                                  
                                  <!-- Card Header: Project & Priority -->
                                  <div class="flex items-center justify-between gap-2 mb-2.5 select-none">
                                      <span class="text-[9px] font-black uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md truncate max-w-[150px]" title="{{ $task->project ? $task->project->name : 'No Project' }}">
                                          {{ $task->project ? $task->project->name : 'No Project' }}
                                      </span>
                                      
                                      @php
                                          $priorityColors = [
                                              'urgent' => 'bg-red-50 text-red-700 border-red-100',
                                              'high'   => 'bg-orange-50 text-orange-700 border-orange-100',
                                              'medium' => 'bg-amber-50 text-amber-700 border-amber-100',
                                              'low'    => 'bg-sky-50 text-sky-700 border-sky-100',
                                          ][$task->priority] ?? 'bg-slate-50 text-slate-700 border-slate-100';
                                      @endphp
                                      <span class="text-[8px] font-extrabold px-1.5 py-0.5 rounded border capitalize tracking-wide {{ $priorityColors }}">
                                          {{ $task->priority }}
                                      </span>
                                  </div>
                                  
                                  <!-- Task Title -->
                                  <h4 class="font-bold text-slate-800 text-sm leading-snug mb-2 group-hover:text-blue-600 transition-colors">
                                      <a href="{{ route('tasks.show', $task) }}" class="hover:underline">
                                          {{ $task->title }}
                                      </a>
                                  </h4>
                                  
                                  <!-- Indicators: Subtasks or files -->
                                  @if($task->subtasks->count())
                                      <div class="flex items-center gap-1 text-[10px] font-bold text-slate-400 mb-3 select-none">
                                          <i class='bx bx-git-branch text-slate-300 text-sm'></i>
                                          <span>{{ $task->subtasks->count() }} Subtasks</span>
                                      </div>
                                  @endif

                                  <!-- Card Footer -->
                                  <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between select-none">
                                      <div class="flex items-center -space-x-1.5">
                                          @foreach($task->assignees->take(3) as $assignee)
                                              <div title="{{ $assignee->first_name }} {{ $assignee->last_name }}">
                                                  <x-avatar :user="$assignee" size="w-6 h-6 ring-2 ring-white" textSize="text-[8px]" />
                                              </div>
                                          @endforeach
                                          @if($task->assignees->count() > 3)
                                              <span class="w-6 h-6 rounded-full ring-2 ring-white bg-slate-200 text-slate-600 text-[8px] font-black flex items-center justify-center">+{{ $task->assignees->count()-3 }}</span>
                                          @endif
                                      </div>
                                      
                                      @if($task->due_date)
                                          @php
                                              $isOverdue = $task->due_date->lt(now()->startOfDay()) && $task->status !== 'Done';
                                          @endphp
                                          <span class="text-[10px] font-extrabold flex items-center gap-1 {{ $isOverdue ? 'text-red-500 bg-red-50 px-1.5 py-0.5 rounded' : 'text-slate-400' }}">
                                              <i class='bx bx-calendar text-xs'></i>
                                              {{ $task->due_date->format('M d') }}
                                          </span>
                                      @endif
                                  </div>
                             </div>
                         @empty
                             <div class="h-32 border-2 border-dashed border-slate-200/80 rounded-xl flex items-center justify-center text-slate-400 text-xs font-semibold select-none bg-slate-100/20">
                                 No tasks in this status
                             </div>
                         @endforelse
                     </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ── Timeline / Gantt View ────────────────────────────────────────── --}}
    <div x-show="activeTab === 'timeline'" x-cloak>
        @php
            $today = now()->startOfDay();
            $minDate = (clone $today)->subDays(2);
            $maxDate = (clone $today)->addDays(12);

            foreach ($tasks as $task) {
                if ($task->start_date) {
                    $sd = \Carbon\Carbon::parse($task->start_date)->startOfDay();
                    if ($sd->lt($minDate)) {
                        $minDate = $sd;
                    }
                }
                if ($task->due_date) {
                    $dd = \Carbon\Carbon::parse($task->due_date)->startOfDay();
                    if ($dd->gt($maxDate)) {
                        $maxDate = $dd;
                    }
                }
            }

            // Limit range to maximum 24 days to prevent too much wide columns
            $diffDays = $minDate->diffInDays($maxDate);
            if ($diffDays > 24) {
                $maxDate = (clone $minDate)->addDays(24);
            }
            
            $timelineDates = [];
            $currentDate = clone $minDate;
            while ($currentDate->lte($maxDate)) {
                $timelineDates[] = clone $currentDate;
                $currentDate->addDay();
            }

            $scheduledTasks = $tasks->filter(fn($t) => $t->start_date || $t->due_date);
            $unscheduledTasks = $tasks->filter(fn($t) => !$t->start_date && !$t->due_date);
        @endphp

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-6">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-lg">Project Timeline</h3>
                    <p class="text-slate-500 text-xs font-semibold mt-0.5">Visual calendar mapping task durations, start dates, and deadlines.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 select-none">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-slate-100 border border-slate-200 text-[10px] font-bold text-slate-500">
                        <span class="w-2.5 h-2.5 rounded bg-slate-400"></span> To Do
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-blue-50 border border-blue-100 text-[10px] font-bold text-blue-600">
                        <span class="w-2.5 h-2.5 rounded bg-blue-500"></span> In Progress
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-purple-50 border border-purple-100 text-[10px] font-bold text-purple-600">
                        <span class="w-2.5 h-2.5 rounded bg-purple-500"></span> In Review
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-red-50 border border-red-100 text-[10px] font-bold text-red-600">
                        <span class="w-2.5 h-2.5 rounded bg-red-500"></span> Blocked
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-emerald-50 border border-emerald-100 text-[10px] font-bold text-emerald-600">
                        <span class="w-2.5 h-2.5 rounded bg-emerald-500"></span> Done
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto w-full border border-slate-200 rounded-2xl shadow-sm">
                <div class="min-w-[950px] divide-y divide-slate-100 bg-white">
                    <!-- Timeline Day Headers -->
                    <div class="flex bg-slate-50/80 text-[11px] font-black text-slate-400 uppercase tracking-widest select-none border-b border-slate-200">
                        <div class="w-[280px] shrink-0 p-4 border-r border-slate-200 flex items-center bg-slate-100/40">Task / Project</div>
                        <div class="flex-1 grid" style="grid-template-columns: repeat({{ count($timelineDates) }}, minmax(0, 1fr));">
                            @foreach($timelineDates as $date)
                                @php
                                    $isToday = $date->isToday();
                                    $isWeekend = $date->isWeekend();
                                @endphp
                                <div class="py-3 text-center border-r border-slate-200/60 last:border-r-0 flex flex-col items-center justify-center min-h-[55px] {{ $isToday ? 'bg-blue-50/50' : '' }} {{ $isWeekend ? 'bg-slate-100/10' : '' }}">
                                    <span class="text-[9px] text-slate-400 font-bold">{{ $date->format('D') }}</span>
                                    <span class="text-xs mt-0.5 {{ $isToday ? 'text-blue-600 font-black bg-blue-100 px-1.5 py-0.5 rounded-full ring-2 ring-blue-50/50' : 'text-slate-600 font-extrabold' }}">{{ $date->format('d') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Timeline Tasks Rows -->
                    @forelse($scheduledTasks as $task)
                        @php
                            $taskStart = $task->start_date ? \Carbon\Carbon::parse($task->start_date)->startOfDay() : ($task->due_date ? \Carbon\Carbon::parse($task->due_date)->startOfDay() : $today);
                            $taskEnd = $task->due_date ? \Carbon\Carbon::parse($task->due_date)->startOfDay() : $taskStart;
                            
                            $visible = true;
                            $startCol = 1;
                            $span = 1;

                            if ($taskEnd->lt($minDate) || $taskStart->gt($maxDate)) {
                                $visible = false;
                            } else {
                                if ($taskStart->lt($minDate)) {
                                    $clampedStart = clone $minDate;
                                } else {
                                    $clampedStart = clone $taskStart;
                                }
                                
                                if ($taskEnd->gt($maxDate)) {
                                    $clampedEnd = clone $maxDate;
                                } else {
                                    $clampedEnd = clone $taskEnd;
                                }

                                $startCol = $minDate->diffInDays($clampedStart) + 1;
                                $span = $clampedStart->diffInDays($clampedEnd) + 1;
                            }

                            $statusColors = [
                                'Done'        => 'bg-emerald-500/90 text-white hover:bg-emerald-600 border-emerald-400',
                                'In Progress' => 'bg-blue-500/90 text-white hover:bg-blue-600 border-blue-400',
                                'In Review'   => 'bg-purple-500/90 text-white hover:bg-purple-600 border-purple-400',
                                'Blocked'     => 'bg-red-500/90 text-white hover:bg-red-600 border-red-400',
                                'To Do'       => 'bg-slate-400/90 text-white hover:bg-slate-500 border-slate-300'
                            ][$task->status] ?? 'bg-slate-400/90 text-white';
                        @endphp
                        
                        @if($visible)
                            <div class="flex items-center hover:bg-slate-50/40 transition-colors">
                                <!-- Task Side Card Info -->
                                <div class="w-[280px] shrink-0 p-4 border-r border-slate-200 flex flex-col justify-center gap-1.5 truncate">
                                    <a href="{{ route('tasks.show', $task) }}" class="font-extrabold text-sm text-slate-800 hover:text-blue-600 transition-colors truncate">
                                        {{ $task->title }}
                                    </a>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[9px] font-black uppercase tracking-wider text-indigo-500 bg-indigo-50 px-1.5 py-0.5 rounded truncate max-w-[120px]" title="{{ $task->project ? $task->project->name : 'No Project' }}">
                                            {{ $task->project ? $task->project->name : 'No Project' }}
                                        </span>
                                        <span class="text-[9px] font-bold text-slate-400 capitalize">
                                            {{ $task->priority }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Horizontal Grid with Bar overlay -->
                                <div class="flex-1 grid h-16 relative" style="grid-template-columns: repeat({{ count($timelineDates) }}, minmax(0, 1fr));">
                                    @for($i = 0; $i < count($timelineDates); $i++)
                                        <div class="border-r border-slate-100 last:border-r-0 h-full {{ $timelineDates[$i]->isToday() ? 'bg-blue-50/10' : '' }} {{ $timelineDates[$i]->isWeekend() ? 'bg-slate-100/5' : '' }}"></div>
                                    @endfor
                                    
                                    <div class="absolute inset-y-0 py-3.5 flex items-center z-10 w-full"
                                         style="grid-column-start: {{ $startCol }}; grid-column-end: span {{ $span }};">
                                        <a href="{{ route('tasks.show', $task) }}"
                                           class="w-full h-full rounded-xl {{ $statusColors }} shadow-sm px-3 flex items-center justify-between text-xs font-black select-none truncate border hover:scale-[1.01] transition-transform duration-150 group relative cursor-pointer"
                                           title="{{ $task->title }} ({{ $taskStart->format('M d') }} - {{ $taskEnd->format('M d') }})">
                                             <span class="truncate pr-1">{{ $task->title }}</span>
                                             <span class="text-[9px] font-bold shrink-0 opacity-80 bg-black/10 px-1.5 py-0.5 rounded-md">{{ $span }}d</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="py-16 text-center text-slate-400 text-sm font-semibold select-none">
                            No scheduled tasks mapped in this view.
                        </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Unscheduled Tasks scheduling center -->
            @if($unscheduledTasks->isNotEmpty())
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-5 mt-6">
                    <h4 class="text-xs font-black text-slate-500 uppercase tracking-widest mb-3 flex items-center gap-1.5 select-none">
                        <i class='bx bx-calendar-x text-lg text-slate-400'></i> Unscheduled Tasks ({{ $unscheduledTasks->count() }})
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($unscheduledTasks as $task)
                            <div class="bg-white border border-slate-200 rounded-xl p-4 flex items-center justify-between gap-4 shadow-sm hover:shadow transition-shadow">
                                <div class="truncate">
                                    <a href="{{ route('tasks.show', $task) }}" class="font-bold text-sm text-slate-800 hover:text-blue-600 transition-colors block truncate">
                                        {{ $task->title }}
                                    </a>
                                    <span class="text-[9px] font-extrabold uppercase tracking-wider text-indigo-500 bg-indigo-50 px-2 py-0.5 rounded-md mt-1.5 inline-block">
                                        {{ $task->project ? $task->project->name : 'No Project' }}
                                    </span>
                                </div>
                                <button type="button" @click="
                                            editing = true;
                                            $nextTick(() => { $refs['unschedDate-' + '{{ $task->id }}'].showPicker(); })
                                        "
                                        class="shrink-0 text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 border border-indigo-100 rounded-xl px-3 py-2 flex items-center gap-1 transition-colors cursor-pointer select-none"
                                        x-data="{ editing: false }">
                                    <span x-show="!editing"><i class='bx bx-plus-circle'></i> Schedule</span>
                                    <input x-ref="unschedDate-{{ $task->id }}" type="date" x-show="editing"
                                           @change="updateTaskField('{{ $task->getRouteKey() }}', 'due_date', $event.target.value).then(() => { editing = false; reloadTasksList(); }).catch(() => editing = false)"
                                           @blur="editing = false"
                                           class="text-xs py-1 px-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 font-bold bg-white">
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Custom Delete Confirmation Modal --}}
        <template x-teleport="body">
            <div x-show="deleteConfirmOpen" class="relative z-[160]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
                <!-- Backdrop -->
                <div x-show="deleteConfirmOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

                <!-- Panel -->
                <div class="fixed inset-0 z-[160] w-screen overflow-y-auto">
                    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                        <div x-show="deleteConfirmOpen" @click.away="deleteConfirmOpen = false" @keydown.escape.window="deleteConfirmOpen = false"
                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                             class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm">
                            
                            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <i class='bx bx-trash text-xl text-red-600'></i>
                                    </div>
                                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                        <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title">
                                            Delete this task permanently?
                                        </h3>
                                        <div class="mt-2">
                                            <p class="text-sm font-medium text-slate-500">
                                                This action cannot be undone.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                <form method="POST" :action="deleteConfirmUrl" class="w-full sm:w-auto sm:ml-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:w-auto transition-colors cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                                <button type="button" @click="deleteConfirmOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors cursor-pointer">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

    </div>

{{-- ── Board Interaction Scripts ────────────────────────────────────── --}}
<script>
    // Color palettes helpers matching Alpine models
    function getStatusColor(status) {
        const map = {
            'Done': 'text-emerald-700 bg-emerald-50 border-emerald-200 hover:bg-emerald-100/70',
            'In Progress': 'text-indigo-705 bg-indigo-50 border-indigo-200 hover:bg-indigo-100/70',
            'In Review': 'text-purple-700 bg-purple-50 border-purple-200 hover:bg-purple-100/70',
            'Blocked': 'text-red-700 bg-red-50 border-red-200 hover:bg-red-100/70',
            'To Do': 'text-slate-600 bg-slate-100 border-slate-200 hover:bg-slate-200/70'
        };
        return map[status] || 'text-slate-600 bg-slate-100 border-slate-200 hover:bg-slate-200/70';
    }

    function getPriorityColor(priority) {
        const map = {
            'urgent': 'text-red-700 bg-red-50 border-red-200 hover:bg-red-100/70',
            'high': 'text-orange-700 bg-orange-50 border-orange-200 hover:bg-orange-100/70',
            'medium': 'text-yellow-700 bg-yellow-50 border-yellow-200 hover:bg-yellow-100/70',
            'low': 'text-slate-500 bg-slate-50 border-slate-200 hover:bg-slate-100/70',
            'none': 'text-slate-400 bg-slate-50 border-slate-100 hover:bg-slate-100/70'
        };
        return map[priority] || 'text-slate-500 bg-slate-50 border-slate-200 hover:bg-slate-100/70';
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
                    if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                        window.Alpine.initTree(container);
                    }
                }
            }
        } catch (err) {
            console.error('Error reloading task board:', err);
        } finally {
            container.classList.remove('opacity-60');
        }
    }

    // Submit search on enter
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const filterForm = document.getElementById('filter-form');
                if (filterForm) filterForm.submit();
            }
        });
    }
</script>
@endsection
