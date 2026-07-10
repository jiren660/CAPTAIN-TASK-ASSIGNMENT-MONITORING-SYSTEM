@extends('layouts.app')
@section('title', $project->name)
@section('header_title', 'Project Details')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<style>
    .ql-toolbar.ql-snow { border: 1px solid #e2e8f0; border-top-left-radius: 1rem; border-top-right-radius: 1rem; background-color: #f8fafc; }
    .ql-container.ql-snow { border: 1px solid #e2e8f0; border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem; }
    .ql-editor { min-height: 120px; }
</style>

<div class="max-w-7xl mx-auto space-y-6 pb-12">
    {{-- ── Back Button ────────────────────────────────────────────────── --}}
    <div class="flex items-center">
        <a href="{{ route('projects.index') }}" data-nav-link class="flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i class='bx bx-arrow-back text-lg'></i> Back to Projects
        </a>
    </div>

    {{-- Premium Hero Header --}}
    <div class="relative rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 p-8 text-white shadow-xl">
        {{-- Glowing Orbs (contained so they don't overflow the rounded corners) --}}
        <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
            <div class="absolute -bottom-20 -left-20 h-60 w-60 rounded-full bg-purple-400/30 blur-3xl"></div>
        </div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-start justify-between gap-6">
            <div class="flex items-start gap-6">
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
                    <label class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer backdrop-blur-sm rounded-full" title="Upload Thumbnail">
                        <input type="file" class="hidden" accept="image/jpeg,image/png,image/webp,image/gif" 
                               @change="$dispatch('open-project-logo-modal', { id: '{{ $project->id }}', name: {{ json_encode($project->name) }}, action: '{{ route('projects.thumbnail.upload', $project) }}', file: $event.target.files[0] }); $event.target.value = '';">
                        <i class='bx bx-camera text-white text-2xl'></i>
                    </label>
                    @endif
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        @if($project->space)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 text-indigo-50 uppercase tracking-widest border border-white/10 shadow-sm">
                            <i class='bx bx-folder'></i> {{ $project->space->name }}
                        </span>
                        @endif
                        
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest border shadow-sm {{ $project->is_public ? 'bg-emerald-400/20 text-emerald-100 border-emerald-400/30' : 'bg-slate-800/40 text-slate-200 border-slate-700/50' }}" title="{{ $project->is_public ? 'Visible to everyone in this workspace' : 'Only visible to workspace owners, project creators, and assignees' }}">
                            <i class='bx {{ $project->is_public ? "bx-globe" : "bx-lock-alt" }}'></i> {{ $project->is_public ? 'Public' : 'Private' }}
                        </span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                        {{ $project->name }}
                    </h1>
                    <div class="text-indigo-100 font-medium text-sm md:text-base mt-2 max-w-2xl prose prose-invert prose-sm">
                        {!! $project->description ?: 'No description provided.' !!}
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col gap-2 shrink-0 sm:w-48">
                <div class="flex items-center justify-end gap-2 mb-1">
                    @if($project->approval_status !== 'approved')
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest border
                        {{ $project->approval_status === 'pending' ? 'bg-amber-400/20 border-amber-300 text-amber-100' : 'bg-red-400/20 border-red-300 text-red-200' }}">
                        <i class='bx {{ $project->approval_status === "pending" ? "bx-time-five" : "bx-x-circle" }}'></i>
                        {{ ucfirst($project->approval_status) }}
                    </span>
                    @endif

                    @if($isOwner || $isCreator)
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" type="button" class="w-8 h-8 rounded-full flex items-center justify-center bg-white/10 hover:bg-white/25 text-white border border-white/20 transition-colors backdrop-blur-sm cursor-pointer">
                            <i class='bx bx-dots-vertical-rounded text-lg'></i>
                        </button>
                        
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-xl py-1 z-50">
                             
                            @if($isOwner)
                            <button type="button"
                                    @click="open = false; $dispatch('open-transfer-ownership', { projectId: '{{ $project->id }}' })"
                                    class="w-full text-left px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 flex items-center gap-2 transition-colors cursor-pointer">
                                <i class='bx bx-transfer text-slate-400'></i> Transfer Creator
                            </button>
                            @endif
                            @if($isCreator || $isOwner)
                            <button type="button"
                                    @click="open = false; $dispatch('open-edit-project-modal', { id: '{{ $project->id }}', name: '{{ addslashes($project->name) }}', description: '{{ addslashes($project->description ?? '') }}', space_id: '{{ $project->space_id }}', due_date: '{{ $project->due_date ? $project->due_date->format('Y-m-d') : '' }}', due_time: '{{ $project->due_date ? $project->due_date->format('H:i') : '' }}', is_public: {{ $project->is_public ? 'true' : 'false' }}, action: '{{ route('projects.update', $project) }}' })"
                                    class="w-full text-left px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 flex items-center gap-2 transition-colors cursor-pointer">
                                <i class='bx bx-edit text-slate-400'></i> Edit Project
                            </button>
                            <button type="button"
                                    @click="open = false; $dispatch('open-delete-project-modal', { name: '{{ addslashes($project->name) }}', action: '{{ route('projects.destroy', $project) }}' })"
                                    class="w-full text-left px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 flex items-center gap-2 transition-colors cursor-pointer border-t border-slate-100 mt-1 pt-1">
                                <i class='bx bx-trash text-red-400'></i> Delete Project
                            </button>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                @if($project->approval_status !== 'approved')
                @if($isOwner && $project->approval_status === 'pending')
                    <form method="POST" action="{{ route('projects.approve', $project) }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-bold text-sm transition-colors shadow-sm cursor-pointer">
                            <i class='bx bx-check-circle text-base'></i> Approve
                        </button>
                    </form>
                    <button type="button" @click="$dispatch('open-reject-project-modal', { name: '{{ addslashes($project->name) }}', action: '{{ route('projects.reject', $project) }}' })"
                            class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-white/10 hover:bg-red-500 hover:text-white text-red-100 border border-red-300/30 rounded-xl font-bold text-sm transition-colors shadow-sm cursor-pointer">
                        <i class='bx bx-x-circle text-base'></i> Reject
                    </button>
                @endif
                @endif
            </div>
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
                    <div x-show="viewMode === 'grid'" x-cloak class="grid grid-cols-2 sm:grid-cols-3 gap-4">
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
                    <div x-show="viewMode === 'list'" x-cloak class="bg-white border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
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
                    @elseif($isCreator || in_array($userRole, ['owner', 'admin']))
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
            <div class="bg-white rounded-3xl border-2 {{ $project->approval_status === 'pending' ? 'border-amber-200' : 'border-red-200' }} p-6 shadow-sm">
                @if($project->approval_status === 'pending')
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center border border-amber-100">
                            <i class='bx bx-time-five text-sm'></i>
                        </div>
                        <h3 class="font-extrabold text-sm text-amber-700">Awaiting Approval</h3>
                    </div>
                    <p class="text-xs text-slate-500 font-medium mb-4">This project is currently awaiting owner approval. You can cancel and delete this request.</p>
                    <button type="button" x-data @click="$dispatch('open-delete-project-modal', { name: '{{ addslashes($project->name) }}', action: '{{ route('projects.destroy', $project) }}' })"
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
                    <p class="text-xs text-slate-500 font-medium mb-3">This project was rejected by the workspace owner. You can edit its details and resubmit for another approval attempt, or delete it permanently.</p>
                    
                    @if($project->rejection_reason)
                    <div class="mb-4 bg-red-50 border border-red-100 rounded-xl p-3 shadow-inner">
                        <h4 class="text-[10px] font-black uppercase text-red-400 mb-1 tracking-wider">Reason for Rejection</h4>
                        <p class="text-xs text-red-700 font-medium whitespace-pre-wrap">{{ $project->rejection_reason }}</p>
                    </div>
                    @endif

                    <div class="flex flex-col gap-2">
                        <form method="POST" action="{{ route('projects.resubmit', $project) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-sm transition-all cursor-pointer">
                                <i class='bx bx-refresh'></i> Resubmit for Approval
                            </button>
                        </form>
                        <button type="button" x-data @click="$dispatch('open-delete-project-modal', { name: '{{ addslashes($project->name) }}', action: '{{ route('projects.destroy', $project) }}' })"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl text-sm font-bold shadow-sm transition-all cursor-pointer border border-red-200">
                            <i class='bx bx-trash'></i> Delete Project
                        </button>
                    </div>
                @endif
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
                        <span class="text-slate-700 font-bold">{{ $project->created_at->format('M d, Y g:i A') }}</span>
                    </div>

                    {{-- Due Date --}}
                    @if($project->due_date)
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Due Date</span>
                        <div class="flex flex-col items-end">
                            <span class="{{ $project->due_date->isPast() ? 'text-red-600' : 'text-slate-700' }}">{{ $project->due_date->format('M d, Y g:i A') }}</span>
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
             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200">

            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/60 rounded-t-2xl">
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
                    <div class="flex items-center gap-3 px-4 py-3 bg-slate-50 rounded-xl border border-slate-200">
                        <x-avatar :user="$project->creator" size="w-10 h-10" textSize="text-xs" />
                        <div class="flex flex-col">
                            <span class="text-sm font-extrabold text-slate-800">{{ $project->creator?->first_name }} {{ $project->creator?->last_name }}</span>
                            <span class="text-xs font-medium text-slate-500">{{ $project->creator?->email }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2" for="new_creator_id">Transfer To <span class="text-red-500">*</span></label>
                    <div x-data="{
                            open: false,
                            search: '',
                            selected: null,
                            members: [
                                @foreach($workspaceMembers->filter(fn($wm) => $wm->pivot->workspace_role !== 'guest' && $wm->id !== $project->creator_id) as $wm)
                                { 
                                    id: '{{ $wm->id }}', 
                                    name: '{{ addslashes($wm->first_name . ' ' . $wm->last_name) }}',
                                    email: '{{ addslashes($wm->email) }}',
                                    role: '{{ $wm->pivot->workspace_role ?? 'member' }}',
                                    avatarUrl: '{{ $wm->profile_picture ? Storage::url($wm->profile_picture) : '' }}',
                                    initials: '{{ strtoupper(substr($wm->first_name, 0, 1) . substr($wm->last_name, 0, 1)) }}'
                                },
                                @endforeach
                            ],
                            get filteredMembers() {
                                if (this.search === '') return this.members;
                                return this.members.filter(m => (m.name + ' ' + m.email).toLowerCase().includes(this.search.toLowerCase()));
                            },
                            selectMember(member) {
                                this.selected = member;
                                this.open = false;
                                this.search = '';
                            }
                        }" class="relative">
                        
                        <input type="hidden" name="new_creator_id" :value="selected?.id" required>
                        
                        <button type="button" @click="open = !open" @click.away="open = false" 
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-left transition-all flex items-center justify-between group hover:border-indigo-300 shadow-sm">
                            
                            <template x-if="!selected">
                                <span class="text-slate-500 font-medium text-sm">— Select a member —</span>
                            </template>
                            
                            <template x-if="selected">
                                <div class="flex items-center gap-3">
                                    <template x-if="selected.avatarUrl">
                                        <img :src="selected.avatarUrl" class="w-8 h-8 rounded-full object-cover shrink-0 border border-slate-200">
                                    </template>
                                    <template x-if="!selected.avatarUrl">
                                        <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold text-xs shrink-0 border border-indigo-100" x-text="selected.initials"></div>
                                    </template>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-sm font-bold text-slate-800 truncate" x-text="selected.name"></span>
                                        <span class="text-[10px] font-medium text-slate-500 truncate" x-text="selected.email"></span>
                                    </div>
                                </div>
                            </template>
                            
                            <i class='bx bx-chevron-down text-xl text-slate-400 group-hover:text-indigo-500 transition-colors'></i>
                        </button>
                        
                        <div x-show="open" x-cloak
                             x-transition.opacity.duration.200ms
                             class="absolute z-10 w-full mt-2 bg-white rounded-xl shadow-xl border border-slate-200 overflow-hidden">
                            <div class="p-2 border-b border-slate-100 bg-slate-50/50">
                                <div class="relative">
                                    <i class='bx bx-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400'></i>
                                    <input type="text" x-model="search" placeholder="Search members..." 
                                           class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all">
                                </div>
                            </div>
                            <div class="max-h-60 overflow-y-auto p-2 space-y-1">
                                <template x-if="filteredMembers.length === 0">
                                    <div class="px-4 py-3 text-sm text-slate-500 text-center font-medium italic">No members found.</div>
                                </template>
                                <template x-for="member in filteredMembers" :key="member.id">
                                    <button type="button" @click="selectMember(member)"
                                            class="w-full flex items-center gap-3 px-3 py-2 hover:bg-slate-50 rounded-lg transition-colors text-left group">
                                        <template x-if="member.avatarUrl">
                                            <img :src="member.avatarUrl" class="w-8 h-8 rounded-full object-cover shrink-0 border border-slate-200">
                                        </template>
                                        <template x-if="!member.avatarUrl">
                                            <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold text-xs shrink-0 border border-indigo-100 group-hover:bg-indigo-100 transition-colors" x-text="member.initials"></div>
                                        </template>
                                        <div class="flex flex-col flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-bold text-slate-800 truncate" x-text="member.name"></span>
                                                <span class="text-[9px] px-1.5 py-0.5 rounded border border-slate-200 bg-white text-slate-500 font-bold uppercase tracking-wider" x-text="member.role"></span>
                                            </div>
                                            <span class="text-[10px] font-medium text-slate-500 truncate" x-text="member.email"></span>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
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
    
    initModal(id, name, action, file) {
        this.projectId = id;
        this.projectName = name;
        this.actionUrl = action;
        
        if (file) {
            this.processFile(file);
        }
    },
    
    processFile(file) {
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
    <input type="file" id="projectLogoInput" x-ref="logoInput" class="hidden" accept="image/jpeg,image/png,image/webp,image/gif" @change="processFile($event.target.files[0]); $event.target.value = '';">
    
    <!-- Upload Project Logo Modal -->
    <div x-show="open"
         @open-project-logo-modal.window="initModal($event.detail.id, $event.detail.name, $event.detail.action, $event.detail.file)"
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
