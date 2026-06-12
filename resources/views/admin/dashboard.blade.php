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
            <div class="text-4xl font-black text-slate-900 tracking-tight">24</div>
            <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +2 this month</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Active Users</div>
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl"><i class='bx bx-user'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">842</div>
            <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +15% from last month</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Total Projects</div>
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl"><i class='bx bx-briefcase-alt'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">156</div>
            <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +8 this week</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">System Health</div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl"><i class='bx bx-pulse'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">99.9%</div>
            <div class="text-sm text-slate-500 font-bold mt-2">Uptime this month</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="font-extrabold text-lg text-slate-800">Recent System Activity</h2>
            <button class="text-sm font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-4 py-2 rounded-xl transition-colors">View All Logs</button>
        </div>
        <div class="divide-y divide-slate-100">
            <!-- Activity Item -->
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                <div class="w-8 h-8 rounded-full border border-slate-200 bg-blue-50 flex items-center justify-center text-blue-600"><i class='bx bx-user-plus'></i></div>
                <div class="flex-1">
                    <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">New Workspace Created</div>
                    <div class="text-sm font-bold text-slate-500 mt-0.5">Workspace "Tech Innovators" was provisioned.</div>
                </div>
                <div class="hidden sm:block text-sm font-bold text-slate-500 w-32 text-right">2 mins ago</div>
            </div>
            
            <!-- Activity Item -->
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                <div class="w-8 h-8 rounded-full border border-slate-200 bg-amber-50 flex items-center justify-center text-amber-600"><i class='bx bx-shield-quarter'></i></div>
                <div class="flex-1">
                    <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">Role Updated</div>
                    <div class="text-sm font-bold text-slate-500 mt-0.5">Admin changed permissions for "Manager" role.</div>
                </div>
                <div class="hidden sm:block text-sm font-bold text-slate-500 w-32 text-right">1 hour ago</div>
            </div>

            <!-- Activity Item -->
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                <div class="w-8 h-8 rounded-full border border-slate-200 bg-red-50 flex items-center justify-center text-red-600"><i class='bx bx-error'></i></div>
                <div class="flex-1">
                    <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">Failed Login Attempt</div>
                    <div class="text-sm font-bold text-slate-500 mt-0.5">Multiple failed logins from IP 192.168.1.105</div>
                </div>
                <div class="hidden sm:block text-sm font-bold text-slate-500 w-32 text-right">3 hours ago</div>
            </div>
        </div>
    </div>
@endsection
