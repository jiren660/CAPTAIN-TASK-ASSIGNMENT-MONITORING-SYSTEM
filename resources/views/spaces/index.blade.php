@extends('layouts.app')

@section('title', 'Spaces')
@section('header_title', 'Spaces Management')

@section('content')
    <div class="mb-6 flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-black text-slate-800">Spaces</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Manage departments, teams, or projects in {{ $workspace->name }}.</p>
        </div>
        @if($workspace->pivot->workspace_role === 'owner')
        <button type="button" @click="$dispatch('open-create-space-modal')" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition-colors shadow-sm flex items-center gap-2">
            <i class='bx bx-plus-circle'></i> Create Space
        </button>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($spaces as $space)
            <div class="relative block bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md hover:border-indigo-200 transition-all group">
                <a href="{{ route('spaces.show', $space) }}" data-nav-link class="absolute inset-0 rounded-2xl z-0"></a>
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl font-black group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            {{ strtoupper(substr($space->name, 0, 1)) }}
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">{{ $space->members_count }} Members</span>
                            @if($workspace->pivot->workspace_role === 'owner')
                            <button type="button"
                                    @click.prevent="$dispatch('open-delete-space-modal', { name: '{{ addslashes($space->name) }}', id: '{{ $space->id }}' })"
                                    class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-300 hover:bg-red-50 hover:text-red-500 transition-colors"
                                    title="Delete Space">
                                <i class='bx bx-trash text-base'></i>
                            </button>
                            @endif
                        </div>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">{{ $space->name }}</h3>
                    <p class="text-sm text-slate-500 font-medium line-clamp-2">{{ $space->description ?: 'No description provided.' }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 flex flex-col items-center justify-center bg-white border border-slate-200 border-dashed rounded-3xl">
                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-300 text-3xl mb-4">
                    <i class='bx bx-layer'></i>
                </div>
                <p class="text-slate-500 font-bold">No spaces created yet.</p>
                <p class="text-slate-400 text-sm mt-1 mb-4">Spaces help organize your workspace members into functional groups.</p>
                @if($workspace->pivot->workspace_role === 'owner')
                <button type="button" @click="$dispatch('open-create-space-modal')" class="px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded-xl font-bold text-sm transition-colors">
                    Create your first space
                </button>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Create Space Modal -->
    @if($workspace->pivot->workspace_role === 'owner')
    <div x-data="{ open: false }"
         x-on:open-create-space-modal.window="open = true"
         @keydown.escape.window="open = false"
         class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div x-show="open" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/50 transition-opacity pointer-events-auto"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0" x-show="open" x-cloak>
                <div x-show="open" x-cloak @click.away="open = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg pointer-events-auto flex flex-col">
                    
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
@endsection
