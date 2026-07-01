@extends('layouts.app')
@section('title', $task->title)
@section('header_title', 'Task Detail')

@section('content')
{{-- Quill Editor Assets --}}
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<style>
    /* Premium style override for Quill to match the light theme editor */
    #comment-form .ql-toolbar {
        background-color: #f8fafc !important;
        border: none !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 8px 12px !important;
    }
    #comment-form .ql-container {
        background-color: #ffffff !important;
        border: none !important;
        font-family: inherit !important;
    }
    #comment-form .ql-editor {
        min-height: 100px;
        color: #1e293b !important;
        font-size: 14px;
        line-height: 1.6;
    }
    #comment-form .ql-editor.ql-blank::before {
        color: #94a3b8 !important;
        font-style: normal !important;
        font-weight: 500 !important;
    }
    #comment-form .ql-toolbar button {
        color: #64748b !important;
    }
    #comment-form .ql-toolbar button:hover, 
    #comment-form .ql-toolbar button.ql-active {
        color: #3b82f6 !important;
    }
    #comment-form .ql-toolbar .ql-stroke {
        stroke: #64748b !important;
    }
    #comment-form .ql-toolbar button:hover .ql-stroke, 
    #comment-form .ql-toolbar button.ql-active .ql-stroke {
        stroke: #3b82f6 !important;
    }
    #comment-form .ql-toolbar .ql-fill {
        fill: #64748b !important;
    }
    #comment-form .ql-toolbar button:hover .ql-fill, 
    #comment-form .ql-toolbar button.ql-active .ql-fill {
        fill: #3b82f6 !important;
    }
    #comment-form .ql-toolbar .ql-picker {
        color: #64748b !important;
    }
    #comment-form .ql-toolbar .ql-picker:hover {
        color: #3b82f6 !important;
    }
