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
                        @foreach(['To Do','In Progress','In Review','Blocked','Done'] as $st)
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

            {{-- Dates --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $task->start_date?->format('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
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
                <div class="grid grid-cols-2 gap-2 max-h-48 overflow-y-auto border border-slate-200 rounded-xl p-3 bg-slate-50">
                    @php $assignedIds = old('assignees', $task->assignees->pluck('id')->toArray()); @endphp
                    @foreach($members as $member)
                    <label class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-white cursor-pointer transition-colors">
                        <input type="checkbox" name="assignees[]" value="{{ $member->id }}"
                               @checked(in_array($member->id, $assignedIds))
                               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($member->first_name.'+'.$member->last_name) }}&background=e0e7ff&color=4f46e5&size=56" class="w-6 h-6 rounded-full" alt="">
                        <span class="text-sm font-bold text-slate-700 truncate">{{ $member->first_name }} {{ $member->last_name }}</span>
                    </label>
                    @endforeach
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
