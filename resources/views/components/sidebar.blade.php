<!-- Desktop sidebar -->
<div class="hidden md:flex md:flex-shrink-0">
    <div class="flex flex-col w-64 bg-white border-r border-slate-200 h-full">
        @include('components.sidebar-content')
    </div>
</div>

<!-- Mobile sidebar -->
<div x-show="sidebarOpen" class="relative z-[100] md:hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true" x-cloak>
    <div x-show="sidebarOpen" 
         x-transition:enter="ease-in-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in-out duration-300" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         class="fixed inset-0 bg-slate-900/80 transition-opacity" 
         @click="sidebarOpen = false"></div>

    <div class="fixed inset-0 flex">
        <div x-show="sidebarOpen" 
             x-transition:enter="transform transition ease-in-out duration-300" 
             x-transition:enter-start="-translate-x-full" 
             x-transition:enter-end="translate-x-0" 
             x-transition:leave="transform transition ease-in-out duration-300" 
             x-transition:leave-start="translate-x-0" 
             x-transition:leave-end="-translate-x-full" 
             class="relative mr-16 flex w-full max-w-xs flex-1">
            

            <div class="flex h-full w-full flex-col bg-white">
                @include('components.sidebar-content')
            </div>
        </div>
    </div>
</div>
