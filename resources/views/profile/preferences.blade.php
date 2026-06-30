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

    {{-- Form can be updated later when preferences are stored in the DB --}}
    <form class="space-y-8" @submit.prevent="window.dispatchEvent(new CustomEvent('notify', { detail: { message: 'Preferences updated successfully.', type: 'success' } }))">
        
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
                            <input type="radio" name="theme" value="light" class="peer sr-only" checked>
                            <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition-all flex flex-col items-center gap-2">
                                <i class='bx bx-sun text-2xl text-slate-400 peer-checked:text-indigo-600'></i>
                                <span class="font-bold text-sm text-slate-700 peer-checked:text-indigo-700">Light Mode</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer opacity-50" title="Coming soon">
                            <input type="radio" name="theme" value="dark" class="peer sr-only" disabled>
                            <div class="p-4 rounded-xl border-2 border-slate-200 transition-all flex flex-col items-center gap-2">
                                <i class='bx bx-moon text-2xl text-slate-400'></i>
                                <span class="font-bold text-sm text-slate-700">Dark Mode</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer opacity-50" title="Coming soon">
                            <input type="radio" name="theme" value="system" class="peer sr-only" disabled>
                            <div class="p-4 rounded-xl border-2 border-slate-200 transition-all flex flex-col items-center gap-2">
                                <i class='bx bx-desktop text-2xl text-slate-400'></i>
                                <span class="font-bold text-sm text-slate-700">System</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Start of Week -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Start of Week</label>
                    <select class="block w-full max-w-sm rounded-xl border-0 py-2.5 px-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 font-medium bg-white">
                        <option value="monday">Monday</option>
                        <option value="sunday">Sunday</option>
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
                        <input type="checkbox" name="notify_assignment" value="1" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>
                
                <hr class="border-slate-100">

                <!-- Mentions & Comments -->
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Mentions & Comments</h4>
                        <p class="text-xs text-slate-500 font-medium mt-1">Receive an email when someone mentions you or comments on your task.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                        <input type="checkbox" name="notify_comments" value="1" class="sr-only peer" checked>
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
                        <input type="checkbox" name="notify_projects" value="1" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>
            </div>
        </div>

        {{-- Submit Buttons --}}
        <div class="flex items-center justify-end gap-3 pt-4">
            <button type="reset" class="px-5 py-2.5 rounded-xl font-bold text-slate-700 bg-white border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors">Reset</button>
            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors flex items-center gap-2">
                Save Preferences
            </button>
        </div>
    </form>
</div>
@endsection
