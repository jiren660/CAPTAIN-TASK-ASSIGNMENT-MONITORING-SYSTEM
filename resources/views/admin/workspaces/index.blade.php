@extends('layouts.admin')

@section('title', 'Workspaces')
@section('header_title', 'Workspace Management')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Workspaces</h2>
            <p class="text-sm text-slate-500 font-medium mt-0.5">Provision and manage all tenant workspaces.</p>
        </div>
        <button onclick="document.getElementById('create-workspace-modal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow-sm shadow-indigo-600/20 transition-colors">
            <i class='bx bx-plus text-base'></i> New Workspace
        </button>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold flex items-center gap-3">
            <i class='bx bx-check-circle text-xl'></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 font-bold flex items-center gap-3">
            <i class='bx bx-error-circle text-xl'></i> {{ session('error') }}
        </div>
    @endif

    <!-- Search bar -->
    <div class="mb-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.workspaces.index') }}" class="flex flex-col sm:flex-row gap-3 flex-wrap"
              @submit.prevent="const url = new URL($el.action); url.search = new URLSearchParams(new FormData($el)).toString(); window.pjaxNavigate(url.toString())">
            <div class="relative flex-1 min-w-[250px]">
                <i class='bx bx-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, description, or join code..."
                       class="w-full pl-11 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-slate-50">
            </div>
            
            <select name="type" @change="$el.form.dispatchEvent(new Event('submit', { cancelable: true }))"
                    class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                <option value="">All Types</option>
                <option value="company" {{ request('type') === 'company' ? 'selected' : '' }}>Company</option>
                <option value="team" {{ request('type') === 'team' ? 'selected' : '' }}>Team</option>
                <option value="personal" {{ request('type') === 'personal' ? 'selected' : '' }}>Personal</option>
            </select>

            <select name="sort" @change="$el.form.dispatchEvent(new Event('submit', { cancelable: true }))"
                    class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                <option value="created_at" {{ request('sort') === 'created_at' || !request('sort') ? 'selected' : '' }}>Sort: Date Created</option>
                <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Sort: Name</option>
                <option value="type" {{ request('sort') === 'type' ? 'selected' : '' }}>Sort: Type</option>
            </select>
            
            <select name="dir" @change="$el.form.dispatchEvent(new Event('submit', { cancelable: true }))"
                    class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                <option value="desc" {{ request('dir') === 'desc' || !request('dir') ? 'selected' : '' }}>Desc</option>
                <option value="asc" {{ request('dir') === 'asc' ? 'selected' : '' }}>Asc</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-colors">Apply</button>
                @if(request()->except('page'))
                <a href="{{ route('admin.workspaces.index') }}"
                   @click.prevent="window.pjaxNavigate($el.href)"
                   class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors flex items-center gap-1">
                    <i class='bx bx-x'></i> Clear
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Workspaces Table -->
    <div x-data="{ showEdit: false, editId: null, editName: '', editType: '', editDescription: '', showDelete: false, deleteId: null, deleteName: '', deleteMembers: 0 }" class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        
        {{-- Admin Warning Banner --}}
        <div class="bg-amber-50 border-b border-amber-200 px-6 py-3 flex items-center gap-3">
            <i class='bx bx-error text-amber-500 text-lg shrink-0'></i>
            <p class="text-sm font-bold text-amber-700">
                <span class="font-black">System Admin Mode:</span> Changes made here are privileged overrides and will directly affect all workspace members and their data.
            </p>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="py-4 px-6 font-black text-xs uppercase tracking-widest text-slate-500">Workspace</th>
                    <th class="py-4 px-6 font-black text-xs uppercase tracking-widest text-slate-500">Type</th>
                    <th class="py-4 px-6 font-black text-xs uppercase tracking-widest text-slate-500">Owner</th>
                    <th class="py-4 px-6 font-black text-xs uppercase tracking-widest text-slate-500">Join Code</th>
                    <th class="py-4 px-6 font-black text-xs uppercase tracking-widest text-slate-500">Members</th>
                    <th class="py-4 px-6 font-black text-xs uppercase tracking-widest text-slate-500">Created</th>
                    <th class="py-4 px-6 font-black text-xs uppercase tracking-widest text-slate-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($workspaces as $workspace)
                    @php $owner = $workspace->users()->wherePivot('workspace_role', 'owner')->first(); @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                @if($workspace->logo)
                                    <img src="{{ asset('storage/' . $workspace->logo) }}" class="w-9 h-9 rounded-xl object-cover border border-slate-200 flex-shrink-0" alt="">
                                @else
                                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center text-sm font-black border border-indigo-100 flex-shrink-0">
                                        {{ strtoupper(substr($workspace->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="font-bold text-slate-900">{{ $workspace->name }}</div>
                                    @if($workspace->description)
                                        <div class="text-xs text-slate-400 font-medium mt-0.5 truncate max-w-[200px]">{{ $workspace->description }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            @php $typeColors = ['company' => 'bg-blue-100 text-blue-700', 'team' => 'bg-purple-100 text-purple-700', 'personal' => 'bg-slate-100 text-slate-600']; @endphp
                            <span class="px-2.5 py-1 rounded-lg text-xs font-black {{ $typeColors[$workspace->type] ?? 'bg-slate-100 text-slate-600' }} capitalize">{{ $workspace->type }}</span>
                        </td>
                        <td class="py-4 px-6">
                            @if($owner)
                                <div class="flex items-center gap-2">
                                    <x-avatar :user="$owner" size="w-8 h-8" />
                                    <span class="text-sm font-bold text-slate-800">{{ $owner->first_name }} {{ $owner->last_name }}</span>
                                </div>
                            @else
                                <span class="text-xs font-bold px-2 py-1 bg-amber-100 text-amber-700 rounded-lg">No Owner</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-mono font-bold text-sm text-indigo-700 tracking-wider">{{ $workspace->join_code ?? '—' }}</span>
                        </td>
                        <td class="py-4 px-6 text-sm font-bold text-slate-600">{{ $workspace->users()->count() }}</td>
                        <td class="py-4 px-6 text-sm font-bold text-slate-500">{{ $workspace->created_at->format('M d, Y') }}</td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <button @click="editId = {{ $workspace->id }}; editName = {{ json_encode($workspace->name) }}; editType = {{ json_encode($workspace->type) }}; editDescription = {{ json_encode($workspace->description ?? '') }}; showEdit = true"
                                        class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit Workspace">
                                    <i class='bx bx-edit text-base'></i>
                                </button>
                                <button @click="deleteId = {{ $workspace->id }}; deleteName = {{ json_encode($workspace->name) }}; deleteMembers = {{ $workspace->users()->count() }}; showDelete = true"
                                        class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete Workspace">
                                    <i class='bx bx-trash text-base'></i>
                                </button>
                                <a href="{{ route('admin.workspaces.view', $workspace) }}"
                                   class="p-2 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="View Workspace">
                                    <i class='bx bx-show text-base'></i>
                                </a>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 px-6 text-center text-slate-500 font-bold">No workspaces yet. Create one to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($workspaces->hasPages())
    <div class="mt-4 px-6 py-4 bg-white border border-slate-200 rounded-2xl shadow-sm flex items-center justify-between"
         @click="if($event.target.tagName === 'A' || $event.target.closest('a')) { $event.preventDefault(); window.pjaxNavigate($event.target.closest('a').href); }">
        <div class="text-sm text-slate-500 font-medium w-full">
            {{ $workspaces->links() }}
        </div>
    </div>
    @endif

    {{-- ─── ADMIN WARNING: EDIT MODAL ──────────────────── --}}
    <div x-show="showEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showEdit=false">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showEdit=false" x-show="showEdit" x-transition.opacity></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md z-10" x-show="showEdit" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
            {{-- Admin Warning Header --}}
            <div class="bg-amber-50 border-b border-amber-200 px-6 py-4 rounded-t-2xl flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 text-xl shrink-0"><i class='bx bx-shield-quarter'></i></div>
                <div>
                    <div class="font-black text-amber-800">System Admin Override</div>
                    <div class="text-xs font-bold text-amber-600">This action will affect the workspace and all its members.</div>
                </div>
            </div>
            <form method="POST" :action="`/admin/workspaces/${editId}`" class="p-6 space-y-4">
                @csrf @method('PATCH')
                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Workspace Name</label>
                    <input type="text" name="name" :value="editName" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-bold text-slate-800 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Type</label>
                    <select name="type" :value="editType" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700 outline-none">
                        <option value="company" :selected="editType === 'company'">Company</option>
                        <option value="team" :selected="editType === 'team'">Team</option>
                        <option value="personal" :selected="editType === 'personal'">Personal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Description</label>
                    <textarea name="description" rows="2" :value="editDescription" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-medium text-sm outline-none resize-none" x-text="editDescription"></textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" @click="showEdit=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                    <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-colors">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ─── ADMIN WARNING: DELETE MODAL ──────────────────── --}}
    <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showDelete=false">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showDelete=false" x-show="showDelete" x-transition.opacity></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 z-10 text-center" x-show="showDelete" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
            <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-red-500 text-3xl mx-auto mb-4"><i class='bx bx-trash'></i></div>
            <h3 class="text-lg font-black text-slate-900 mb-1">Delete Workspace?</h3>
            <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 mb-4 text-left">
                <p class="text-xs font-black text-amber-700 flex items-center gap-1.5 mb-1"><i class='bx bx-error'></i> System Admin Warning</p>
                <p class="text-xs font-bold text-amber-600">Deleting "<span x-text="deleteName" class="font-black"></span>" will permanently remove this workspace and all data for its <span x-text="deleteMembers" class="font-black"></span> member(s). This cannot be undone.</p>
            </div>
            <form method="POST" :action="`/admin/workspaces/${deleteId}`">
                @csrf @method('DELETE')
                <div class="flex gap-3">
                    <button type="button" @click="showDelete=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                    <button type="submit" class="flex-1 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition-colors">Delete Permanently</button>
                </div>
            </form>
        </div>
    </div>



    <!-- Create Workspace Modal -->
    <div id="create-workspace-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-extrabold text-lg text-slate-800">Create Workspace</h3>
                <button onclick="document.getElementById('create-workspace-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>
            <form action="{{ route('admin.workspaces.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Workspace Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-bold text-slate-800 outline-none transition-all" placeholder="e.g. Acme Corporation">
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Workspace Type</label>
                    <div class="flex gap-3">
                        @foreach(['company' => 'Company', 'team' => 'Team', 'personal' => 'Personal'] as $val => $label)
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="type" value="{{ $val }}" class="sr-only peer" {{ $val === 'company' ? 'checked' : '' }}>
                            <div class="py-2.5 text-center rounded-xl border-2 border-slate-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 hover:border-indigo-300 transition-all text-sm font-bold text-slate-600">{{ $label }}</div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Description <span class="text-slate-400 font-normal">(optional)</span></label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all resize-none" placeholder="What is this workspace for?"></textarea>
                </div>

                <!-- Owner search -->
                <div>
                    <label class="block text-sm font-black text-slate-700 mb-1.5">Assign Owner</label>
                    <div class="relative">
                        <input type="text" id="admin-owner-search" autocomplete="off"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all"
                            placeholder="Search by name or email...">
                        <i class='bx bx-search-alt absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                        <div id="admin-owner-results" class="hidden absolute z-20 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg overflow-hidden max-h-48 overflow-y-auto"></div>
                    </div>
                    <input type="hidden" name="owner_id" id="admin-owner-id">
                    <div id="admin-owner-selected" class="hidden mt-2 flex items-center gap-2 px-3 py-2 bg-indigo-50 border border-indigo-200 rounded-xl">
                        <div id="admin-owner-avatar-container"></div>
                        <span id="admin-owner-name" class="text-sm font-bold text-indigo-800 flex-1"></span>
                        <button type="button" onclick="clearOwner()" class="text-indigo-400 hover:text-indigo-700"><i class='bx bx-x'></i></button>
                    </div>
                    @error('owner_id') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('create-workspace-modal').classList.add('hidden')"
                        class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl font-bold bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition-colors">Create Workspace</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    const ownerSearch = document.getElementById('admin-owner-search');
    const ownerResults = document.getElementById('admin-owner-results');
    const ownerIdInput = document.getElementById('admin-owner-id');
    const ownerSelected = document.getElementById('admin-owner-selected');
    const ownerName = document.getElementById('admin-owner-name');
    const ownerAvatar = document.getElementById('admin-owner-avatar');
    let searchTimer;

    ownerSearch.addEventListener('input', function() {
        clearTimeout(searchTimer);
        const q = this.value.trim();
        if (q.length < 2) { ownerResults.classList.add('hidden'); return; }

        searchTimer = setTimeout(async () => {
            const res = await fetch(`{{ route('admin.users.search') }}?q=${encodeURIComponent(q)}`);
            const users = await res.json();
            ownerResults.innerHTML = '';

            if (users.length === 0) {
                ownerResults.innerHTML = '<div class="px-4 py-3 text-sm text-slate-400 font-medium">No users found.</div>';
            } else {
                users.forEach(user => {
                    const avatarUrl = user.profile_picture ? `/storage/${user.profile_picture}` : '';
                    const initials = (user.first_name[0] + user.last_name[0]).toUpperCase();
                    let avatarHtml = '';
                    if (avatarUrl) {
                        avatarHtml = `<img src="${avatarUrl}" class="w-7 h-7 rounded-full object-cover">`;
                    } else {
                        avatarHtml = `<div class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-[10px] font-bold">${initials}</div>`;
                    }

                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'w-full text-left flex items-center gap-3 px-4 py-3 hover:bg-indigo-50 transition-colors';
                    item.innerHTML = `${avatarHtml}<div><div class="font-bold text-sm text-slate-900">${user.first_name} ${user.last_name}</div><div class="text-xs text-slate-400 font-medium">${user.email}</div></div>`;
                    item.addEventListener('click', () => {
                        ownerIdInput.value = user.id;
                        ownerName.textContent = user.first_name + ' ' + user.last_name;
                        let selectedAvatarHtml = avatarUrl ? `<img src="${avatarUrl}" class="w-6 h-6 rounded-full object-cover">` : `<div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-[9px] font-bold">${initials}</div>`;
                        document.getElementById('admin-owner-avatar-container').innerHTML = selectedAvatarHtml;
                        ownerSelected.classList.remove('hidden');
                        ownerSearch.value = '';
                        ownerResults.classList.add('hidden');
                    });
                    ownerResults.appendChild(item);
                });
            }
            ownerResults.classList.remove('hidden');
        }, 300);
    });

    document.addEventListener('click', (e) => {
        if (!ownerSearch.contains(e.target) && !ownerResults.contains(e.target)) {
            ownerResults.classList.add('hidden');
        }
    });

    function clearOwner() {
        ownerIdInput.value = '';
        ownerSelected.classList.add('hidden');
    }
    </script>

@push('scripts')
<script>
function wsAdminManager() {
    return {
        showEdit: false, editId: null, editName: '', editType: '', editDescription: '',
        showDelete: false, deleteId: null, deleteName: '', deleteMembers: 0,

        openEdit(id, name, type, description) {
            this.editId = id; this.editName = name; this.editType = type; this.editDescription = description;
            this.showEdit = true;
        },
        openDelete(id, name, members) {
            this.deleteId = id; this.deleteName = name; this.deleteMembers = members;
            this.showDelete = true;
        },
    };
}
</script>
@endpush
@endsection
