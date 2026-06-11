<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Captain TAMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full antialiased font-sans text-slate-900 selection:bg-indigo-500 selection:text-white flex overflow-hidden">
    
    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-10 shrink-0">
            <!-- Mobile Menu Button -->
            <button class="md:hidden p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none">
                <i class='bx bx-menu text-2xl'></i>
            </button>
            
            <div class="flex-1 flex justify-between items-center">
                <h1 class="text-xl font-bold text-slate-800 hidden sm:block">@yield('header_title', 'Overview')</h1>
                
                <!-- Right side -->
                <div class="ml-auto flex items-center gap-4">
                    <button class="p-1 rounded-full text-slate-400 hover:text-slate-500 focus:outline-none">
                        <span class="sr-only">View notifications</span>
                        <i class='bx bx-bell text-xl relative'>
                            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                        </i>
                    </button>

                    <!-- Profile dropdown mockup -->
                    <div class="relative flex items-center gap-3 border-l border-slate-200 pl-4 ml-2">
                        <div class="flex flex-col items-end hidden sm:flex">
                            <span class="text-sm font-bold text-slate-700">Jane Doe</span>
                            <span class="text-xs font-bold text-slate-500">Admin</span>
                        </div>
                        <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-slate-300 transition">
                            <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name=Jane+Doe&background=e0e7ff&color=4f46e5" alt="">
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

</body>
</html>
