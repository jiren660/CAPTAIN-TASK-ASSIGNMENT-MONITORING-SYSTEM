@extends('layouts.app')

@section('title', 'Team Members')
@section('header_title', 'Team & Members')

@section('content')
@php
    $owner = $members->firstWhere(fn($m) => $m->pivot->workspace_role === 'owner');
    $guests = $members->filter(fn($m) => $m->pivot->workspace_role === 'guest' || (!in_array($m->pivot->workspace_role, ['owner', 'guest']) && $m->spaces->isEmpty()));
    $csrfToken = csrf_token();
    $transferUrl = $role === 'owner' ? route('workspace.members.transferSpace', [$workspace, '__USER__']) : '';
@endphp

<style>
    .org-node {
        transition: all 0.2s ease;
        position: relative;
    }
    .org-node:hover {
        transform: translateY(-2px);
    }
    .drop-zone {
        transition: all 0.2s ease;
    }
    .drop-zone.drag-over {
        outline: 2px dashed #6366f1;
        outline-offset: 2px;
        background: #eef2ff;
        transform: scale(1.01);
    }
    .member-card {
        cursor: grab;
        transition: all 0.2s ease;
        user-select: none;
    }
    .member-card:active {
        cursor: grabbing;
        opacity: 0.5;
        transform: scale(0.97);
    }
    .member-card.dragging {
        opacity: 0.4;
    }
    /* Connector lines */
    .connector-v {
        width: 2px;
        background: linear-gradient(to bottom, #c7d2fe, #e2e8f0);
        margin: 0 auto;
    }
    .connector-h {
        height: 2px;
        background: linear-gradient(to right, #e2e8f0, #c7d2fe, #e2e8f0);
    }
    .org-tree {
        overflow-x: auto;
        min-width: 0;
    }
    /* Dropdown management menu */
    .mgmt-menu {
        min-width: 11rem;
    }
</style>

{{-- ── Top Bar ─────────────────────────────────────────────────────────────── --}}
<div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
    <div>
        <h2 class="text-2xl font-black text-slate-800">Team Hierarchy</h2>
        <p class="text-sm text-slate-500 font-medium mt-1">Drag members between spaces. Drop on a slot to reassign.</p>
    </div>
    @if($role === 'owner')
    <div class="flex items-center gap-3">
        <a href="{{ route('workspace.requests', $workspace) }}" data-nav-link class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl font-bold text-sm transition-colors shadow-sm flex items-center gap-2 relative">
            <i class='bx bx-user-plus'></i> Join Requests
            @if($pendingRequests > 0)
            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white flex items-center justify-center text-[10px] rounded-full border-2 border-white">{{ $pendingRequests }}</span>
            @endif
        </a>

        {{-- Settings button opens modal --}}
        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-ws-settings-modal'))" class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl font-bold text-sm transition-colors shadow-sm flex items-center gap-2">
            <i class='bx bx-cog'></i> Settings
        </button>

        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-invite-modal'))" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition-colors shadow-sm flex items-center gap-2">
            <i class='bx bx-paper-plane'></i> Invite
        </button>
    </div>
    @endif
</div>



{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
{{-- HIERARCHICAL ORG CHART                                                     --}}
{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
<div class="org-tree pb-8">

    {{-- ── Level 1: Workspace / Owner node ────────────────────────────────── --}}
    <div class="flex flex-col items-center">
        <div class="bg-gradient-to-br from-indigo-600 to-purple-700 text-white rounded-2xl shadow-xl px-6 py-4 w-72 flex items-center gap-4 org-node border border-indigo-500/30">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl font-black shrink-0">
                <i class='bx bx-buildings'></i>
            </div>
            <div class="min-w-0">
                <div class="text-[10px] font-black uppercase tracking-widest text-indigo-200 mb-0.5">Workspace</div>
                <div class="font-extrabold text-lg leading-tight truncate">{{ $workspace->name }}</div>
            </div>
        </div>

        {{-- connector down --}}
        <div class="connector-v h-8 w-0.5"></div>

        {{-- ── Level 2: Owner card ─────────────────────────────────────────── --}}
        @if($owner)
        @include('workspace.partials.member-card', ['member' => $owner, 'badge' => 'owner', 'badgeColor' => 'amber', 'spaceId' => null, 'spaceRole' => null, 'isOwner' => true])
        @endif

        {{-- connector down to spaces row --}}
        @if($spaces->isNotEmpty())
        <div class="connector-v h-8 w-0.5"></div>
        @endif
    </div>

    {{-- ── Level 3: Spaces row ──────────────────────────────────────────── --}}
    @if($spaces->isNotEmpty())
    <div class="relative flex flex-col items-center">
        {{-- Horizontal bar spanning all spaces --}}
        <div class="w-full flex items-center justify-center">
            <div class="w-3/4 connector-h h-0.5 max-w-5xl"></div>
        </div>

        {{-- Spaces --}}
        <div class="flex flex-wrap justify-center gap-6 mt-0 w-full px-4">
            @foreach($spaces as $space)
            @php
                $spaceAdmins = $space->members->filter(fn($u) => $u->pivot->role === 'space_admin');
                $spaceMembers = $space->members->filter(fn($u) => $u->pivot->role !== 'space_admin');
            @endphp
            <div class="flex flex-col items-center min-w-[220px] max-w-[280px] flex-1">
                {{-- connector up from space card --}}
                <div class="connector-v h-6 w-0.5"></div>

                {{-- Space header card — no overflow-hidden so dropdowns can escape --}}
                <div class="drop-zone w-full bg-white border-2 border-slate-200 rounded-2xl shadow-sm"
                     data-space-id="{{ $space->id }}"
                     data-drop-role="member"
                     id="space-drop-{{ $space->id }}">
                    <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-4 py-3 border-b border-slate-200 flex items-center rounded-t-2xl gap-3">
                        <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-sm">
                            {{ strtoupper(substr($space->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-extrabold text-sm text-slate-800 truncate">{{ $space->name }}</div>
                            <div class="text-[10px] text-slate-400 font-bold">{{ $space->members->count() }} members</div>
                        </div>
                    </div>

                    {{-- Space Admins section --}}
                    <div class="px-3 py-2 bg-purple-50/50">
                        <div class="text-[9px] font-black text-purple-400 uppercase tracking-widest mb-1.5 px-1">Space Admins</div>
                        <div class="drop-zone min-h-[40px] rounded-xl p-1 space-y-1"
                             data-space-id="{{ $space->id }}"
                             data-drop-role="space_admin"
                             id="drop-{{ $space->id }}-admin">
                            @forelse($spaceAdmins as $sm)
                                @include('workspace.partials.member-card', [
                                    'member'    => $sm,
                                    'badge'     => 'space_admin',
                                    'badgeColor'=> 'purple',
                                    'spaceId'   => $space->id,
                                    'spaceRole' => $sm->pivot->role,
                                    'isOwner'   => false,
                                ])
                            @empty
                                <div class="text-center text-[10px] text-slate-300 font-bold py-2 italic">Drop here</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Space Members section --}}
                    <div class="px-3 py-2">
                        <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 px-1">Members</div>
                        <div class="drop-zone min-h-[40px] rounded-xl p-1 space-y-1"
                             data-space-id="{{ $space->id }}"
                             data-drop-role="member"
                             id="drop-{{ $space->id }}-member">
                            @forelse($spaceMembers as $sm)
                                @include('workspace.partials.member-card', [
                                    'member'    => $sm,
                                    'badge'     => 'member',
                                    'badgeColor'=> 'indigo',
                                    'spaceId'   => $space->id,
                                    'spaceRole' => $sm->pivot->role,
                                    'isOwner'   => false,
                                ])
                            @empty
                                <div class="text-center text-[10px] text-slate-300 font-bold py-2 italic">Drop here</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Guests section ───────────────────────────────────────────────── --}}
    <div class="mt-6 flex flex-col items-center">
        <div class="connector-v h-6 w-0.5"></div>
        <div class="w-full max-w-3xl">
            <div class="drop-zone bg-slate-50 border border-slate-200 rounded-2xl p-4 min-h-[100px]"
                 data-space-id="null"
                 data-drop-role="guest"
                 id="drop-guest">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 px-1 flex items-center gap-2">
                    <i class='bx bx-user text-sm'></i> Guests (no space access)
                </div>
                <div class="flex flex-wrap gap-2">
                    @forelse($guests as $gm)
                        @include('workspace.partials.member-card', [
                            'member'    => $gm,
                            'badge'     => 'guest',
                            'badgeColor'=> 'slate',
                            'spaceId'   => null,
                            'spaceRole' => null,
                            'isOwner'   => false,
                        ])
                    @empty
                        <div class="w-full text-center py-4 text-xs font-bold text-slate-300 italic">No guests</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
{{-- ── END ORG CHART ──────────────────────────────────────────────────────── --}}


{{-- ═══════════ MODALS ══════════════════════════════════════════════════════ --}}

{{-- Invite Modal --}}
@if($role === 'owner')
<div x-data="{ open: false }"
     x-on:open-invite-modal.window="open = true"
     @keydown.escape.window="open = false"
     class="relative z-[100]" role="dialog" aria-modal="true">
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity pointer-events-auto"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
        <div class="flex min-h-full items-end justify-center p-4 sm:items-center sm:p-0" x-show="open" x-cloak>
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg pointer-events-auto flex flex-col">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-extrabold text-lg text-slate-800">Invite Members</h3>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors"><i class='bx bx-x text-2xl'></i></button>
                </div>
                <div class="p-6">
                    <p class="text-sm text-slate-500 font-medium mb-6">Share this 8-character invite code with your team. They can enter it on their dashboard to join instantly as a guest.</p>
                    <div class="mb-6">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Join Code</label>
                        <div class="flex items-center gap-3">
                            <div class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 font-mono font-bold text-lg text-slate-800 tracking-widest text-center select-all">{{ $workspace->join_code }}</div>
                            <form method="POST" action="{{ route('workspace.regenerateCode', $workspace) }}">
                                @csrf
                                <button type="submit" class="p-3 bg-white border border-slate-200 rounded-xl text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 hover:border-indigo-200 transition-colors" title="Regenerate Code"><i class='bx bx-refresh text-xl'></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="flex justify-end pt-2 border-t border-slate-100 mt-6">
                        <button type="button" @click="open = false" class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors w-full text-center">Done</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Remove Member Modal --}}
<div x-data="{ open: false, url: '', name: '' }"
     x-on:open-remove-member-modal.window="open = true; url = $event.detail.url; name = $event.detail.name"
     @keydown.escape.window="open = false"
     class="relative z-[100]" role="dialog" aria-modal="true">
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity pointer-events-auto"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
        <div class="flex min-h-full items-end justify-center p-4 sm:items-center sm:p-0" x-show="open" x-cloak>
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm pointer-events-auto">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class='bx bx-user-minus text-xl text-red-600'></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-lg font-extrabold leading-6 text-slate-800">Remove Member</h3>
                            <div class="mt-2">
                                <p class="text-sm font-medium text-slate-500">Are you sure you want to remove <span class="font-bold text-slate-700" x-text="name"></span>? They will lose access to the workspace and all spaces.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <form method="POST" :action="url" class="w-full sm:w-auto sm:ml-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:w-auto transition-colors">Remove</button>
                    </form>
                    <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════ Workspace Settings Modal ════════════════════════════════════ --}}
@if($role === 'owner')
<div x-data="{ open: false }"
     x-on:open-ws-settings-modal.window="open = true"
     @keydown.escape.window="open = false"
     class="relative z-[100]" role="dialog" aria-modal="true">
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity pointer-events-auto"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
        <div class="flex min-h-full items-end justify-center p-4 sm:items-center sm:p-0" x-show="open" x-cloak>
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md pointer-events-auto">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                            <i class='bx bx-cog text-lg'></i>
                        </div>
                        <h3 class="font-extrabold text-lg text-slate-800">Workspace Settings</h3>
                    </div>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors"><i class='bx bx-x text-2xl'></i></button>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('workspace.settings.update', $workspace) }}">
                        @csrf
                        <div class="space-y-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800">Allow Space Admins to Manage Members</h4>
                                    <p class="text-xs text-slate-500 font-medium mt-1">When enabled, Space Admins can add and remove members from their assigned spaces. Workspace Owner always retains full control.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                                    <input type="checkbox" name="allow_space_admin_add_members" value="1" class="sr-only peer" {{ $workspace->allow_space_admin_add_members ? 'checked' : '' }} onchange="this.form.submit()">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>

                            <div class="flex items-start justify-between gap-4 border-t border-slate-100 pt-5">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800">Allow Space Admins to Upgrade Guests</h4>
                                    <p class="text-xs text-slate-500 font-medium mt-1">When enabled, Space Admins can add guest users to their spaces, promoting them to full space members.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                                    <input type="checkbox" name="allow_space_admin_add_guests" value="1" class="sr-only peer" {{ $workspace->allow_space_admin_add_guests ? 'checked' : '' }} onchange="this.form.submit()">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="bg-slate-50 px-6 py-3 flex justify-end rounded-b-2xl">
                    <button type="button" @click="open = false" class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@if($role === 'owner')
@include('workspace.partials.transfer-script')
@include('workspace.partials.transfer-modal')
@include('workspace.partials.transfer-select-modal')
@include('workspace.partials.manage-modal')
@endif

@endsection
