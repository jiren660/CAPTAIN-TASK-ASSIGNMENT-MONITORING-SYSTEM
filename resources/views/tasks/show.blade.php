@extends('layouts.app')
@section('title', $task->title)
@section('header_title', 'Task Detail')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    {{-- ── Back + Actions ──────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('tasks.index') }}" class="flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i class='bx bx-arrow-back text-lg'></i> Back to Tasks
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('tasks.edit', $task) }}" class="flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-white hover:bg-slate-50 shadow-sm transition-colors">
                <i class='bx bx-edit'></i> Edit
            </a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task permanently?')">
                @csrf @method('DELETE')
                <button type="submit" class="flex items-center gap-2 px-4 py-2 border border-red-200 rounded-xl text-sm font-bold text-red-600 bg-white hover:bg-red-50 shadow-sm transition-colors">
                    <i class='bx bx-trash'></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- ── Main Card ───────────────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                {{-- Breadcrumb --}}
                <p class="text-xs font-bold text-slate-400 mb-3">
                    @if($task->project)
                        {{ $task->project->space->name ?? 'No Space' }} › {{ $task->project->name }}
                    @else
                        <span class="italic">Standalone Task</span>
                    @endif
                </p>

                {{-- Title --}}
                <h1 class="text-2xl font-black text-slate-900 leading-snug mb-4">{{ $task->title }}</h1>

                {{-- Badges --}}
                <div class="flex flex-wrap items-center gap-2 mb-5">
                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black border uppercase tracking-wide {{ $task->getStatusColorClass() }}">
                        {{ $task->status }}
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-black border uppercase tracking-wide {{ $task->getPriorityColorClass() }}">
                        @if($task->priority==='urgent') <i class='bx bxs-hot'></i>
                        @elseif($task->priority==='high') <i class='bx bx-up-arrow-alt'></i>
                        @elseif($task->priority==='low') <i class='bx bx-down-arrow-alt'></i>
                        @else <i class='bx bx-minus'></i>
                        @endif
                        {{ ucfirst($task->priority) }}
                    </span>
                    @if($task->isOverdue())
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-black border border-red-200 bg-red-50 text-red-600 uppercase tracking-wide">
                            <i class='bx bx-error-circle'></i> Overdue
                        </span>
                    @endif
                </div>

                {{-- Description --}}
                <div class="prose prose-sm max-w-none text-slate-600">
                    @if($task->description)
                        <p class="font-medium leading-relaxed whitespace-pre-wrap">{{ $task->description }}</p>
                    @else
                        <p class="text-slate-400 italic">No description provided.</p>
                    @endif
                </div>
            </div>

            {{-- ── Quick Status Update ──────────────────────────────── --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-extrabold text-sm text-slate-700 mb-3">Update Status</h3>
                <form method="POST" action="{{ route('tasks.status', $task) }}" class="flex flex-wrap gap-2">
                    @csrf @method('PATCH')
                    @foreach(['To Do','In Progress','In Review','Blocked','Done'] as $st)
                        <button type="submit" name="status" value="{{ $st }}"
                                class="px-3 py-1.5 rounded-xl text-xs font-black border transition-all
                                       {{ $task->status === $st ? $task->getStatusColorClass() . ' ring-2 ring-offset-1 ring-current' : 'text-slate-500 border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50' }}">
                            {{ $st }}
                        </button>
                    @endforeach
                </form>
            </div>

            {{-- ── Subtasks ─────────────────────────────────────────── --}}
            @if($task->subtasks->count())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-extrabold text-sm text-slate-700">Subtasks <span class="ml-1 bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-xs">{{ $task->subtasks->count() }}</span></h3>
                </div>
                @foreach($task->subtasks as $sub)
                <div class="px-5 py-3.5 border-b border-slate-100 last:border-0 flex items-center gap-3 hover:bg-slate-50 transition-colors">
                    <div class="w-5 h-5 rounded-full border-2 {{ $sub->status==='Done' ? 'bg-emerald-400 border-emerald-400 flex items-center justify-center' : 'border-slate-300' }} shrink-0">
                        @if($sub->status==='Done') <i class='bx bx-check text-white text-xs'></i> @endif
                    </div>
                    <a href="{{ route('tasks.show', $sub) }}" class="flex-1 font-bold text-slate-800 hover:text-indigo-600 transition-colors text-sm {{ $sub->status==='Done' ? 'line-through text-slate-400' : '' }}">
                        {{ $sub->title }}
                    </a>
                    <span class="text-xs font-black px-2 py-0.5 rounded-lg border {{ $sub->getStatusColorClass() }}">{{ $sub->status }}</span>
                </div>
                @endforeach
            </div>
            @endif

            {{-- ── Comments ─────────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h3 class="font-extrabold text-sm text-slate-700">Comments <span class="ml-1 bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-xs">{{ $task->comments->count() }}</span></h3>
                </div>

                @foreach($task->comments as $comment)
                <div class="px-5 py-4 border-b border-slate-100 last:border-0 flex gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->first_name.'+'.$comment->user->last_name) }}&background=e0e7ff&color=4f46e5&size=56"
                         class="w-8 h-8 rounded-full shrink-0 mt-0.5" alt="">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-bold text-sm text-slate-800">{{ $comment->user->first_name }} {{ $comment->user->last_name }}</span>
                            <span class="text-xs text-slate-400 font-medium">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-600 font-medium leading-relaxed whitespace-pre-wrap">{{ $comment->content }}</p>
                    </div>
                </div>
                @endforeach

                {{-- Add Comment --}}
                <form method="POST" action="{{ route('tasks.comments.store', $task) }}" class="p-5 border-t border-slate-100 flex gap-3">
                    @csrf
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->first_name.'+'.auth()->user()->last_name) }}&background=e0e7ff&color=4f46e5&size=56"
                         class="w-8 h-8 rounded-full shrink-0 mt-0.5" alt="">
                    <div class="flex-1 flex flex-col gap-2">
                        <textarea name="content" rows="2" required placeholder="Write a comment…"
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none placeholder-slate-400"></textarea>
                        <button type="submit" class="self-end px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition-colors">
                            Post Comment
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── Sidebar Meta ─────────────────────────────────────────────── --}}
        <div class="space-y-5">
            {{-- Details --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-extrabold text-sm text-slate-700 mb-4">Details</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Creator</dt>
                        <dd class="text-sm font-bold text-slate-700 mt-1 flex items-center gap-2">
                            @if($task->creator)
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($task->creator->first_name.'+'.$task->creator->last_name) }}&background=e0e7ff&color=4f46e5&size=56" class="w-5 h-5 rounded-full" alt="">
                                {{ $task->creator->first_name }} {{ $task->creator->last_name }}
                            @else —
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Start Date</dt>
                        <dd class="text-sm font-bold text-slate-700 mt-1">{{ $task->start_date?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Due Date</dt>
                        <dd class="text-sm font-bold mt-1 {{ $task->isOverdue() ? 'text-red-600' : 'text-slate-700' }}">
                            {{ $task->due_date?->format('M d, Y') ?? '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Estimated</dt>
                        <dd class="text-sm font-bold text-slate-700 mt-1">
                            @if($task->estimated_minutes)
                                {{ floor($task->estimated_minutes/60) }}h {{ $task->estimated_minutes%60 }}m
                            @else —
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Created</dt>
                        <dd class="text-sm font-bold text-slate-700 mt-1">{{ $task->created_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Assignees --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-extrabold text-sm text-slate-700 mb-3">Assignees</h3>
                @forelse($task->assignees as $assignee)
                <div class="flex items-center gap-2.5 mb-2.5 last:mb-0">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($assignee->first_name.'+'.$assignee->last_name) }}&background=e0e7ff&color=4f46e5&size=56" class="w-8 h-8 rounded-full" alt="">
                    <div>
                        <div class="text-sm font-bold text-slate-800">{{ $assignee->first_name }} {{ $assignee->last_name }}</div>
                        <div class="text-xs text-slate-400 font-medium">{{ $assignee->email }}</div>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-400 font-medium">No assignees yet.</p>
                @endforelse
            </div>

            {{-- Tags --}}
            @if($task->tags->count())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-extrabold text-sm text-slate-700 mb-3">Tags</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($task->tags as $tag)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold text-white" style="background-color: {{ $tag->color_hex }}">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection
