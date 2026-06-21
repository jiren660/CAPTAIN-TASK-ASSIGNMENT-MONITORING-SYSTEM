@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard')

@section('content')
    {{-- ── Premium Hero Header ─────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 p-8 text-white shadow-xl mb-8">
        {{-- Glowing Orbs --}}
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
        <div class="absolute -bottom-20 -left-20 h-60 w-60 rounded-full bg-purple-400/30 blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 text-indigo-50 uppercase tracking-widest backdrop-blur-md mb-3 border border-white/10">
                    <i class='bx bx-home-alt'></i> Workspace Dashboard
                </span>
                <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                    Welcome back, {{ auth()->user()->first_name }} 👋
                </h1>
                <p class="text-indigo-100 font-medium text-sm md:text-base mt-2 max-w-2xl">
                    Here's what's happening in {{ $workspace->name }} today. You have {{ $tasksDueTodayCount }} task{{ $tasksDueTodayCount != 1 ? 's' : '' }} due today.
                </p>
            </div>
            
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('tasks.index') }}" data-nav-link class="group relative inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white text-indigo-600 rounded-2xl font-extrabold text-sm shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-indigo-50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <i class='bx bx-task text-xl relative z-10'></i>
                    <span class="relative z-10">My Tasks</span>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Card 1: Tasks Due Today --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Tasks Due Today</div>
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl"><i class='bx bx-calendar-exclamation'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ $tasksDueTodayCount }}</div>
            
            @if($todayVsYesterday < 0)
                <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-down mr-1'></i> {{ abs($todayVsYesterday) }} less than yesterday</div>
            @elseif($todayVsYesterday > 0)
                <div class="text-sm text-amber-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> {{ $todayVsYesterday }} more than yesterday</div>
            @else
                <div class="text-sm text-slate-500 font-bold mt-2 flex items-center"><i class='bx bx-minus mr-1'></i> Same as yesterday</div>
            @endif
        </div>

        {{-- Card 2: Completed This Week --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Completed This Week</div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl"><i class='bx bx-check-circle'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ $completedThisWeekCount }}</div>
            
            @if($weekVsLastWeek < 0)
                <div class="text-sm text-red-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-down mr-1'></i> {{ $weekVsLastWeek }}% from last week</div>
            @elseif($weekVsLastWeek > 0)
                <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +{{ $weekVsLastWeek }}% from last week</div>
            @else
                <div class="text-sm text-slate-500 font-bold mt-2 flex items-center"><i class='bx bx-minus mr-1'></i> Same as last week</div>
            @endif
        </div>

        {{-- Card 3: Time Logged --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Time Logged</div>
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl"><i class='bx bx-time-five'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">
                {{ $timeLoggedHours }}<span class="text-xl text-slate-400 ml-1">h</span> {{ $timeLoggedMinutes }}<span class="text-xl text-slate-400 ml-1">m</span>
            </div>
            <div class="text-sm text-slate-500 font-bold mt-2">Across {{ $activeProjectsCount }} active projects</div>
        </div>
    </div>

    {{-- Recent Tasks --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-lg">
                    <i class='bx bx-task'></i>
                </div>
                <h2 class="font-extrabold text-lg text-slate-800">Recent Tasks</h2>
            </div>
            <a href="{{ route('tasks.index') }}" data-nav-link class="text-sm font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-xl transition-colors flex items-center gap-1.5">
                <i class='bx bx-right-arrow-alt text-base'></i> View All
            </a>
        </div>

        {{-- Column Header --}}
        <div class="hidden sm:flex items-center px-5 py-2.5 bg-slate-50/80 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest gap-4">
            <div class="w-9 shrink-0"></div>
            <div class="flex-1">Task</div>
            <div class="w-[130px] text-center shrink-0">Status</div>
            <div class="w-[100px] text-center shrink-0">Priority</div>
            <div class="w-[110px] text-right shrink-0">Updated</div>
        </div>

        <div class="divide-y divide-slate-100/80">
            @forelse($recentTasks as $rt)
                @php
                    $priorityIcon = match($rt->priority) {
                        'urgent' => ['icon' => 'bxs-hot',          'bg' => 'bg-red-100',    'text' => 'text-red-600'],
                        'high'   => ['icon' => 'bx-up-arrow-alt',  'bg' => 'bg-orange-100', 'text' => 'text-orange-600'],
                        'medium' => ['icon' => 'bx-minus',         'bg' => 'bg-amber-100',  'text' => 'text-amber-600'],
                        default  => ['icon' => 'bx-down-arrow-alt','bg' => 'bg-slate-100',  'text' => 'text-slate-400'],
                    };
                    $projectLabel = $rt->project ? $rt->project->name : 'Standalone Task';
                @endphp
                <a href="{{ route('tasks.show', $rt) }}" data-nav-link
                   class="flex items-center gap-4 px-5 py-3.5 hover:bg-indigo-50/30 transition-colors group cursor-pointer">

                    {{-- Task Icon --}}
                    <div class="w-9 h-9 rounded-xl {{ $priorityIcon['bg'] }} {{ $priorityIcon['text'] }} flex items-center justify-center text-lg shrink-0 shadow-sm group-hover:scale-110 transition-transform duration-200">
                        <i class='bx {{ $priorityIcon['icon'] }}'></i>
                    </div>

                    {{-- Title + Project --}}
                    <div class="flex-1 min-w-0">
                        <div class="font-extrabold text-sm text-slate-800 group-hover:text-indigo-700 transition-colors truncate leading-snug">
                            {{ $rt->title }}
                        </div>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <i class='bx {{ $rt->project ? "bx-folder" : "bx-layer-minus" }} text-[11px] text-slate-400'></i>
                            <span class="text-[11px] font-bold text-slate-400 truncate">{{ $projectLabel }}</span>
                        </div>
                    </div>

                    {{-- Status Badge --}}
                    <div class="w-[130px] shrink-0 flex justify-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black border tracking-wide uppercase {{ $rt->getStatusColorClass() }}">
                            {{ $rt->status }}
                        </span>
                    </div>

                    {{-- Priority Badge --}}
                    <div class="w-[100px] shrink-0 hidden sm:flex justify-center">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black border tracking-wide uppercase {{ $rt->getPriorityColorClass() }}">
                            <i class='bx {{ $priorityIcon['icon'] }} text-[11px]'></i>
                            {{ ucfirst($rt->priority) }}
                        </span>
                    </div>

                    {{-- Updated Time --}}
                    <div class="w-[110px] shrink-0 hidden sm:block text-[11px] font-bold text-slate-400 text-right whitespace-nowrap">
                        {{ $rt->updated_at->diffForHumans() }}
                    </div>
                </a>
            @empty
                <div class="px-6 py-12 text-center">
                    <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class='bx bx-task-x text-3xl text-slate-400'></i>
                    </div>
                    <p class="text-slate-500 font-bold text-sm">No tasks found in this workspace yet.</p>
                    <a href="{{ route('tasks.create') }}" data-nav-link class="inline-flex items-center gap-1.5 mt-3 text-indigo-600 font-extrabold text-sm hover:underline">
                        <i class='bx bx-plus'></i> Create your first task
                    </a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
