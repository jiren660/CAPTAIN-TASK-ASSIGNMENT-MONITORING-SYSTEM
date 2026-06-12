@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Welcome back, ' . auth()->user()->first_name . ' 👋')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Tasks Due Today</div>
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl"><i class='bx bx-calendar-exclamation'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">12</div>
            <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-down mr-1'></i> 4 less than yesterday</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Completed This Week</div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl"><i class='bx bx-check-circle'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">64</div>
            <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +12% from last week</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Time Logged</div>
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl"><i class='bx bx-time-five'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">142<span class="text-xl text-slate-400 ml-1">h</span> 30<span class="text-xl text-slate-400 ml-1">m</span></div>
            <div class="text-sm text-slate-500 font-bold mt-2">Across 8 active projects</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="font-extrabold text-lg text-slate-800">Recent Tasks</h2>
            <button class="text-sm font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-4 py-2 rounded-xl transition-colors">View All</button>
        </div>
        <div class="divide-y divide-slate-100">
            <!-- Task Item -->
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                <div class="w-6 h-6 rounded-full border-2 border-emerald-400 bg-emerald-400 flex items-center justify-center"><i class='bx bx-check text-white text-sm'></i></div>
                <div class="flex-1">
                    <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">Design new landing page</div>
                    <div class="text-sm font-bold text-slate-500 mt-0.5">Marketing Site Redesign</div>
                </div>
                <div class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-black border border-emerald-100 tracking-wide uppercase">Done</div>
                <div class="hidden sm:block text-sm font-bold text-slate-500 w-24 text-right">Yesterday</div>
            </div>
            
            <!-- Task Item -->
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                <div class="w-6 h-6 rounded-full border-2 border-indigo-500 flex items-center justify-center"><div class="w-2.5 h-2.5 rounded-full bg-indigo-500"></div></div>
                <div class="flex-1">
                    <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">Implement authentication API</div>
                    <div class="text-sm font-bold text-slate-500 mt-0.5">Backend v2.0</div>
                </div>
                <div class="px-2.5 py-1 bg-amber-50 text-amber-700 rounded-lg text-xs font-black border border-amber-100 tracking-wide uppercase">In Progress</div>
                <div class="hidden sm:block text-sm font-bold text-slate-500 w-24 text-right">Today</div>
            </div>

            <!-- Task Item -->
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                <div class="w-6 h-6 rounded-full border-2 border-slate-300 flex items-center justify-center"></div>
                <div class="flex-1">
                    <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">Write Q3 performance reviews</div>
                    <div class="text-sm font-bold text-slate-500 mt-0.5">HR Operations</div>
                </div>
                <div class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-black border border-slate-200 tracking-wide uppercase">To Do</div>
                <div class="hidden sm:block text-sm font-bold text-slate-500 w-24 text-right">Tomorrow</div>
            </div>
        </div>
    </div>
@endsection
