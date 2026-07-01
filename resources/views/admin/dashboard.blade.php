@extends('layouts.admin')

@section('title', 'System Admin Dashboard')
@section('header_title', 'System Overview')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Total Workspaces</div>
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl"><i class='bx bx-buildings'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ number_format($totalWorkspaces) }}</div>
            <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +{{ $workspacesThisMonth }} this month</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Total Users</div>
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl"><i class='bx bx-user'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ number_format($totalUsers) }}</div>
            <div class="text-sm {{ $userGrowth >= 0 ? 'text-emerald-600' : 'text-red-600' }} font-bold mt-2 flex items-center"><i class='bx {{ $userGrowth >= 0 ? "bx-trending-up" : "bx-trending-down" }} mr-1'></i> {{ $userGrowthPrefix }}{{ $userGrowth }}% from last month</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Total Projects</div>
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl"><i class='bx bx-briefcase-alt'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ number_format($totalProjects) }}</div>
            <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +{{ $projectsThisWeek }} this week</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">System Health</div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl"><i class='bx bx-pulse'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">99.9%</div>
            <div class="text-sm text-slate-500 font-bold mt-2">All systems operational</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="font-extrabold text-lg text-slate-800">Recent System Activity</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($activities as $activity)
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                <div class="w-8 h-8 rounded-full border border-slate-200 {{ $activity->bgClass }} flex items-center justify-center"><i class='bx {{ $activity->icon }}'></i></div>
                <div class="flex-1">
                    <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $activity->title }}</div>
                    <div class="text-sm font-bold text-slate-500 mt-0.5">{{ $activity->desc }}</div>
                </div>
                <div class="hidden sm:block text-sm font-bold text-slate-500 w-32 text-right">{{ $activity->date->diffForHumans() }}</div>
            </div>
            @empty
            <div class="px-6 py-8 flex flex-col items-center justify-center text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3 text-2xl">
                    <i class='bx bx-bell-off'></i>
                </div>
                <div class="text-slate-500 font-bold">No recent activity.</div>
            </div>
            @endforelse
        </div>
    </div>
@endsection
