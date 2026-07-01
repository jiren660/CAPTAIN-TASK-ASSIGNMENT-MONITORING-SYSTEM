@extends('layouts.app')

@section('title', 'User Preferences')
@section('header_title', 'Preferences')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 pb-12">
    
    <div class="flex items-center gap-4 border-b border-slate-200 pb-5">
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl shadow-sm border border-indigo-100">
            <i class='bx bx-slider-alt'></i>
        </div>
        <div>
            <h1 class="text-2xl font-black text-slate-800">User Preferences</h1>
            <p class="text-sm font-medium text-slate-500 mt-1">Customize your workspace experience.</p>
        </div>
    </div>

    {{-- Flash Success --}}
    @if(session('success'))
    <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,4000)"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
         x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
         class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold rounded-2xl text-sm shadow-xl shadow-emerald-900/10 max-w-md w-full sm:w-auto">
        <i class='bx bx-check-circle text-xl text-emerald-500'></i>
        <span>{{ session('success') }}</span>
        <button type="button" @click="show=false" class="ml-auto pl-4 text-emerald-400 hover:text-emerald-600 transition-colors"><i class='bx bx-x text-xl'></i></button>
    </div>
    @endif

    <form method="POST" action="{{ route('profile.preferences.update') }}" class="space-y-8">
        @csrf
        @method('PATCH')
        
        {{-- Section: Display & Appearance --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-100 flex items-center gap-3">
                <i class='bx bx-palette text-xl text-slate-400'></i>
                <h3 class="font-extrabold text-slate-800">Display & Appearance</h3>
            </div>
            <div class="p-6 space-y-6">
                <!-- Theme Selection -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-3">Theme</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="theme" value="light" class="peer sr-only" {{ $user->theme === 'light' ? 'checked' : '' }}>
                            <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 text-slate-500 peer-checked:text-indigo-600 transition-all flex flex-col items-center gap-2">
                                <i class='bx bx-sun text-2xl'></i>
                                <span class="font-bold text-sm">Light Mode</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="theme" value="dark" class="peer sr-only" {{ $user->theme === 'dark' ? 'checked' : '' }}>
                            <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 text-slate-500 peer-checked:text-indigo-600 transition-all flex flex-col items-center gap-2">
                                <i class='bx bx-moon text-2xl'></i>
                                <span class="font-bold text-sm">Dark Mode</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="theme" value="system" class="peer sr-only" {{ $user->theme === 'system' ? 'checked' : '' }}>
                            <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 text-slate-500 peer-checked:text-indigo-600 transition-all flex flex-col items-center gap-2">
                                <i class='bx bx-desktop text-2xl'></i>
                                <span class="font-bold text-sm">System</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Start of Week -->
                <div>
                    <label for="week_start" class="block text-sm font-bold text-slate-700 mb-2">Start of Week</label>
                    <p class="text-xs text-slate-500 font-medium mb-2">Determines the first day shown in the Timesheets calendar.</p>
                    <select id="week_start" name="week_start" class="block w-full max-w-sm rounded-xl border-0 py-2.5 px-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 font-medium bg-white">
                        <option value="sunday" {{ $user->week_start === 'sunday' ? 'selected' : '' }}>Sunday</option>
                        <option value="monday" {{ $user->week_start === 'monday' ? 'selected' : '' }}>Monday</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Section: Notifications --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-100 flex items-center gap-3">
                <i class='bx bx-bell text-xl text-slate-400'></i>
                <h3 class="font-extrabold text-slate-800">Email Notifications</h3>
            </div>
            <div class="p-6 space-y-6">
                <!-- Task Assignments -->
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Task Assignments</h4>
                        <p class="text-xs text-slate-500 font-medium mt-1">Receive an email when you are assigned to a task.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                        <input type="checkbox" name="notify_assignment" value="1" class="sr-only peer" {{ $user->notify_assignment ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>
                
                <hr class="border-slate-100">

                <!-- Task Status Updates -->
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Task Status Updates</h4>
                        <p class="text-xs text-slate-500 font-medium mt-1">Notify when a task is set to done or reverted to To Do, In Progress, In Review, or blocked. Only applicable to the project creator and to its assignees in a task.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                        <input type="checkbox" name="notify_task_status" value="1" class="sr-only peer" {{ $user->notify_task_status ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <hr class="border-slate-100">

                <!-- Project Updates -->
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Project Updates</h4>
                        <p class="text-xs text-slate-500 font-medium mt-1">Receive an email when a project status changes or is approved/rejected.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                        <input type="checkbox" name="notify_projects" value="1" class="sr-only peer" {{ $user->notify_projects ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>
            </div>
        </div>

        {{-- Submit Buttons --}}
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('profile.preferences') }}" class="px-5 py-2.5 rounded-xl font-bold text-slate-700 bg-white border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors">Reset</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors flex items-center gap-2">
                <i class='bx bx-save text-lg'></i>
                Save Preferences
            </button>
        </div>
    </form>
</div>
@endsection
