@extends('layouts.app')

@section('title', 'Spaces')
@section('header_title', 'Spaces Management')

@section('content')
<div class="space-y-8 pb-12">

    {{-- ── Premium Hero Header ─────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 p-8 text-white shadow-xl">
        {{-- Glowing Orbs --}}
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
        <div class="absolute -bottom-20 -left-20 h-60 w-60 rounded-full bg-purple-400/30 blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-white/20 text-indigo-50 uppercase tracking-widest backdrop-blur-md mb-3 border border-white/10">
                    <i class='bx bx-layer'></i> Space Management
                </span>
                <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                    Your Spaces
                </h1>
                <p class="text-indigo-100 font-medium text-sm md:text-base mt-2 max-w-2xl">
                    Manage departments, teams, or projects in {{ $workspace->name }}. Group your workspace members into functional groups.
                </p>
            </div>
            
            @if($workspace->pivot->workspace_role === 'owner')
            <div class="flex items-center gap-3 shrink-0">
                <button type="button" @click="$dispatch('open-create-space-modal')" class="group relative inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white text-indigo-600 rounded-2xl font-extrabold text-sm shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-indigo-50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <i class='bx bx-plus-circle text-xl relative z-10'></i>
                    <span class="relative z-10">Create Space</span>
                </button>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Spaces Grid ────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($spaces as $space)
            <div class="group relative bg-white border border-slate-200 hover:border-indigo-400 rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                {{-- Background Glow --}}
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-50 rounded-full opacity-0 group-hover:opacity-100 group-hover:scale-150 transition-all duration-500"></div>
                
                <div class="relative z-10 flex-1 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div class="relative w-12 h-12 rounded-full overflow-hidden shadow-sm shrink-0 border border-slate-200" 
                             x-data="{ logoUrl: '{{ $space->logo ? Storage::url($space->logo) : '' }}' }" 
                             @space-logo-updated-{{ $space->id }}.window="logoUrl = $event.detail.url">
                            
                            <template x-if="logoUrl">
                                <img :src="logoUrl" class="w-full h-full object-cover" alt="Space Logo">
                            </template>
                            
                            <template x-if="!logoUrl">
                                <div class="w-full h-full bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white flex items-center justify-center text-xl font-black transition-colors duration-300">
                                    {{ strtoupper(substr($space->name, 0, 1)) }}
                                </div>
                            </template>

                        </div>
                        <div class="flex items-center gap-2 flex-wrap justify-end">
                            @if(in_array($space->id, $userSpaceIds))
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-black uppercase tracking-widest border border-emerald-100 shadow-sm select-none flex items-center gap-1">
                                <i class='bx bx-check-shield text-sm'></i> Your Space
                            </span>
                            @endif
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold shadow-sm select-none">
                                {{ $space->members_count }} Members
                            </span>
                            @if($workspace->pivot->workspace_role === 'owner')
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" @click.away="open = false" type="button" 
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-300 hover:bg-slate-100 hover:text-slate-600 transition-colors cursor-pointer focus:outline-none" 
                                            title="Space Actions">
                                        <i class='bx bx-dots-vertical-rounded text-lg'></i>
                                    </button>
                                    
                                    <div x-show="open" x-cloak
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="absolute right-0 mt-1 w-32 bg-white border border-slate-200 rounded-xl shadow-lg py-1 z-30">
                                        <button type="button" 
                                                @click="$dispatch('open-edit-space-modal', { id: '{{ $space->id }}', name: '{{ addslashes($space->name) }}', description: '{{ addslashes($space->description) }}', action: '{{ route('spaces.update', $space) }}' })"
                                                class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 flex items-center gap-1.5 transition-colors cursor-pointer select-none">
                                            <i class='bx bx-edit text-sm text-slate-400'></i> Edit Space
                                        </button>
                                        <button type="button" 
                                                @click="$dispatch('open-delete-space-modal', { name: '{{ addslashes($space->name) }}', action: '{{ route('spaces.destroy', $space) }}' })"
                                                class="w-full text-left px-4 py-2 text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-1.5 transition-colors cursor-pointer select-none">
                                            <i class='bx bx-trash text-sm text-red-500'></i> Delete Space
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <h3 class="font-black text-lg text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">{{ $space->name }}</h3>
                    <p class="text-sm font-medium text-slate-500 line-clamp-2 min-h-[40px] flex-1">
                        {{ $space->description ?: 'No description provided for this space.' }}
                    </p>
                    
                    <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                            <i class='bx bx-folder text-base text-slate-300'></i>
                            <span>{{ $space->projects->count() }} Projects</span>
                        </div>
                        <a href="{{ route('spaces.show', $space) }}" data-nav-link class="text-xs font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity transform translate-x-2 group-hover:translate-x-0">
                            View Space <i class='bx bx-right-arrow-alt text-sm'></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-24 text-center px-6 bg-white rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-24 h-24 rounded-full bg-indigo-50 text-indigo-200 flex items-center justify-center text-5xl mx-auto mb-6">
                    <i class='bx bx-layer'></i>
                </div>
                <h3 class="text-xl font-black text-slate-800 mb-2">No Spaces Yet</h3>
                <p class="text-slate-500 font-medium text-sm max-w-sm mx-auto">Spaces help organize your workspace members into functional groups.</p>
                @if($workspace->pivot->workspace_role === 'owner')
                <button type="button" @click="$dispatch('open-create-space-modal')" class="inline-flex items-center gap-2 mt-8 px-6 py-3 bg-indigo-600 text-white rounded-2xl text-sm font-bold hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                    <i class='bx bx-plus text-lg'></i> Create First Space
                </button>
                @endif
            </div>
        @endforelse
    </div>

</div>

<!-- Create Space Modal -->
@if($workspace->pivot->workspace_role === 'owner')
<div x-data="{ open: false }"
     x-show="open"
     x-on:open-create-space-modal.window="open = true"
     @keydown.escape.window="open = false"
     class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
    
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg flex flex-col">
                
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-extrabold text-lg text-slate-800">Create New Space</h3>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>
                
                <form method="POST" action="{{ route('spaces.store') }}" class="p-6 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Space Name</label>
                        <input name="name" type="text" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all"
                            placeholder="e.g. Marketing, Engineering">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Description <span class="text-slate-400 font-normal">(optional)</span></label>
                        <textarea name="description" rows="3"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all resize-none"
                            placeholder="What is the purpose of this space?"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="open = false"
                            class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                            Create Space
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    {{-- ── Delete Space Modal ──────────────────────────────────────────────── --}}
    <div x-data="{
            open: false,
            spaceName: '',
            spaceId: '',
            confirmInput: '',
            openModal(name, id) {
                this.spaceName = name;
                this.spaceId = id;
                this.confirmInput = '';
                this.open = true;
            }
         }"
         x-on:open-delete-space-modal.window="openModal($event.detail.name, $event.detail.id)"
         @keydown.escape.window="open = false"
         class="relative z-[200]">

        <div x-show="open" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity pointer-events-auto"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
            <div class="flex min-h-full items-center justify-center p-4" x-show="open" x-cloak>
                <div x-show="open" x-cloak @click.away="open = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                     class="relative bg-white rounded-2xl shadow-2xl sm:max-w-lg w-full pointer-events-auto overflow-hidden">

                    {{-- Red danger header --}}
                    <div class="bg-red-50 border-b border-red-100 px-6 py-5 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-xl shrink-0">
                            <i class='bx bx-trash'></i>
                        </div>
                        <div>
                            <h3 class="font-black text-lg text-slate-800">Delete Space</h3>
                            <p class="text-xs font-bold text-red-500 mt-0.5">This action cannot be undone.</p>
                        </div>
                        <button @click="open = false" class="ml-auto text-slate-400 hover:text-slate-600">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-5">
                        {{-- Warning --}}
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex gap-3">
                            <i class='bx bx-error text-amber-500 text-xl shrink-0 mt-0.5'></i>
                            <div class="text-sm text-amber-800 font-medium">
                                <p class="font-black mb-1">All members will be demoted to Guest.</p>
                                <p>Deleting this space will remove all space memberships and downgrade every member's workspace role to <strong>Guest</strong>. The space's projects and tasks will also be deleted.</p>
                            </div>
                        </div>

                        <form :action="'/spaces/' + spaceId" method="POST">
                            @csrf
                            @method('DELETE')

                            <div class="mb-4">
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">
                                    Type <span class="font-black text-red-600" x-text="spaceName"></span> to confirm:
                                </label>
                                <input type="text" name="confirm_name" x-model="confirmInput" required autocomplete="off"
                                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-400 focus:border-red-400 font-semibold text-sm outline-none transition-all"
                                       :placeholder="spaceName">
                                @error('confirm_name')
                                    <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                                <button type="button" @click="open = false"
                                    class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                                    Cancel
                                </button>
                                <button type="submit"
                                        :disabled="confirmInput !== spaceName"
                                        :class="confirmInput === spaceName
                                            ? 'bg-red-600 hover:bg-red-700 text-white cursor-pointer shadow-sm'
                                            : 'bg-red-200 text-red-400 cursor-not-allowed'"
                                        class="px-5 py-2.5 rounded-xl font-bold transition-all flex items-center gap-2">
                                    <i class='bx bx-trash'></i> Delete Space
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Edit Space Modal -->
@if($workspace->pivot->workspace_role === 'owner')
<div x-data="{ open: false, id: '', name: '', description: '', action: '' }"
     x-show="open"
     x-on:open-edit-space-modal.window="open = true; id = $event.detail.id; name = $event.detail.name; description = $event.detail.description; action = $event.detail.action"
     @keydown.escape.window="open = false"
     class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
    
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg flex flex-col">
                
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-extrabold text-lg text-slate-800">Edit Space</h3>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>
                
                <form method="POST" :action="action" class="p-6 space-y-5">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Space Name</label>
                        <input name="name" type="text" x-model="name" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all"
                            placeholder="e.g. Marketing, Engineering">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Description <span class="text-slate-400 font-normal">(optional)</span></label>
                        <textarea name="description" rows="3" x-model="description"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all resize-none"
                            placeholder="What is the purpose of this space?"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="open = false"
                            class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Delete Space Confirmation Modal -->
@if($workspace->pivot->workspace_role === 'owner')
<div x-data="{ open: false, name: '', action: '' }"
     x-show="open"
     x-on:open-delete-space-modal.window="open = true; name = $event.detail.name; action = $event.detail.action"
     @keydown.escape.window="open = false"
     class="relative z-[110]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
    
    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class='bx bx-trash text-xl text-red-600'></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title">Delete <span x-text="name"></span> permanently?</h3>
                            <div class="mt-2">
                                <p class="text-sm font-medium text-slate-500">This action cannot be undone. All projects and tasks belonging to this space will be deleted permanently.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex justify-end items-center gap-3 border-t border-slate-100">
                    <button type="button" @click="open = false" class="px-5 py-2.5 rounded-xl font-bold text-slate-700 bg-white border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors cursor-pointer whitespace-nowrap">Cancel</button>
                    <form method="POST" :action="action" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-white bg-red-600 hover:bg-red-700 shadow-sm transition-colors cursor-pointer whitespace-nowrap">Delete Space</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
