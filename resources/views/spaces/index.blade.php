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
        <button type="button" onclick="document.getElementById('create-space-modal').classList.remove('hidden')" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition-colors shadow-sm flex items-center gap-2">
            <i class='bx bx-plus-circle'></i> Create Space
        </button>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold flex items-center gap-3">
            <i class='bx bx-check-circle text-xl'></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($spaces as $space)
            <a href="{{ route('spaces.show', $space) }}" data-nav-link class="block bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md hover:border-indigo-200 transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl font-black group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        {{ strtoupper(substr($space->name, 0, 1)) }}
                    </div>
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">{{ $space->members_count }} Members</span>
                </div>
                <h3 class="text-lg font-extrabold text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">{{ $space->name }}</h3>
                <p class="text-sm text-slate-500 font-medium line-clamp-2">{{ $space->description ?: 'No description provided.' }}</p>
            </a>
        @empty
            <div class="col-span-full py-12 flex flex-col items-center justify-center bg-white border border-slate-200 border-dashed rounded-3xl">
                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-300 text-3xl mb-4">
                    <i class='bx bx-layer'></i>
                </div>
                <p class="text-slate-500 font-bold">No spaces created yet.</p>
                <p class="text-slate-400 text-sm mt-1 mb-4">Spaces help organize your workspace members into functional groups.</p>
                @if($workspace->pivot->workspace_role === 'owner')
                <button type="button" onclick="document.getElementById('create-space-modal').classList.remove('hidden')" class="px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded-xl font-bold text-sm transition-colors">
                    Create your first space
                </button>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Create Space Modal -->
    @if($workspace->pivot->workspace_role === 'owner')
    <div id="create-space-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-extrabold text-lg text-slate-800">Create New Space</h3>
                <button type="button" onclick="document.getElementById('create-space-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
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
                    <button type="button" onclick="document.getElementById('create-space-modal').classList.add('hidden')"
                        class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                        Create Space
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endsection
