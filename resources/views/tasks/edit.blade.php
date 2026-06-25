@extends('layouts.app')
@section('title', 'Edit Task')
@section('header_title', 'Edit Task')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-lg text-slate-800">Edit Task</h2>
                <p class="text-sm text-slate-500 mt-0.5 truncate">{{ $task->title }}</p>
            </div>
            <a href="{{ route('tasks.show', $task) }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <i class='bx bx-arrow-back'></i> Back
            </a>
        </div>

        <form method="POST" action="{{ route('tasks.update', $task) }}" class="p-6 space-y-5">
            @csrf @method('PUT')

            {{-- Title --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5" for="title">Task Title <span class="text-red-500">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title', $task->title) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border @error('title') border-red-400 @else border-slate-200 @enderror text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @error('title') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Project (optional) --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Project <span class="text-slate-400 font-medium ml-1">(Optional)</span></label>
                <select name="project_id"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                    <option value="">— No Project (Standalone Task) —</option>
                    @foreach($spaces as $space)
                        @if($space->projects->count())
                            <optgroup label="{{ $space->name }}">
                                @foreach($space->projects as $project)
                                    <option value="{{ $project->id }}" @selected(old('project_id', $task->project_id) == $project->id)>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    @endforeach
                    @if($standaloneProjects->count())
                        <optgroup label="Standalone Projects">
                            @foreach($standaloneProjects as $project)
                                <option value="{{ $project->id }}" @selected(old('project_id', $task->project_id) == $project->id)>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5" for="description">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none">{{ old('description', $task->description) }}</textarea>
            </div>

            {{-- Status + Priority --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Status</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        @foreach(['To Do','In Progress','In Review','Done','Blocked'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $task->status)===$st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Priority</label>
                    <select name="priority" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        @foreach(['low','medium','high','urgent'] as $p)
                            <option value="{{ $p }}" @selected(old('priority', $task->priority)===$p)>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Due Date & Time --}}
            @php
                $dueHasTime = old('due_time') || ($task->due_date && $task->due_date->format('H:i:s') !== '00:00:00');

                $oldDueHour = '12';
                $oldDueMin = '00';
                $oldDuePeriod = 'PM';

                $dueTimeVal = old('due_time', $task->due_date ? $task->due_date->format('H:i') : '');
                if ($dueTimeVal && preg_match('/^(\d{2}):(\d{2})$/', $dueTimeVal, $matches)) {
                    $h24 = (int)$matches[1];
                    $mVal = round((int)$matches[2] / 10) * 10;
                    if ($mVal >= 60) $mVal = 50;
                    $oldDueMin = sprintf('%02d', $mVal);
                    if ($h24 >= 12) {
                        $oldDuePeriod = 'PM';
                        $oldDueHour = $h24 > 12 ? sprintf('%02d', $h24 - 12) : '12';
                    } else {
                        $oldDuePeriod = 'AM';
                        $oldDueHour = $h24 === 0 ? '12' : sprintf('%02d', $h24);
                    }
                }
            @endphp
            <div x-data="{ hasEndTime: {{ $dueHasTime ? 'true' : 'false' }} }">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-bold text-slate-700" for="due_date">Due Date</label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-bold text-indigo-600 hover:text-indigo-700 select-none">
                            <input type="checkbox" x-model="hasEndTime" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5">
                            <span>Add Time</span>
                        </label>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                               class="flex-1 min-w-[140px] px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <div x-show="hasEndTime" x-data="{
                            hour: '{{ $oldDueHour }}',
                            minute: '{{ $oldDueMin }}',
                            period: '{{ $oldDuePeriod }}',
                            get formattedTime() {
                                let h = parseInt(this.hour);
                                if (this.period === 'PM' && h < 12) h += 12;
                                if (this.period === 'AM' && h === 12) h = 0;
                                const hrStr = String(h).padStart(2, '0');
                                return `${hrStr}:${this.minute}`;
                            }
                        }" class="flex gap-1 items-center justify-center bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1 sm:py-0 shrink-0 min-w-[165px]" x-transition>
                            <select x-model="hour" class="bg-transparent border-0 py-1.5 text-sm font-medium focus:ring-0 w-11 focus:outline-none text-slate-700">
                                @for($h = 1; $h <= 12; $h++)
                                    <option value="{{ sprintf('%02d', $h) }}">{{ $h }}</option>
                                @endfor
                            </select>
                            <span class="text-slate-400 font-bold">:</span>
                            <select x-model="minute" class="bg-transparent border-0 py-1.5 text-sm font-medium focus:ring-0 w-12 focus:outline-none text-slate-700">
                                @for($m = 0; $m <= 50; $m += 10)
                                    <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                @endfor
                            </select>
                            <select x-model="period" class="bg-transparent border-0 py-1.5 text-sm font-bold focus:ring-0 w-14 focus:outline-none text-slate-700">
                                <option value="AM">AM</option>
                                <option value="PM">PM</option>
                            </select>
                            <input type="hidden" name="due_time" :value="formattedTime">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Estimated Time --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Estimated Time (minutes)</label>
                <input type="number" name="estimated_minutes" value="{{ old('estimated_minutes', $task->estimated_minutes) }}" min="0"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- Assignees --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Assignees</label>
                @php $assignedIds = old('assignees', $task->assignees->pluck('id')->toArray()); @endphp
                <div x-data="{
                    search: '',
                    members: [
                        @foreach($members as $member)
                        {
                            id: {{ $member->id }},
                            name: '{{ addslashes($member->first_name . ' ' . $member->last_name) }}',
                            email: '{{ addslashes($member->email) }}',
                            avatar: 'https://ui-avatars.com/api/?name={{ urlencode($member->first_name.'+'.$member->last_name) }}&background=e0e7ff&color=4f46e5&size=56',
                            selected: {{ in_array($member->id, $assignedIds) ? 'true' : 'false' }}
                         },
                        @endforeach
                    ],
                    get filteredMembers() {
                        if (!this.search.trim()) return this.members;
                        const q = this.search.toLowerCase();
                        return this.members.filter(m => m.name.toLowerCase().includes(q) || m.email.toLowerCase().includes(q));
                    }
                }" class="space-y-3">
                    
                    {{-- Search Input --}}
                    <div class="relative">
                        <i class='bx bx-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base'></i>
                        <input type="text" x-model="search" placeholder="Search team members by name or email..."
                               class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white placeholder-slate-400">
                    </div>

                    {{-- Members List Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto border border-slate-200 rounded-xl p-3 bg-slate-50">
                        <template x-for="member in filteredMembers" :key="member.id">
                            <div @click="member.selected = !member.selected"
                                 :class="member.selected ? 'bg-indigo-50 border-indigo-200 ring-1 ring-indigo-500/10' : 'bg-white border-slate-200 hover:bg-slate-100/50'"
                                 class="flex items-center justify-between px-3 py-2 rounded-xl border cursor-pointer select-none transition-all duration-150">
                                
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img :src="member.avatar" class="w-7 h-7 rounded-full shrink-0 border border-slate-100" alt="">
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-slate-800 truncate" x-text="member.name"></div>
                                        <div class="text-[11px] font-bold text-slate-400 truncate" x-text="member.email"></div>
                                    </div>
                                </div>

                                {{-- Custom checkbox --}}
                                <div class="flex items-center justify-center shrink-0 ml-2">
                                    <input type="checkbox" name="assignees[]" :value="member.id" :checked="member.selected" class="hidden">
                                    <div :class="member.selected ? 'bg-indigo-600 border-transparent text-white' : 'bg-white border-slate-300 text-transparent'"
                                         class="w-5 h-5 rounded-md border flex items-center justify-center transition-all duration-150">
                                        <i class='bx bx-check text-base font-black'></i>
                                    </div>
                                </div>

                            </div>
                        </template>
                        
                        <div x-show="filteredMembers.length === 0" class="col-span-2 py-8 text-center text-slate-400 font-bold text-sm">
                            <i class='bx bx-user-x text-3xl block mb-1'></i> No matching team members found
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <a href="{{ route('tasks.show', $task) }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 transition-colors">Cancel</a>
                <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-sm hover:bg-indigo-700 transition-colors">
                    <i class='bx bx-save'></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
