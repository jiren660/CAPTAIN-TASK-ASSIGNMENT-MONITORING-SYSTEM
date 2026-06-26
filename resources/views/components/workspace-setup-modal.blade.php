<div x-data="{ open: false }"
     x-on:open-workspace-setup-modal.window="open = true"
     @keydown.escape.window="open = false"
     class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity pointer-events-auto"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0" x-show="open" x-cloak>
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl pointer-events-auto flex flex-col max-h-[90vh]">
                
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 shrink-0">
                    <h3 class="font-extrabold text-lg text-slate-800">Add Workspace</h3>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>
                
                <div class="p-6 overflow-y-auto">
            <!-- Tab switcher -->
            <div class="flex bg-white border border-slate-200 rounded-2xl p-1 shadow-sm mb-6 shrink-0">
                <button id="modal-tab-create" onclick="switchModalTab('create')"
                    class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-bold transition-all bg-indigo-600 text-white shadow-sm">
                    <i class='bx bx-plus-circle text-lg'></i> Create a Workspace
                </button>
                <button id="modal-tab-join" onclick="switchModalTab('join')"
                    class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-bold transition-all text-slate-500 hover:text-slate-800">
                    <i class='bx bx-door-open text-lg'></i> Join a Workspace
                </button>
            </div>

            <!-- CREATE panel -->
            <div id="modal-panel-create" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
                <h2 class="font-extrabold text-lg text-slate-800 mb-1">Create your workspace</h2>
                <p class="text-sm text-slate-500 font-medium mb-6">You'll be the owner with full control.</p>

                <form method="POST" action="{{ route('workspace.create') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Workspace Name</label>
                        <input name="name" type="text" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all"
                            placeholder="e.g. Acme Inc., Dev Team, Personal Projects">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Workspace Type</label>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach(['company' => ['bx-buildings', 'Company'], 'team' => ['bx-group', 'Team'], 'personal' => ['bx-user', 'Personal']] as $val => [$icon, $label])
                            <label class="modal-type-card relative cursor-pointer">
                                <input type="radio" name="type" value="{{ $val }}" class="sr-only peer" {{ $val === 'personal' ? 'checked' : '' }}>
                                <div class="flex flex-col items-center justify-center py-4 px-2 rounded-xl border-2 border-slate-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-indigo-300 transition-all gap-1.5">
                                    <i class='bx {{ $icon }} text-2xl text-slate-400 peer-checked:text-indigo-600' style="color: inherit"></i>
                                    <span class="text-xs font-bold text-slate-600">{{ $label }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Description <span class="text-slate-400 font-normal">(optional)</span></label>
                        <textarea name="description" rows="2"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all resize-none"
                            placeholder="What is this workspace for?"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="open = false"
                            class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                        <button type="submit"
                            class="flex items-center justify-center py-2.5 px-5 rounded-xl font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 shadow-sm transition-colors">
                            <i class='bx bx-rocket mr-2'></i> Create Workspace
                        </button>
                    </div>
                </form>
            </div>

            <!-- JOIN panel (hidden by default) -->
            <div id="modal-panel-join" class="hidden space-y-5">
                <!-- Join by code -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
                    <h2 class="font-extrabold text-lg text-slate-800 mb-1">Enter an invite code</h2>
                    <p class="text-sm text-slate-500 font-medium mb-5">Paste the 8-character code shared by the workspace owner to join instantly as a guest.</p>

                    <form method="POST" action="{{ route('workspace.joinByCode') }}" class="flex gap-3">
                        @csrf
                        <input name="join_code" type="text" maxlength="8"
                            class="flex-1 px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-mono font-bold text-sm outline-none transition-all uppercase tracking-widest"
                            placeholder="XXXXXXXX">
                        <button type="submit"
                            class="px-5 py-3 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors whitespace-nowrap">
                            <i class='bx bx-log-in-circle mr-1'></i> Join
                        </button>
                    </form>
                </div>

                <!-- Request to join -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
                    <h2 class="font-extrabold text-lg text-slate-800 mb-1">Request to join</h2>
                    <p class="text-sm text-slate-500 font-medium mb-5">Search for a workspace and send a join request. The owner will review and accept it.</p>

                    <div class="mb-4 relative">
                        <input id="modal-ws-search" type="text" autocomplete="off"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all pr-10"
                            placeholder="Search for a workspace name...">
                        <i class='bx bx-search-alt absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                        <div id="modal-ws-search-results" class="hidden absolute z-10 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg overflow-hidden"></div>
                    </div>

                    <form method="POST" action="{{ route('workspace.requestJoin') }}">
                        @csrf
                        <input type="hidden" name="workspace_id" id="modal-selected-workspace-id">
                        <div id="modal-selected-workspace-preview" class="hidden mb-4 flex items-center gap-3 p-3 bg-indigo-50 border border-indigo-200 rounded-xl">
                            <div id="modal-preview-initials" class="w-8 h-8 rounded-lg bg-indigo-200 text-indigo-800 flex items-center justify-center font-black text-xs flex-shrink-0"></div>
                            <div>
                                <div id="modal-preview-name" class="font-bold text-sm text-slate-900"></div>
                                <div id="modal-preview-type" class="font-medium text-xs text-slate-500 capitalize"></div>
                            </div>
                            <button type="button" onclick="clearModalSelectedWorkspace()" class="ml-auto text-slate-400 hover:text-slate-700">
                                <i class='bx bx-x text-xl'></i>
                            </button>
                        </div>
                        <textarea name="message" rows="2"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all resize-none"
                            placeholder="Optional: Why do you want to join? (leave blank if none)"></textarea>
                        
                        <div class="flex justify-end gap-3 mt-3">
                            <button type="button" @click="open = false"
                                class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                            <button type="submit" id="modal-request-btn" disabled
                                class="px-5 py-2.5 flex items-center justify-center rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                                <i class='bx bx-send mr-2'></i> Send Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
            </div>
        </div>
    </div>
</div>

<script>
const allWorkspaces = @json($allWorkspaces ?? []);

function switchModalTab(tab) {
    const panelCreate = document.getElementById('modal-panel-create');
    const panelJoin = document.getElementById('modal-panel-join');
    const tabCreate = document.getElementById('modal-tab-create');
    const tabJoin = document.getElementById('modal-tab-join');

    if (tab === 'create') {
        panelCreate.classList.remove('hidden');
        panelJoin.classList.add('hidden');
        tabCreate.classList.add('bg-indigo-600', 'text-white', 'shadow-sm');
        tabCreate.classList.remove('text-slate-500', 'hover:text-slate-800');
        tabJoin.classList.remove('bg-indigo-600', 'text-white', 'shadow-sm');
        tabJoin.classList.add('text-slate-500', 'hover:text-slate-800');
    } else {
        panelJoin.classList.remove('hidden');
        panelCreate.classList.add('hidden');
        tabJoin.classList.add('bg-indigo-600', 'text-white', 'shadow-sm');
        tabJoin.classList.remove('text-slate-500', 'hover:text-slate-800');
        tabCreate.classList.remove('bg-indigo-600', 'text-white', 'shadow-sm');
        tabCreate.classList.add('text-slate-500', 'hover:text-slate-800');
    }
}

document.querySelectorAll('.modal-type-card input').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.modal-type-card i').forEach(icon => {
            icon.style.color = '';
        });
        const selectedIcon = radio.closest('.modal-type-card').querySelector('i');
        if (selectedIcon) selectedIcon.style.color = '#4f46e5';
    });
    if (radio.checked) {
        const icon = radio.closest('.modal-type-card').querySelector('i');
        if (icon) icon.style.color = '#4f46e5';
    }
});