</style>
<div class="max-w-7xl mx-auto space-y-5">

    {{-- ── Back + Actions ──────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between">
        @php
            $backUrl = url()->previous();
            if ($backUrl === url()->current() || str_contains($backUrl, route('tasks.show', $task))) {
                $backUrl = $task->project_id ? route('projects.show', $task->project) : route('tasks.index');
            }
        @endphp
        <a href="{{ $backUrl }}" data-nav-link class="flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i class='bx bx-arrow-back text-lg'></i> Back
        </a>
        @php
            $canEditOrDelete = in_array($userRole, ['owner', 'space_admin']) 
                || $task->creator_id === auth()->id() 
                || ($task->project && $task->project->creator_id === auth()->id());
        @endphp
        <div x-data="{ confirmDeleteOpen: false }" class="flex items-center gap-2">
            @if($canInteract && $task->status !== 'Done')
            <form method="POST" action="{{ route('tasks.status', $task) }}" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" name="status" value="Done" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-sm transition-all hover:scale-105 cursor-pointer">
                    <i class='bx bx-check-circle text-lg'></i> Mark as Done
                </button>
            </form>
            @endif

            @if($canEditOrDelete)
            <a href="{{ route('tasks.edit', $task) }}" data-nav-link class="flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-white hover:bg-slate-50 shadow-sm transition-colors">
                <i class='bx bx-edit'></i> Edit
            </a>
            
            <button type="button" @click="confirmDeleteOpen = true" class="flex items-center gap-2 px-4 py-2 border border-red-200 rounded-xl text-sm font-bold text-red-600 bg-white hover:bg-red-50 shadow-sm transition-colors cursor-pointer">
                <i class='bx bx-trash'></i> Delete
            </button>

            {{-- Custom Delete Confirmation Modal --}}
            <template x-teleport="body">
                <div x-show="confirmDeleteOpen" class="relative z-[160]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
                    <!-- Backdrop -->
                    <div x-show="confirmDeleteOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

                    <!-- Panel -->
                    <div class="fixed inset-0 z-[160] w-screen overflow-y-auto">
                        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                            <div x-show="confirmDeleteOpen" @click.away="confirmDeleteOpen = false" @keydown.escape.window="confirmDeleteOpen = false"
                                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm">
                                
                                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                    <div class="sm:flex sm:items-start">
                                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                            <i class='bx bx-trash text-xl text-red-600'></i>
                                        </div>
                                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                            <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title">Delete this task permanently?</h3>
                                            <div class="mt-2">
                                                <p class="text-sm font-medium text-slate-500">This action cannot be undone.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="w-full sm:w-auto sm:ml-3">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:w-auto transition-colors cursor-pointer">Delete</button>
                                    </form>
                                    <button type="button" @click="confirmDeleteOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors cursor-pointer">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        {{-- ── Main Card ───────────────────────────────────────────────── --}}
        <div class="md:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                {{-- Breadcrumb / Location --}}
                <div class="flex flex-wrap items-center gap-2 mb-4 text-xs font-bold">
                    @if($task->project && $task->project->space)
                        <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg">
                            <i class='bx bx-layer text-sm'></i> Space: {{ $task->project->space->name }}
                        </span>
                        <span class="text-slate-300 font-normal">/</span>
                        <span class="inline-flex items-center gap-1 bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-lg">
                            <i class='bx bx-folder text-sm'></i> Project: {{ $task->project->name }}
                        </span>
                    @elseif($task->project)
                        <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-2.5 py-1 rounded-lg">
                            <i class='bx bx-folder text-sm'></i> Project: {{ $task->project->name }} <span class="text-[10px] font-medium opacity-85 ml-1">(Standalone Project)</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-500 px-2.5 py-1 rounded-lg">
                            <i class='bx bx-layer-minus text-sm'></i> Standalone Task
                        </span>
                    @endif
                </div>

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
            @if($canInteract)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="font-extrabold text-sm text-slate-700 mb-3">Update Status</h3>
                <form method="POST" action="{{ route('tasks.status', $task) }}" class="flex flex-wrap gap-2">
                    @csrf @method('PATCH')
                    @foreach(['To Do','In Progress','In Review','Done','Blocked'] as $st)
                        <button type="submit" name="status" value="{{ $st }}"
                                class="px-3 py-1.5 rounded-xl text-xs font-black border transition-all
                                       {{ $task->status === $st ? $task->getStatusColorClass() . ' ring-2 ring-offset-1 ring-current' : 'text-slate-500 border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50' }}">
                            {{ $st }}
                        </button>
                    @endforeach
                </form>
            </div>
            @endif

            {{-- ── Pinned Files ──────────────────────────────────────── --}}
            @if($pinnedAttachments->count())
            <div class="bg-white rounded-2xl border border-yellow-200 shadow-sm overflow-hidden" x-data="{ viewMode: 'grid' }">
                <div class="px-5 py-4 border-b border-yellow-100 bg-yellow-50/60 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-yellow-100 text-yellow-600 flex items-center justify-center">
                            <i class='bx bx-pin text-sm'></i>
                        </div>
                        <h3 class="font-extrabold text-sm text-slate-700">Pinned Files</h3>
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
                                    <div class="text-[10px] text-slate-400 font-medium truncate">{{ $patt->user->first_name ?? 'User' }} · {{ $patt->created_at->format('M d') }}</div>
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
                                    <div class="text-xs text-slate-400 font-medium mt-0.5">{{ $patt->user->first_name ?? '' }} · {{ $patt->created_at->diffForHumans() }}</div>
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

            <div class="space-y-4" 
                 x-data="{ 
                     selectedFileName: '', 
                     emojiOpen: false,
                     triggerSubmit() {
                         const contentInput = document.getElementById('comment-content-input');
                         const html = quill.getSemanticHTML();
                         if (!quill.getText().trim() && !quill.getSemanticHTML().includes('<img')) {
                             if (this.selectedFileName) {
                                 window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Write a comment', message: 'Please add a comment before commenting the attachment.' } }));
                             } else {
                                 window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Write a comment', message: 'Please enter a comment.' } }));
                             }
                             return;
                         }
                         contentInput.value = html;
                         document.getElementById('comment-form').submit();
                     }
                 }">
                
                {{-- Feed Header --}}
                <div class="flex items-center justify-between bg-white px-5 py-4 border border-slate-200 rounded-2xl shadow-sm">
                    <h3 class="font-extrabold text-sm text-slate-700">Comments</h3>
                    <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-xs font-bold">{{ $task->comments->count() }} Comments</span>
                </div>

                @if(!$canInteract)
                {{-- Notice for non-assignees --}}
                <div class="bg-amber-50 border border-amber-200 rounded-2xl px-5 py-4 flex items-start gap-3">
                    <i class='bx bx-lock text-amber-500 text-lg mt-0.5 shrink-0'></i>
                    <div>
                        <p class="text-sm font-bold text-amber-800">Read-only access</p>
                        <p class="text-xs text-amber-600 font-medium mt-0.5">You are not assigned to this task. Only assignees, the task creator, and workspace owners/admins can add comments or files.</p>
                    </div>
                </div>
                @endif

                {{-- Editor form (White background, light border) --}}
                @if($canInteract)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                    <form id="comment-form" method="POST" action="{{ route('tasks.comments.store', $task) }}" enctype="multipart/form-data" class="w-full">
                        @csrf
                        <div class="w-full flex flex-col gap-2">
                            
                            <input type="hidden" name="content" id="comment-content-input">
                            
                            {{-- Rich Editor Wrapper --}}
                            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col shadow-sm">
                                
                                {{-- Quill Editor Toolbar --}}
                                <div id="toolbar-container" class="bg-slate-50 border-b border-slate-200 p-2 flex flex-wrap gap-1 items-center select-none text-slate-600">
                                    <span class="ql-formats">
                                        <button class="ql-bold" title="Bold" type="button"><i class='bx bx-bold text-base'></i></button>
                                        <button class="ql-italic" title="Italic" type="button"><i class='bx bx-italic text-base'></i></button>
                                        <button class="ql-underline" title="Underline" type="button"><i class='bx bx-underline text-base'></i></button>
                                        <button class="ql-strike" title="Strikethrough" type="button"><i class='bx bx-strikethrough text-base'></i></button>
                                    </span>
                                    <span class="ql-formats">
                                        <select class="ql-color" title="Text Color"></select>
                                        <select class="ql-background" title="Background Color"></select>
                                    </span>
                                    <span class="ql-formats">
                                        <button class="ql-list" value="ordered" title="Ordered List" type="button"><i class='bx bx-list-ol text-base'></i></button>
                                        <button class="ql-list" value="bullet" title="Bullet List" type="button"><i class='bx bx-list-ul text-base'></i></button>
                                    </span>
                                    <span class="ql-formats flex items-center">
                                        <button class="ql-link" title="Insert Link" type="button"><i class='bx bx-link text-base'></i></button>
                                    </span>
                                    <span class="ql-formats flex items-center">
                                        <button class="ql-clean" title="Clear Formatting" type="button"><i class='bx bx-eraser text-base'></i></button>
                                    </span>
                                </div>

                                {{-- Quill Editor Editor Box --}}
                                <div id="editor-container" class="h-32 text-slate-800 bg-white focus:outline-none"></div>

                                {{-- Bottom Action Bar --}}
                                <div class="bg-white border-t border-slate-200 px-4 py-2.5 flex items-center justify-between relative">
                                    <div class="flex items-center gap-3 text-slate-400">
                                        
                                        {{-- File attachment --}}
                                        <input type="file" x-ref="fileInput" name="attachment" class="hidden" 
                                               @change="selectedFileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                                        <button type="button" @click="$refs.fileInput.click()" 
                                                class="hover:text-slate-600 transition-colors cursor-pointer flex items-center justify-center p-1.5 rounded-lg hover:bg-slate-50" 
                                                title="Upload File">
                                            <i class='bx bx-paperclip text-lg'></i>
                                        </button>

                                    </div>

                                    {{-- Comment button --}}
                                    <button type="button" @click="triggerSubmit()" 
                                            class="bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 font-extrabold text-xs px-4 py-2 rounded-lg transition-all flex items-center gap-1.5 select-none h-8 shadow-sm cursor-pointer">
                                        <i class='bx bx-send text-sm text-slate-500'></i> Send
                                    </button>

                                </div>
                            </div>

                            {{-- Attachment Pill --}}
                            <template x-if="selectedFileName">
                                <div class="bg-slate-100 text-slate-700 px-3 py-1.5 rounded-xl text-xs font-bold flex items-center gap-2 w-fit border border-slate-200 mt-1 shadow-sm">
                                    <i class='bx bx-file text-sm text-slate-400'></i>
                                    <span x-text="selectedFileName" class="truncate max-w-[240px]"></span>
                                    <button type="button" @click="selectedFileName = ''; $refs.fileInput.value = ''" 
                                            class="text-slate-400 hover:text-red-500 font-extrabold transition-colors">
                                        <i class='bx bx-x text-sm'></i>
                                    </button>
                                </div>
                            </template>

                        </div>
                    </form>
                </div>
                @endif

                {{-- Unified Comments stream container (Facebook-Style) --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-6">
                    @forelse($task->comments->whereNull('parent_id')->sortByDesc('created_at') as $comment)
                        <div class="border-b border-slate-100 last:border-0 pb-6 last:pb-0 flex gap-3" x-data="{ editing: false, showReplies: false }">
                            <x-avatar :user="$comment->user" size="w-8 h-8" textSize="text-[10px]" />
                            <div class="flex-1 flex flex-col gap-1 min-w-0">
                                
                                <div x-show="!editing">
                                    {{-- Comment Bubble --}}
                                    <div class="bg-slate-100 rounded-2xl px-4 py-2.5 w-fit max-w-full">
                                        <div class="font-extrabold text-xs text-slate-800 mb-0.5 flex items-center gap-1.5 flex-wrap">
                                            {{ $comment->user->first_name }} {{ $comment->user->last_name }}
                                            @php
                                                $cRole = $commentAuthorRoles[$comment->user_id] ?? null;
                                                $wsRole = $cRole['workspace_role'] ?? null;
                                                $spRole = $cRole['space_role'] ?? null;
                                                $spaceName = $cRole['space_name'] ?? null;
                                                $roleBadge = match(true) {
                                                    $wsRole === 'owner' => ['label' => 'Owner', 'class' => 'bg-indigo-100 text-indigo-700'],
                                                    $spRole === 'space_admin' => ['label' => 'Space Admin', 'class' => 'bg-purple-100 text-purple-700'],
                                                    $wsRole === 'space_admin' => ['label' => 'Space Admin', 'class' => 'bg-purple-100 text-purple-700'],
                                                    default => ['label' => 'Member', 'class' => 'bg-slate-200 text-slate-600'],
                                                };
                                            @endphp
                                            <span class="text-[9px] font-black px-1.5 py-0.5 rounded-md {{ $roleBadge['class'] }} uppercase tracking-wide">{{ $roleBadge['label'] }}</span>
                                            @if($spaceName)
                                            <span class="text-[9px] font-bold text-slate-400">in {{ $spaceName }}</span>
                                            @endif
                                        </div>
                                        <div class="prose prose-sm max-w-none text-slate-700 font-medium leading-relaxed break-words">
                                            {!! $comment->content !!}
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Inline Edit Form (Replaces bubble entirely) --}}
                                <div x-show="editing" x-cloak class="w-full max-w-2xl mt-1">
                                    <form method="POST" action="{{ route('tasks.comments.update', $comment) }}" enctype="multipart/form-data" class="space-y-2"
                                          @submit.prevent="
                                              const text = $el.querySelector('textarea[name=content]').value.trim();
                                              const fileInput = $el.querySelector('input[type=file]');
                                              const hasFile = (fileInput && fileInput.files.length > 0) || (document.getElementById('edit-file-name-{{ $comment->id }}') && document.getElementById('edit-file-name-{{ $comment->id }}').innerText.trim() !== '');
                                              if (!text) {
                                                  if (hasFile) {
                                                      window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Edit comment', message: 'Please add a comment before commenting the attachment.' } }));
                                                  } else {
                                                      window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Edit comment', message: 'Please enter a comment.' } }));
                                                  }
                                                  return;
                                              }
                                              $el.submit();
                                          ">
                                        @csrf @method('PATCH')
                                        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col shadow-sm">
                                            <textarea name="content" class="w-full bg-white text-slate-800 p-3 text-xs focus:outline-none min-h-[80px] border-0">{{ strip_tags($comment->content) }}</textarea>
                                            
                                            @if($comment->attachment_path)
                                            <div x-data="{ removed: false }" x-show="!removed" class="mx-3 my-2 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1 text-xs font-bold text-slate-700 flex items-center gap-2 w-fit">
                                                <i class='bx bx-file text-slate-400 text-sm'></i>
                                                <span class="truncate max-w-[180px]">{{ $comment->attachment_name }}</span>
                                                <button type="button" @click="removed = true; $refs.deleteInput.value = '1'" class="text-red-500 hover:text-red-700 transition-colors cursor-pointer" title="Delete Attachment">
                                                    <i class='bx bx-trash text-sm'></i>
                                                </button>
                                                <input type="hidden" name="delete_attachment" x-ref="deleteInput" value="0">
                                            </div>
                                            @endif

                                            <div class="bg-slate-50 border-t border-slate-200 px-3 py-2 flex items-center justify-between">
                                                <div class="flex items-center gap-2 text-slate-500">
                                                    <input type="file" name="attachment" id="edit-file-{{ $comment->id }}" class="hidden" onchange="document.getElementById('edit-file-name-{{ $comment->id }}').innerText = this.files[0] ? this.files[0].name : ''">
                                                    <button type="button" onclick="document.getElementById('edit-file-{{ $comment->id }}').click()" class="text-slate-500 hover:text-slate-700 transition-colors cursor-pointer flex items-center justify-center p-1 rounded hover:bg-slate-100" title="Upload File">
                                                        <i class='bx bx-paperclip text-sm'></i>
                                                    </button>
                                                    <span id="edit-file-name-{{ $comment->id }}" class="text-[10px] text-slate-500 truncate max-w-[120px]"></span>
                                                </div>
                                                <div class="flex items-center gap-1.5">
                                                    <button type="button" @click="editing = false" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[10px] font-bold transition-colors">Cancel</button>
                                                    <button type="submit" class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-[10px] font-bold transition-colors">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                {{-- Attachment link under bubble --}}
                                @if($comment->attachment_path)
                                    @php
                                        $ext = strtolower(pathinfo($comment->attachment_path, PATHINFO_EXTENSION));
                                        $isImage = in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp']);
                                    @endphp
                                    <div class="mt-2 px-1 flex flex-col gap-1.5">
                                        @if($isImage)
                                            <div class="group relative w-fit max-w-[300px] rounded-xl overflow-hidden border border-slate-200 shadow-sm bg-slate-50">
                                                <img src="{{ $comment->attachment_path }}" class="max-h-48 object-cover" alt="Attachment">
                                                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                                                    <a href="#" @click.prevent="$dispatch('open-preview', { url: '{{ $comment->attachment_path }}', name: '{{ addslashes($comment->attachment_name) }}', isImage: true })"
                                                       class="p-2 bg-white rounded-full text-slate-800 hover:text-blue-600 transition-colors shadow-sm" title="Preview">
                                                        <i class='bx bx-show text-lg'></i>
                                                    </a>
                                                    <a href="{{ $comment->attachment_path }}" download class="p-2 bg-white rounded-full text-slate-800 hover:text-blue-600 transition-colors shadow-sm" title="Download">
                                                        <i class='bx bx-download text-lg'></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @else
                                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 text-xs font-bold shadow-sm w-fit">
                                                <a href="#" @click.prevent="$dispatch('open-preview', { url: '{{ $comment->attachment_path }}', name: '{{ addslashes($comment->attachment_name) }}', isImage: false })"
                                                   class="flex items-center gap-1.5 hover:text-blue-600 transition-colors" title="Preview">
                                                    <i class='bx bx-file text-base text-slate-400'></i>
                                                    <span class="truncate max-w-[180px]">{{ $comment->attachment_name }}</span>
                                                    <i class='bx bx-show text-xs text-slate-400'></i>
                                                </a>
                                                <span class="text-slate-300 mx-0.5">|</span>
                                                <a href="{{ $comment->attachment_path }}" download class="text-slate-400 hover:text-blue-600 transition-colors flex items-center" title="Download">
                                                    <i class='bx bx-download text-xs'></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                {{-- Action Row (Like, Reply, Edit, Delete, time) --}}
                                <div class="flex items-center gap-3 text-xs font-bold text-slate-500 px-2 mt-1 select-none" x-data="{ liked: false, likesCount: 0 }">
                                    <button type="button" @click="liked = !liked; likesCount = liked ? 1 : 0" 
                                            :class="liked ? 'text-blue-600' : 'hover:text-slate-700'"
                                            class="transition-colors focus:outline-none cursor-pointer">
                                        Like
                                        <template x-if="likesCount > 0">
                                            <span class="text-[10px] font-black" x-text="' (' + likesCount + ')'"></span>
                                        </template>
                                    </button>
                                    <span>·</span>
                                    <button type="button" @click="showReplies = !showReplies; if (showReplies) $nextTick(() => $el.closest('.flex-1').querySelector('textarea[name=content]').focus())" class="hover:text-slate-700 transition-colors focus:outline-none cursor-pointer">
                                        Reply
                                    </button>
                                    
                                    @if($comment->replies->count() > 0)
                                        <span>·</span>
                                        <button type="button" @click="showReplies = !showReplies" class="hover:text-slate-700 transition-colors focus:outline-none cursor-pointer flex items-center gap-1">
                                            <i class='bx bx-message-rounded-dots'></i>
                                            <span x-text="showReplies ? 'Hide replies' : 'View ' + {{ $comment->replies->count() }} + ' replies'"></span>
                                        </button>
                                    @endif
                                    
                                    @if($comment->user_id === auth()->id())
                                        <span>·</span>
                                        <button type="button" @click="editing = !editing" class="hover:text-slate-700 transition-colors focus:outline-none cursor-pointer">
                                            Edit
                                        </button>
                                        <span>·</span>
                                        <button type="button" 
                                                @click="window.dispatchEvent(new CustomEvent('confirm-delete', { detail: { url: '{{ route('tasks.comments.destroy', $comment) }}', type: 'comment' } }))"
                                                class="text-red-500 hover:text-red-700 transition-colors focus:outline-none cursor-pointer">
                                            Delete
                                        </button>
                                    @endif
                                    @if($comment->attachment_path)
                                        <span>·</span>
                                        <form method="POST" action="{{ route('tasks.comments.pin', $comment) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="{{ $comment->is_pinned ? 'text-yellow-500 hover:text-slate-400' : 'hover:text-yellow-500 text-slate-400' }} transition-colors focus:outline-none cursor-pointer flex items-center gap-0.5">
                                                <i class='bx {{ $comment->is_pinned ? "bxs-pin" : "bx-pin" }} text-sm'></i>
                                                {{ $comment->is_pinned ? 'Unpin' : 'Pin' }}
                                            </button>
                                        </form>
                                    @endif
                                    <span>·</span>
                                    <span class="text-slate-400 font-normal">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>

                                {{-- Nested Replies Area (Hidden until clicked Reply) --}}
                                <div x-show="showReplies" x-cloak class="mt-3 space-y-3 pl-2 border-l border-slate-100">
                                    {{-- Replies Stream --}}
                                    @foreach($comment->replies as $reply)
                                        <div class="flex gap-2.5" x-data="{ replyEditing: false }">
                                            <x-avatar :user="$reply->user" size="w-7 h-7" textSize="text-[9px]" />
                                            <div class="flex-1 flex flex-col gap-0.5 min-w-0">
                                                
                                                <div x-show="!replyEditing">
                                                    {{-- Reply Bubble --}}
                                                    <div class="bg-slate-100 rounded-xl px-3 py-2 w-fit max-w-full">
                                                        <div class="font-extrabold text-[11px] text-slate-800 mb-0.5 flex items-center gap-1.5 flex-wrap">
                                                            {{ $reply->user->first_name }} {{ $reply->user->last_name }}
                                                            @php
                                                                $rRole = $commentAuthorRoles[$reply->user_id] ?? null;
                                                                $rWsRole = $rRole['workspace_role'] ?? null;
                                                                $rSpRole = $rRole['space_role'] ?? null;
                                                                $rBadge = match(true) {
                                                                    $rWsRole === 'owner' => ['label' => 'Owner', 'class' => 'bg-indigo-100 text-indigo-700'],
                                                                    $rSpRole === 'space_admin' => ['label' => 'Space Admin', 'class' => 'bg-purple-100 text-purple-700'],
                                                                    $rWsRole === 'space_admin' => ['label' => 'Space Admin', 'class' => 'bg-purple-100 text-purple-700'],
                                                                    default => ['label' => 'Member', 'class' => 'bg-slate-200 text-slate-600'],
                                                                };
                                                            @endphp
                                                            <span class="text-[8px] font-black px-1.5 py-0.5 rounded {{ $rBadge['class'] }} uppercase tracking-wide">{{ $rBadge['label'] }}</span>
                                                        </div>
                                                        <div class="text-xs font-medium text-slate-700 leading-relaxed break-words">
                                                            {!! $reply->content !!}
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Edit Reply Form --}}
                                                <div x-show="replyEditing" x-cloak class="w-full max-w-xl mt-1">
                                                    <form method="POST" action="{{ route('tasks.comments.update', $reply) }}" enctype="multipart/form-data" class="space-y-1.5"
                                                          @submit.prevent="
                                                              const text = $el.querySelector('textarea[name=content]').value.trim();
                                                              const fileInput = $el.querySelector('input[type=file]');
                                                              const hasFile = (fileInput && fileInput.files.length > 0) || (document.getElementById('edit-reply-file-name-{{ $reply->id }}') && document.getElementById('edit-reply-file-name-{{ $reply->id }}').innerText.trim() !== '');
                                                              if (!text) {
                                                                  if (hasFile) {
                                                                      window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Edit reply', message: 'Please add a comment before commenting the attachment.' } }));
                                                                  } else {
                                                                      window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Edit reply', message: 'Please enter a comment.' } }));
                                                                  }
                                                                  return;
                                                              }
                                                              $el.submit();
                                                          ">
                                                        @csrf @method('PATCH')
                                                        <div class="bg-white rounded-lg border border-slate-200 overflow-hidden flex flex-col shadow-sm">
                                                            <textarea name="content" class="w-full bg-white text-slate-800 p-2 text-xs focus:outline-none min-h-[60px] border-0">{{ strip_tags($reply->content) }}</textarea>
                                                            
                                                            @if($reply->attachment_path)
                                                            <div x-data="{ removed: false }" x-show="!removed" class="mx-2.5 my-1.5 bg-slate-50 border border-slate-200 rounded-lg px-2 py-0.5 text-[11px] font-bold text-slate-700 flex items-center gap-1.5 w-fit">
                                                                <i class='bx bx-file text-slate-400 text-xs'></i>
                                                                <span class="truncate max-w-[140px]">{{ $reply->attachment_name }}</span>
                                                                <button type="button" @click="removed = true; $refs.deleteReplyInput.value = '1'" class="text-red-500 hover:text-red-700 transition-colors cursor-pointer" title="Delete Attachment">
                                                                    <i class='bx bx-trash text-[11px]'></i>
                                                                </button>
                                                                <input type="hidden" name="delete_attachment" x-ref="deleteReplyInput" value="0">
                                                            </div>
                                                            @endif

                                                            <div class="bg-slate-50 border-t border-slate-200 px-2 py-1.5 flex items-center justify-between">
                                                                <div class="flex items-center gap-1.5 text-slate-500">
                                                                    <input type="file" name="attachment" id="edit-reply-file-{{ $reply->id }}" class="hidden" onchange="document.getElementById('edit-reply-file-name-{{ $reply->id }}').innerText = this.files[0] ? this.files[0].name : ''">
                                                                    <button type="button" onclick="document.getElementById('edit-reply-file-{{ $reply->id }}').click()" class="text-slate-500 hover:text-slate-700 transition-colors cursor-pointer flex items-center justify-center p-1 rounded hover:bg-slate-100" title="Upload File">
                                                                        <i class='bx bx-paperclip text-xs'></i>
                                                                    </button>
                                                                    <span id="edit-reply-file-name-{{ $reply->id }}" class="text-[9px] text-slate-500 truncate max-w-[80px]"></span>
                                                                </div>
                                                                <div class="flex items-center gap-1">
                                                                    <button type="button" @click="replyEditing = false" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[9px] font-bold transition-colors">Cancel</button>
                                                                    <button type="submit" class="px-2 py-0.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-[9px] font-bold transition-colors">Save</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                                {{-- Reply Attachment --}}
                                                @if($reply->attachment_path)
                                                    @php
                                                        $replyExt = strtolower(pathinfo($reply->attachment_path, PATHINFO_EXTENSION));
                                                        $replyIsImage = in_array($replyExt, ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp']);
                                                    @endphp
                                                    <div class="mt-1.5 px-0.5">
                                                        @if($replyIsImage)
                                                            <div class="group relative w-fit max-w-[200px] rounded-lg overflow-hidden border border-slate-200 shadow-sm bg-slate-50">
                                                                <img src="{{ $reply->attachment_path }}" class="max-h-32 object-cover" alt="Attachment">
                                                                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                                                    <a href="#" @click.prevent="$dispatch('open-preview', { url: '{{ $reply->attachment_path }}', name: '{{ addslashes($reply->attachment_name) }}', isImage: true })"
                                                                       class="p-1.5 bg-white rounded-full text-slate-800 hover:text-blue-600 transition-colors shadow-sm" title="Preview">
                                                                        <i class='bx bx-show text-sm'></i>
                                                                    </a>
                                                                    <a href="{{ $reply->attachment_path }}" download class="p-1.5 bg-white rounded-full text-slate-800 hover:text-blue-600 transition-colors shadow-sm" title="Download">
                                                                        <i class='bx bx-download text-sm'></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="inline-flex items-center gap-1 px-2 py-1 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 text-[10px] font-bold shadow-sm w-fit">
                                                                <a href="#" @click.prevent="$dispatch('open-preview', { url: '{{ $reply->attachment_path }}', name: '{{ addslashes($reply->attachment_name) }}', isImage: false })"
                                                                   class="flex items-center gap-1 hover:text-blue-600 transition-colors" title="Preview">
                                                                    <i class='bx bx-file text-sm text-slate-400'></i>
                                                                    <span class="truncate max-w-[130px]">{{ $reply->attachment_name }}</span>
                                                                    <i class='bx bx-show text-[10px] text-slate-400'></i>
                                                                </a>
                                                                <span class="text-slate-300 mx-0.5">|</span>
                                                                <a href="{{ $reply->attachment_path }}" download class="text-slate-400 hover:text-blue-600 transition-colors flex items-center" title="Download">
                                                                    <i class='bx bx-download text-[10px]'></i>
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif

                                                {{-- Action Row for Reply --}}
                                                <div class="flex items-center gap-2.5 text-[10px] font-bold text-slate-500 px-1.5 mt-0.5 select-none">
                                                    @if($reply->user_id === auth()->id())
                                                        <button type="button" @click="replyEditing = !replyEditing" class="hover:text-slate-700 transition-colors">Edit</button>
                                                        <span>·</span>
                                                        <button type="button" 
                                                                @click="window.dispatchEvent(new CustomEvent('confirm-delete', { detail: { url: '{{ route('tasks.comments.destroy', $reply) }}', type: 'reply' } }))"
                                                                class="text-red-400 hover:text-red-600 transition-colors cursor-pointer">
                                                            Delete
                                                        </button>
                                                        <span>·</span>
                                                    @endif
                                                    <span class="text-slate-400 font-normal">{{ $reply->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Reply Box --}}
                                    @if($canInteract)
                                    <div class="flex gap-2.5 pt-2" x-data="{ replyContent: '', replyFileSelected: '' }">
                                        <x-avatar :user="auth()->user()" size="w-7 h-7" textSize="text-[9px]" />
                                        <form method="POST" action="{{ route('tasks.comments.store', $task) }}" enctype="multipart/form-data" class="flex-1 space-y-1.5"
                                              @submit.prevent="
                                                  const text = $el.querySelector('textarea[name=content]').value.trim();
                                                  const hasFile = replyFileSelected;
                                                  if (!text) {
                                                      if (hasFile) {
                                                          window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Write a reply', message: 'Please add a comment before commenting the attachment.' } }));
                                                      } else {
                                                          window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Write a reply', message: 'Please enter a comment.' } }));
                                                      }
                                                      return;
                                                  }
                                                  $el.submit();
                                              ">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                            
                                            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col shadow-sm">
                                                <textarea name="content" placeholder="Write a reply..." 
                                                          class="w-full bg-white text-slate-800 p-2.5 text-xs focus:outline-none min-h-[50px] border-0"></textarea>
                                                
                                                <div class="bg-slate-50 border-t border-slate-200 px-2.5 py-1.5 flex items-center justify-between">
                                                    <div class="flex items-center gap-2 text-slate-500">
                                                        <input type="file" name="attachment" id="reply-file-{{ $comment->id }}" class="hidden" 
                                                               @change="replyFileSelected = $event.target.files[0] ? $event.target.files[0].name : ''">
                                                        <button type="button" @click="document.getElementById('reply-file-{{ $comment->id }}').click()" 
                                                                class="text-slate-500 hover:text-slate-700 transition-colors cursor-pointer flex items-center justify-center p-1 rounded hover:bg-slate-100" 
                                                                title="Upload File">
                                                            <i class='bx bx-paperclip text-sm'></i>
                                                        </button>
                                                        <span x-text="replyFileSelected" class="text-[9px] text-slate-500 truncate max-w-[120px]"></span>
                                                    </div>
                                                    <button type="submit" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-bold transition-colors">
                                                        Reply
                                                    </button>
                                                 </div>
                                            </div>
                                        </form>
                                    </div>
                                    @endif

                                </div>

                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 font-medium py-2">No comments yet. Be the first to comment!</p>
                    @endforelse
                </div>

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
                                <x-avatar :user="$task->creator" size="w-5 h-5" textSize="text-[8px]" />
                                {{ $task->creator->first_name }} {{ $task->creator->last_name }}
                            @else —
                            @endif
                        </dd>
                    </div>
                    @if($task->start_date)
                    <div>
                        <dt class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Start Date</dt>
                        <dd class="text-sm font-bold text-slate-700 mt-1">{{ $task->start_date->format('M d, Y') }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Due Date</dt>
                        <dd class="text-sm font-bold mt-1 {{ $task->isOverdue() ? 'text-red-600' : 'text-slate-700' }}">
                            {{ $task->due_date?->format('M d, Y h:i A') ?? '—' }}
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
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5" x-data="{ assigneeModalOpen: false }">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-extrabold text-sm text-slate-700">Assignees</h3>
                    <button type="button" @click="assigneeModalOpen = true"
                            class="flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition-colors">
                        <i class='bx bx-user-plus text-sm'></i> Assign
                    </button>
                </div>

                @forelse($task->assignees as $assignee)
                <div class="flex items-center gap-2.5 mb-2.5 last:mb-0">
                    <x-avatar :user="$assignee" size="w-8 h-8" textSize="text-[10px]" />
                    <div>
                        <div class="text-sm font-bold text-slate-800">{{ $assignee->first_name }} {{ $assignee->last_name }}</div>
                        <div class="text-xs text-slate-400 font-medium">{{ $assignee->email }}</div>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-400 font-medium">No assignees yet.</p>
                @endforelse

                {{-- Assignee Modal --}}
                <template x-teleport="body">
                    <div x-show="assigneeModalOpen"
                         class="relative z-[150]"
                         role="dialog" aria-modal="true"
                         @keydown.escape.window="assigneeModalOpen = false"
                         x-cloak>
                        {{-- Backdrop --}}
                        <div x-show="assigneeModalOpen"
                             x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                             x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                             class="fixed inset-0 bg-slate-900/50"></div>

                        {{-- Panel --}}
                        <div class="fixed inset-0 z-[150] flex items-center justify-center p-4">
                            <div x-show="assigneeModalOpen"
                                 @click.away="assigneeModalOpen = false"
                                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                                 class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-200"
                                 x-data="{
                                     search: '',
                                     get filtered() {
                                         if (!this.search.trim()) return window._assigneeMembers;
                                         const q = this.search.toLowerCase();
                                         return window._assigneeMembers.filter(m =>
                                             (m.first_name + ' ' + m.last_name).toLowerCase().includes(q) ||
                                             m.email.toLowerCase().includes(q)
                                         );
                                     }
                                 }">
                                {{-- Header --}}
                                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 bg-slate-50/60">
                                    <h3 class="font-extrabold text-slate-800 text-base">Add Assignees</h3>
                                    <button type="button" @click="assigneeModalOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                                        <i class='bx bx-x text-2xl'></i>
                                    </button>
                                </div>

                                {{-- Search --}}
                                <div class="px-5 py-3 border-b border-slate-100">
                                    <div class="relative">
                                        <i class='bx bx-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                                        <input type="text" x-model="search" placeholder="Search people..."
                                               class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    </div>
                                </div>

                                {{-- Member list --}}
                                <form method="POST" action="{{ route('tasks.assignees', $task) }}">
                                    @csrf @method('PATCH')
                                    <div class="max-h-64 overflow-y-auto divide-y divide-slate-50 px-2 py-2">
                                        <template x-for="member in filtered" :key="member.id">
                                            <label class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-indigo-50 cursor-pointer transition-colors group">
                                                <input type="checkbox"
                                                       :name="'assignees[]'"
                                                       :value="member.id"
                                                       :checked="window._currentAssigneeIds.includes(member.id)"
                                                       class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                                <div x-html="member.avatar_html"></div>
                                                <div class="min-w-0">
                                                    <div class="text-sm font-bold text-slate-800 group-hover:text-indigo-700 transition-colors truncate" x-text="member.first_name + ' ' + member.last_name"></div>
                                                    <div class="text-xs text-slate-400 font-medium truncate" x-text="member.email"></div>
                                                </div>
                                            </label>
                                        </template>
                                        <template x-if="filtered.length === 0">
                                            <div class="py-8 text-center text-sm text-slate-400 font-medium">
                                                <i class='bx bx-search-alt text-2xl block mb-1 text-slate-300'></i>
                                                No people found.
                                            </div>
                                        </template>
                                    </div>
                                    <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/60 flex justify-end gap-3">
                                        <button type="button" @click="assigneeModalOpen = false"
                                                class="px-4 py-2 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors text-sm">Cancel</button>
                                        <button type="submit"
                                                class="px-5 py-2 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors text-sm flex items-center gap-1.5">
                                            <i class='bx bx-check text-base'></i> Save
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </template>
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

            {{-- ── Media & Files ──────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" x-data="{ activeTab: 'all' }">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center">
                            <i class='bx bx-file text-sm'></i>
                        </div>
                        <h3 class="font-extrabold text-sm text-slate-700">Media &amp; Files</h3>
                        <span class="text-[10px] font-black bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">{{ $allAttachments->count() }}</span>
                    </div>
                </div>

                {{-- Tabs --}}
                <div class="flex border-b border-slate-100">
                    <button type="button" @click="activeTab = 'all'"
                            :class="activeTab === 'all' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-indigo-50/50' : 'text-slate-500 hover:text-slate-700'"
                            class="flex-1 py-2.5 text-xs font-extrabold transition-colors">
                        All Files
                    </button>
                    <button type="button" @click="activeTab = 'media'"
                            :class="activeTab === 'media' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-indigo-50/50' : 'text-slate-500 hover:text-slate-700'"
                            class="flex-1 py-2.5 text-xs font-extrabold transition-colors">
                        Media
                    </button>
                    <button type="button" @click="activeTab = 'pinned'"
                            :class="activeTab === 'pinned' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-indigo-50/50' : 'text-slate-500 hover:text-slate-700'"
                            class="flex-1 py-2.5 text-xs font-extrabold transition-colors">
                        Pinned
                    </button>
                </div>

                <div class="p-4 max-h-72 overflow-y-auto">
                    @php
                        $imageExts = ['png','jpg','jpeg','gif','svg','webp'];
                        $mediaAttachments = $allAttachments->filter(fn($a) => in_array(strtolower(pathinfo($a->attachment_path, PATHINFO_EXTENSION)), $imageExts));
                    @endphp

                    {{-- All tab --}}
                    <div x-show="activeTab === 'all'">
                        @forelse($allAttachments as $att)
                            @php $ext = strtolower(pathinfo($att->attachment_path, PATHINFO_EXTENSION)); $isImg = in_array($ext, $imageExts); @endphp
                            <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group cursor-pointer mb-1 last:mb-0"
                                 @click="$dispatch('open-preview', { url: '{{ $att->attachment_path }}', name: '{{ addslashes($att->attachment_name) }}', isImage: {{ $isImg ? 'true' : 'false' }} })">
                                @if($isImg)
                                    <div class="w-10 h-10 rounded-lg overflow-hidden bg-slate-100 shrink-0 border border-slate-200">
                                        <img src="{{ $att->attachment_path }}" class="w-full h-full object-cover" alt="">
                                    </div>
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-400 flex items-center justify-center shrink-0 border border-indigo-100">
                                        <i class='bx bx-file text-xl'></i>
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-bold text-slate-700 truncate group-hover:text-indigo-600 transition-colors">{{ $att->attachment_name }}</div>
                                    <div class="text-[10px] text-slate-400 font-medium mt-0.5">{{ $att->user->first_name ?? '' }} · {{ $att->created_at->diffForHumans() }}</div>
                                </div>
                                <a href="{{ $att->attachment_path }}" download @click.stop class="text-slate-300 hover:text-indigo-500 transition-colors shrink-0">
                                    <i class='bx bx-download text-lg'></i>
                                </a>
                            </div>
                        @empty
                            <div class="py-8 text-center">
                                <i class='bx bx-folder-open text-3xl text-slate-200 block mb-2'></i>
                                <p class="text-xs text-slate-400 font-medium">No files yet.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Media tab --}}
                    <div x-show="activeTab === 'media'">
                        @if($mediaAttachments->count())
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($mediaAttachments as $att)
                                    <div class="rounded-xl overflow-hidden border border-slate-200 shadow-sm cursor-pointer group relative aspect-square bg-slate-100"
                                         @click="$dispatch('open-preview', { url: '{{ $att->attachment_path }}', name: '{{ addslashes($att->attachment_name) }}', isImage: true })">
                                        <img src="{{ $att->attachment_path }}" class="w-full h-full object-cover" alt="">
                                        <div class="absolute inset-0 bg-slate-900/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <i class='bx bx-show text-white text-xl'></i>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="py-8 text-center">
                                <i class='bx bx-image text-3xl text-slate-200 block mb-2'></i>
                                <p class="text-xs text-slate-400 font-medium">No images yet.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Pinned tab --}}
                    <div x-show="activeTab === 'pinned'">
                        @if($pinnedAttachments->count())
                            @foreach($pinnedAttachments as $att)
                                @php $ext2 = strtolower(pathinfo($att->attachment_path, PATHINFO_EXTENSION)); $isImg2 = in_array($ext2, $imageExts); @endphp
                                <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-yellow-50 border border-yellow-100 bg-yellow-50/50 transition-colors group cursor-pointer mb-2 last:mb-0"
                                     @click="$dispatch('open-preview', { url: '{{ $att->attachment_path }}', name: '{{ addslashes($att->attachment_name) }}', isImage: {{ $isImg2 ? 'true' : 'false' }} })">
                                    <div class="w-8 h-8 rounded-lg bg-yellow-100 text-yellow-600 flex items-center justify-center shrink-0">
                                        <i class='bx bx-pin text-base'></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-bold text-slate-700 truncate group-hover:text-yellow-700 transition-colors">{{ $att->attachment_name }}</div>
                                        <div class="text-[10px] text-slate-400 font-medium mt-0.5">{{ $att->user->first_name ?? '' }} · Pinned</div>
                                    </div>
                                    <a href="{{ $att->attachment_path }}" download @click.stop class="text-slate-300 hover:text-yellow-500 transition-colors shrink-0">
                                        <i class='bx bx-download text-lg'></i>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <div class="py-8 text-center">
                                <i class='bx bx-pin text-3xl text-slate-200 block mb-2'></i>
                                <p class="text-xs text-slate-400 font-medium">No pinned files yet.</p>
                                <p class="text-[10px] text-slate-300 mt-1">Click "Pin" below any comment with an attachment.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Task Log --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5" x-data="{ logModalOpen: false }">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                            <i class='bx bx-history text-sm'></i>
                        </div>
                        <h3 class="font-extrabold text-sm text-slate-700">Task Log</h3>
                    </div>
                    <button type="button" @click="logModalOpen = true"
                            class="flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 transition-colors">
                        View Logs
                    </button>
                </div>

                {{-- Task Log Modal --}}
                <template x-teleport="body">
                    <div x-show="logModalOpen"
                         class="relative z-[150]"
                         role="dialog" aria-modal="true"
                         @keydown.escape.window="logModalOpen = false"
                         x-cloak>
                        {{-- Backdrop --}}
                        <div x-show="logModalOpen"
                             x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                             x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                             class="fixed inset-0 bg-slate-900/50"></div>

                        {{-- Panel --}}
                        <div class="fixed inset-0 z-[150] flex items-center justify-center p-4">
                            <div x-show="logModalOpen"
                                 @click.away="logModalOpen = false"
                                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                                 class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-200 flex flex-col max-h-[80vh]">
                                
                                {{-- Header --}}
                                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 bg-slate-50/60 shrink-0">
                                    <h3 class="font-extrabold text-slate-800 text-base flex items-center gap-2">
                                        <i class='bx bx-history text-lg'></i> Task Logs
                                    </h3>
                                    <button type="button" @click="logModalOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                                        <i class='bx bx-x text-2xl'></i>
                                    </button>
                                </div>

                                {{-- Log list --}}
                                <div class="overflow-y-auto divide-y divide-slate-50 px-5 py-2">
                                    @forelse($task->logs as $log)
                                        <div class="py-4 flex gap-4">
                                            <div class="flex-shrink-0 mt-0.5">
                                                @if($log->user)
                                                    <x-avatar :user="$log->user" size="w-8 h-8" textSize="text-[10px]" />
                                                @else
                                                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                                        <i class='bx bx-bot'></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="text-sm">
                                                    <span class="font-bold text-slate-800">{{ $log->user ? $log->user->first_name . ' ' . $log->user->last_name : 'System' }}</span>
                                                    <span class="text-slate-600 ml-1">{{ $log->description }}</span>
                                                </div>
                                                <div class="text-xs text-slate-400 font-medium mt-1 flex items-center gap-1">
                                                    <i class='bx bx-time'></i> {{ $log->created_at->timezone('+08:00')->format('M d, Y \a\t h:i A') }}
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-8 flex flex-col items-center justify-center text-sm text-slate-400 font-medium">
                                            <i class='bx bx-history text-3xl mb-2 text-slate-300'></i>
                                            <span>No logs recorded yet.</span>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/60 flex justify-end shrink-0">
                                    <button type="button" @click="logModalOpen = false"
                                            class="px-4 py-2 rounded-xl font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition-colors text-sm">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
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

