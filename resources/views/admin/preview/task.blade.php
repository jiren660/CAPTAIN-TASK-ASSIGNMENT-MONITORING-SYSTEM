@extends('layouts.admin')
@section('title', $task->title . ' — Preview')
@section('header_title', 'Task Preview')

@section('content')

{{-- ── Back bar ─────────────────────────────────────────────────────────── --}}
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.tasks.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:text-indigo-700 hover:border-indigo-300 shadow-sm transition-all">
        <i class='bx bx-arrow-back text-lg'></i> Back to Tasks
    </a>
    @if($task->project)
    <a href="{{ route('admin.projects.view', $task->project) }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:text-indigo-700 hover:border-indigo-300 shadow-sm transition-all">
        <i class='bx bx-briefcase text-lg'></i> View Project
    </a>
    @endif
    <span class="text-slate-300">|</span>
    <div class="flex items-center gap-2 px-3 py-1.5 bg-amber-50 border border-amber-200 rounded-xl">
        <i class='bx bx-shield-quarter text-amber-500 text-sm'></i>
        <span class="text-xs font-black text-amber-700">Admin Preview — Read Only</span>
    </div>
</div>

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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── Left / Main Column ──────────────────────────────────────────── --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Task Header Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400 mb-4">
                <span>{{ $task->project?->space?->workspace?->name ?? '—' }}</span>
                <i class='bx bx-chevron-right'></i>
                <span>{{ $task->project?->space?->name ?? '—' }}</span>
                <i class='bx bx-chevron-right'></i>
                <span class="text-indigo-600">{{ $task->project?->name ?? '—' }}</span>
            </div>

            <h1 class="text-2xl font-black text-slate-900 mb-4">{{ $task->title }}</h1>

            <div class="flex flex-wrap gap-2 mb-5">
                <span class="px-3 py-1.5 rounded-xl text-sm font-bold {{ $statusBadge }}">{{ $task->status }}</span>
                <span class="px-3 py-1.5 rounded-xl text-sm font-bold {{ $priorityBadge }}">{{ ucfirst($task->priority ?? 'low') }} Priority</span>
                @if($task->due_date)
                <span class="px-3 py-1.5 rounded-xl text-sm font-bold {{ $task->due_date->isPast() && $task->status !== 'Done' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-600' }}">
                    <i class='bx bx-calendar mr-1'></i> Due {{ $task->due_date->format('M d, Y') }}
                </span>
                @endif
            </div>

            @if($task->description)
            <div class="prose prose-sm max-w-none text-slate-600 leading-relaxed border-t border-slate-100 pt-4">
                {!! $task->description !!}
            </div>
            @else
            <p class="text-slate-400 text-sm italic border-t border-slate-100 pt-4">No description provided.</p>
            @endif
        </div>

        {{-- Subtasks --}}
        @if($task->subtasks->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <h2 class="font-extrabold text-slate-800">Subtasks <span class="ml-1 text-slate-400 font-bold text-sm">({{ $task->subtasks->count() }})</span></h2>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($task->subtasks as $subtask)
                @php $sub_status_class = match($subtask->status) { 'Done' => 'text-emerald-600', 'Blocked' => 'text-red-500', 'In Progress' => 'text-indigo-600', default => 'text-slate-400' }; @endphp
                <div class="px-6 py-3 flex items-center gap-3 hover:bg-slate-50 transition-colors">
                    <i class='bx bx-task text-base {{ $sub_status_class }}'></i>
                    <span class="flex-1 font-bold text-sm text-slate-800 {{ $subtask->status === 'Done' ? 'line-through text-slate-400' : '' }}">{{ $subtask->title }}</span>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-lg {{ match($subtask->status) { 'Done' => 'bg-emerald-100 text-emerald-700', 'In Progress' => 'bg-indigo-100 text-indigo-700', default => 'bg-slate-100 text-slate-500' } }}">{{ $subtask->status }}</span>
                    <a href="{{ route('admin.tasks.view', $subtask) }}"
                       class="p-1 rounded-lg text-slate-300 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="View Subtask">
                        <i class='bx bx-show text-sm'></i>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Comments --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                <h2 class="font-extrabold text-slate-800">Comments <span class="ml-1 text-slate-400 font-bold text-sm">({{ $task->comments->count() }})</span></h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($task->comments as $comment)
                <div class="px-6 py-4 flex items-start gap-3">
                    <x-avatar :user="$comment->user" size="w-8 h-8 shrink-0" />
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-bold text-sm text-slate-900">{{ $comment->user?->first_name }} {{ $comment->user?->last_name }}</span>
                            <span class="text-xs text-slate-400 font-medium">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm text-slate-600 leading-relaxed prose prose-sm max-w-none">{!! $comment->body !!}</div>
                        @if($comment->attachment_path)
                        <div class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-600">
                            <i class='bx bx-paperclip'></i> Attachment
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-slate-400 font-bold text-sm">
                    <i class='bx bx-comment text-2xl block mb-2'></i>No comments yet.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Right / Sidebar Column ───────────────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Details Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h3 class="font-extrabold text-slate-800 mb-4">Task Details</h3>
            <div class="space-y-3">
                <div>
                    <div class="text-xs font-black text-slate-400 uppercase tracking-wider mb-1">Creator</div>
                    @if($task->creator)
                    <div class="flex items-center gap-2">
                        <x-avatar :user="$task->creator" size="w-6 h-6" />
                        <span class="text-sm font-bold text-slate-800">{{ $task->creator->first_name }} {{ $task->creator->last_name }}</span>
                    </div>
                    @else
                    <span class="text-sm text-slate-400">—</span>
                    @endif
                </div>
                <div>
                    <div class="text-xs font-black text-slate-400 uppercase tracking-wider mb-1">Created</div>
                    <div class="text-sm font-bold text-slate-800">{{ $task->created_at->format('M d, Y') }}</div>
                </div>
                @if($task->start_date)
                <div>
                    <div class="text-xs font-black text-slate-400 uppercase tracking-wider mb-1">Start Date</div>
                    <div class="text-sm font-bold text-slate-800">{{ $task->start_date->format('M d, Y') }}</div>
                </div>
                @endif
                @if($task->due_date)
                <div>
                    <div class="text-xs font-black text-slate-400 uppercase tracking-wider mb-1">Due Date</div>
                    <div class="text-sm font-bold {{ $task->due_date->isPast() && $task->status !== 'Done' ? 'text-red-600' : 'text-slate-800' }}">{{ $task->due_date->format('M d, Y') }}</div>
                </div>
                @endif
                @if($task->estimated_minutes)
                <div>
                    <div class="text-xs font-black text-slate-400 uppercase tracking-wider mb-1">Estimate</div>
                    <div class="text-sm font-bold text-slate-800">{{ round($task->estimated_minutes / 60, 1) }}h</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Assignees --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h3 class="font-extrabold text-slate-800 mb-4">Assignees <span class="text-slate-400 font-bold text-sm ml-1">({{ $task->assignees->count() }})</span></h3>
            <div class="space-y-2">
                @forelse($task->assignees as $assignee)
                <div class="flex items-center gap-3 px-3 py-2 bg-slate-50 rounded-xl border border-slate-200">
                    <x-avatar :user="$assignee" size="w-7 h-7" />
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-bold text-slate-900 truncate">{{ $assignee->first_name }} {{ $assignee->last_name }}</div>
                    </div>
                </div>
                @empty
                <div class="text-sm text-slate-400 font-medium text-center py-2">No assignees.</div>
                @endforelse
            </div>
        </div>

        {{-- Attachments --}}
        @if($allAttachments->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h3 class="font-extrabold text-slate-800 mb-3">Attachments <span class="text-slate-400 font-bold text-sm ml-1">({{ $allAttachments->count() }})</span></h3>
            <div class="space-y-2">
                @foreach($allAttachments as $att)
                <a href="{{ asset('storage/' . $att->attachment_path) }}" target="_blank"
                   class="flex items-center gap-2 px-3 py-2 bg-slate-50 hover:bg-indigo-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:text-indigo-700 transition-colors">
                    <i class='bx bx-paperclip text-slate-400'></i>
                    <span class="truncate">{{ basename($att->attachment_path) }}</span>
                    <i class='bx bx-download ml-auto text-slate-400'></i>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
