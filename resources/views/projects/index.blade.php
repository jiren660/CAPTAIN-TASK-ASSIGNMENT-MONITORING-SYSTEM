@extends('layouts.app')
@section('title', 'Projects Overview')
@section('header_title', 'Projects Overview')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<style>
    .ql-toolbar.ql-snow { border: 1px solid #e2e8f0; border-top-left-radius: 1rem; border-top-right-radius: 1rem; background-color: #f8fafc; }
    .ql-container.ql-snow { border: 1px solid #e2e8f0; border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem; }
    .ql-editor { min-height: 120px; }
</style>
<div class="space-y-8 pb-12">

    {{-- ── Premium Hero Header ─────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 p-8 text-white shadow-xl">
        {{-- Glowing Orbs --}}
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
        <div class="absolute -bottom-20 -left-20 h-60 w-60 rounded-full bg-purple-400/30 blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 text-indigo-50 uppercase tracking-widest backdrop-blur-md mb-3 border border-white/10">
                    <i class='bx bx-folder-open'></i> Project Management
                </span>
                <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                    Your Projects
                </h1>
                <p class="text-indigo-100 font-medium text-sm md:text-base mt-2 max-w-2xl">
                    Organize work across your spaces. Group tasks logically and manage progress efficiently.
                </p>
            </div>
            
            <div class="flex items-center gap-3 shrink-0">
                @if($userRole !== 'guest')
                <a href="{{ route('projects.create') }}" class="group relative inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white text-indigo-600 rounded-2xl font-extrabold text-sm shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-indigo-50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <i class='bx bx-plus text-xl relative z-10'></i>
                    <span class="relative z-10">New Project</span>
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Pending Approval Section (Owner Only) ─────────────────────── --}}
    @if($isOwner)
    <div x-data="{ open: false }" class="bg-white rounded-3xl border-2 border-orange-500 shadow-xl overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
        <button type="button" @click="open = !open" class="w-full px-8 py-5 border-b border-orange-100 bg-orange-50 flex items-center justify-between hover:bg-orange-100/60 transition-colors focus:outline-none">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl shadow-sm animate-pulse">
                    <i class='bx bx-time-five'></i>
                </div>
                <div class="text-left">
                    <h3 class="font-black text-lg text-orange-800">Pending Project Approvals</h3>
                    <p class="text-[11px] font-bold text-orange-600 uppercase tracking-widest">{{ $pendingProjects->count() }} project{{ $pendingProjects->count() !== 1 ? 's' : '' }} awaiting your approval</p>
                </div>
            </div>
            <i class='bx text-orange-400 text-xl transition-transform duration-300' :class="open ? 'bx-chevron-up' : 'bx-chevron-down'"></i>
        </button>

        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="divide-y divide-orange-100/50">
            
            @forelse($pendingProjects as $pp)
            <div class="px-8 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-orange-50/20 transition-all duration-200 group">
                <a href="{{ route('projects.show', $pp) }}" class="flex items-center gap-4 flex-1">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 group-hover:bg-orange-500 group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-300">
                        <i class='bx bx-folder text-xl'></i>
                    </div>
                    <div class="min-w-0">
                        <div class="font-extrabold text-slate-800 text-sm group-hover:text-orange-600 transition-colors flex items-center gap-2">
                            {{ $pp->name }}
                            <i class='bx bx-link-external text-xs opacity-0 group-hover:opacity-100 transition-opacity'></i>
                        </div>
                        <div class="text-xs text-slate-500 font-medium mt-0.5 flex items-center gap-2 flex-wrap">
                            <span>By: <strong>{{ $pp->creator?->first_name }} {{ $pp->creator?->last_name }}</strong></span>
                            @if($pp->space)
                            <span class="text-slate-300">·</span>
                            <span>Space: <strong>{{ $pp->space->name }}</strong></span>
                            @endif
                            <span class="text-slate-300">·</span>
                            <span>Submitted: {{ $pp->created_at->format('M d, Y g:i A') }}</span>
                            @if($pp->due_date)
                            <span class="text-slate-300">·</span>
                            <span class="text-red-500 font-bold">Due: {{ $pp->due_date->format('M d, Y g:i A') }}</span>
                            @endif
                        </div>
                        @if($pp->description)
                        <p class="text-xs text-slate-400 mt-1 line-clamp-1">{{ strip_tags($pp->description) }}</p>
                        @endif
                    </div>
                </a>
                <div class="flex items-center gap-2 shrink-0">
                    <form method="POST" action="{{ route('projects.approve', $pp) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black shadow-sm transition-all hover:scale-105 cursor-pointer">
                            <i class='bx bx-check text-sm'></i> Approve
                        </button>
                    </form>
                    <button type="button" @click="$dispatch('open-reject-project-modal', { name: '{{ addslashes($pp->name) }}', action: '{{ route('projects.reject', $pp) }}' })"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-xl text-xs font-black shadow-sm transition-all hover:scale-105 cursor-pointer">
                        <i class='bx bx-x text-sm'></i> Reject
                    </button>
                </div>
            </div>
            @empty
            <div class="px-8 py-8 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-full bg-orange-50 flex items-center justify-center text-orange-200 mb-3">
                    <i class='bx bx-check-double text-3xl'></i>
                </div>
                <h4 class="text-sm font-bold text-slate-700">All caught up!</h4>
                <p class="text-xs font-medium text-slate-400 mt-1">There are no pending project requests waiting for your approval.</p>
            </div>
            @endforelse
        </div>
    </div>
    @endif

    {{-- ── My Project Requests History (Collapsible) ─────────── --}}
    @if(!$isOwner && $myProjectRequests->isNotEmpty())
    <div x-data="{ open: false }" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden transform transition-all duration-300 hover:shadow-md">
        {{-- Header (toggle) --}}
        <button type="button" @click="open = !open"
                class="w-full px-8 py-5 border-b border-slate-100 bg-slate-50 flex items-center justify-between hover:bg-slate-100/60 transition-colors focus:outline-none">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl shadow-sm">
                    <i class='bx bx-history'></i>
                </div>
                <div class="text-left">
                    <h3 class="font-black text-lg text-slate-800">My Project Requests</h3>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">{{ $myProjectRequests->count() }} total submission{{ $myProjectRequests->count() !== 1 ? 's' : '' }}</p>
                </div>
            </div>
            <i class='bx text-slate-400 text-xl transition-transform duration-300' :class="open ? 'bx-chevron-up' : 'bx-chevron-down'"></i>
        </button>

        {{-- Collapsible body --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="divide-y divide-slate-100">
            @foreach($myProjectRequests as $pp)
            @php
                if($pp->approval_status === 'approved') {
                    $statusColor = 'emerald'; $statusIcon = 'bx-check-double'; $statusLabel = 'Approved';
                } elseif($pp->approval_status === 'rejected') {
                    $statusColor = 'red'; $statusIcon = 'bx-x'; $statusLabel = 'Rejected';
                } else {
                    $statusColor = 'orange'; $statusIcon = 'bx-time-five'; $statusLabel = 'Pending';
                }
            @endphp
            <a href="{{ route('projects.show', $pp) }}" data-nav-link
               class="flex items-center justify-between gap-4 px-8 py-5 hover:bg-slate-50/70 transition-colors group">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-500 group-hover:bg-indigo-500 group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-300">
                        <i class='bx bx-folder text-xl'></i>
                    </div>
                    <div class="min-w-0">
                        <div class="font-extrabold text-slate-800 text-sm flex items-center gap-2 group-hover:text-indigo-700 transition-colors">
                            <span>{{ $pp->name }}</span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-{{$statusColor}}-100 text-{{$statusColor}}-700 border border-{{$statusColor}}-200">
                                <i class='bx {{ $statusIcon }}'></i> {{ $statusLabel }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 font-medium mt-0.5 flex items-center gap-2 flex-wrap">
                            @if($pp->space)
                            <span>Space: <strong>{{ $pp->space->name }}</strong></span>
                            <span class="text-slate-300">·</span>
                            @endif
                            <span>Submitted: {{ $pp->created_at->format('M d, Y g:i A') }}</span>
                            @if($pp->updated_at != $pp->created_at && $pp->approval_status !== 'pending')
                            <span class="text-slate-300">·</span>
                            <span>Reviewed: {{ $pp->updated_at->format('M d, Y g:i A') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="shrink-0 flex items-center gap-3">
                    <span class="text-xs font-bold text-{{$statusColor}}-500 italic select-none">
                        @if($pp->approval_status === 'pending') Awaiting owner review
                        @elseif($pp->approval_status === 'approved') Added to your projects
                        @else Request declined
                        @endif
                    </span>
                    <i class='bx bx-chevron-right text-slate-400 text-lg group-hover:text-indigo-500 transition-colors'></i>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Spaces & Projects Grid ────────────────────────────────────────── --}}
    <div class="space-y-6">
        @forelse($spaces as $space)
            @if($space->projects->count() > 0)
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/80 backdrop-blur-sm flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl shadow-sm">
                                <i class='bx bx-layer'></i>
                            </div>
                            <div>
                                <h3 class="font-black text-lg text-slate-800">{{ $space->name }}</h3>
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">{{ $space->projects->count() }} Project{{ $space->projects->count() !== 1 ? 's' : '' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg-slate-50/30">
                        @foreach($space->projects as $project)
                            <div class="group relative bg-white border border-slate-200 rounded-2xl flex flex-col hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden h-[340px]">
                                <a href="{{ route('projects.show', $project) }}" data-nav-link class="absolute inset-0 z-10"></a>
                                
                                {{-- Project Thumbnail Cover or Placeholder --}}
                                @if($project->thumbnail)
                                    <div class="h-1/2 w-full bg-slate-100 shrink-0 relative border-b border-slate-100">
                                        <img src="{{ Storage::url($project->thumbnail) }}" class="w-full h-full object-cover" alt="">
                                    </div>
                                @else
                                    <div class="h-1/2 w-full bg-gradient-to-br from-indigo-500 to-purple-600 shrink-0 flex items-center justify-center relative border-b border-slate-100">
                                        <i class='bx bx-folder text-5xl text-white/30'></i>
                                    </div>
                                @endif
                                
                                <div class="h-1/2 p-6 relative flex flex-col flex-1 overflow-hidden pointer-events-none">
                                    @if($isOwner || $project->created_by === auth()->id())
                                    <div class="absolute top-4 right-4 z-20 pointer-events-auto" x-data="{ open: false }">
                                        <button @click="open = !open" @click.away="open = false" type="button" 
                                                class="w-8 h-8 rounded-full bg-white/90 shadow-sm flex items-center justify-center text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors cursor-pointer focus:outline-none" 
                                                title="Project Actions">
                                            <i class='bx bx-dots-vertical-rounded text-lg'></i>
                                        </button>
                                        
                                        <div x-show="open" x-cloak
                                             x-transition:enter="transition ease-out duration-100"
                                             x-transition:enter-start="transform opacity-0 scale-95"
                                             x-transition:enter-end="transform opacity-100 scale-100"
                                             x-transition:leave="transition ease-in duration-75"
                                             x-transition:leave-start="transform opacity-100 scale-100"
                                             x-transition:leave-end="transform opacity-0 scale-95"
                                             class="absolute right-0 mt-1 w-36 bg-white border border-slate-200 rounded-xl shadow-lg py-1 z-30">
                                            <button type="button" 
                                                    @click="$dispatch('open-edit-project-modal', { id: '{{ $project->id }}', name: '{{ addslashes($project->name) }}', description: '{{ addslashes($project->description ?? '') }}', space_id: '{{ $project->space_id }}', due_date: '{{ $project->due_date ? $project->due_date->format('Y-m-d') : '' }}', due_time: '{{ $project->due_date ? $project->due_date->format('H:i') : '' }}', is_public: {{ $project->is_public ? 'true' : 'false' }}, action: '{{ route('projects.update', $project) }}' })"
                                                    class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 flex items-center gap-1.5 transition-colors cursor-pointer select-none">
                                                <i class='bx bx-edit text-sm text-slate-400'></i> Edit Project
                                            </button>
                                            <button type="button" 
                                                    @click="$dispatch('open-delete-project-modal', { name: '{{ addslashes($project->name) }}', action: '{{ route('projects.destroy', $project) }}' })"
                                                    class="w-full text-left px-4 py-2 text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-1.5 transition-colors cursor-pointer select-none">
                                                <i class='bx bx-trash text-sm text-red-500'></i> Delete Project
                                            </button>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="block mb-2 pr-8">
                                        <h4 class="font-black text-lg text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $project->name }}</h4>
                                    </div>
                                    <p class="text-sm font-medium text-slate-500 line-clamp-2">
                                        {{ strip_tags($project->description) ?: 'No description provided for this project.' }}
                                    </p>
                                    
                                    <div class="mt-auto flex items-center gap-2 flex-wrap pt-2">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-slate-400">
                                            <i class='bx bx-calendar-plus text-xs'></i>
                                            {{ $project->created_at->format('M d, Y') }}
                            @if($project->due_date)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold {{ $project->due_date->isPast() ? 'text-red-500' : 'text-slate-400' }}">
                                            <span class="text-slate-300">·</span>
                                            <i class='bx bx-alarm text-xs'></i>
                                            Due {{ $project->due_date->format('M d, Y g:i A') }}
                                        </span>
                                        @endif
                                    </div>

                                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                                        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                            <i class='bx bx-task text-base text-slate-300'></i>
                                            <span>{{ $project->tasks()->count() }} Tasks</span>
                                        </div>
                                        <span class="text-xs font-bold text-indigo-600 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity transform translate-x-2 group-hover:translate-x-0">
                                            View Project <i class='bx bx-right-arrow-alt text-sm'></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @empty
            <div class="py-24 text-center px-6 bg-white rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-24 h-24 rounded-full bg-indigo-50 text-indigo-200 flex items-center justify-center text-5xl mx-auto mb-6">
                    <i class='bx bx-ghost'></i>
                </div>
                <h3 class="text-xl font-black text-slate-800 mb-2">No Projects Yet</h3>
                <p class="text-slate-500 font-medium text-sm max-w-sm mx-auto">Create your first project to start organizing your team's tasks efficiently.</p>
                <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-2 mt-8 px-6 py-3 bg-indigo-600 text-white rounded-2xl text-sm font-bold hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                    <i class='bx bx-plus text-lg'></i> Create First Project
                </a>
            </div>
        @endforelse

        {{-- Show empty state if there are spaces but none have projects --}}
        @if($spaces->count() > 0 && $spaces->sum(fn($s) => $s->projects->count()) === 0 && $standaloneProjects->isEmpty())
            <div class="py-24 text-center px-6 bg-white rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-24 h-24 rounded-full bg-indigo-50 text-indigo-200 flex items-center justify-center text-5xl mx-auto mb-6">
                    <i class='bx bx-folder-plus'></i>
                </div>
                <h3 class="text-xl font-black text-slate-800 mb-2">Workspace is Ready</h3>
                <p class="text-slate-500 font-medium text-sm max-w-sm mx-auto">You have spaces set up. Create a project inside one of them to get started.</p>
                <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-2 mt-8 px-6 py-3 bg-indigo-600 text-white rounded-2xl text-sm font-bold hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                    <i class='bx bx-plus text-lg'></i> Create Project
                </a>
            </div>
        @endif

        {{-- ── Standalone Projects (no space) ─────────────────────────────── --}}
        @if($standaloneProjects->isNotEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/80 backdrop-blur-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shadow-sm">
                            <i class='bx bx-folder'></i>
                        </div>
                        <div>
                            <h3 class="font-black text-lg text-slate-800">Standalone Projects</h3>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">{{ $standaloneProjects->count() }} Project{{ $standaloneProjects->count() !== 1 ? 's' : '' }} · Not assigned to any space</p>
                        </div>
                    </div>
                </div>

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg-slate-50/30">
                    @foreach($standaloneProjects as $project)
                        <div class="group relative bg-white border border-slate-200 rounded-2xl flex flex-col hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden h-[340px]">
                            <a href="{{ route('projects.show', $project) }}" data-nav-link class="absolute inset-0 z-10"></a>
                            
                            {{-- Project Thumbnail Cover or Placeholder --}}
                            @if($project->thumbnail)
                                <div class="h-1/2 w-full bg-slate-100 shrink-0 relative border-b border-slate-100">
                                    <img src="{{ Storage::url($project->thumbnail) }}" class="w-full h-full object-cover" alt="">
                                </div>
                            @else
                                <div class="h-1/2 w-full bg-gradient-to-br from-amber-500 to-orange-600 shrink-0 flex items-center justify-center relative border-b border-slate-100">
                                    <i class='bx bx-folder text-5xl text-white/30'></i>
                                </div>
                            @endif
                            
                            <div class="h-1/2 p-6 relative flex flex-col flex-1 overflow-hidden pointer-events-none">
                                @if($isOwner || $project->created_by === auth()->id())
                                <div class="absolute top-4 right-4 z-20 pointer-events-auto" x-data="{ open: false }">
                                    <button @click="open = !open" @click.away="open = false" type="button" 
                                            class="w-8 h-8 rounded-full bg-white/90 shadow-sm flex items-center justify-center text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors cursor-pointer focus:outline-none" 
                                            title="Project Actions">
                                        <i class='bx bx-dots-vertical-rounded text-lg'></i>
                                    </button>
                                    
                                    <div x-show="open" x-cloak
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="absolute right-0 mt-1 w-36 bg-white border border-slate-200 rounded-xl shadow-lg py-1 z-30">
                                        <button type="button" 
                                                @click="$dispatch('open-edit-project-modal', { id: '{{ $project->id }}', name: '{{ addslashes($project->name) }}', description: '{{ addslashes($project->description ?? '') }}', space_id: '{{ $project->space_id }}', due_date: '{{ $project->due_date ? $project->due_date->format('Y-m-d') : '' }}', due_time: '{{ $project->due_date ? $project->due_date->format('H:i') : '' }}', is_public: {{ $project->is_public ? 'true' : 'false' }}, action: '{{ route('projects.update', $project) }}' })"
                                                class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 flex items-center gap-1.5 transition-colors cursor-pointer select-none">
                                            <i class='bx bx-edit text-sm text-slate-400'></i> Edit Project
                                        </button>
                                        <button type="button" 
                                                @click="$dispatch('open-delete-project-modal', { name: '{{ addslashes($project->name) }}', action: '{{ route('projects.destroy', $project) }}' })"
                                                class="w-full text-left px-4 py-2 text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-1.5 transition-colors cursor-pointer select-none">
                                            <i class='bx bx-trash text-sm text-red-500'></i> Delete Project
                                        </button>
                                    </div>
                                </div>
                                @endif
                                
                                <div class="block mb-2 pr-8">
                                    <h4 class="font-black text-lg text-slate-800 mb-2 group-hover:text-amber-600 transition-colors">{{ $project->name }}</h4>
                                </div>
                                <p class="text-sm font-medium text-slate-500 line-clamp-2">
                                    {{ strip_tags($project->description) ?: 'No description provided for this project.' }}
                                </p>
                                <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                        <i class='bx bx-task text-base text-slate-300'></i>
                                        <span>{{ $project->tasks()->count() }} Tasks</span>
                                    </div>
                                    <span class="text-xs font-bold text-amber-600 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity transform translate-x-2 group-hover:translate-x-0">
                                        View Project <i class='bx bx-right-arrow-alt text-sm'></i>
                                    </span>
                                </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

</div>

<!-- Edit Project Modal -->
<div x-data="{ open: false, id: '', name: '', description: '', space_id: '', due_date: '', due_time: '', is_public: true }"
     x-show="open"
     x-on:open-edit-project-modal.window="open = true; id = $event.detail.id; name = $event.detail.name; description = $event.detail.description; space_id = $event.detail.space_id; due_date = $event.detail.due_date; due_time = $event.detail.due_time; is_public = $event.detail.is_public; $nextTick(() => { $refs.editProjectForm.action = $event.detail.action })"
     @keydown.escape.window="open = false"
     class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
    
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg flex flex-col">
                
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-extrabold text-lg text-slate-800">Edit Project</h3>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>
                
                <form method="POST" x-ref="editProjectForm" class="p-6 space-y-5 overflow-y-auto max-h-[80vh]">
                    @csrf
                    @method('PATCH')

                    @if($isOwner)
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Space <span class="text-slate-400 font-normal">(optional)</span></label>
                        <select name="space_id" x-model="space_id"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all cursor-pointer">
                            <option value="">— No Space (Standalone Project) —</option>
                            @foreach($spaces as $space)
                                <option value="{{ $space->id }}">{{ $space->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <input type="hidden" name="space_id" x-model="space_id">
                    @endif

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Project Name</label>
                        <input name="name" type="text" x-model="name" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all"
                            placeholder="e.g. Website Redesign">
                    </div>

                    {{-- Visibility Toggle --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Project Visibility</label>
                        <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-xl shadow-sm">
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" name="is_public" value="1" class="sr-only peer" x-model="is_public">
                                <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Public Project</p>
                                <p class="text-[11px] font-medium text-slate-500 mt-0.5 leading-snug">When enabled, anyone in the workspace can view this project. When disabled, only the workspace owner, project creator, and task assignees can access it.</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Due Date & Time <span class="text-slate-400 font-normal">(optional)</span></label>
                        <div class="flex gap-2">
                            <input name="due_date" type="date" x-model="due_date"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all shadow-sm">
                            <input name="due_time" type="time" x-model="due_time"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Description <span class="text-slate-400 font-normal">(optional)</span></label>
                        <div x-data="{
                                 init() {
                                     const quill = new Quill(this.$refs.editor, {
                                         theme: 'snow',
                                         placeholder: 'Project description...',
                                         modules: {
                                             toolbar: [
                                                 ['bold', 'italic', 'underline', 'strike'],
                                                 [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                                                 ['link'],
                                                 ['clean']
                                             ]
                                         }
                                     });
                                     
                                     this.$watch('description', value => {
                                         if(quill.root.innerHTML !== value) {
                                            quill.root.innerHTML = value || '';
                                         }
                                     });
                                     quill.on('text-change', () => {
                                         description = quill.root.innerHTML;
                                     });
                                 }
                             }" class="bg-white rounded-xl overflow-hidden relative z-10">
                            <div x-ref="editor"></div>
                        </div>
                        <input type="hidden" name="description" :value="description">
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="open = false"
                            class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Project Confirmation Modal -->
<div x-data="{ open: false, name: '', confirmText: '' }"
     x-show="open"
     x-on:open-delete-project-modal.window="open = true; name = $event.detail.name; confirmText = ''; $nextTick(() => { $refs.deleteProjectForm.action = $event.detail.action })"
     @keydown.escape.window="open = false"
     class="relative z-[110]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
    
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class='bx bx-trash text-xl text-red-600'></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title">Delete Project</h3>
                            <div class="mt-2">
                                <p class="text-sm font-medium text-slate-500 mb-4">This action cannot be undone. All tasks associated with this project will be deleted permanently.</p>
                                <label class="block text-xs font-bold text-slate-700 mb-2">Please type <span class="text-slate-900 font-black select-none bg-slate-100 px-1 py-0.5 rounded" x-text="name"></span> to confirm.</label>
                                <input type="text" x-model="confirmText" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 font-medium text-sm outline-none transition-all">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex justify-end items-center gap-3 border-t border-slate-100">
                    <button type="button" @click="open = false" class="px-5 py-2.5 rounded-xl font-bold text-slate-700 bg-white border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors cursor-pointer whitespace-nowrap">Cancel</button>
                    <form method="POST" x-ref="deleteProjectForm" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" :disabled="confirmText !== name" :class="{'opacity-50 cursor-not-allowed': confirmText !== name}" class="px-5 py-2.5 rounded-xl font-bold text-white bg-red-600 hover:bg-red-700 shadow-sm transition-all cursor-pointer whitespace-nowrap">Delete Project</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Reject Project Confirmation Modal -->
<div x-data="{ open: false, name: '' }"
     x-show="open"
     x-on:open-reject-project-modal.window="open = true; name = $event.detail.name; $nextTick(() => { $refs.rejectProjectForm.action = $event.detail.action })"
     @keydown.escape.window="open = false"
     class="relative z-[110]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
    
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                
                <form method="POST" x-ref="rejectProjectForm">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-x text-xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title">Reject <span x-text="name"></span></h3>
                                <div class="mt-4 w-full text-left">
                                    <label class="block text-xs font-bold text-slate-700 mb-2">Reason for Rejection <span class="text-red-500">*</span></label>
                                    <textarea name="rejection_reason" rows="3" required
                                              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 font-medium text-sm outline-none transition-all resize-none placeholder-slate-400"
                                              placeholder="Provide feedback on why this project is being rejected..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-6 py-4 flex justify-end items-center gap-3 border-t border-slate-100">
                        <button type="button" @click="open = false" class="px-5 py-2.5 rounded-xl font-bold text-slate-700 bg-white border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors cursor-pointer whitespace-nowrap">Cancel</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-white bg-red-600 hover:bg-red-700 shadow-sm transition-colors cursor-pointer whitespace-nowrap">Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