{{-- Global Alert/Validation Modal --}}
<div x-data="{ 
         alertOpen: false, 
         alertTitle: 'Write a comment',
         alertMessage: '' 
     }"
     x-show="alertOpen"
     x-on:open-alert.window="
         alertTitle = $event.detail.title || 'Write a comment';
         alertMessage = $event.detail.message; 
         alertOpen = true;
     "
     @keydown.escape.window="alertOpen = false"
     class="relative z-[160]" role="dialog" aria-modal="true" x-cloak>
    
    <!-- Backdrop -->
    <div x-show="alertOpen" 
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

    <!-- Panel -->
    <div class="fixed inset-0 z-[160] w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="alertOpen" @click.away="alertOpen = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm">
                
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class='bx bx-info-circle text-xl text-blue-600'></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title" x-text="alertTitle">Write a comment</h3>
                            <div class="mt-2">
                                <p class="text-sm font-medium text-slate-500" x-text="alertMessage"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button type="button" @click="alertOpen = false" class="inline-flex w-full justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-blue-700 sm:w-auto transition-colors cursor-pointer">OK</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Global Delete Confirmation Modal for Comments/Replies --}}
<div x-data="{ 
         deleteConfirmOpen: false, 
         deleteConfirmUrl: '', 
         deleteConfirmType: 'comment' 
     }"
     x-show="deleteConfirmOpen"
     x-on:confirm-delete.window="
         deleteConfirmUrl = $event.detail.url; 
         deleteConfirmType = $event.detail.type; 
         deleteConfirmOpen = true;
     "
     @keydown.escape.window="deleteConfirmOpen = false"
     class="relative z-[160]" role="dialog" aria-modal="true" x-cloak>
    
    <!-- Backdrop -->
    <div x-show="deleteConfirmOpen" 
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

    <!-- Panel -->
    <div class="fixed inset-0 z-[160] w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="deleteConfirmOpen" @click.away="deleteConfirmOpen = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm">
                
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class='bx bx-trash text-xl text-red-600'></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title" x-text="deleteConfirmType === 'reply' ? 'Delete Reply' : 'Delete Comment'">Delete Comment</h3>
                            <div class="mt-2">
                                <p class="text-sm font-medium text-slate-500" x-text="deleteConfirmType === 'reply' ? 'Are you sure you want to delete this reply permanently?' : 'Are you sure you want to delete this comment permanently?'"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <form id="delete-comment-form" method="POST" action="" class="w-full sm:w-auto sm:ml-3">
                        @csrf
                        @method('DELETE')
                        <button type="button" @click="document.getElementById('delete-comment-form').action = deleteConfirmUrl; document.getElementById('delete-comment-form').submit();" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:w-auto transition-colors cursor-pointer">Delete</button>
                    </form>
                    <button type="button" @click="deleteConfirmOpen = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors cursor-pointer">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $mappedMembers = $members->map(fn($m) => [
        'id' => $m->id, 
        'first_name' => $m->first_name, 
        'last_name' => $m->last_name, 
        'email' => $m->email,
        'avatar_html' => view('components.avatar', ['user' => $m, 'size' => 'w-8 h-8', 'textSize' => 'text-[10px]'])->render()
    ]);
