<div class="hidden md:flex md:flex-shrink-0">
    <div class="flex flex-col w-64 bg-white border-r border-slate-200">
        <div class="h-16 flex items-center px-6 border-b border-slate-200 shrink-0">
            <a href="/" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-sm shadow-indigo-600/30">
                    <i class='bx bx-compass'></i>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">Captain</span>
            </a>
        </div>
        
        <div class="flex-1 flex flex-col overflow-y-auto px-4 py-6">
            <div class="mb-6 px-2 relative">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Workspace</p>
                @if($activeWorkspace)
                    <div id="workspace-dropdown-button" class="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 cursor-pointer transition-colors shadow-sm">
                        @if($activeWorkspace->logo)
                            <img src="{{ Storage::url($activeWorkspace->logo) }}" alt="Logo" class="w-6 h-6 rounded object-cover shrink-0">
                        @else
                            <div class="w-6 h-6 rounded bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs shrink-0">{{ strtoupper(substr($activeWorkspace->name, 0, 2)) }}</div>
                        @endif
                        <span class="font-bold text-sm text-slate-800 flex-1 truncate">{{ $activeWorkspace->name }}</span>
                        <i class='bx bx-chevron-down text-slate-400'></i>
                    </div>

                    <div id="workspace-dropdown-menu" class="hidden absolute left-2 right-2 top-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden">
                        <div class="max-h-48 overflow-y-auto py-1">
                            @foreach($workspaces as $ws)
                                @if($ws->id !== $activeWorkspace->id)
                                    <form method="POST" action="{{ route('workspace.switch', $ws) }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-2 hover:bg-slate-50 transition-colors">
                                            @if($ws->logo)
                                                <img src="{{ Storage::url($ws->logo) }}" alt="Logo" class="w-6 h-6 rounded object-cover shrink-0">
                                            @else
                                                <div class="w-6 h-6 rounded bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs shrink-0">{{ strtoupper(substr($ws->name, 0, 2)) }}</div>
                                            @endif
                                            <span class="font-bold text-sm text-slate-700 flex-1 truncate">{{ $ws->name }}</span>
                                        </button>
                                    </form>
                                @endif
                            @endforeach
                        </div>
                        <div class="border-t border-slate-100 p-1">
                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-workspace-setup-modal')); document.getElementById('workspace-dropdown-menu').classList.add('hidden');" class="w-full text-left flex items-center gap-2 px-3 py-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors text-sm font-bold">
                                <i class='bx bx-plus-circle text-lg'></i> Join / Create
                            </button>
                        </div>
                    </div>

                    <script>
                        document.getElementById('workspace-dropdown-button').addEventListener('click', function(e) {
                            e.stopPropagation();
                            document.getElementById('workspace-dropdown-menu').classList.toggle('hidden');
                        });
                        document.addEventListener('click', function(e) {
                            const menu = document.getElementById('workspace-dropdown-menu');
                            if (!menu.classList.contains('hidden') && !menu.contains(e.target)) {
                                menu.classList.add('hidden');
                            }
                        });
                    </script>
                @else
                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 shadow-sm opacity-50">
                        <span class="font-bold text-sm text-slate-800 flex-1">No Workspace</span>
                    </div>
                @endif
            </div>

            <nav class="flex-1 space-y-1">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2 mb-2">Main Menu</p>
                
                <a href="/dashboard" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->is('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-home-alt text-xl mr-3 {{ request()->is('dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Dashboard
                </a>

                <a href="{{ route('tasks.index') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->is('tasks*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-task text-xl mr-3 {{ request()->is('tasks*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    My Tasks
                </a>

                <a href="{{ route('spaces.index') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->is('spaces*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-layer text-xl mr-3 {{ request()->is('spaces*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Spaces
                </a>

                <a href="{{ route('projects.index') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->is('projects*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-folder-open text-xl mr-3 {{ request()->is('projects*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Projects
                </a>

                <a href="{{ route('timesheets.index') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->routeIs('timesheets.index') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-time text-xl mr-3 {{ request()->routeIs('timesheets.index') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Timesheets
                </a>

                <a href="{{ route('workspace.members', $activeWorkspace) }}" data-nav-link data-active-match="/members,/requests" class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->routeIs('workspace.members') || request()->routeIs('workspace.requests') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-group text-xl mr-3 {{ request()->routeIs('workspace.members') || request()->routeIs('workspace.requests') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Team
                </a>
            </nav>

            <div class="mt-8">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2 mb-2">Settings</p>
                <a href="#" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <i class='bx bx-cog text-xl mr-3 text-slate-400 group-hover:text-slate-500'></i>
                    Preferences
                </a>
            </div>
        </div>
        
        <div class="p-4 border-t border-slate-200 shrink-0">
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-logout-modal'))" class="w-full flex justify-center items-center gap-2 py-2.5 px-4 border border-slate-200 rounded-xl shadow-sm text-sm font-bold text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition-colors">
                <i class='bx bx-log-out text-lg'></i> Sign out
            </button>
        </div>
    </div>
</div>
