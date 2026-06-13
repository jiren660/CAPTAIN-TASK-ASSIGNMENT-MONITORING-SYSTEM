@extends('layouts.app')

@section('title', 'Join Requests')
@section('header_title', 'Join Requests — ' . $workspace->name)

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('workspace.members', $workspace) }}" data-nav-link class="w-10 h-10 rounded-full flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 hover:border-indigo-200 transition-colors shadow-sm shrink-0">
                    <i class='bx bx-arrow-back text-xl'></i>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-slate-800">Pending Requests</h2>
                    <p class="text-slate-500 font-bold text-sm mt-1">Review who wants to join <span class="text-indigo-600">{{ $workspace->name }}</span>.</p>
                </div>
            </div>
            <span class="bg-amber-100 text-amber-700 font-black text-sm px-4 py-2 rounded-xl border border-amber-200">
                {{ $requests->count() }} Pending
            </span>
        </div>


        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @forelse($requests as $req)
                <div class="px-6 py-5 flex items-start gap-4 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                    <img class="w-10 h-10 rounded-full flex-shrink-0"
                         src="https://ui-avatars.com/api/?name={{ urlencode($req->user->first_name . '+' . $req->user->last_name) }}&background=e0e7ff&color=4f46e5"
                         alt="">
                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-slate-900">{{ $req->user->first_name }} {{ $req->user->last_name }}</div>
                        <div class="text-sm text-slate-500 font-medium">{{ $req->user->email }}</div>
                        @if($req->message)
                            <p class="mt-2 text-sm text-slate-600 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 italic">"{{ $req->message }}"</p>
                        @endif
                        <div class="text-xs text-slate-400 font-medium mt-1.5">Requested {{ $req->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <form method="POST" action="{{ route('workspace.requests.accept', [$workspace, $req]) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors">
                                <i class='bx bx-check mr-1'></i> Accept
                            </button>
                        </form>
                        <form method="POST" action="{{ route('workspace.requests.reject', [$workspace, $req]) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-red-50 text-slate-600 hover:text-red-600 text-xs font-bold transition-colors border border-slate-200 hover:border-red-200">
                                <i class='bx bx-x mr-1'></i> Reject
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-6 py-16 text-center">
                    <i class='bx bx-check-circle text-4xl text-emerald-400 mb-3 block'></i>
                    <div class="font-bold text-slate-600">All caught up! No pending requests.</div>
                </div>
            @endforelse
        </div>

        <!-- Invite Code Section -->
        <div class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="font-extrabold text-slate-800 mb-1">Workspace Invite Code</h3>
            <p class="text-sm text-slate-500 font-medium mb-4">Share this code so anyone can join instantly as a guest — no approval needed.</p>
            <div class="flex items-center gap-3">
                <div class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-5 py-3 font-mono font-black text-indigo-700 text-2xl tracking-[0.3em] text-center">
                    {{ $workspace->join_code ?? 'NOT SET' }}
                </div>
                <form method="POST" action="{{ route('workspace.regenerateCode', $workspace) }}">
                    @csrf
                    <button type="submit" class="px-4 py-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 transition-colors flex items-center gap-2">
                        <i class='bx bx-refresh text-lg'></i> Regenerate
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