const modalSearchInput = document.getElementById('modal-ws-search');
const modalSearchResults = document.getElementById('modal-ws-search-results');

if (modalSearchInput) {
    modalSearchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        modalSearchResults.innerHTML = '';

        if (q.length < 1) {
            modalSearchResults.classList.add('hidden');
            return;
        }

        const matches = allWorkspaces.filter(ws => ws.name.toLowerCase().includes(q));

        if (matches.length === 0) {
            modalSearchResults.innerHTML = '<div class="px-4 py-3 text-sm text-slate-400 font-medium">No workspaces found.</div>';
            modalSearchResults.classList.remove('hidden');
            return;
        }

        matches.forEach(ws => {
            const initials = ws.name.substring(0, 2).toUpperCase();
            const avatarHtml = ws.logo 
                ? `<img src="{{ Storage::url('') }}${ws.logo}" class="w-8 h-8 rounded-lg object-cover shrink-0" alt="Logo">`
                : `<div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-xs shrink-0">${initials}</div>`;

            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'w-full text-left flex items-center gap-3 px-4 py-3 hover:bg-indigo-50 transition-colors';
            item.innerHTML = `
                ${avatarHtml}
                <div>
                    <div class="font-bold text-sm text-slate-900">${ws.name}</div>
                    <div class="text-xs text-slate-500 capitalize font-medium">${ws.type} workspace ${ws.description ? '· ' + ws.description.substring(0,40) : ''}</div>
                </div>
            `;
            item.addEventListener('click', () => selectModalWorkspace(ws));
            modalSearchResults.appendChild(item);
        });

        modalSearchResults.classList.remove('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!modalSearchInput.contains(e.target) && !modalSearchResults.contains(e.target)) {
            modalSearchResults.classList.add('hidden');
        }
    });
}

function selectModalWorkspace(ws) {
    document.getElementById('modal-selected-workspace-id').value = ws.id;
    const previewContainer = document.getElementById('modal-preview-initials');
    if (ws.logo) {
        previewContainer.innerHTML = `<img src="{{ Storage::url('') }}${ws.logo}" class="w-full h-full rounded-lg object-cover">`;
        previewContainer.className = "w-8 h-8 rounded-lg flex-shrink-0";
    } else {
        previewContainer.innerHTML = ws.name.substring(0, 2).toUpperCase();
        previewContainer.className = "w-8 h-8 rounded-lg bg-indigo-200 text-indigo-800 flex items-center justify-center font-black text-xs flex-shrink-0";
    }
    document.getElementById('modal-preview-name').textContent = ws.name;
    document.getElementById('modal-preview-type').textContent = ws.type + (ws.description ? ' · ' + ws.description.substring(0, 50) : '');
    document.getElementById('modal-selected-workspace-preview').classList.remove('hidden');
    document.getElementById('modal-request-btn').disabled = false;
    modalSearchResults.classList.add('hidden');
    modalSearchInput.value = '';
}

function clearModalSelectedWorkspace() {
    document.getElementById('modal-selected-workspace-id').value = '';
    document.getElementById('modal-selected-workspace-preview').classList.add('hidden');
    document.getElementById('modal-request-btn').disabled = true;
}
</script>
