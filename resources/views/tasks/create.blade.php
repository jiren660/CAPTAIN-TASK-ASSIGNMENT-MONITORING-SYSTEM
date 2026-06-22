@extends('layouts.app')
@section('title', 'New Task')
@section('header_title', 'Create New Task')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
            <h2 class="font-extrabold text-lg text-slate-800">Task Details</h2>
            <p class="text-sm text-slate-500 mt-0.5">Fill in the information below to create a new task.</p>
        </div>

        <form method="POST" action="{{ route('tasks.store') }}" class="p-6 space-y-5">
            @csrf

            {{-- Title --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5" for="title">Task Title <span class="text-red-500">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus
                       class="w-full px-4 py-2.5 rounded-xl border @error('title') border-red-400 @else border-slate-200 @enderror text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 placeholder-slate-400"
                       placeholder="e.g. Design new landing page…">
                @error('title') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Project (optional, grouped by Space) --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5" for="project_id">
                    Project
                    <span class="text-slate-400 font-normal text-xs">(optional — leave blank for a standalone task)</span>
                </label>
                <select id="project_id" name="project_id"
                        class="w-full px-4 py-2.5 rounded-xl border @error('project_id') border-red-400 @else border-slate-200 @enderror text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                    <option value="">— No Project (Standalone Task) —</option>
                    @foreach($spaces as $space)
                        @if($space->projects->count())
                            <optgroup label="{{ $space->name }}">
                                @foreach($space->projects as $project)
                                    <option value="{{ $project->id }}" @selected(old('project_id', $selectedProjectId) == $project->id)>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    @endforeach
                    @if($standaloneProjects->count())
                        <optgroup label="Standalone Projects">
                            @foreach($standaloneProjects as $project)
                                <option value="{{ $project->id }}" @selected(old('project_id', $selectedProjectId) == $project->id)>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
                @error('project_id') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5" for="description">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none placeholder-slate-400"
                          placeholder="Add more details about this task…">{{ old('description') }}</textarea>
            </div>

            {{-- Status + Priority --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5" for="status">Status</label>
                    <select id="status" name="status"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        @foreach(['To Do','In Progress','In Review','Blocked','Done'] as $st)
                            <option value="{{ $st }}" @selected(old('status','To Do')===$st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5" for="priority">Priority</label>
                    <select id="priority" name="priority"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        @foreach(['low','medium','high','urgent'] as $p)
                            <option value="{{ $p }}" @selected(old('priority','medium')===$p)>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Start + Due Date --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5" for="start_date">Start Date</label>
                    <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5" for="due_date">Due Date</label>
                    <input id="due_date" type="date" name="due_date" value="{{ old('due_date') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- Estimated Time --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5" for="estimated_minutes">Estimated Time (minutes)</label>
                <input id="estimated_minutes" type="number" name="estimated_minutes" value="{{ old('estimated_minutes', 0) }}" min="0"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- Assignees --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Assignees</label>
                @php $assignedIds = old('assignees', []); @endphp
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
                <a href="{{ route('tasks.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 transition-colors">Cancel</a>
                <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-sm hover:bg-indigo-700 transition-colors">
                    <i class='bx bx-plus text-lg'></i> Create Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
