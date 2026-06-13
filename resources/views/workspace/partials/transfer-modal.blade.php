<div x-data="{ open: false }"
     x-on:open-transfer-modal.window="open = true"
     @keydown.escape.window="open = false"
     class="relative z-[200]" role="dialog" aria-modal="true">

    <div x-show="open" x-cloak
         x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 pointer-events-auto"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
        <div class="flex min-h-full items-end justify-center p-4 sm:items-center sm:p-0" x-show="open" x-cloak>
            <div x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                 class="relative transform rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md pointer-events-auto overflow-hidden">

                {{-- Header --}}
                <div class="px-6 py-5 border-b border-slate-100 flex items-start gap-4 bg-amber-50/70">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                        <i class='bx bx-transfer text-xl text-amber-600'></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-extrabold text-slate-800">Confirm Member Transfer</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Review the impact before proceeding.</p>
                    </div>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>

                {{-- Body --}}
                <div class="px-6 py-5 space-y-4">
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-start gap-3">
                        <i class='bx bx-error text-amber-500 text-lg shrink-0 mt-0.5'></i>
                        <p class="text-sm text-amber-800 font-medium leading-relaxed">
                            Tasks assigned to
                            <strong id="tm-member-name" class="font-black text-amber-900">this member</strong>
                            by their current Space Admin will be <strong class="font-black">unassigned</strong>.
                            The Space Admin will be notified of this action.
                        </p>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 flex items-center gap-3">
                        <i class='bx bx-right-arrow-alt text-indigo-500 text-lg shrink-0'></i>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-slate-400">New Assignment</div>
                            <div class="font-bold text-sm text-slate-700" id="tm-destination">—</div>
                        </div>
                    </div>

                    <div>
                        <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Current Ongoing Tasks</div>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs text-slate-400 font-medium italic">
                            Task tracking will be available once the task module is connected.
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 cursor-pointer select-none group">
                        <input type="checkbox" id="tm-skip-checkbox"
                               class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                               onchange="skipTransferWarning = this.checked">
                        <span class="text-xs font-bold text-slate-500 group-hover:text-slate-700 transition-colors">
                            Don't show this again
                            <span class="font-normal text-slate-400">(resets when page is refreshed)</span>
                        </span>
                    </label>
                </div>

                {{-- Footer --}}
                <div class="bg-slate-50 px-6 py-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" @click="open = false"
                            class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors text-sm">
                        Cancel
                    </button>
                    <button type="button"
                            @click="open = false; executeTransfer()"
                            class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors text-sm flex items-center gap-2">
                        <i class='bx bx-transfer'></i> Confirm Transfer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
