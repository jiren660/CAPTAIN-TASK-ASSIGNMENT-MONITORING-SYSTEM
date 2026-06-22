@extends('layouts.app')
@section('title', $project->name)
@section('header_title', 'Project Details')

@section('content')
<div class="space-y-8 pb-12">
    {{-- ── Back Button ────────────────────────────────────────────────── --}}
    <div class="flex items-center mb-6">
        <a href="{{ route('projects.index') }}" class="flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i class='bx bx-arrow-back text-lg'></i> Back to Projects
        </a>
    </div>

    {{-- Premium Hero Header --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 p-8 text-white shadow-xl">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
        <div class="absolute -bottom-20 -left-20 h-60 w-60 rounded-full bg-purple-400/30 blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 text-indigo-50 uppercase tracking-widest backdrop-blur-md mb-3 border border-white/10">
                    <i class='bx bx-folder'></i> {{ $project->space->name }}
                </span>
                <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                    {{ $project->name }}
                </h1>
                <p class="text-indigo-100 font-medium text-sm md:text-base mt-2 max-w-2xl">
                    {{ $project->description ?: 'No description provided.' }}
                </p>
                <div class="flex items-center gap-2 mt-4 text-sm text-indigo-200 font-bold">
                    <i class='bx bx-user-circle text-lg'></i>
                    Created by: {{ $project->creator ? $project->creator->first_name . ' ' . $project->creator->last_name : 'Unknown' }}
                </div>
            </div>
        </div>
    </div>

    {{-- Progress Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-extrabold text-lg text-slate-800 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl">
                    <i class='bx bx-chart'></i>
                </div>
                Project Progress
            </h3>
            <div class="text-2xl font-black text-slate-900 tracking-tight">{{ $progressPercentage }}%</div>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden shadow-inner">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-3 rounded-full transition-all duration-1000" style="width: {{ $progressPercentage }}%"></div>
        </div>
        <div class="mt-4 flex justify-between text-sm font-bold text-slate-500">
            <span>{{ $completedTasks }} Completed</span>
            <span>{{ $totalTasks }} Total Tasks</span>
        </div>
    </div>

    {{-- ── Pinned Files ──────────────────────────────────────── --}}
    @if($pinnedAttachments->count())
    <div class="bg-white rounded-2xl border border-yellow-200 shadow-sm overflow-hidden mb-8" x-data="{ viewMode: 'grid' }">
        <div class="px-5 py-4 border-b border-yellow-100 bg-yellow-50/60 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-yellow-100 text-yellow-600 flex items-center justify-center">
                    <i class='bx bx-pin text-sm'></i>
                </div>
                <h3 class="font-extrabold text-sm text-slate-700">Project Pinned Files</h3>
                <span class="text-[10px] font-black bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">{{ $pinnedAttachments->count() }}</span>
            </div>
            
            {{-- View Toggles --}}
            <div class="flex items-center bg-white rounded-lg border border-yellow-200 p-0.5 shadow-sm">
                <button type="button" @click="viewMode = 'grid'" 
                        :class="viewMode === 'grid' ? 'bg-yellow-100 text-yellow-700 shadow-sm' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50'"
                        class="p-1.5 rounded-md transition-all">
                    <i class='bx bx-grid-alt text-base leading-none block'></i>
                </button>
                <button type="button" @click="viewMode = 'list'"
                        :class="viewMode === 'list' ? 'bg-yellow-100 text-yellow-700 shadow-sm' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50'"
                        class="p-1.5 rounded-md transition-all">
                    <i class='bx bx-list-ul text-base leading-none block'></i>
                </button>
            </div>
        </div>

        <div class="p-4 bg-yellow-50/30">
            {{-- Grid View --}}
            <div x-show="viewMode === 'grid'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($pinnedAttachments as $patt)
                    @php $pExt = strtolower(pathinfo($patt->attachment_path, PATHINFO_EXTENSION)); $pIsImg = in_array($pExt, ['png','jpg','jpeg','gif','svg','webp']); @endphp
                    <div class="group relative rounded-xl border border-yellow-200 bg-white shadow-sm hover:shadow-md hover:border-yellow-300 transition-all flex flex-col overflow-hidden h-full">
                        {{-- Thumbnail Area --}}
                        <div class="aspect-square bg-slate-50 border-b border-slate-100 flex items-center justify-center relative cursor-pointer"
                             @click="$dispatch('open-preview', { url: '{{ $patt->attachment_path }}', name: '{{ addslashes($patt->attachment_name) }}', isImage: {{ $pIsImg ? 'true' : 'false' }} })">
                            @if($pIsImg)
                                <img src="{{ $patt->attachment_path }}" class="w-full h-full object-cover" alt="">
                            @else
                                <i class='bx bx-file text-4xl text-yellow-400'></i>
                            @endif
                            
                            {{-- Hover Overlay --}}
                            <div class="absolute inset-0 bg-slate-900/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <i class='bx bx-show text-white text-2xl drop-shadow-md'></i>
                            </div>

                            {{-- Overlay Actions --}}
                            <div class="absolute top-2 right-2 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ $patt->attachment_path }}" download @click.stop class="p-1.5 bg-white/90 backdrop-blur rounded-lg text-slate-700 hover:text-indigo-600 hover:bg-white transition-colors shadow-sm" title="Download">
                                    <i class='bx bx-download text-sm leading-none block'></i>
                                </a>
                                <form method="POST" action="{{ route('tasks.comments.pin', $patt) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" @click.stop title="Unpin" class="p-1.5 bg-white/90 backdrop-blur rounded-lg text-yellow-600 hover:text-yellow-700 hover:bg-white transition-colors shadow-sm">
                                        <i class='bx bxs-pin text-sm leading-none block'></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        {{-- Meta Info --}}
                        <div class="p-3 flex flex-col gap-0.5">
                            <div class="text-xs font-bold text-slate-800 truncate" title="{{ $patt->attachment_name }}">{{ $patt->attachment_name }}</div>
                            <div class="text-[10px] text-slate-400 font-medium truncate">{{ $patt->task->title ?? 'Task' }} · {{ $patt->user->first_name ?? 'User' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- List View --}}
            <div x-show="viewMode === 'list'" class="bg-white border border-yellow-200 rounded-xl overflow-hidden divide-y divide-yellow-50">
                @foreach($pinnedAttachments as $patt)
                    @php $pExt = strtolower(pathinfo($patt->attachment_path, PATHINFO_EXTENSION)); $pIsImg = in_array($pExt, ['png','jpg','jpeg','gif','svg','webp']); @endphp
                    <div class="flex items-center gap-4 px-5 py-3 hover:bg-yellow-50/60 transition-colors group">
                        @if($pIsImg)
                            <div class="w-10 h-10 rounded-lg overflow-hidden bg-slate-100 shrink-0 border border-yellow-200 cursor-pointer"
                                 @click="$dispatch('open-preview', { url: '{{ $patt->attachment_path }}', name: '{{ addslashes($patt->attachment_name) }}', isImage: true })">
                                <img src="{{ $patt->attachment_path }}" class="w-full h-full object-cover" alt="">
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-500 flex items-center justify-center shrink-0 border border-yellow-200 cursor-pointer"
                                 @click="$dispatch('open-preview', { url: '{{ $patt->attachment_path }}', name: '{{ addslashes($patt->attachment_name) }}', isImage: false })">
                                <i class='bx bx-file text-xl'></i>
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-bold text-slate-700 truncate">{{ $patt->attachment_name }}</div>
                            <div class="text-xs text-slate-400 font-medium mt-0.5">{{ $patt->task->title ?? 'Task' }} · {{ $patt->user->first_name ?? '' }}</div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ $patt->attachment_path }}" download class="w-8 h-8 rounded-full flex items-center justify-center bg-slate-50 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200 transition-colors">
                                <i class='bx bx-download text-lg'></i>
                            </a>
                            <form method="POST" action="{{ route('tasks.comments.pin', $patt) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" title="Unpin" class="w-8 h-8 rounded-full flex items-center justify-center bg-yellow-50 text-yellow-500 hover:text-white hover:bg-yellow-500 border border-yellow-200 transition-colors cursor-pointer">
                                    <i class='bx bxs-pin text-lg'></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ── Tasks List ──────────────────────────────────────────────── --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden mb-12">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-lg">
                    <i class='bx bx-task'></i>
                </div>
                <h2 class="font-extrabold text-lg text-slate-800">Tasks</h2>
            </div>
            <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" data-nav-link class="text-sm font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-xl transition-colors flex items-center gap-1.5">
                <i class='bx bx-plus text-base'></i> New Task
            </a>
        </div>

        <div class="hidden sm:flex items-center px-5 py-2.5 bg-slate-50/80 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest gap-4">
            <div class="w-9 shrink-0"></div>
            <div class="flex-1">Task</div>
            <div class="w-[130px] text-center shrink-0">Status</div>
            <div class="w-[100px] text-center shrink-0">Priority</div>
            <div class="w-[110px] text-right shrink-0">Due Date</div>
        </div>

        <div class="divide-y divide-slate-100/80">
            @forelse($project->tasks as $rt)
                @php
                    $priorityIcon = match($rt->priority) {
                        'urgent' => ['icon' => 'bxs-hot',          'bg' => 'bg-red-100',    'text' => 'text-red-600'],
                        'high'   => ['icon' => 'bx-up-arrow-alt',  'bg' => 'bg-orange-100', 'text' => 'text-orange-600'],
                        'medium' => ['icon' => 'bx-minus',         'bg' => 'bg-amber-100',  'text' => 'text-amber-600'],
                        default  => ['icon' => 'bx-down-arrow-alt','bg' => 'bg-slate-100',  'text' => 'text-slate-400'],
                    };
                @endphp
                <a href="{{ route('tasks.show', $rt) }}" data-nav-link class="flex items-center gap-4 px-5 py-3.5 hover:bg-indigo-50/30 transition-colors group cursor-pointer">
                    <div class="w-9 h-9 rounded-xl {{ $priorityIcon['bg'] }} {{ $priorityIcon['text'] }} flex items-center justify-center text-lg shrink-0 shadow-sm group-hover:scale-110 transition-transform duration-200">
                        <i class='bx {{ $priorityIcon['icon'] }}'></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-extrabold text-sm text-slate-800 group-hover:text-indigo-700 transition-colors truncate leading-snug">
                            {{ $rt->title }}
                        </div>
                    </div>
                    <div class="w-[130px] shrink-0 flex justify-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black border tracking-wide uppercase {{ $rt->getStatusColorClass() }}">
                            {{ $rt->status }}
                        </span>
                    </div>
                    <div class="w-[100px] shrink-0 hidden sm:flex justify-center">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black border tracking-wide uppercase {{ $rt->getPriorityColorClass() }}">
                            <i class='bx {{ $priorityIcon['icon'] }} text-[11px]'></i>
                            {{ ucfirst($rt->priority) }}
                        </span>
                    </div>
                    <div class="w-[110px] shrink-0 hidden sm:block text-[11px] font-bold text-slate-400 text-right whitespace-nowrap">
                        {{ $rt->due_date ? $rt->due_date->format('M d, Y') : 'No Due Date' }}
                    </div>
                </a>
            @empty
                <div class="px-6 py-12 text-center">
                    <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class='bx bx-task-x text-3xl text-slate-400'></i>
                    </div>
                    <p class="text-slate-500 font-bold text-sm">No tasks in this project yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Global Preview Modal --}}
