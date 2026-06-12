@php
    $user = auth()->user();
    $workspaces = $user ? $user->workspaces : collect();
    $allWorkspaces = \App\Models\Workspace::select('id', 'name', 'type', 'description')->whereNotNull('name')->get();
    $activeWorkspaceId = session('active_workspace_id');
    $activeWorkspace = $activeWorkspaceId 
        ? $workspaces->firstWhere('id', $activeWorkspaceId) 
        : $workspaces->first();

    if ($activeWorkspace && !$activeWorkspaceId) {
        session(['active_workspace_id' => $activeWorkspace->id]);
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Captain</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full antialiased font-sans text-slate-900 selection:bg-indigo-500 selection:text-white flex overflow-hidden">
    
    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content Wrapper -->
    <div id="pjax-container" class="flex-1 flex flex-col min-w-0 overflow-hidden page-transition">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-10 shrink-0">
            <!-- Mobile Menu Button -->
            <button class="md:hidden rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none h-auto">
                <i class='bx bx-menu text-2xl p-2'></i>
            </button>
            
            <div class="flex-1 flex justify-between items-center">
                <h1 class="text-xl font-bold text-slate-800 hidden sm:block">@yield('header_title', 'Overview')</h1>
                
                <!-- Right side -->
                <div class="ml-auto flex items-center gap-4">
                    <button class="rounded-full text-slate-400 hover:text-slate-500 focus:outline-none h-auto">
                        <span class="sr-only">View notifications</span>
                        <i class='bx bx-bell text-xl relative p-2'>
                            <span class="absolute top-2 right-2 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                        </i>
                    </button>

                    <!-- Profile dropdown mockup -->
                    <div class="relative flex items-center gap-3 border-l border-slate-200 pl-4 ml-2">
                        <div class="flex flex-col items-end hidden sm:flex">
                            <span class="text-sm font-bold text-slate-700">{{ $user->first_name }} {{ $user->last_name }}</span>
                            <span class="text-xs font-bold text-slate-500 capitalize">{{ $activeWorkspace ? $activeWorkspace->getUserRole($user) : 'User' }}</span>
                        </div>
                        <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-slate-300 transition">
                            <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($user->first_name . '+' . $user->last_name) }}&background=e0e7ff&color=4f46e5" alt="">
                        </button>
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
                    if (href === url || (url.startsWith(href) && href !== 'http://127.0.0.1:8000/' && href !== '/')) {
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
