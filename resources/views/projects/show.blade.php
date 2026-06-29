@extends('layouts.app')
@section('title', $project->name)
@section('header_title', 'Project Details')

@section('content')
<!-- Cropper.js CSS & JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<div class="max-w-7xl mx-auto space-y-6 pb-12">
    {{-- ── Back Button ────────────────────────────────────────────────── --}}
    <div class="flex items-center">
        <a href="{{ route('projects.index') }}" data-nav-link class="flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i class='bx bx-arrow-back text-lg'></i> Back to Projects
        </a>
    </div>

    {{-- Premium Hero Header --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 p-8 text-white shadow-xl">
        {{-- Glowing Orbs --}}
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
        <div class="absolute -bottom-20 -left-20 h-60 w-60 rounded-full bg-purple-400/30 blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <!-- Thumbnail -->
                <div class="relative group w-24 h-24 shrink-0 rounded-full overflow-hidden shadow-sm border-4 border-white/20 bg-indigo-900/50" 
                     x-data="{ logoUrl: '{{ $project->thumbnail ? Storage::url($project->thumbnail) : '' }}' }"
                     @project-thumbnail-updated-{{ $project->id }}.window="logoUrl = $event.detail.url">
                    
                    <template x-if="logoUrl">
                        <img :src="logoUrl" class="w-full h-full object-cover" alt="Project Thumbnail">
                    </template>
                    
                    <template x-if="!logoUrl">
                        <div class="w-full h-full flex items-center justify-center text-4xl font-black text-indigo-200">
                            {{ strtoupper(substr($project->name, 0, 1)) }}
                        </div>
                    </template>

                    @if($isCreator || $isOwner)
                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer backdrop-blur-sm rounded-full"
                         @click="$dispatch('open-project-logo-modal', { id: '{{ $project->id }}', name: '{{ addslashes($project->name) }}', action: '{{ route('projects.thumbnail.upload', $project) }}' })" title="Upload Thumbnail">
                        <i class='bx bx-camera text-white text-2xl'></i>
                    </div>
                    @endif
                </div>

                <div>
                    @if($project->space)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 text-indigo-50 uppercase tracking-widest mb-3 border border-white/10">
                        <i class='bx bx-folder'></i> {{ $project->space->name }}
                    </span>
                    @endif
                    <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                        {{ $project->name }}
                    </h1>
                    <p class="text-indigo-100 font-medium text-sm md:text-base mt-2 max-w-2xl">
                        {{ $project->description ?: 'No description provided.' }}
                    </p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 shrink-0">
                @if($project->approval_status !== 'approved')
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest border
                    {{ $project->approval_status === 'pending' ? 'bg-amber-400/20 border-amber-300 text-amber-100' : 'bg-red-400/20 border-red-300 text-red-200' }}">
                    <i class='bx {{ $project->approval_status === "pending" ? "bx-time-five" : "bx-x-circle" }}'></i>
                    {{ ucfirst($project->approval_status) }}
                </span>
                @endif
                @if($isOwner)
                <button type="button"
                        x-data
                        @click="$dispatch('open-transfer-ownership', { projectId: '{{ $project->id }}' })"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white border border-white/20 rounded-xl font-bold text-sm transition-colors backdrop-blur-sm cursor-pointer">
                    <i class='bx bx-transfer text-base'></i> Transfer Creator
                </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Main 2-Column Grid Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Left 2 Columns: Tasks & Pinned Files --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- ── Pinned Files ──────────────────────────────────────── --}}
            @if($pinnedAttachments->count())
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden" x-data="{ viewMode: 'grid' }">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
                            <i class='bx bxs-pin text-sm'></i>
                        </div>
                        <h3 class="font-extrabold text-sm text-slate-700">Project Pinned Files</h3>
                        <span class="text-[10px] font-black bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">{{ $pinnedAttachments->count() }}</span>
                    </div>
                    
                    {{-- View Toggles --}}
                    <div class="flex items-center bg-white rounded-lg border border-slate-200 p-0.5 shadow-sm">
                        <button type="button" @click="viewMode = 'grid'" 
                                :class="viewMode === 'grid' ? 'bg-slate-100 text-slate-700 shadow-sm font-bold' : 'text-slate-400 hover:text-slate-650'"
                                class="p-1 rounded-md transition-all">
                            <i class='bx bx-grid-alt text-sm leading-none block'></i>
                        </button>
                        <button type="button" @click="viewMode = 'list'"
                                :class="viewMode === 'list' ? 'bg-slate-100 text-slate-700 shadow-sm font-bold' : 'text-slate-400 hover:text-slate-650'"
                                class="p-1 rounded-md transition-all">
                            <i class='bx bx-list-ul text-sm leading-none block'></i>
                        </button>
                    </div>
                </div>

                <div class="p-5">
                    {{-- Grid View --}}
                    <div x-show="viewMode === 'grid'" class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($pinnedAttachments as $patt)
                            @php $pExt = strtolower(pathinfo($patt->attachment_path, PATHINFO_EXTENSION)); $pIsImg = in_array($pExt, ['png','jpg','jpeg','gif','svg','webp']); @endphp
                            <div class="group relative rounded-xl border border-slate-200 bg-white shadow-sm hover:shadow-md hover:border-indigo-300 transition-all flex flex-col overflow-hidden h-full">
                                {{-- Thumbnail Area --}}
                                <div class="aspect-square bg-slate-50 border-b border-slate-100 flex items-center justify-center relative cursor-pointer"
                                     @click="$dispatch('open-preview', { url: '{{ $patt->attachment_path }}', name: '{{ addslashes($patt->attachment_name) }}', isImage: {{ $pIsImg ? 'true' : 'false' }} })">
                                    @if($pIsImg)
                                        <img src="{{ $patt->attachment_path }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        <i class='bx bx-file text-4xl text-slate-400'></i>
                                    @endif
                                    
                                    {{-- Hover Overlay --}}
                                    <div class="absolute inset-0 bg-slate-900/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <i class='bx bx-show text-white text-2xl drop-shadow-md'></i>
                                    </div>

                                    {{-- Overlay Actions --}}
                                    <div class="absolute top-2 right-2 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ $patt->attachment_path }}" download @click.stop class="p-1.5 bg-white/90 backdrop-blur rounded-lg text-slate-700 hover:text-indigo-650 hover:bg-white transition-colors shadow-sm" title="Download">
                                            <i class='bx bx-download text-xs leading-none block'></i>
                                        </a>
                                        <form method="POST" action="{{ route('tasks.comments.pin', $patt) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" @click.stop title="Unpin" class="p-1.5 bg-white/90 backdrop-blur rounded-lg text-amber-600 hover:text-amber-700 hover:bg-white transition-colors shadow-sm">
                                                <i class='bx bxs-pin text-xs leading-none block'></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                {{-- Meta Info --}}
                                <div class="p-3 flex flex-col gap-0.5">
                                    <div class="text-xs font-bold text-slate-800 truncate" title="{{ $patt->attachment_name }}">{{ $patt->attachment_name }}</div>
                                    <div class="text-[10px] text-slate-450 font-bold truncate">{{ $patt->task->title ?? 'Task' }} · {{ $patt->user->first_name ?? 'User' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- List View --}}
                    <div x-show="viewMode === 'list'" class="bg-white border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
                        @foreach($pinnedAttachments as $patt)
                            @php $pExt = strtolower(pathinfo($patt->attachment_path, PATHINFO_EXTENSION)); $pIsImg = in_array($pExt, ['png','jpg','jpeg','gif','svg','webp']); @endphp
                            <div class="flex items-center gap-4 px-5 py-3 hover:bg-slate-50/50 transition-colors group">
                                @if($pIsImg)
                                    <div class="w-10 h-10 rounded-lg overflow-hidden bg-slate-100 shrink-0 border border-slate-200 cursor-pointer"
                                         @click="$dispatch('open-preview', { url: '{{ $patt->attachment_path }}', name: '{{ addslashes($patt->attachment_name) }}', isImage: true })">
                                        <img src="{{ $patt->attachment_path }}" class="w-full h-full object-cover" alt="">
                                    </div>
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-slate-50 text-slate-400 flex items-center justify-center shrink-0 border border-slate-200 cursor-pointer"
                                         @click="$dispatch('open-preview', { url: '{{ $patt->attachment_path }}', name: '{{ addslashes($patt->attachment_name) }}', isImage: false })">
                                        <i class='bx bx-file text-xl'></i>
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="text-sm font-bold text-slate-700 truncate">{{ $patt->attachment_name }}</div>
                                    <div class="text-xs text-slate-400 font-bold mt-0.5">{{ $patt->task->title ?? 'Task' }} · {{ $patt->user->first_name ?? '' }}</div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ $patt->attachment_path }}" download class="w-8 h-8 rounded-full flex items-center justify-center bg-slate-50 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200 transition-colors">
                                        <i class='bx bx-download text-lg'></i>
                                    </a>
                                    <form method="POST" action="{{ route('tasks.comments.pin', $patt) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" title="Unpin" class="w-8 h-8 rounded-full flex items-center justify-center bg-slate-50 text-amber-500 hover:text-white hover:bg-amber-500 border border-slate-200 transition-colors cursor-pointer">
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
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-650 flex items-center justify-center border border-indigo-100/60">
                            <i class='bx bx-task text-base'></i>
                        </div>
                        <h2 class="font-extrabold text-base text-slate-800">Tasks</h2>
                    </div>
                    @if($project->approval_status === 'rejected')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-red-50 text-red-600 border border-red-200">
                            <i class='bx bx-lock-alt'></i> Rejected – no new tasks allowed
                        </span>
                    @else
                        <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" data-nav-link class="text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-3.5 py-2 rounded-xl transition-colors flex items-center gap-1">
                            <i class='bx bx-plus text-sm'></i> New Task
                        </a>
                    @endif
                </div>

                <div class="hidden sm:flex items-center px-6 py-3 bg-slate-50/80 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest gap-4">
                    <div class="w-6 shrink-0"></div>
                    <div class="flex-1">Task</div>
                    <div class="w-[90px] shrink-0">Assignees</div>
                    <div class="w-[110px] text-center shrink-0">Status</div>
                    <div class="w-[90px] text-center shrink-0">Priority</div>
                    <div class="w-[100px] text-right shrink-0">Due Date</div>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($project->tasks as $rt)
                        @php
                            $priorityIcon = match($rt->priority) {
                                'urgent' => ['icon' => 'bxs-hot',          'bg' => 'bg-red-50 border-red-100',    'text' => 'text-red-650'],
                                'high'   => ['icon' => 'bx-up-arrow-alt',  'bg' => 'bg-orange-50 border-orange-100', 'text' => 'text-orange-655'],
                                'medium' => ['icon' => 'bx-minus',         'bg' => 'bg-amber-50 border-amber-100',  'text' => 'text-amber-655'],
                                default  => ['icon' => 'bx-down-arrow-alt','bg' => 'bg-slate-50 border-slate-100',  'text' => 'text-slate-400'],
                            };
                        @endphp
                        <a href="{{ route('tasks.show', $rt) }}" data-nav-link class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50/50 transition-all group cursor-pointer">
                            <div class="w-6 h-6 rounded-lg border {{ $priorityIcon['bg'] }} {{ $priorityIcon['text'] }} flex items-center justify-center text-sm shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
                                <i class='bx {{ $priorityIcon['icon'] }}'></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-extrabold text-sm text-slate-700 group-hover:text-indigo-650 transition-colors truncate leading-snug">
                                    {{ $rt->title }}
                                </div>
                            </div>
                            
                            {{-- Assignee Avatars --}}
                            <div class="w-[90px] shrink-0 flex items-center -space-x-1.5 overflow-hidden">
                                @foreach($rt->assignees->take(3) as $assignee)
                                    <div title="{{ $assignee->first_name }} {{ $assignee->last_name }}">
                                        <x-avatar :user="$assignee" size="w-5 h-5 ring-2 ring-white" textSize="text-[8px]" />
                                    </div>
                                @endforeach
                                @if($rt->assignees->count() > 3)
                                    <span class="w-5 h-5 rounded-full ring-2 ring-white bg-slate-100 text-slate-500 font-extrabold text-[8px] flex items-center justify-center shrink-0">
                                        +{{ $rt->assignees->count() - 3 }}
                                    </span>
                                @endif
                                @if($rt->assignees->isEmpty())
                                    <span class="text-[10px] text-slate-400 font-bold italic">None</span>
                                @endif
                            </div>

                            <div class="w-[110px] shrink-0 flex justify-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[9px] font-black border tracking-wide uppercase {{ $rt->getStatusColorClass() }}">
                                    {{ $rt->status }}
                                </span>
                            </div>
                            <div class="w-[90px] shrink-0 flex justify-center">
                                <span class="inline-flex items-center gap-0.5 px-2.5 py-0.5 rounded-lg text-[9px] font-black border tracking-wide uppercase {{ $rt->getPriorityColorClass() }}">
                                    <i class='bx {{ $priorityIcon['icon'] }} text-[9px]'></i>
                                    {{ ucfirst($rt->priority) }}
                                </span>
                            </div>
                            <div class="w-[100px] shrink-0 text-[11px] font-bold text-slate-400 text-right whitespace-nowrap">
                                {{ $rt->due_date ? $rt->due_date->format('M d, Y') : 'No Due Date' }}
                            </div>
                        </a>
                    @empty
                        <div class="px-6 py-16 text-center">
                            <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                <i class='bx bx-task-x text-2xl text-slate-400'></i>
                            </div>
                            <p class="text-slate-400 font-bold text-sm">No tasks in this project yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Progress & Meta Details --}}
        <div class="space-y-6">
            
            @if($isCreator && in_array($project->approval_status, ['pending', 'rejected']))
            {{-- Pending or Rejected: Delete/Cancel Card --}}
            <div x-data="{ confirmDel: false }" class="bg-white rounded-3xl border-2 {{ $project->approval_status === 'pending' ? 'border-amber-200' : 'border-red-200' }} p-6 shadow-sm">
                @if($project->approval_status === 'pending')
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center border border-amber-100">
                            <i class='bx bx-time-five text-sm'></i>
                        </div>
                        <h3 class="font-extrabold text-sm text-amber-700">Awaiting Approval</h3>
                    </div>
                    <p class="text-xs text-slate-500 font-medium mb-4">This project is currently awaiting owner approval. You can cancel and delete this request.</p>
                    <button type="button" @click="confirmDel = true"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-sm font-bold shadow-sm transition-all cursor-pointer">
                        <i class='bx bx-trash'></i> Cancel & Delete
                    </button>
                @else
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-7 h-7 rounded-lg bg-red-50 text-red-500 flex items-center justify-center border border-red-100">
                            <i class='bx bx-x-circle text-sm'></i>
                        </div>
                        <h3 class="font-extrabold text-sm text-red-700">Request Rejected</h3>
                    </div>
                    <p class="text-xs text-slate-500 font-medium mb-4">This project was rejected by the workspace owner. You can only delete it.</p>
                    <button type="button" @click="confirmDel = true"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold shadow-sm transition-all cursor-pointer">
                        <i class='bx bx-trash'></i> Delete Project
                    </button>
                @endif

                {{-- Delete confirmation modal --}}
                <template x-teleport="body">
                    <div x-show="confirmDel" class="relative z-[160]" role="dialog" aria-modal="true" x-cloak>
                        <div x-show="confirmDel"
                             x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                             x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                             class="fixed inset-0 bg-slate-900/50"></div>
                        <div class="fixed inset-0 z-[160] flex items-center justify-center p-4">
                            <div x-show="confirmDel" @click.away="confirmDel = false"
                                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                 class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden border border-slate-200">
                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                                            <i class='bx bx-trash text-xl text-red-600'></i>
                                        </div>
                                        <div>
                                            <h3 class="font-extrabold text-slate-800">
                                                {{ $project->approval_status === 'pending' ? 'Cancel & delete request?' : 'Delete this project?' }}
                                            </h3>
                                            <p class="text-sm text-slate-500 mt-1">This action is permanent and cannot be undone.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-6 pb-5 flex justify-end gap-3">
                                    <button type="button" @click="confirmDel = false"
                                            class="px-4 py-2 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors text-sm cursor-pointer">Cancel</button>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-4 py-2 rounded-xl font-bold text-white bg-red-600 hover:bg-red-700 transition-colors text-sm cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            @endif

            {{-- Progress Card --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-extrabold text-sm text-slate-700 flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-650 flex items-center justify-center border border-indigo-100/50">
                            <i class='bx bx-chart text-sm'></i>
                        </div>
                        Project Progress
                    </h3>
                    <div class="text-lg font-black text-slate-800 tracking-tight">{{ $progressPercentage }}%</div>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden shadow-inner">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full transition-all duration-1000" style="width: {{ $progressPercentage }}%"></div>
                </div>
                <div class="mt-4 flex justify-between text-xs font-bold text-slate-500">
                    <span>{{ $completedTasks }} Completed</span>
                    <span>{{ $totalTasks }} Total Tasks</span>
                </div>
            </div>

            {{-- Metadata Info Card --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="font-extrabold text-sm text-slate-700 flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-slate-50 text-slate-500 flex items-center justify-center border border-slate-150">
                        <i class='bx bx-info-circle text-sm'></i>
                    </div>
                    Project Details
                </h3>

                <div class="divide-y divide-slate-100 text-xs font-bold">
                    
                    {{-- Creator --}}
                    <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Creator</span>
                        <div class="flex items-center gap-1.5">
                            <x-avatar :user="$project->creator" size="w-5 h-5" textSize="text-[8px]" />
                            <span class="text-slate-700">{{ $project->creator ? $project->creator->first_name . ' ' . $project->creator->last_name : 'Unknown' }}</span>
                        </div>
                    </div>

                    {{-- Created At --}}
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Created On</span>
                        <span class="text-slate-700 font-bold">{{ $project->created_at->format('M d, Y') }}</span>
                    </div>

                    {{-- Due Date --}}
                    @if($project->due_date)
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Due Date</span>
                        <div class="flex flex-col items-end">
                            <span class="{{ $project->due_date->isPast() ? 'text-red-600' : 'text-slate-700' }}">{{ $project->due_date->format('M d, Y') }}</span>
                            @if($project->due_date->isPast())
                                <span class="text-[8px] text-red-500 font-black uppercase mt-0.5">Overdue</span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Collaborators Container --}}
            @if($collaborators->count())
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <h3 class="font-extrabold text-sm text-slate-700 flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100/50">
                        <i class='bx bx-group text-sm'></i>
                    </div>
                    Collaborators
                </h3>
                
                <div class="space-y-3">
                    @foreach($collaborators as $collab)
                    <div class="flex items-center gap-2.5">
                        <x-avatar :user="$collab" size="w-8 h-8" textSize="text-[10px]" />
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-800 truncate">{{ $collab->first_name }} {{ $collab->last_name }}</div>
                            <div class="text-[10px] text-slate-400 font-medium truncate">{{ $collab->email }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Transfer Ownership Modal --}}
@if($isOwner)
<div x-data="{ open: false, newCreatorId: '' }"
     x-show="open"
     x-on:open-transfer-ownership.window="open = true"
     @keydown.escape.window="open = false"
     class="relative z-[150]" role="dialog" aria-modal="true" x-cloak>

    <div x-show="open"
         x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50"></div>

    <div class="fixed inset-0 z-[150] flex items-center justify-center p-4">
        <div x-show="open" @click.away="open = false"
             x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-200">

            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/60">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base">Transfer Project Creator</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Assign a new creator/owner for this project.</p>
                </div>
                <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>

            <form method="POST" action="{{ route('projects.transferOwnership', $project) }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Current Creator</label>
                    <div class="flex items-center gap-2 px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                        <x-avatar :user="$project->creator" size="w-7 h-7" textSize="text-[10px]" />
                        <span class="text-sm font-bold text-slate-800">{{ $project->creator?->first_name }} {{ $project->creator?->last_name }}</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2" for="new_creator_id">Transfer To <span class="text-red-500">*</span></label>
                    <select name="new_creator_id" id="new_creator_id" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all cursor-pointer">
                        <option value="">— Select a member —</option>
                        @foreach($workspaceMembers as $wm)
                        <option value="{{ $wm->id }}">{{ $wm->first_name }} {{ $wm->last_name }} ({{ $wm->pivot->workspace_role ?? 'member' }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="open = false"
                            class="px-4 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors text-sm">Cancel</button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors text-sm flex items-center gap-1.5">
                        <i class='bx bx-transfer text-base'></i> Transfer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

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
                    <img :src="previewUrl" class="max-h-[60vh] max-w-full object-contain rounded-2xl border-4 border-white shadow-lg" alt="Preview Image">
                </template>
                <template x-if="!previewIsImage">
                    <iframe :src="previewUrl" class="w-full h-[60vh] border-0 rounded-lg shadow-inner bg-white" title="Preview Frame"></iframe>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
    function projectThumbnailUpload() {
        return {
            showModal: false,
            cropper: null,
            isUploading: false,
            uploadStatus: '',
            uploadError: '',

            fileSelected(event) {
                const file = event.target.files[0];
                if (!file) return;

                if (file.size > 10 * 1024 * 1024) {
                    this.uploadError = 'File size exceeds 10MB limit.';
                    event.target.value = '';
                    return;
                }

                this.uploadError = '';
                this.showModal = true;
                this.uploadStatus = 'Adjust project thumbnail';

                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = this.$refs.cropperImage;
                    img.src = e.target.result;
                    img.classList.remove('hidden');

                    if (this.cropper) {
                        this.cropper.destroy();
                    }

                    setTimeout(() => {
                        this.cropper = new Cropper(img, {
                            aspectRatio: 1,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 1,
                            restore: false,
                            guides: false,
                            center: false,
                            highlight: false,
                            cropBoxMovable: true,
                            cropBoxResizable: true,
                            toggleDragModeOnDblclick: false,
                        });
                    }, 150);
                };
                reader.readAsDataURL(file);
            },

            closeModal() {
                if (this.isUploading) return;
                this.showModal = false;
                if (this.cropper) {
                    this.cropper.destroy();
                    this.cropper = null;
                }
                const input = this.$refs.thumbnailInput;
                if (input) input.value = '';
            },

            cropAndUpload() {
                if (!this.cropper) return;
                
                this.isUploading = true;
                this.uploadStatus = 'Processing image...';

                this.cropper.getCroppedCanvas({
                    maxWidth: 400,
                    maxHeight: 400,
                    fillColor: '#fff',
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                }).toBlob((blob) => {
                    if (!blob) {
                        this.uploadError = 'Could not crop image.';
                        this.isUploading = false;
                        return;
                    }

                    const formData = new FormData();
                    formData.append('thumbnail', blob, 'thumbnail.jpg');
                    formData.append('_token', '{{ csrf_token() }}');

                    this.uploadStatus = 'Uploading...';

                    fetch('{{ route("projects.thumbnail.upload", $project) }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        this.isUploading = false;
                        if (data.success) {
                            const img = document.getElementById('projectThumbnailImg');
                            const placeholder = document.getElementById('projectThumbnailPlaceholder');
                            
                            if (placeholder) {
                                const newImg = document.createElement('img');
                                newImg.id = 'projectThumbnailImg';
                                newImg.src = data.url;
                                newImg.className = 'w-full h-full object-cover rounded-2xl shadow-md border-4 border-white/20';
                                placeholder.parentNode.replaceChild(newImg, placeholder);
                            } else if (img) {
                                img.src = data.url;
                            }
                            
                            this.closeModal();
                            window.dispatchEvent(new CustomEvent('notify', {
                                detail: { message: 'Thumbnail successfully updated!', type: 'success' }
                            }));
                        } else {
                            this.uploadError = data.message || 'Upload failed';
                        }
                    })
                    .catch(err => {
                        this.isUploading = false;
                        this.uploadError = 'An error occurred during upload.';
                    });
                }, 'image/jpeg', 0.9);
            }
        }
    }
</script>
@if($isCreator || $isOwner)
<div x-data="{
    open: false,
    projectId: null,
    projectName: '',
    actionUrl: '',
    cropper: null,
    isUploading: false,
    
    initModal(id, name, action) {
        this.projectId = id;
        this.projectName = name;
        this.actionUrl = action;
        
        // Open file input immediately
        this.$refs.logoInput.click();
    },
    
    fileSelected(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: 'Please select a valid image file (JPEG, PNG, WEBP, GIF).', type: 'error' }
            }));
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: 'Image size must be less than 10MB.', type: 'error' }
            }));
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const img = this.$refs.cropperImage;
            img.src = e.target.result;
            img.classList.remove('hidden');

            if (this.cropper) {
                this.cropper.destroy();
            }

            this.open = true;

            setTimeout(() => {
                this.cropper = new Cropper(img, {
                    aspectRatio: 1, // Logo should be square
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: false,
                });
            }, 100);
        };
        reader.readAsDataURL(file);
        
        // Reset input
        event.target.value = '';
    },

    closeModal() {
        this.open = false;
        if (this.cropper) {
            this.cropper.destroy();
            this.cropper = null;
        }
        this.$refs.cropperImage.src = '';
        this.$refs.cropperImage.classList.add('hidden');
    },

    uploadCroppedImage() {
        if (!this.cropper) return;
        
        this.isUploading = true;

        this.cropper.getCroppedCanvas({
            width: 512,
            height: 512,
            fillColor: '#fff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        }).toBlob((blob) => {
            if (!blob) {
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: 'Could not crop image.', type: 'error' }
                }));
                this.isUploading = false;
                return;
            }

            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('thumbnail', blob, 'thumbnail.jpg');

            fetch(this.actionUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                this.isUploading = false;
                if (data.success) {
                    this.closeModal();
                    
                    window.dispatchEvent(new CustomEvent('project-thumbnail-updated-' + this.projectId, { detail: { url: data.url } }));
                    
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: { message: 'Project profile successfully updated!', type: 'success' }
                    }));
                } else {
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: { message: data.message || 'Failed to upload profile.', type: 'error' }
                    }));
                }
            })
            .catch(error => {
                this.isUploading = false;
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: 'An error occurred during upload.', type: 'error' }
                }));
            });
        }, 'image/jpeg', 0.9);
    }
}">
    <input type="file" id="projectLogoInput" x-ref="logoInput" class="hidden" accept="image/jpeg,image/png,image/webp,image/gif" @change="fileSelected">
    
    <!-- Upload Project Logo Modal -->
    <div x-show="open"
         @open-project-logo-modal.window="initModal($event.detail.id, $event.detail.name, $event.detail.action)"
         @keydown.escape.window="closeModal()"
         class="relative z-[200]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
        
        <div x-show="open" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-cloak @click.away="closeModal()"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg flex flex-col">
                    
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-extrabold text-lg text-slate-800" id="modal-title" x-text="'Update ' + projectName + ' Profile'"></h3>
                        <button type="button" @click="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                    
                    <div class="p-6">
                        <div class="w-full max-h-[60vh] bg-slate-100 flex items-center justify-center rounded-xl overflow-hidden relative">
                            <img x-ref="cropperImage" src="" class="max-w-full hidden" alt="Picture to crop">
                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-4 flex justify-between items-center border-t border-slate-100">
                        <button type="button" @click="$refs.logoInput.click()" class="text-indigo-600 hover:text-indigo-700 font-bold text-sm flex items-center gap-1">
                            <i class='bx bx-image-add'></i> Choose Different Image
                        </button>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="closeModal()"
                                class="px-5 py-2.5 rounded-xl font-bold text-slate-700 bg-white border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors">Cancel</button>
                            <button type="button" @click="uploadCroppedImage()"
                                :disabled="isUploading"
                                class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors flex items-center gap-2">
                                <i class='bx bx-check'></i> <span x-text="isUploading ? 'Saving...' : 'Save Profile'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection
