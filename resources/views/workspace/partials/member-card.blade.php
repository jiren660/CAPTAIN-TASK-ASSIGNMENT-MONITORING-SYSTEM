@php
/**
 * Member card partial for org chart.
 *
 * Props:
 *   $member      - User model (with pivot)
 *   $badge       - 'owner' | 'space_admin' | 'member' | 'guest'
 *   $badgeColor  - 'amber' | 'purple' | 'indigo' | 'slate'
 *   $spaceId     - int|null
 *   $spaceRole   - 'space_admin'|'member'|null
 *   $isOwner     - bool
 */
$badgeClasses = [
    'amber'  => 'bg-amber-50 text-amber-700 border-amber-100',
    'purple' => 'bg-purple-50 text-purple-700 border-purple-100',
    'indigo' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
    'slate'  => 'bg-slate-100 text-slate-600 border-slate-200',
];
$badgeClass = $badgeClasses[$badgeColor] ?? $badgeClasses['slate'];

$badgeLabel = [
    'owner'       => 'Owner',
    'space_admin' => 'Space Admin',
    'member'      => 'Member',
    'guest'       => 'Guest',
][$badge] ?? ucfirst($badge);

$memberRole = $member->pivot->workspace_role ?? 'guest';
$canManage  = ($role ?? '') === 'owner' && !$isOwner && $member->id !== auth()->id();
$roleUrl    = route('workspace.members.updateRole', $workspace);
$removeUrl  = route('workspace.members.remove', [$workspace, $member]);
$fullName   = addslashes($member->first_name . ' ' . $member->last_name);
@endphp

<div class="member-card org-node bg-white border border-slate-200 rounded-xl px-3 py-2 flex items-center gap-2.5 shadow-sm hover:shadow-md group relative"
     draggable="{{ !$isOwner && $canManage ? 'true' : 'false' }}"
     data-user-id="{{ $member->getRouteKey() }}"
     data-user-name="{{ $member->first_name }} {{ $member->last_name }}"
     data-space-id="{{ $spaceId ?? 'null' }}"
     data-space-role="{{ $spaceRole ?? '' }}">

    {{-- Avatar --}}
    <img src="https://ui-avatars.com/api/?name={{ urlencode($member->first_name . '+' . $member->last_name) }}&background=e0e7ff&color=4f46e5&size=64"
         class="w-8 h-8 rounded-full shrink-0 ring-2 ring-white" alt="">

    {{-- Name + badge --}}
    <div class="flex-1 min-w-0">
        <div class="font-bold text-slate-800 text-xs truncate flex items-center gap-1">
            {{ $member->first_name }} {{ $member->last_name }}
            @if($member->id === auth()->id())
                <span class="text-[9px] text-slate-400 font-black">(You)</span>
            @endif
        </div>
        <span class="inline-block mt-0.5 px-1.5 py-0 rounded text-[9px] font-black uppercase tracking-wide border {{ $badgeClass }}">{{ $badgeLabel }}</span>
    </div>

    {{-- Three-dot management button (single button, no gear overlap) --}}
    @if($canManage)
    <div x-data class="shrink-0 relative">
        <button type="button"
                @click.stop="window.dispatchEvent(new CustomEvent('open-manage-modal', { detail: { 
                    userId: '{{ $member->getRouteKey() }}', 
                    rawId: '{{ $member->id }}',
                    userName: '{!! $fullName !!}', 
                    workspaceRole: '{{ $memberRole }}',
                    spaceId: '{{ $spaceId ?? 'null' }}',
                    spaceRole: '{{ $spaceRole ?? 'member' }}',
                    removeUrl: '{{ $removeUrl }}'
                } }))"
                class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors focus:ring-2 focus:ring-indigo-100"
                title="Manage member">
            <i class='bx bx-dots-vertical-rounded text-base'></i>
        </button>
    </div>
    @endif
</div>
