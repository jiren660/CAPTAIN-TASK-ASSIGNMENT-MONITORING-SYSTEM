@extends('layouts.admin')
@section('title', 'Project Management')
@section('header_title', 'Project Management')

@section('content')
<div x-data="projectManager()">

{{-- Flash Success --}}
@if(session('success'))
<div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,4000)"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
     x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
     class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold rounded-2xl text-sm shadow-xl shadow-emerald-900/10 max-w-md w-full sm:w-auto">
    <i class='bx bx-check-circle text-xl text-emerald-500'></i>
    <span>{{ session('success') }}</span>
    <button @click="show=false" class="ml-auto pl-4 text-emerald-400 hover:text-emerald-600 transition-colors"><i class='bx bx-x text-xl'></i></button>
</div>
@endif

{{-- Header row --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-black text-slate-900 tracking-tight">All Projects</h2>
        <p class="text-sm text-slate-500 font-medium mt-0.5">Manage and oversee all projects across workspaces.</p>
    </div>
</div>

{{-- Stats cards --}}
<div class="flex flex-col lg:flex-row gap-4 mb-6">
    <div class="flex-1 rounded-2xl border bg-white border-slate-200 p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-all">
        <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center text-xl flex-shrink-0">
            <i class='bx bx-briefcase'></i>
        </div>
        <div>
            <div class="text-2xl font-black text-slate-800">{{ $counts['total'] }}</div>
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wide">Total</div>
        </div>
    </div>
    <div class="flex-1 rounded-2xl border bg-white border-slate-200 p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-all">
        <div class="w-11 h-11 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl flex-shrink-0">
            <i class='bx bx-play-circle'></i>
        </div>
        <div>
            <div class="text-2xl font-black text-slate-800">{{ $counts['active'] }}</div>
            <div class="text-xs font-bold text-indigo-500 uppercase tracking-wide">Active</div>
        </div>
    </div>
    <div class="flex-1 rounded-2xl border bg-white border-slate-200 p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-all">
        <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
            <i class='bx bx-check-circle'></i>
        </div>
        <div>
            <div class="text-2xl font-black text-slate-800">{{ $counts['completed'] }}</div>
            <div class="text-xs font-bold text-emerald-500 uppercase tracking-wide">Completed</div>
        </div>
    </div>
    <div class="flex-1 rounded-2xl border bg-white border-slate-200 p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-all">
        <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl flex-shrink-0">
            <i class='bx bx-pause-circle'></i>
        </div>
        <div>
            <div class="text-2xl font-black text-slate-800">{{ $counts['on_hold'] }}</div>
            <div class="text-xs font-bold text-amber-500 uppercase tracking-wide">On Hold</div>
        </div>
    </div>
</div>

{{-- Search + Sort bar --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm mb-0">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col lg:flex-row gap-3">
        <form method="GET" action="{{ route('admin.projects.index') }}" class="flex flex-1 gap-3 flex-wrap" id="filterForm"
              @submit.prevent="const url = new URL($el.action); url.search = new URLSearchParams(new FormData($el)).toString(); window.pjaxNavigate(url.toString())">
            
            <div class="relative flex-1 min-w-[200px]">
                <i class='bx bx-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search projects…"
                       class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-slate-50">
            </div>

            <select name="workspace" @change="$el.form.dispatchEvent(new Event('submit', { cancelable: true }))"
                    class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer min-w-[150px]">
                <option value="">All Workspaces</option>
                @foreach($workspaces as $workspace)
                    <option value="{{ $workspace->id }}" {{ request('workspace') == $workspace->id ? 'selected' : '' }}>{{ $workspace->name }}</option>
                @endforeach
            </select>

            <select name="status" @change="$el.form.dispatchEvent(new Event('submit', { cancelable: true }))"
                    class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="on_hold" {{ request('status') === 'on_hold' ? 'selected' : '' }}>On Hold</option>
            </select>

            <select name="sort" @change="$el.form.dispatchEvent(new Event('submit', { cancelable: true }))"
                    class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                <option value="created_at" {{ request('sort') === 'created_at' || !request('sort') ? 'selected' : '' }}>Sort: Date Created</option>
                <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Sort: Name</option>
                <option value="due_date" {{ request('sort') === 'due_date' ? 'selected' : '' }}>Sort: Due Date</option>
            </select>
            
            <select name="dir" @change="$el.form.dispatchEvent(new Event('submit', { cancelable: true }))"
                    class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                <option value="desc" {{ request('dir') === 'desc' || !request('dir') ? 'selected' : '' }}>Desc</option>
                <option value="asc" {{ request('dir') === 'asc' ? 'selected' : '' }}>Asc</option>
            </select>

            <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-colors">Apply</button>
            
            @if(request()->except('page'))
            <a href="{{ route('admin.projects.index') }}"
               @click.prevent="window.pjaxNavigate($el.href)"
               class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors flex items-center gap-1">
                <i class='bx bx-x'></i> Clear
            </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        @if($projects->count())
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-100">
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider">Project</th>
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider hidden lg:table-cell">Workspace</th>
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider hidden md:table-cell">Tasks</th>
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider hidden lg:table-cell">Created By</th>
                    <th class="text-right px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($projects as $project)
                <tr class="hover:bg-slate-50/60 transition-colors group">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            @if($project->thumbnail)
                                <img src="{{ asset('storage/'.$project->thumbnail) }}" class="w-9 h-9 rounded-xl object-cover border border-slate-200" alt="">
                            @else
                                <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200 flex-shrink-0">
                                    <i class='bx bx-image-alt text-lg'></i>
                                </div>
                            @endif
                            <div>
                                <div class="font-bold text-slate-900 leading-tight">{{ $project->name }}</div>
                                <div class="text-xs text-slate-400 font-medium truncate max-w-[200px]">{{ $project->description ?: 'No description' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        @if($project->workspace)
                            <div class="flex items-center gap-2">
                                @if($project->workspace->logo)
                                    <img src="{{ asset('storage/' . $project->workspace->logo) }}" class="w-5 h-5 rounded object-cover">
                                @else
                                    <div class="w-5 h-5 rounded bg-indigo-100 text-indigo-700 flex items-center justify-center text-[10px] font-bold">
                                        {{ substr($project->workspace->name, 0, 1) }}
                                    </div>
                                @endif
                                <span class="text-slate-700 font-bold">{{ $project->workspace->name }}</span>
                            </div>
                            @if($project->space)
                                <div class="text-xs text-slate-500 font-medium mt-0.5 ml-7">in {{ $project->space->name }}</div>
                            @endif
                        @else
                            <span class="text-slate-400 italic">No workspace</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 hidden md:table-cell">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">
                            <i class='bx bx-task'></i> {{ $project->tasks_count }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        @php
                            $badge = match($project->status) {
                                'active'    => 'bg-indigo-100 text-indigo-700',
                                'completed' => 'bg-emerald-100 text-emerald-700',
                                'on_hold'   => 'bg-amber-100 text-amber-700',
                                default     => 'bg-slate-100 text-slate-600',
                            };
                            $badgeColor = match($project->status) {
                                'active'    => 'bg-indigo-500',
                                'completed' => 'bg-emerald-500',
                                'on_hold'   => 'bg-amber-500',
                                default     => 'bg-slate-500',
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold {{ $badge }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $badgeColor }}"></span>
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                        @if($project->approval_status === 'pending')
                            <span class="ml-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 text-amber-600 text-[10px] font-bold border border-amber-200" title="Pending Approval">
                                <i class='bx bx-time-five'></i>
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        @if($project->creator)
                            <div class="flex items-center gap-2">
                                @if($project->creator->profile_picture)
                                    <img src="{{ asset('storage/'.$project->creator->profile_picture) }}" class="w-6 h-6 rounded-full object-cover">
                                @else
                                    <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600">
                                        {{ $project->creator->initials }}
                                    </div>
                                @endif
                                <span class="text-sm font-medium text-slate-700">{{ $project->creator->full_name }}</span>
                            </div>
                        @else
                            <span class="text-slate-400 italic">Unknown</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <button @click="openDelete('{{ $project->getRouteKey() }}', '{{ addslashes($project->name) }}')"
                                    class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete Project">
                                <i class='bx bx-trash text-base'></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="py-20 flex flex-col items-center text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center text-3xl text-slate-300 mb-4">
                <i class='bx bx-briefcase'></i>
            </div>
            <div class="font-bold text-slate-500">No projects found</div>
            @if(request()->except('page'))
            <div class="text-sm text-slate-400 mt-1">Try adjusting your filters.</div>
            @endif
        </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if($projects->hasPages())
    <div class="px-5 py-4 border-t border-slate-100 flex items-center justify-between"
         @click="if($event.target.tagName === 'A' || $event.target.closest('a')) { $event.preventDefault(); window.pjaxNavigate($event.target.closest('a').href); }">
        <div class="text-sm text-slate-500 font-medium w-full">
            {{ $projects->links() }}
        </div>
    </div>
    @endif
</div>

{{-- ─── DELETE MODAL ──────────────────────────────────── --}}
<div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4"
     @keydown.escape.window="showDelete=false">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showDelete=false"
         x-show="showDelete" x-transition.opacity></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 z-10 text-center"
         x-show="showDelete"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-4">
        <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-red-500 text-3xl mx-auto mb-4">
            <i class='bx bx-trash'></i>
        </div>
        <h3 class="text-lg font-black text-slate-900 mb-1">Delete Project?</h3>
        <p class="text-sm text-slate-500 mb-6">
            You are about to permanently delete <strong x-text="deleteName" class="text-slate-800"></strong>. This will also remove all tasks inside this project. This cannot be undone.
        </p>
        <form method="POST" :action="deleteAction">
            @csrf @method('DELETE')
            <div class="flex gap-3">
                <button type="button" @click="showDelete=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition-colors">Delete Permanently</button>
            </div>
        </form>
    </div>
</div>

</div>{{-- end x-data --}}

@push('scripts')
<script>
function projectManager() {
    return {
        showDelete: false,
        deleteAction: '', deleteName: '',

        openDelete(id, name) {
            this.deleteAction = `/admin/projects/${id}`;
            this.deleteName   = name;
            this.showDelete   = true;
        },
    };
}
</script>
@endpush

@endsection
