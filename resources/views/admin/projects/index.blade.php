@extends('layouts.admin')
@section('title', 'Project Management')
@section('header_title', 'Project Management')

@section('content')
<div x-data="{ showEdit: false, editId: '', editName: '', editStatus: '', showDelete: false, deleteId: '', deleteName: '' }">

{{-- Admin Warning Banner --}}
<div class="bg-amber-50 border border-amber-200 rounded-2xl px-5 py-3.5 mb-5 flex items-center gap-3">
    <i class='bx bx-shield-quarter text-amber-500 text-xl shrink-0'></i>
    <p class="text-sm font-bold text-amber-700">
        <span class="font-black">System Admin Mode:</span> Editing or deleting records here are privileged overrides that will directly impact the workspace and its users.
    </p>
</div>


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

            <div x-data="{ 
                wsOpen: false, 
                wsSearch: '', 
                selectedWs: '{{ request('workspace') }}',
                get activeWsName() {
                    if (!this.selectedWs) return 'All Workspaces';
                    let el = this.$refs['ws_' + this.selectedWs];
                    return el ? el.innerText.trim() : 'All Workspaces';
                }
            }" 
            class="relative min-w-[200px]" @click.away="wsOpen = false">
                <input type="hidden" name="workspace" :value="selectedWs">
                
                <button type="button" @click="wsOpen = !wsOpen" 
                        class="w-full flex items-center justify-between px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition-colors shadow-sm">
                    <span x-text="activeWsName" class="truncate"></span>
                    <i class='bx bx-chevron-down text-slate-400 text-lg transition-transform' :class="{'rotate-180': wsOpen}"></i>
                </button>

                <div x-show="wsOpen" x-cloak
                     x-transition.opacity.duration.200ms
                     class="absolute left-0 z-50 w-full sm:w-[350px] mt-2 bg-white border border-slate-200 rounded-xl shadow-xl overflow-hidden flex flex-col max-h-80">
                    <div class="p-2 border-b border-slate-100 bg-slate-50">
                        <div class="relative">
                            <i class='bx bx-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400'></i>
                            <input type="text" x-model="wsSearch" placeholder="Search workspaces..."
                                   class="w-full pl-9 pr-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400 transition-colors">
                        </div>
                    </div>
                    <div class="overflow-y-auto flex-1 p-1">
                        <button type="button" 
                                @click="selectedWs = ''; wsOpen = false; $nextTick(() => { document.getElementById('filterForm').dispatchEvent(new Event('submit', { cancelable: true })) })"
                                class="w-full text-left px-3 py-2.5 rounded-lg text-sm font-bold transition-colors"
                                :class="selectedWs === '' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50'">
                            All Workspaces
                        </button>
                        @foreach($workspaces as $workspace)
                            <button type="button"
                                    x-ref="ws_{{ $workspace->id }}"
                                    x-show="wsSearch === '' || '{{ strtolower(addslashes($workspace->name)) }}'.includes(wsSearch.toLowerCase())"
                                    @click="selectedWs = '{{ $workspace->id }}'; wsOpen = false; $nextTick(() => { document.getElementById('filterForm').dispatchEvent(new Event('submit', { cancelable: true })) })"
                                    class="w-full text-left px-3 py-2.5 rounded-lg text-sm font-bold transition-colors"
                                    :class="selectedWs === '{{ $workspace->id }}' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50'">
                                {{ $workspace->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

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
                                <div class="text-xs text-slate-400 font-medium truncate max-w-[200px]">{{ $project->description ? strip_tags($project->description) : 'No description' }}</div>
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
                            <button @click="editId = '{{ $project->getRouteKey() }}'; editName = {{ json_encode($project->name) }}; editStatus = '{{ $project->status }}'; showEdit = true"
                                    class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit Project">
                                <i class='bx bx-edit text-base'></i>
                            </button>
                            <button @click="deleteId = '{{ $project->getRouteKey() }}'; deleteName = {{ json_encode($project->name) }}; showDelete = true"
                                    class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete Project">
                                <i class='bx bx-trash text-base'></i>
                            </button>
                            <a href="{{ route('admin.projects.view', $project) }}"
                               class="p-2 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="View Project">
                                <i class='bx bx-show text-base'></i>
                            </a>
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

{{-- ─── ADMIN EDIT MODAL ──────────────────────────────────── --}}
<div x-show="showEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showEdit=false">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showEdit=false" x-show="showEdit" x-transition.opacity></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md z-10" x-show="showEdit" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
        <div class="bg-amber-50 border-b border-amber-200 px-6 py-4 rounded-t-2xl flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 text-xl shrink-0"><i class='bx bx-shield-quarter'></i></div>
            <div>
                <div class="font-black text-amber-800">System Admin Override</div>
                <div class="text-xs font-bold text-amber-600">This change will be visible to all members of the workspace.</div>
            </div>
        </div>
        <form method="POST" :action="`/admin/projects/${editId}`" class="p-6 space-y-4">
            @csrf @method('PATCH')
            <div>
                <label class="block text-sm font-black text-slate-700 mb-1.5">Project Name</label>
                <input type="text" name="name" :value="editName" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-bold text-slate-800 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-black text-slate-700 mb-1.5">Status</label>
                <select name="status" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700 outline-none">
                    <option value="active" :selected="editStatus === 'active'">Active</option>
                    <option value="completed" :selected="editStatus === 'completed'">Completed</option>
                    <option value="on_hold" :selected="editStatus === 'on_hold'">On Hold</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showEdit=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-colors">Save Changes</button>
            </div>
        </form>
    </div>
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
        <form method="POST" :action="`/admin/projects/${deleteId}`">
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
        showEdit: false,
        editId: '', editName: '', editStatus: '',

        openDelete(id, name) {
            this.deleteAction = `/admin/projects/${id}`;
            this.deleteName   = name;
            this.showDelete   = true;
        },
        openEdit(id, name, status) {
            this.editId     = id;
            this.editName   = name;
            this.editStatus = status;
            this.showEdit   = true;
        },
    };
}
</script>
@endpush

@endsection
