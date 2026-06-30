<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set Up Your Workspace | Captain</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full bg-slate-50 antialiased font-sans text-slate-900">

<div class="min-h-screen flex flex-col">

    <!-- Top bar -->
    <header class="w-full px-8 py-5 flex justify-between items-center relative">
        @if($hasWorkspaces)
        <div class="absolute left-8 top-1/2 -translate-y-1/2">
            <a href="/dashboard" class="w-10 h-10 rounded-full flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 hover:border-indigo-200 transition-colors shadow-sm shrink-0" title="Back to Dashboard">
                <i class='bx bx-arrow-back text-xl'></i>
            </a>
        </div>
        @endif
        
        <div class="flex-1 flex justify-center @if(!$hasWorkspaces) justify-start @endif">
            <a href="/" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-sm shadow-indigo-600/30">
                    <i class='bx bx-compass'></i>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">Captain</span>
            </a>
        </div>

        <div class="absolute right-8 top-1/2 -translate-y-1/2">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors flex items-center gap-1.5">
                    <i class='bx bx-log-out text-lg'></i> Sign out
                </button>
            </form>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-2xl">

            <!-- Heading -->
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-100 text-indigo-600 text-3xl mb-5">
                    <i class='bx bx-rocket'></i>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Welcome to Captain!</h1>
                <p class="text-slate-500 mt-2 font-medium text-base">Let's get you set up. Create a new workspace or join an existing one.</p>
            </div>


            <!-- Tab switcher -->
            <div class="flex bg-white border border-slate-200 rounded-2xl p-1 shadow-sm mb-6">
                <button id="tab-create" onclick="switchTab('create')"
                    class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-bold transition-all bg-indigo-600 text-white shadow-sm">
                    <i class='bx bx-plus-circle text-lg'></i> Create a Workspace
                </button>
                <button id="tab-join" onclick="switchTab('join')"
                    class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-bold transition-all text-slate-500 hover:text-slate-800">
                    <i class='bx bx-door-open text-lg'></i> Join a Workspace
                </button>
            </div>

            <!-- CREATE panel -->
            <div id="panel-create" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
                <h2 class="font-extrabold text-lg text-slate-800 mb-1">Create your workspace</h2>
                <p class="text-sm text-slate-500 font-medium mb-6">You'll be the owner with full control.</p>

                <form method="POST" action="{{ route('workspace.create') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5" for="ws-name">Workspace Name</label>
                        <input id="ws-name" name="name" type="text" required value="{{ old('name') }}"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all"
                            placeholder="e.g. Acme Inc., Dev Team, Personal Projects">
                        @error('name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Workspace Type</label>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach(['company' => ['bx-buildings', 'Company'], 'team' => ['bx-group', 'Team'], 'personal' => ['bx-user', 'Personal']] as $val => [$icon, $label])
                            <label class="type-card relative cursor-pointer">
                                <input type="radio" name="type" value="{{ $val }}" class="sr-only peer" {{ old('type', 'personal') === $val ? 'checked' : '' }}>
                                <div class="flex flex-col items-center justify-center py-4 px-2 rounded-xl border-2 border-slate-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-indigo-300 transition-all gap-1.5">
                                    <i class='bx {{ $icon }} text-2xl text-slate-400 peer-checked:text-indigo-600' style="color: inherit"></i>
                                    <span class="text-xs font-bold text-slate-600">{{ $label }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error('type') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5" for="ws-desc">Description <span class="text-slate-400 font-normal">(optional)</span></label>
                        <textarea id="ws-desc" name="description" rows="2"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all resize-none"
                            placeholder="What is this workspace for?">{{ old('description') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full flex items-center justify-center py-3 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 shadow-sm transition-colors mt-2">
                        <i class='bx bx-rocket mr-2 text-base'></i> Create Workspace
                    </button>
                </form>
            </div>

            <!-- JOIN panel (hidden by default) -->
            <div id="panel-join" class="hidden space-y-5">

                <!-- Join by code -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
                    <h2 class="font-extrabold text-lg text-slate-800 mb-1">Enter an invite code</h2>
                    <p class="text-sm text-slate-500 font-medium mb-5">Paste the 8-character code shared by the workspace owner to join instantly as a guest.</p>

                    <form method="POST" action="{{ route('workspace.joinByCode') }}" class="flex gap-3">
                        @csrf
                        <input name="join_code" type="text" maxlength="8"
                            class="flex-1 px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-mono font-bold text-sm outline-none transition-all uppercase tracking-widest"
                            placeholder="XXXXXXXX" value="{{ old('join_code') }}">
                        <button type="submit"
                            class="px-5 py-3 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors whitespace-nowrap">
                            <i class='bx bx-log-in-circle mr-1'></i> Join
                        </button>
                    </form>
                    @error('join_code') <p class="text-red-500 text-xs font-bold mt-2">{{ $message }}</p> @enderror
                </div>

                <!-- Request to join -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
                    <h2 class="font-extrabold text-lg text-slate-800 mb-1">Request to join</h2>
                    <p class="text-sm text-slate-500 font-medium mb-5">Search for a workspace and send a join request. The owner will review and accept it.</p>

                    <div class="mb-4 relative">
                        <input id="ws-search" type="text"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all pr-10"
                            placeholder="Search for a workspace name...">
                        <i class='bx bx-search-alt absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                        <div id="ws-search-results" class="hidden absolute z-10 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg overflow-hidden"></div>
                    </div>

                    <form id="request-join-form" method="POST" action="{{ route('workspace.requestJoin') }}">
                        @csrf
                        <input type="hidden" name="workspace_id" id="selected-workspace-id">
                        <div id="selected-workspace-preview" class="hidden mb-4 flex items-center gap-3 p-3 bg-indigo-50 border border-indigo-200 rounded-xl">
                            <div id="preview-initials" class="w-8 h-8 rounded-lg bg-indigo-200 text-indigo-800 flex items-center justify-center font-black text-xs flex-shrink-0"></div>
                            <div>
                                <div id="preview-name" class="font-bold text-sm text-slate-900"></div>
                                <div id="preview-type" class="font-medium text-xs text-slate-500 capitalize"></div>
                            </div>
                            <button type="button" onclick="clearSelectedWorkspace()" class="ml-auto text-slate-400 hover:text-slate-700">
                                <i class='bx bx-x text-xl'></i>
                            </button>
                        </div>
                        <textarea name="message" rows="2"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all resize-none"
                            placeholder="Optional: Why do you want to join? (leave blank if none)"></textarea>
                        <button type="submit" id="request-btn" disabled
                            class="mt-3 w-full flex items-center justify-center py-3 px-4 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                            <i class='bx bx-send mr-2'></i> Send Join Request
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
const workspaces = @json($workspaces);

function switchTab(tab) {
    const panelCreate = document.getElementById('panel-create');
    const panelJoin = document.getElementById('panel-join');
    const tabCreate = document.getElementById('tab-create');
    const tabJoin = document.getElementById('tab-join');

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

// Update icon colors based on selected type radio
document.querySelectorAll('.type-card input').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.type-card i').forEach(icon => {
            icon.style.color = '';
        });
        const selectedIcon = radio.closest('.type-card').querySelector('i');
        if (selectedIcon) selectedIcon.style.color = '#4f46e5';
    });
    // Set initial active icon color
    if (radio.checked) {
        const icon = radio.closest('.type-card').querySelector('i');
        if (icon) icon.style.color = '#4f46e5';
    }
});

