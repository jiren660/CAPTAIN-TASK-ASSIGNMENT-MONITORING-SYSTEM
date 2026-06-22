@extends('layouts.app')
@section('title', 'Projects Overview')
@section('header_title', 'Projects Overview')

@section('content')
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
                <a href="{{ route('projects.create') }}" class="group relative inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white text-indigo-600 rounded-2xl font-extrabold text-sm shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-indigo-50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <i class='bx bx-plus text-xl relative z-10'></i>
                    <span class="relative z-10">New Project</span>
                </a>
            </div>
        </div>
    </div>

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
                            <div class="group relative bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                                {{-- Background Glow --}}
                                <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-50 rounded-full opacity-0 group-hover:opacity-100 group-hover:scale-150 transition-all duration-500"></div>
                                
                                <div class="relative z-10">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="w-12 h-12 rounded-xl bg-slate-50 text-slate-600 group-hover:bg-indigo-600 group-hover:text-white flex items-center justify-center text-2xl transition-colors duration-300 shadow-sm border border-slate-100 group-hover:border-indigo-500">
                                            <i class='bx bx-folder'></i>
                                        </div>
                                        <a href="#" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-300 hover:bg-slate-100 hover:text-slate-600 transition-colors" title="Project Settings">
                                            <i class='bx bx-dots-vertical-rounded text-lg'></i>
                                        </a>
                                    </div>
                                    
                                    <h4 class="font-black text-lg text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">{{ $project->name }}</h4>
                                    <p class="text-sm font-medium text-slate-500 line-clamp-2 min-h-[40px]">
                                        {{ $project->description ?: 'No description provided for this project.' }}
                                    </p>
                                    
                                    <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between">
                                        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                            <i class='bx bx-task text-base text-slate-300'></i>
                                            <span>{{ $project->tasks()->count() }} Tasks</span>
                                        </div>
                                        <a href="{{ route('tasks.index', ['space' => $space->id]) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity transform translate-x-2 group-hover:translate-x-0">
                                            View Tasks <i class='bx bx-right-arrow-alt text-sm'></i>
                                        </a>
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
                        <div class="group relative bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                            <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full opacity-0 group-hover:opacity-100 group-hover:scale-150 transition-all duration-500"></div>
                            <div class="relative z-10">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="w-12 h-12 rounded-xl bg-slate-50 text-amber-500 group-hover:bg-amber-500 group-hover:text-white flex items-center justify-center text-2xl transition-colors duration-300 shadow-sm border border-slate-100">
                                        <i class='bx bx-folder'></i>
                                    </div>
                                </div>
                                <h4 class="font-black text-lg text-slate-800 mb-2 group-hover:text-amber-600 transition-colors">{{ $project->name }}</h4>
                                <p class="text-sm font-medium text-slate-500 line-clamp-2 min-h-[40px]">
                                    {{ $project->description ?: 'No description provided for this project.' }}
                                </p>
                                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                        <i class='bx bx-task text-base text-slate-300'></i>
                                        <span>{{ $project->tasks()->count() }} Tasks</span>
                                    </div>
                                    <a href="{{ route('tasks.index') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity transform translate-x-2 group-hover:translate-x-0">
                                        View Tasks <i class='bx bx-right-arrow-alt text-sm'></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
