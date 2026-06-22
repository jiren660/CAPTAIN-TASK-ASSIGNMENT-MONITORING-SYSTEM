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
                    <input id="name" type="text" name="name" required autofocus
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
                            <option value="{{ $space->id }}">{{ $space->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                        <i class='bx bx-chevron-down text-lg'></i>
                    </div>
                </div>
                <p class="text-[11px] font-bold text-slate-400 mt-2">Leave blank to create a standalone project not tied to any space.</p>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-black text-slate-700 mb-2" for="description">Project Description <span class="text-slate-400 font-medium ml-1">(Optional)</span></label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 placeholder-slate-400 resize-none transition-all shadow-sm"
                          placeholder="Briefly describe the goals or purpose of this project..."></textarea>
            </div>

            {{-- Form Actions --}}
            <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('projects.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="group relative inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-indigo-600 text-white rounded-2xl font-black text-sm shadow-lg shadow-indigo-200 hover:shadow-xl hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
                    <i class='bx bx-check text-xl relative z-10'></i>
                    <span class="relative z-10">Create Project</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
