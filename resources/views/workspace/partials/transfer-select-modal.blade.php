{{-- Transfer Selection Modal (Manual transfer option via 3-dots) --}}
<div x-data="{
        open: false,
        userId: null,
        userName: '',
        currentSpace: null,
        currentRole: 'member',
        targetSpaceId: 'null',
        targetRole: 'member'
    }"
     x-on:open-transfer-select-modal.window="
        open = true;
        userId = $event.detail.userId;
        userName = $event.detail.userName;
        currentSpace = $event.detail.currentSpace;
        currentRole = $event.detail.currentRole;
        targetSpaceId = currentSpace;
        targetRole = currentRole;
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
                 class="relative transform rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md pointer-events-auto overflow-hidden">

                {{-- Header --}}
                <div class="px-6 py-5 border-b border-slate-100 flex items-start gap-4 bg-slate-50/70">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center shrink-0">
                        <i class='bx bx-transfer-alt text-xl text-indigo-600'></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-extrabold text-slate-800 text-base">Transfer Member</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Move <span class="font-bold text-slate-700" x-text="userName"></span> to a different space.</p>
                    </div>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>

                {{-- Body --}}
                <div class="px-6 py-5 space-y-5">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Target Space</label>
                        <select x-model="targetSpaceId" class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 font-bold">
                            <option value="null">Make Guest (No Space)</option>
                            @foreach($spaces as $space)
                                <option value="{{ $space->id }}">{{ $space->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="targetSpaceId !== 'null'" x-collapse>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Role in Space</label>
                        <select x-model="targetRole" class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 font-bold">
                            <option value="member">Member</option>
                            <option value="space_admin">Space Admin</option>
                        </select>
                    </div>
                    
                    <div x-show="currentRole === 'space_admin' && targetSpaceId !== currentSpace" class="bg-amber-50 border border-amber-200 rounded-xl p-3 flex items-start gap-2.5 mt-2">
                        <i class='bx bx-error text-amber-500 mt-0.5'></i>
                        <p class="text-xs text-amber-800 font-medium leading-relaxed">
                            Transferring this Space Admin will unassign their tasks. They will be notified.
                        </p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="bg-slate-50 px-6 py-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" @click="open = false"
                            class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors text-sm">
                        Cancel
                    </button>
                    <button type="button"
                            @click="
                                open = false;
                                pendingTransfer = {
                                    userId: userId,
                                    userName: userName,
                                    targetSpaceId: targetSpaceId === 'null' ? null : targetSpaceId,
                                    targetRole: targetSpaceId === 'null' ? 'guest' : targetRole
                                };
                                executeTransfer();
                            "
                            :disabled="currentSpace === targetSpaceId && currentRole === targetRole"
                            class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors text-sm flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class='bx bx-check'></i> Apply Transfer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
