@php
    $user = auth()->user();
    $workspaces = $user ? $user->workspaces : collect();
    $allWorkspaces = \App\Models\Workspace::select('id', 'name', 'type', 'description', 'logo')->whereNotNull('name')->get();
    $activeWorkspaceId = session('active_workspace_id');
    $activeWorkspace = $activeWorkspaceId 
        ? $workspaces->firstWhere('id', $activeWorkspaceId) 
        : $workspaces->first();

    if ($activeWorkspace && !$activeWorkspaceId) {
        session(['active_workspace_id' => $activeWorkspace->id]);
    }

    // Determine html class for theme
    $userTheme   = $user->theme ?? 'light';
    $htmlClass   = 'h-full bg-slate-50';
    if ($userTheme === 'dark') {
        $htmlClass .= ' dark';
    } elseif ($userTheme === 'system') {
        $htmlClass .= ' system-theme';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $htmlClass }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Captain</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        // Expose user preferences to JS
        window.userWeekStart = '{{ $user->week_start ?? 'sunday' }}';

        // Apply system theme preference
        @if($userTheme === 'system')
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            document.documentElement.classList.toggle('dark', e.matches);
        });
        @endif
    </script>
    <script>
        // Global color helpers for status/priority
        window.getStatusColor = function(status) {
            const map = {
                'Done': 'bg-[#00c875] text-white',
                'In Progress': 'bg-[#fdab3d] text-white',
                'In Review': 'bg-[#579bfc] text-white',
                'Blocked': 'bg-[#e2445c] text-white',
                'To Do': 'bg-[#7b8192] text-white'
            };
            return map[status] || 'bg-[#7b8192] text-white';
        };

        window.getPriorityColor = function(priority) {
            const map = {
                'urgent': 'bg-[#e2445c] text-white',
                'high': 'bg-[#fdab3d] text-white',
                'medium': 'bg-[#a25ddc] text-white',
                'low': 'bg-[#579bfc] text-white'
            };
            return map[priority] || 'bg-[#7b8192] text-white';
        };
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{ sidebarOpen: false }" @close-sidebar.window="sidebarOpen = false" class="h-full antialiased font-sans text-slate-900 selection:bg-indigo-500 selection:text-white flex overflow-hidden">
    
    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content Wrapper -->
    <div id="pjax-container" class="flex-1 flex flex-col min-w-0 overflow-hidden page-transition">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-40 relative shrink-0">
            <!-- Mobile Menu Button -->
            <button @click="sidebarOpen = true" class="md:hidden rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none h-auto">
                <i class='bx bx-menu text-2xl p-2'></i>
            </button>
            
            <div class="flex-1 flex justify-between items-center">
                <h1 class="text-xl font-bold text-slate-800 hidden sm:block">@yield('header_title', 'Overview')</h1>
                
                <!-- Right side -->
                <div class="ml-auto flex items-center gap-4">
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.away="open = false" class="rounded-full text-slate-400 hover:text-slate-500 focus:outline-none h-auto transition-colors">
                            <span class="sr-only">View notifications</span>
                            <i class='bx bx-bell text-xl relative p-2'>
                                @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute top-1.5 right-1.5 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                                @endif
                            </i>
                        </button>

                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="transform opacity-0 scale-95 sm:translate-y-2"
                             x-transition:enter-end="transform opacity-100 scale-100 sm:translate-y-0"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100 sm:translate-y-0"
                             x-transition:leave-end="transform opacity-0 scale-95 sm:translate-y-2"
                             class="fixed inset-0 top-[64px] sm:inset-auto sm:absolute sm:right-0 sm:top-full sm:mt-2 w-full sm:w-[420px] bg-white sm:border border-slate-200 sm:rounded-2xl shadow-2xl z-50 overflow-hidden flex flex-col max-h-[calc(100vh-64px)] sm:max-h-[80vh]">
                            
                            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                                <h3 class="font-extrabold text-lg text-slate-800 tracking-tight">Notifications</h3>
                                @if(auth()->user()->unreadNotifications->count() > 0)
                                    <form method="POST" action="{{ route('notifications.markAllRead') }}">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Mark all as read</button>
                                    </form>
                                @endif
                            </div>

                            <div class="overflow-y-auto flex-1 max-h-[60vh] divide-y divide-slate-100">
                                @forelse(auth()->user()->notifications as $notification)
                                    <a href="{{ route('notifications.read', $notification->id) }}" class="flex items-start gap-4 px-5 py-3.5 hover:bg-slate-50 transition-colors {{ $notification->read_at ? '' : 'bg-indigo-50/30' }}">
                                        <div class="h-10 w-10 rounded-full bg-indigo-100 shrink-0 overflow-hidden flex items-center justify-center border border-indigo-200">
                                            @if(!empty($notification->data['creator_pic']))
                                                <img src="{{ Storage::url($notification->data['creator_pic']) }}" class="h-full w-full object-cover">
                                            @else
                                                <span class="text-indigo-600 font-black text-base">
                                                    {{ strtoupper(substr($notification->data['creator_name'] ?? 'U', 0, 1)) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0 pt-0.5">
                                            <p class="text-sm text-slate-700 leading-snug">
                                                <span class="font-black text-slate-900">{{ $notification->data['creator_name'] ?? 'Someone' }}</span>
                                                {{ $notification->data['message'] ?? 'sent a notification' }}
                                                @if(!empty($notification->data['project_name']))
                                                    <span class="font-black text-slate-900">"{{ $notification->data['project_name'] }}"</span>
                                                @endif
                                            </p>
                                            @php
                                                $msg = strtolower($notification->data['message'] ?? '');
                                                if (str_contains($msg, 'approve')) {
                                                    $posColor = 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.4)]';
                                                } elseif (str_contains($msg, 'reject')) {
                                                    $posColor = 'bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.4)]';
                                                } elseif (str_contains($msg, 'request') || str_contains($msg, 'assigned')) {
                                                    $posColor = 'bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.4)]';
                                                } else {
                                                    $posColor = 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.4)]';
                                                }
                                            @endphp
                                            <p class="text-[11px] font-bold {{ $notification->read_at ? 'text-slate-400' : 'text-indigo-600' }} mt-1 flex items-center gap-1.5">
                                                <span class="block h-2 w-2 rounded-full {{ $posColor }}" title="Notification Type"></span>
                                                {{ $notification->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                        @if(!$notification->read_at)
                                            <div class="shrink-0 mt-2">
                                                <div class="h-2.5 w-2.5 rounded-full bg-indigo-600"></div>
                                            </div>
                                        @endif
                                    </a>
                                @empty
                                    <div class="px-5 py-8 text-center flex flex-col items-center">
                                        <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-300 mb-3 text-2xl">
                                            <i class='bx bx-bell-off'></i>
                                        </div>
                                        <p class="text-sm font-bold text-slate-500">No notifications yet</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Profile dropdown mockup -->
                    <div class="relative flex items-center gap-3 border-l border-slate-200 pl-4 ml-2">
                        <div class="flex flex-col items-end hidden sm:flex">
                            <span class="text-sm font-bold text-slate-700">{{ $user->first_name }} {{ $user->last_name }}</span>
                            @php
                                $displayRole = 'User';
                                if ($activeWorkspace) {
                                    $baseRole = $activeWorkspace->getUserRole($user);
                                    if ($baseRole === 'member') {
                                        $isSpaceAdmin = $user->spaces()->where('workspace_id', $activeWorkspace->id)->wherePivot('role', 'space_admin')->exists();
                                        $displayRole = $isSpaceAdmin ? 'Space Admin' : 'Member';
                                    } else {
                                        $displayRole = $baseRole;
                                    }
                                }
                            @endphp
                            <span class="text-xs font-bold text-slate-500 capitalize">{{ $displayRole }}</span>
                        </div>
                        <a href="{{ route('profile.edit') }}" data-nav-link class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-slate-300 transition">
                            <x-avatar :user="$user" size="w-8 h-8" />
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    @include('components.workspace-setup-modal', ['allWorkspaces' => $allWorkspaces])

    <!-- Logout Modal -->
    <div x-data="{ open: false }"
         x-on:open-logout-modal.window="open = true"
         @keydown.escape.window="open = false"
         class="relative z-[100]"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <!-- Backdrop -->
        <div x-show="open" x-cloak
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

        <!-- Modal Panel -->
        <div x-show="open" x-cloak class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                 
                <div x-show="open" x-cloak
                     @click.away="open = false"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-log-out text-xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title">Sign Out</h3>
                                <div class="mt-2">
                                    <p class="text-sm font-medium text-slate-500">Are you sure you want to sign out of your account?</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto sm:ml-3">
                            @csrf
                            <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:w-auto transition-colors">Sign Out</button>
                        </form>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Profile Picture Prompt Modal -->
    @if(session()->pull('just_logged_in') && !$user->profile_picture)
        <div x-data="{ 
                open: localStorage.getItem('skipProfilePrompt') !== 'true',
                dontShowAgain: false,
                closeModal() {
                    if (this.dontShowAgain) {
                        localStorage.setItem('skipProfilePrompt', 'true');
                    }
                    this.open = false;
                }
             }"
             x-show="open"
             x-cloak
             @keydown.escape.window="closeModal()"
             class="relative z-[100]"
             aria-labelledby="modal-title" role="dialog" aria-modal="true">
            
            <div x-show="open"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"></div>

            <div x-show="open" class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="open"
                         @click.away="closeModal()"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm">
                        
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4 text-center">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 mb-4">
                                <i class='bx bx-user-circle text-4xl text-indigo-600'></i>
                            </div>
                            <h3 class="text-xl font-black text-slate-800 mb-2" id="modal-title">Missing Profile Picture!</h3>
                            <p class="text-sm font-medium text-slate-500">
                                It seems you don't have a profile pic. Add one to be recognized!
                            </p>
                        </div>
                        <div class="bg-slate-50 px-4 py-4 sm:px-6 flex flex-col gap-4">
                            <div class="flex items-center justify-center sm:justify-start gap-2">
                                <input type="checkbox" id="dontShowAgain" x-model="dontShowAgain" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600 cursor-pointer">
                                <label for="dontShowAgain" class="text-sm font-bold text-slate-600 cursor-pointer select-none">Don't show again</label>
                            </div>
                            <div class="flex flex-col sm:flex-row w-full gap-3">
                                <button type="button" @click="closeModal()" class="w-full sm:flex-1 inline-flex justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 transition-colors">
                                    Skip for now
                                </button>
                                <a href="{{ route('profile.edit') }}" class="w-full sm:flex-1 inline-flex justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-indigo-700 transition-colors">
                                    OK, let's add one
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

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
    <style>
        .page-transition {
            transition: opacity 0.25s ease-in-out, transform 0.25s ease-in-out;
        }
        .page-fade-out {
            opacity: 0.5;
            transform: scale(0.99);
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const pjaxContainer = document.getElementById('pjax-container');
            
            const updateSidebarActiveState = (url) => {
                document.querySelectorAll('[data-nav-link]').forEach(link => {
                    const href = link.getAttribute('href');
                    const activeMatch = link.getAttribute('data-active-match');
                    
                    let isActive = false;
                    if (activeMatch) {
                        const matches = activeMatch.split(',');
                        isActive = matches.some(m => url.includes(m.trim()));
                    } else {
                        isActive = href === url || (url.startsWith(href) && href !== 'http://127.0.0.1:8000/' && href !== '/');
                    }

                    if (isActive) {
                        link.classList.remove('text-slate-600', 'hover:bg-slate-100', 'hover:text-slate-900');
                        link.classList.add('bg-indigo-50', 'text-indigo-700');
                        const icon = link.querySelector('i');
                        if(icon) {
                            icon.classList.remove('text-slate-400', 'group-hover:text-slate-500');
                            icon.classList.add('text-indigo-600');
                        }
                    } else {
                        link.classList.add('text-slate-600', 'hover:bg-slate-100', 'hover:text-slate-900');
                        link.classList.remove('bg-indigo-50', 'text-indigo-700');
                        const icon = link.querySelector('i');
                        if(icon) {
                            icon.classList.add('text-slate-400', 'group-hover:text-slate-500');
                            icon.classList.remove('text-indigo-600');
                        }
                    }
                });
            };

            document.body.addEventListener('click', async (e) => {
                const link = e.target.closest('[data-nav-link]');
                if (!link) return;
                
                const url = link.getAttribute('href');
                if (!url || url === '#' || url.startsWith('javascript:')) return;
                
                e.preventDefault();
                
                updateSidebarActiveState(url);
                
                // Close sidebar on mobile
                window.dispatchEvent(new CustomEvent('close-sidebar'));
                
                pjaxContainer.classList.add('page-fade-out');
                
                try {
                    const response = await fetch(url);
                    if (response.ok) {
                        const html = await response.text();
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        
                        const newContent = doc.getElementById('pjax-container');
                        if (newContent) {
                            setTimeout(() => {
                                pjaxContainer.innerHTML = newContent.innerHTML;
                                document.title = doc.title;
                                window.history.pushState({}, '', url);
                                pjaxContainer.classList.remove('page-fade-out');
                                
                                // Execute any scripts in the loaded container
                                pjaxContainer.querySelectorAll('script').forEach(script => {
                                    const newScript = document.createElement('script');
                                    Array.from(script.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                                    newScript.appendChild(document.createTextNode(script.innerHTML));
                                    script.parentNode.replaceChild(newScript, script);
                                });

                                // Re-initialize Alpine.js tree for the newly loaded PJAX content
                                if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                                    window.Alpine.initTree(pjaxContainer);
                                }
                            }, 250);
                        } else {
                            window.location.href = url;
                        }
                    } else {
                        window.location.href = url;
                    }
                } catch (err) {
                    window.location.href = url;
                }
            });

            window.addEventListener('popstate', () => {
                window.location.reload();
            });
        });
    </script>
</body>
</html>
