<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard') | Captain</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full antialiased font-sans text-slate-900 selection:bg-indigo-500 selection:text-white flex overflow-hidden">
    
    <!-- Sidebar -->
    @include('components.admin-sidebar')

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

                    <!-- Profile dropdown -->
                    <div class="relative flex items-center gap-3 border-l border-slate-200 pl-4 ml-2" x-data="{ profileOpen: false }">
                        <div class="flex flex-col items-end hidden sm:flex">
                            <span class="text-sm font-bold text-slate-700">{{ auth()->check() ? auth()->user()->first_name . ' ' . auth()->user()->last_name : 'System Admin' }}</span>
                            <span class="text-xs font-bold text-slate-500">Administrator</span>
                        </div>
                        <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-indigo-300 transition ring-2 ring-transparent hover:ring-indigo-100">
                            @if(auth()->check() && auth()->user()->profile_picture)
                                <img class="h-9 w-9 rounded-full object-cover" src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="">
                            @else
                                <div class="h-9 w-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                                    {{ auth()->check() ? strtoupper(substr(auth()->user()->first_name, 0, 1) . substr(auth()->user()->last_name, 0, 1)) : 'AD' }}
                                </div>
                            @endif
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="profileOpen" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                             class="absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl shadow-slate-900/10 border border-slate-100 overflow-hidden z-50">
                            
                            @if(auth()->check())
                            <!-- Profile Header -->
                            <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/50">
                                <p class="text-sm font-bold text-slate-900">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                                <p class="text-xs font-medium text-slate-500 truncate mt-0.5">{{ auth()->user()->email }}</p>
                            </div>

                            <!-- Links -->
                            <div class="py-2">
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                                    <i class='bx bx-user text-lg text-slate-400'></i> My Profile
                                </a>
                            </div>

                            <!-- Logout -->
                            <div class="py-2 border-t border-slate-100">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50 transition-colors">
                                        <i class='bx bx-log-out text-lg text-red-400'></i> Sign Out
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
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

            window.pjaxNavigate = async (url) => {
                if (!url || url === '#' || url.startsWith('javascript:')) return;
                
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
            };

            document.body.addEventListener('click', (e) => {
                const link = e.target.closest('[data-nav-link]');
                if (!link) return;
                
                const url = link.getAttribute('href');
                e.preventDefault();
                window.pjaxNavigate(url);
            });

            window.addEventListener('popstate', () => {
                window.location.reload();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
