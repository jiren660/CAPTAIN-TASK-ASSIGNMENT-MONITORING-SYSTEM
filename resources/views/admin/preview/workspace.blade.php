@extends('layouts.admin')
@section('title', $workspace->name . ' — Preview')
@section('header_title', 'Workspace Preview')

@section('content')

{{-- ── Back bar ─────────────────────────────────────────────────────────── --}}
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.workspaces.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:text-indigo-700 hover:border-indigo-300 shadow-sm transition-all">
        <i class='bx bx-arrow-back text-lg'></i> Back to Workspaces
    </a>
    <span class="text-slate-300">|</span>
    <div class="flex items-center gap-2 px-3 py-1.5 bg-amber-50 border border-amber-200 rounded-xl">
        <i class='bx bx-shield-quarter text-amber-500 text-sm'></i>
        <span class="text-xs font-black text-amber-700">Admin Preview — Read Only</span>
    </div>
</div>

{{-- ── Workspace Hero ───────────────────────────────────────────────────── --}}
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-700 via-indigo-800 to-purple-900 p-8 text-white shadow-xl mb-6">
    <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 blur-3xl"></div>
    <div class="absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-purple-400/20 blur-3xl"></div>

    <div class="relative z-10 flex items-start gap-6">
        @if($workspace->logo)
            <img src="{{ asset('storage/' . $workspace->logo) }}" class="w-20 h-20 rounded-2xl object-cover border-4 border-white/20 shadow-lg" alt="">
        @else
            <div class="w-20 h-20 rounded-2xl bg-white/20 border-4 border-white/20 flex items-center justify-center text-3xl font-black shadow-lg">
                {{ strtoupper(substr($workspace->name, 0, 1)) }}
            </div>
        @endif
        <div class="flex-1">
            <div class="flex flex-wrap gap-2 mb-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-black bg-white/20 border border-white/10 capitalize">
                    <i class='bx bx-buildings'></i> {{ $workspace->type }}
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-black bg-white/20 border border-white/10">
                    <i class='bx bx-hash'></i> {{ $workspace->join_code ?? 'No Code' }}
                </span>
            </div>
            <h1 class="text-3xl font-black mb-1">{{ $workspace->name }}</h1>
            <p class="text-indigo-200 text-sm font-medium">{{ $workspace->description ?: 'No description provided.' }}</p>
        </div>
    </div>
</div>

{{-- ── Stats Row ───────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-slate-500 text-xs font-black uppercase tracking-widest mb-2">Members</div>
        <div class="text-3xl font-black text-slate-900">{{ $members->count() }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-slate-500 text-xs font-black uppercase tracking-widest mb-2">Spaces</div>
        <div class="text-3xl font-black text-slate-900">{{ $spaces->count() }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-slate-500 text-xs font-black uppercase tracking-widest mb-2">Projects</div>
        <div class="text-3xl font-black text-slate-900">{{ $projectCount }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-slate-500 text-xs font-black uppercase tracking-widest mb-2">Created</div>
        <div class="text-sm font-black text-slate-900 mt-1">{{ $workspace->created_at->format('M d, Y') }}</div>
    </div>
</div>

{{-- ── Two Column: Spaces & Members ───────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Spaces --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <h2 class="font-extrabold text-slate-800">Spaces</h2>
            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                <i class='bx bx-folder'></i>
            </div>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($spaces as $space)
            <div class="px-6 py-4 flex items-center gap-3 hover:bg-slate-50 transition-colors">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-black border border-indigo-100">
                    {{ strtoupper(substr($space->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-slate-900 truncate">{{ $space->name }}</div>
                    <div class="text-xs font-medium text-slate-400">{{ $space->projects_count }} project{{ $space->projects_count !== 1 ? 's' : '' }}</div>
                </div>
                <a href="{{ route('admin.projects.index', ['workspace' => $workspace->id]) }}"
                   class="text-xs font-bold text-indigo-500 hover:text-indigo-700 transition-colors">View Projects →</a>
            </div>
            @empty
            <div class="px-6 py-10 text-center text-slate-400 font-bold text-sm">
                <i class='bx bx-folder-open text-3xl block mb-2'></i>No spaces yet.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Members --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <h2 class="font-extrabold text-slate-800">Members</h2>
            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <i class='bx bx-group'></i>
            </div>
        </div>
        <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
            @forelse($members as $member)
            @php
                $roleColors = ['owner' => 'bg-amber-100 text-amber-700', 'space_admin' => 'bg-indigo-100 text-indigo-700', 'member' => 'bg-slate-100 text-slate-600', 'guest' => 'bg-slate-100 text-slate-400'];
                $rc = $roleColors[$member->pivot->workspace_role] ?? 'bg-slate-100 text-slate-600';
            @endphp
            <div class="px-6 py-3 flex items-center gap-3 hover:bg-slate-50 transition-colors">
                <x-avatar :user="$member" size="w-8 h-8" />
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-slate-900 text-sm truncate">{{ $member->first_name }} {{ $member->last_name }}</div>
                    <div class="text-xs font-medium text-slate-400 truncate">{{ $member->email }}</div>
                </div>
                <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-black {{ $rc }} capitalize">{{ str_replace('_', ' ', $member->pivot->workspace_role) }}</span>
            </div>
            @empty
            <div class="px-6 py-10 text-center text-slate-400 font-bold text-sm">No members.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection
