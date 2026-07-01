@extends('layouts.admin')
@section('title', $project->name . ' — Preview')
@section('header_title', 'Project Preview')

@section('content')

{{-- ── Back bar ─────────────────────────────────────────────────────────── --}}
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.projects.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:text-indigo-700 hover:border-indigo-300 shadow-sm transition-all">
        <i class='bx bx-arrow-back text-lg'></i> Back to Projects
    </a>
    <span class="text-slate-300">|</span>
    <div class="flex items-center gap-2 px-3 py-1.5 bg-amber-50 border border-amber-200 rounded-xl">
        <i class='bx bx-shield-quarter text-amber-500 text-sm'></i>
        <span class="text-xs font-black text-amber-700">Admin Preview — Read Only</span>
    </div>
</div>

{{-- ── Hero ─────────────────────────────────────────────────────────────── --}}
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 p-8 text-white shadow-xl mb-6">
    <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
    <div class="absolute -bottom-20 -left-20 h-60 w-60 rounded-full bg-purple-400/30 blur-3xl"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-start justify-between gap-6">
        <div class="flex items-start gap-6">
            {{-- Thumbnail --}}
            <div class="w-24 h-24 shrink-0 rounded-full overflow-hidden shadow-sm border-4 border-white/20 bg-indigo-900/50 flex items-center justify-center text-4xl font-black text-indigo-200">
                @if($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" class="w-full h-full object-cover" alt="">
                @else
                    {{ strtoupper(substr($project->name, 0, 1)) }}
                @endif
            </div>
            <div>
                <div class="flex flex-wrap gap-2 mb-3">
                    @if($project->space)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 border border-white/10">
                        <i class='bx bx-folder'></i> {{ $project->space->name }}
                    </span>
                    @endif
                    @if($project->space?->workspace)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 border border-white/10">
                        <i class='bx bx-buildings'></i> {{ $project->space->workspace->name }}
                    </span>
                    @endif
                    @php
                        $statusColors = ['active' => 'bg-emerald-400/30 text-emerald-100', 'completed' => 'bg-blue-400/30 text-blue-100', 'on_hold' => 'bg-amber-400/30 text-amber-100'];
                    @endphp
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black {{ $statusColors[$project->status] ?? 'bg-white/20 text-white' }} capitalize">
                        {{ str_replace('_', ' ', $project->status) }}
                    </span>
                </div>
                <h1 class="text-3xl font-black mb-1">{{ $project->name }}</h1>
                <p class="text-indigo-200 text-sm font-medium">
                    Created by {{ $project->creator?->first_name }} {{ $project->creator?->last_name }} · {{ $project->created_at->format('M d, Y') }}
                </p>
            </div>
        </div>

        {{-- Progress --}}
        <div class="shrink-0 bg-white/10 border border-white/20 rounded-2xl p-5 text-center min-w-[140px]">
            <div class="text-4xl font-black mb-1">{{ $progressPct }}%</div>
            <div class="text-xs font-bold text-indigo-200 mb-3">Completed</div>
            <div class="w-full h-2 bg-white/20 rounded-full overflow-hidden">
                <div class="h-full bg-white rounded-full transition-all" style="width: {{ $progressPct }}%"></div>
            </div>
            <div class="text-xs text-indigo-300 font-medium mt-2">{{ $completedTasks }} / {{ $totalTasks }} tasks</div>
        </div>
    </div>
</div>

{{-- ── Stats ────────────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Total Tasks</div>
        <div class="text-3xl font-black text-slate-900">{{ $totalTasks }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Done</div>
        <div class="text-3xl font-black text-emerald-600">{{ $completedTasks }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-black uppercase tracking-widest text-slate-500 mb-2">In Progress</div>
        <div class="text-3xl font-black text-indigo-600">{{ $project->tasks->where('status', 'In Progress')->count() }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Collaborators</div>
        <div class="text-3xl font-black text-slate-900">{{ $collaborators->count() }}</div>
    </div>
</div>

{{-- ── Tasks List ───────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <h2 class="font-extrabold text-slate-800">All Tasks</h2>
        <a href="{{ route('admin.tasks.index', ['workspace' => $project->space?->workspace_id]) }}"
           class="text-xs font-bold text-indigo-500 hover:text-indigo-700 transition-colors flex items-center gap-1">
            View in Tasks <i class='bx bx-right-arrow-alt'></i>
        </a>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($project->tasks as $task)
        @php
            $statusBadge = match($task->status) {
                'Done'        => 'bg-emerald-100 text-emerald-700',
                'In Progress' => 'bg-indigo-100 text-indigo-700',
                'In Review'   => 'bg-purple-100 text-purple-700',
                'Blocked'     => 'bg-orange-100 text-orange-700',
                default       => 'bg-slate-100 text-slate-600',
            };
            $priorityBadge = match($task->priority ?? 'low') {
                'urgent' => 'bg-red-100 text-red-700',
                'high'   => 'bg-orange-100 text-orange-700',
                'medium' => 'bg-yellow-100 text-yellow-700',
                default  => 'bg-slate-100 text-slate-500',
            };
        @endphp
        <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors">
            <div class="w-8 h-8 rounded-full border border-slate-200 bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                <i class='bx bx-task text-sm'></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-bold text-slate-900 truncate">{{ $task->title }}</div>
                @if($task->due_date)
                <div class="text-xs text-slate-400 font-medium mt-0.5">Due {{ $task->due_date->format('M d, Y') }}</div>
                @endif
            </div>
            <span class="hidden sm:inline-flex shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold {{ $statusBadge }}">{{ $task->status }}</span>
            <span class="hidden md:inline-flex shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold {{ $priorityBadge }}">{{ ucfirst($task->priority ?? 'low') }}</span>
            <div class="flex items-center -space-x-1.5 shrink-0">
                @foreach($task->assignees->take(3) as $a)
                    <x-avatar :user="$a" size="w-6 h-6 ring-2 ring-white border border-slate-200" textSize="text-[9px]" />
                @endforeach
            </div>
            <a href="{{ route('admin.tasks.view', $task) }}"
               class="p-1.5 rounded-lg text-slate-300 hover:text-emerald-600 hover:bg-emerald-50 transition-colors shrink-0" title="View Task">
                <i class='bx bx-show text-base'></i>
            </a>
        </div>
        @empty
        <div class="px-6 py-10 text-center text-slate-400 font-bold text-sm">
            <i class='bx bx-task text-3xl block mb-2'></i>No tasks yet.
        </div>
        @endforelse
    </div>
</div>

{{-- ── Collaborators ────────────────────────────────────────────────────── --}}
@if($collaborators->isNotEmpty())
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
        <h2 class="font-extrabold text-slate-800">Collaborators</h2>
    </div>
    <div class="px-6 py-4 flex flex-wrap gap-3">
        @foreach($collaborators as $c)
        <div class="flex items-center gap-2 px-3 py-2 bg-slate-50 rounded-xl border border-slate-200">
            <x-avatar :user="$c" size="w-7 h-7" />
            <span class="text-sm font-bold text-slate-700">{{ $c->first_name }} {{ $c->last_name }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection
