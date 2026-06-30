<div class="hidden md:flex md:flex-shrink-0">
    <div class="flex flex-col w-64 bg-white border-r border-slate-200">
        <div class="h-16 flex items-center px-6 border-b border-slate-200 shrink-0">
            <a href="/" class="flex items-center gap-2" data-nav-link>
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-sm shadow-indigo-600/30">
                    <i class='bx bx-shield-quarter'></i>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">Captain Admin</span>
            </a>
        </div>
        
        <div class="flex-1 flex flex-col overflow-y-auto px-4 py-6">
            <div class="mb-6 px-2">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">System Status</p>
                <div class="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 cursor-default shadow-sm">
                    <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                    <span class="font-bold text-sm text-slate-800 flex-1 truncate">All Systems Normal</span>
                </div>
            </div>

            <nav class="flex-1 space-y-1">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2 mb-2">Management</p>
                
                <a href="{{ route('admin.dashboard') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-grid-alt text-xl mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.workspaces.index') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->routeIs('admin.workspaces.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-buildings text-xl mr-3 {{ request()->routeIs('admin.workspaces.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Workspaces
                </a>

                <a href="{{ route('admin.users.index') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-user-circle text-xl mr-3 {{ request()->routeIs('admin.users.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Users
                </a>

                <a href="{{ route('admin.projects.index') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->routeIs('admin.projects.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-briefcase text-xl mr-3 {{ request()->routeIs('admin.projects.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Projects
                </a>

                <a href="{{ route('admin.tasks.index') }}" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl {{ request()->routeIs('admin.tasks.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class='bx bx-task text-xl mr-3 {{ request()->routeIs('admin.tasks.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-500' }}'></i>
                    Tasks Overview
                </a>
            </nav>

            <div class="mt-8">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2 mb-2">Configuration</p>
                <a href="#" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <i class='bx bx-cog text-xl mr-3 text-slate-400 group-hover:text-slate-500'></i>
                    System Settings
                </a>
                <a href="#" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <i class='bx bx-shield text-xl mr-3 text-slate-400 group-hover:text-slate-500'></i>
                    Roles & Permissions
                </a>
                <a href="#" data-nav-link class="group flex items-center px-3 py-2.5 text-sm font-bold rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <i class='bx bx-history text-xl mr-3 text-slate-400 group-hover:text-slate-500'></i>
                    Audit Logs
                </a>
            </div>
        </div>
        
        <div class="p-4 border-t border-slate-200 shrink-0">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex justify-center items-center gap-2 py-2.5 px-4 border border-slate-200 rounded-xl shadow-sm text-sm font-bold text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition-colors">
                    <i class='bx bx-log-out text-lg'></i> Sign out
                </button>
            </form>
        </div>
    </div>
</div>