// Workspace search
const searchInput = document.getElementById('ws-search');
const searchResults = document.getElementById('ws-search-results');

searchInput.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    searchResults.innerHTML = '';

    if (q.length < 1) {
        searchResults.classList.add('hidden');
        return;
    }

    const matches = workspaces.filter(ws => ws.name.toLowerCase().includes(q));

    if (matches.length === 0) {
        searchResults.innerHTML = '<div class="px-4 py-3 text-sm text-slate-400 font-medium">No workspaces found.</div>';
        searchResults.classList.remove('hidden');
        return;
    }

    matches.forEach(ws => {
        const initials = ws.name.substring(0, 2).toUpperCase();
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'w-full text-left flex items-center gap-3 px-4 py-3 hover:bg-indigo-50 transition-colors';
        item.innerHTML = `
            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-xs flex-shrink-0">${initials}</div>
            <div>
                <div class="font-bold text-sm text-slate-900">${ws.name}</div>
                <div class="text-xs text-slate-500 capitalize font-medium">${ws.type} workspace ${ws.description ? '· ' + ws.description.substring(0,40) : ''}</div>
            </div>
        `;
        item.addEventListener('click', () => selectWorkspace(ws));
        searchResults.appendChild(item);
    });

    searchResults.classList.remove('hidden');
});

document.addEventListener('click', (e) => {
    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.classList.add('hidden');
    }
});

function selectWorkspace(ws) {
    document.getElementById('selected-workspace-id').value = ws.id;
    document.getElementById('preview-initials').textContent = ws.name.substring(0, 2).toUpperCase();
    document.getElementById('preview-name').textContent = ws.name;
    document.getElementById('preview-type').textContent = ws.type + (ws.description ? ' · ' + ws.description.substring(0, 50) : '');
    document.getElementById('selected-workspace-preview').classList.remove('hidden');
    document.getElementById('request-btn').disabled = false;
    searchResults.classList.add('hidden');
    searchInput.value = '';
}

function clearSelectedWorkspace() {
    document.getElementById('selected-workspace-id').value = '';
    document.getElementById('selected-workspace-preview').classList.add('hidden');
    document.getElementById('request-btn').disabled = true;
}
</script>

    <!-- Global Snackbar -->
    <div x-data="{ 
            show: {{ session()->has('success') || session()->has('error') ? 'true' : 'false' }}, 
            message: '{{ addslashes(session('success') ?? session('error') ?? '') }}', 
            type: '{{ session()->has('error') ? 'error' : 'success' }}' 
         }" 
         x-init="if(show) setTimeout(() => show = false, 4000)"
         x-on:notify.window="message = $event.detail.message; type = $event.detail.type; show = true; setTimeout(() => show = false, 4000)"
         class="fixed bottom-6 right-6 z-[200] flex flex-col gap-2 pointer-events-none">
        
        <div x-show="show" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 scale-95"
             class="pointer-events-auto px-5 py-3.5 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] border flex items-center gap-3 font-bold text-sm max-w-sm"
             :class="{'bg-emerald-50 border-emerald-200 text-emerald-700': type === 'success', 'bg-red-50 border-red-200 text-red-700': type === 'error'}">
            
            <i class='bx text-2xl' :class="{'bx-check-circle': type === 'success', 'bx-error-circle': type === 'error'}"></i>
            <span x-text="message" class="flex-1"></span>
            <button @click="show = false" class="ml-2 focus:outline-none">
                <i class='bx bx-x text-xl opacity-50 hover:opacity-100 transition-opacity'></i>
            </button>
        </div>
    </div>

</body>
</html>
