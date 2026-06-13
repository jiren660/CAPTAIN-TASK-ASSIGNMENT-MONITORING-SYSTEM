<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Captain TAMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
    </style>
</head>
<body class="h-full antialiased font-sans text-slate-900 selection:bg-indigo-500 selection:text-white">
    <div class="flex min-h-screen">
        
        <!-- Left Pane: Graphic/Image (Hidden on mobile) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-indigo-900 overflow-hidden items-center justify-center">
            <!-- Background Image -->
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" alt="Office Background" class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-overlay">
            
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/90 to-purple-800/90 mix-blend-multiply"></div>
            
            <!-- Graphic Content -->
            <div class="relative z-10 px-12 xl:px-24 flex flex-col items-start">
                <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white font-bold text-3xl shadow-2xl shadow-indigo-900/50 mb-8 border border-white/20">
                    <i class='bx bx-compass'></i>
                </div>
                <h1 class="text-5xl font-black text-white mb-6 tracking-tight leading-tight">Navigate your team's success.</h1>
                <p class="text-xl text-indigo-100 font-medium max-w-lg leading-relaxed">A comprehensive platform to organize your assignments, track time, and collaborate efficiently for your school projects.</p>
            </div>
            
            <!-- Decorative Elements -->
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
        </div>

        <!-- Right Pane: Form Area -->
        <div class="flex-1 flex flex-col bg-white relative">
            <!-- Back Button -->
            <a href="/" class="absolute top-6 left-6 md:top-8 md:left-8 inline-flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-indigo-600 transition-colors group z-20">
                <i class='bx bx-left-arrow-alt text-xl group-hover:-translate-x-1 transition-transform'></i>
                Back to Home
            </a>

            <!-- Mobile Logo (Shows only on mobile) -->
            <div class="lg:hidden absolute top-6 right-6 flex items-center gap-2 z-20">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-md">
                    <i class='bx bx-compass'></i>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">Captain</span>
            </div>

            <!-- Form Content container -->
            <div class="flex-1 flex items-center justify-center p-6 sm:p-12 mt-12 lg:mt-0">
                <div class="w-full max-w-md mx-auto">
                    @yield('content')
                </div>
            </div>
            
            <div class="p-6 text-center text-sm font-bold text-slate-400">
                &copy; {{ date('Y') }} Captain TAMS. All rights reserved.
            </div>
        </div>
        
    </div>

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