@endphp
<script>
    // Data for assignee modal
    window._assigneeMembers = @json($mappedMembers);
    window._currentAssigneeIds = @json($task->assignees->pluck('id'));

    let quill;
    function initQuill() {
        if (typeof Quill === 'undefined') {
            setTimeout(initQuill, 50);
            return;
        }
        
        const container = document.querySelector('#editor-container');
        if (!container || container.classList.contains('ql-container')) {
            return;
        }
        
        quill = new Quill('#editor-container', {
            theme: 'snow',
            modules: {
                toolbar: '#toolbar-container'
            },
            placeholder: 'Write an update...'
        });
        
        // Enter to submit comment, Shift+Enter to newline
        quill.keyboard.addBinding({
            key: 'Enter',
            shiftKey: false
        }, function(range, context) {
            const text = quill.getText().trim();
            const html = quill.getSemanticHTML();
            const fileInput = document.querySelector('input[name="attachment"]');
            const hasFile = fileInput && fileInput.files.length > 0;
            
            if (!text && !html.includes('<img')) {
                if (hasFile) {
                    window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Write a comment', message: 'Please add a comment before commenting the attachment.' } }));
                } else {
                    window.dispatchEvent(new CustomEvent('open-alert', { detail: { title: 'Write a comment', message: 'Please enter a comment.' } }));
                }
                return false;
            }
            
            const contentInput = document.getElementById('comment-content-input');
            const form = document.getElementById('comment-form');
            if (contentInput && form) {
                contentInput.value = html;
                form.submit();
            }
            return false;
        });

        const editor = document.querySelector('.ql-editor');
        if (editor) {
            editor.classList.add('focus:outline-none');
        }
    }

    // Initialize immediately (works with PJAX)
    initQuill();

    function insertEmoji(emoji) {
        if (!quill) return;
        quill.focus();
        const range = quill.getSelection(true);
        if (range) {
            quill.insertText(range.index, emoji);
            quill.setSelection(range.index + emoji.length);
        } else {
            quill.insertText(quill.getLength() - 1, emoji);
        }
    }
</script>
@endsection
