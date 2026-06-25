@extends('layouts.app')
@section('title', 'Create Project')
@section('header_title', 'Create Project')

@section('content')
<div class="max-w-2xl mx-auto pb-12">
    
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-400 hover:text-indigo-600 transition-colors mb-4">
            <i class='bx bx-left-arrow-alt text-lg'></i> Back to Projects
        </a>
        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Create New Project</h1>
        <p class="text-slate-500 font-medium mt-1">Set up a new project container to start organizing related tasks.</p>

        @if($workspace->getUserRole(auth()->user()) !== 'owner')
        <div class="mt-3 flex items-start gap-2 bg-amber-50 border border-amber-200 rounded-2xl px-4 py-3">
            <i class='bx bx-info-circle text-amber-500 text-lg mt-0.5 shrink-0'></i>
            <p class="text-sm font-semibold text-amber-700">
                As a <strong>Space Admin</strong>, your project will require <strong>workspace owner approval</strong> before becoming active.
            </p>
        </div>
        @endif
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden relative">
        {{-- Decorative Top Border --}}
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-500"></div>

        <form method="POST" action="{{ route('projects.store') }}" class="p-8 space-y-6">
            @csrf
            
            {{-- Project Name --}}
            <div>
                <label class="block text-sm font-black text-slate-700 mb-2" for="name">Project Name <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class='bx bx-folder'></i>
                    </div>
                    <input id="name" type="text" name="name" required autofocus value="{{ old('name') }}"
                           class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 placeholder-slate-400 transition-all shadow-sm"
                           placeholder="e.g. Q3 Marketing Campaign">
                </div>
            </div>

            {{-- Assign Space (Optional) --}}
            <div>
                <label class="block text-sm font-black text-slate-700 mb-2" for="space_id">Assign to Space <span class="text-slate-400 font-medium ml-1">(Optional)</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class='bx bx-layer'></i>
                    </div>
                    <select id="space_id" name="space_id"
                            class="w-full pl-11 pr-10 py-3 rounded-2xl border border-slate-200 text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 bg-white appearance-none cursor-pointer transition-all shadow-sm">
                        <option value="">— No Space (Standalone Project) —</option>
                        @foreach($spaces as $space)
                            <option value="{{ $space->id }}" {{ old('space_id') == $space->id ? 'selected' : '' }}>{{ $space->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                        <i class='bx bx-chevron-down text-lg'></i>
                    </div>
                </div>
                <p class="text-[11px] font-bold text-slate-400 mt-2">Leave blank to create a standalone project not tied to any space.</p>
            </div>

            {{-- Due Date (optional time) --}}
            @php
                $oldDueHour = '12';
                $oldDueMin  = '00';
                $oldDuePeriod = 'PM';

                $oldDueTime = old('due_time');
                if ($oldDueTime && preg_match('/^(\d{2}):(\d{2})$/', $oldDueTime, $m)) {
                    $h24 = (int)$m[1];
                    $oldDueMin = $m[2];
                    if ($h24 >= 12) {
                        $oldDuePeriod = 'PM';
                        $oldDueHour   = $h24 > 12 ? sprintf('%02d', $h24 - 12) : '12';
                    } else {
                        $oldDuePeriod = 'AM';
                        $oldDueHour   = $h24 === 0 ? '12' : sprintf('%02d', $h24);
                    }
                }
            @endphp
            <div x-data="{ hasDueTime: {{ old('due_time') ? 'true' : 'false' }} }">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-black text-slate-700" for="due_date">
                        Due Date <span class="text-slate-400 font-medium ml-1">(Optional)</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-bold text-indigo-600 hover:text-indigo-700 select-none">
                        <input type="checkbox" x-model="hasDueTime" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5">
                        <span>Add Time</span>
                    </label>
                </div>
                <div class="flex flex-wrap gap-2">
                    <div class="relative flex-1 min-w-[180px]">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class='bx bx-calendar'></i>
                        </div>
                        <input id="due_date" type="date" name="due_date" value="{{ old('due_date') }}"
                               min="{{ date('Y-m-d') }}"
                               class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all shadow-sm text-slate-700">
                    </div>

                    {{-- Optional time picker --}}
                    <div x-show="hasDueTime"
                         x-data="{
                             hour:   '{{ $oldDueHour }}',
                             minute: '{{ $oldDueMin }}',
                             period: '{{ $oldDuePeriod }}',
                             get formattedTime() {
                                 let h = parseInt(this.hour);
                                 if (this.period === 'PM' && h < 12) h += 12;
                                 if (this.period === 'AM' && h === 12) h = 0;
                                 return String(h).padStart(2, '0') + ':' + this.minute;
                             }
                         }"
                         class="flex gap-1 items-center bg-slate-50 border border-slate-200 rounded-2xl px-3 py-2 shrink-0 min-w-[175px] shadow-sm"
                         x-transition>
                        <select x-model="hour" class="bg-transparent border-0 py-1 text-sm font-semibold focus:ring-0 w-11 focus:outline-none text-slate-700">
                            @for($h = 1; $h <= 12; $h++)
                                <option value="{{ sprintf('%02d', $h) }}">{{ $h }}</option>
                            @endfor
                        </select>
                        <span class="text-slate-400 font-bold">:</span>
                        <select x-model="minute" class="bg-transparent border-0 py-1 text-sm font-semibold focus:ring-0 w-12 focus:outline-none text-slate-700">
                            @for($m = 0; $m <= 50; $m += 10)
                                <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                            @endfor
                        </select>
                        <select x-model="period" class="bg-transparent border-0 py-1 text-sm font-bold focus:ring-0 w-14 focus:outline-none text-slate-700">
                            <option value="AM">AM</option>
                            <option value="PM">PM</option>
                        </select>
                        <input type="hidden" name="due_time" :value="formattedTime">
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-black text-slate-700 mb-2" for="description">Project Description <span class="text-slate-400 font-medium ml-1">(Optional)</span></label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 placeholder-slate-400 resize-none transition-all shadow-sm"
                          placeholder="Briefly describe the goals or purpose of this project...">{{ old('description') }}</textarea>
            </div>

            {{-- Form Actions --}}
            <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('projects.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="group relative inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-indigo-600 text-white rounded-2xl font-black text-sm shadow-lg shadow-indigo-200 hover:shadow-xl hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
                    <i class='bx bx-check text-xl relative z-10'></i>
                    <span class="relative z-10">
                        {{ $workspace->getUserRole(auth()->user()) === 'owner' ? 'Create Project' : 'Submit for Approval' }}
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
