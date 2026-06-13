{{-- Manage Member Modal (replaces the kebab menu dropdown) --}}
@if($role === 'owner')
<div x-data="{
        open: false,
        userId: '',
        rawId: '',
        userName: '',
        workspaceRole: '',
        spaceId: 'null',
        spaceRole: 'member',
        removeUrl: ''
     }"
     x-on:open-manage-modal.window="
        open = true;
        userId = $event.detail.userId;
        rawId = $event.detail.rawId;
        userName = $event.detail.userName;
        workspaceRole = $event.detail.workspaceRole;
        spaceId = $event.detail.spaceId;
        spaceRole = $event.detail.spaceRole;
        removeUrl = $event.detail.removeUrl;
     "
     @keydown.escape.window="open = false"
     class="relative z-[200]" role="dialog" aria-modal="true">

    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 transition-opacity pointer-events-auto"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
        <div class="flex min-h-full items-end justify-center p-4 sm:items-center sm:p-0" x-show="open" x-cloak>
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-250" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                 class="relative transform rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm pointer-events-auto overflow-hidden border border-slate-100">

                {{-- Header --}}
                <div class="px-6 py-5 border-b border-slate-100 flex items-start gap-4 bg-slate-50/70">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 text-slate-600 flex items-center justify-center shrink-0">
                        <i class='bx bx-user-circle text-xl'></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-extrabold text-slate-800 text-base truncate" x-text="userName"></h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Manage member actions</p>
                    </div>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>

                {{-- Body (Actions) --}}
                <div class="px-3 py-3 space-y-1">
                    <div class="px-3 pt-2 pb-1 text-[9px] font-black text-slate-400 uppercase tracking-widest">Workspace Role</div>
                    
                    <form method="POST" action="{{ route('workspace.members.updateRole', $workspace) }}">
                        @csrf
                        <input type="hidden" name="user_id" :value="rawId">
                        
                        <template x-if="workspaceRole !== 'space_admin'">
                            <button type="submit" name="workspace_role" value="space_admin" class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center shrink-0"><i class='bx bx-shield-quarter text-purple-600 text-lg'></i></div>
                                Make Space Admin
                            </button>
                        </template>

                        <template x-if="workspaceRole !== 'member'">
                            <button type="submit" name="workspace_role" value="member" class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0"><i class='bx bx-user text-indigo-600 text-lg'></i></div>
                                Make Member
                            </button>
                        </template>

                        <template x-if="workspaceRole !== 'guest'">
                            <button type="submit" name="workspace_role" value="guest" class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center shrink-0"><i class='bx bx-user-x text-slate-500 text-lg'></i></div>
                                Make Guest
                            </button>
                        </template>
                    </form>

                    <div class="px-3 pt-3 pb-1 mt-2 border-t border-slate-100 text-[9px] font-black text-slate-400 uppercase tracking-widest">Space & Access</div>
                    
                    <button type="button" 
                            @click="open = false; setTimeout(() => window.dispatchEvent(new CustomEvent('open-transfer-select-modal', { detail: { userId, userName, currentSpace: spaceId, currentRole: spaceRole } })), 150)"
                            class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-amber-50 transition-colors flex items-center gap-3 group">
                        <div class="w-8 h-8 rounded-lg bg-amber-50 group-hover:bg-amber-100 transition-colors flex items-center justify-center shrink-0"><i class='bx bx-transfer text-amber-600 text-lg'></i></div>
                        Transfer Space...
                    </button>

                    <button type="button" 
                            @click="open = false; setTimeout(() => window.dispatchEvent(new CustomEvent('open-remove-member-modal', { detail: { url: removeUrl, name: userName } })), 150)"
                            class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-bold text-red-600 hover:bg-red-50 transition-colors flex items-center gap-3 group mt-1">
                        <div class="w-8 h-8 rounded-lg bg-red-50 group-hover:bg-red-100 transition-colors flex items-center justify-center shrink-0"><i class='bx bx-user-minus text-red-600 text-lg'></i></div>
                        Remove from Workspace
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