<div x-data="{ 
         previewOpen: false, 
         previewUrl: '', 
         previewName: '', 
         previewIsImage: false 
     }"
     x-on:open-preview.window="
         previewUrl = $event.detail.url; 
         previewName = $event.detail.name; 
         previewIsImage = $event.detail.isImage; 
         previewOpen = true;
     "
     @keydown.escape.window="previewOpen = false"
     class="relative z-[150]" role="dialog" aria-modal="true" x-cloak>
    
    <!-- Backdrop -->
    <div x-show="previewOpen" 
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-950/80 transition-opacity"></div>

    <!-- Modal Layout -->
    <div x-show="previewOpen" class="fixed inset-0 z-[150] w-screen overflow-y-auto flex items-center justify-center p-4">
        <div x-show="previewOpen" @click.away="previewOpen = false"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative transform overflow-hidden rounded-2xl bg-white shadow-2xl transition-all max-w-4xl w-full flex flex-col border border-slate-200">
            
            <!-- Header -->
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <div class="flex items-center gap-2 min-w-0">
                    <i class='bx bx-file text-xl text-slate-500 shrink-0'></i>
                    <h3 class="font-extrabold text-slate-800 text-sm truncate" x-text="previewName"></h3>
                </div>
                <div class="flex items-center gap-3 shrink-0 pl-4">
                    <a :href="previewUrl" download class="text-slate-500 hover:text-blue-600 font-extrabold text-xs flex items-center gap-1 bg-slate-100 px-3 py-1.5 rounded-xl transition-colors">
                        <i class='bx bx-download text-base'></i> Download
                    </a>
                    <button type="button" @click="previewOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-6 bg-slate-900/5 flex justify-center items-center min-h-[300px] max-h-[70vh] overflow-auto">
                <template x-if="previewIsImage">
                    <img :src="previewUrl" class="max-h-[60vh] max-w-full object-contain rounded-lg shadow-md" alt="Preview Image">
                </template>
                <template x-if="!previewIsImage">
                    <iframe :src="previewUrl" class="w-full h-[60vh] border-0 rounded-lg shadow-inner bg-white" title="Preview Frame"></iframe>
                </template>
            </div>
        </div>
    </div>
</div>

@endsection
