@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Welcome back, ' . auth()->user()->first_name . ' 👋')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Card 1: Tasks Due Today --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Tasks Due Today</div>
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl"><i class='bx bx-calendar-exclamation'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ $tasksDueTodayCount }}</div>
            
            @if($todayVsYesterday < 0)
                <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-down mr-1'></i> {{ abs($todayVsYesterday) }} less than yesterday</div>
            @elseif($todayVsYesterday > 0)
                <div class="text-sm text-amber-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> {{ $todayVsYesterday }} more than yesterday</div>
            @else
                <div class="text-sm text-slate-500 font-bold mt-2 flex items-center"><i class='bx bx-minus mr-1'></i> Same as yesterday</div>
            @endif
        </div>

        {{-- Card 2: Completed This Week --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Completed This Week</div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl"><i class='bx bx-check-circle'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">{{ $completedThisWeekCount }}</div>
            
            @if($weekVsLastWeek < 0)
                <div class="text-sm text-red-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-down mr-1'></i> {{ $weekVsLastWeek }}% from last week</div>
            @elseif($weekVsLastWeek > 0)
                <div class="text-sm text-emerald-600 font-bold mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +{{ $weekVsLastWeek }}% from last week</div>
            @else
                <div class="text-sm text-slate-500 font-bold mt-2 flex items-center"><i class='bx bx-minus mr-1'></i> Same as last week</div>
            @endif
        </div>

        {{-- Card 3: Time Logged --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="text-slate-500 font-bold text-sm">Time Logged</div>
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl"><i class='bx bx-time-five'></i></div>
            </div>
            <div class="text-4xl font-black text-slate-900 tracking-tight">
                {{ $timeLoggedHours }}<span class="text-xl text-slate-400 ml-1">h</span> {{ $timeLoggedMinutes }}<span class="text-xl text-slate-400 ml-1">m</span>
            </div>
            <div class="text-sm text-slate-500 font-bold mt-2">Across {{ $activeProjectsCount }} active projects</div>
        </div>
    </div>

    {{-- Recent Tasks Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="font-extrabold text-lg text-slate-800">Recent Tasks</h2>
            <a href="{{ route('tasks.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-4 py-2 rounded-xl transition-colors">View All</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentTasks as $rt)
                <a href="{{ route('tasks.show', $rt) }}" class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center {{ $rt->status === 'Done' ? 'border-emerald-400 bg-emerald-400' : ($rt->status === 'In Progress' ? 'border-indigo-500' : 'border-slate-300') }}">
                        @if($rt->status === 'Done')
                            <i class='bx bx-check text-white text-sm'></i>
                        @elseif($rt->status === 'In Progress')
                            <div class="w-2.5 h-2.5 rounded-full bg-indigo-500"></div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $rt->title }}</div>
                        <div class="text-sm font-bold text-slate-500 mt-0.5">{{ $rt->project->name }}</div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black border tracking-wide uppercase {{ $rt->getStatusColorClass() }}">
                        {{ $rt->status }}
                    </span>
                    <div class="hidden sm:block text-sm font-bold text-slate-500 w-32 text-right">
                        {{ $rt->updated_at->diffForHumans() }}
                    </div>
                </a>
            @empty
                <div class="px-6 py-8 text-center text-slate-400 font-medium">
                    No tasks found in this workspace yet.
                </div>
            @endforelse
        </div>
    </div>
@endsection
