@extends('layouts.app')

@section('title', $space->name . ' - Space')
@section('header_title', 'Space Details')

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('spaces.index') }}" data-nav-link class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class='bx bx-arrow-back text-xl'></i>
                </a>
                <h2 class="text-2xl font-black text-slate-800">{{ $space->name }}</h2>
                <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-bold">{{ $space->members->count() }} Members</span>
            </div>
            <p class="text-sm text-slate-500 font-medium ml-8">{{ $space->description ?: 'No description provided.' }}</p>
        </div>
        
        @php
            $isOwner = $workspace->pivot->workspace_role === 'owner';
            $isSpaceAdmin = $space->admins->where('id', auth()->id())->isNotEmpty();
            $canManage = $isOwner || $isSpaceAdmin;
        @endphp

        @if($canManage)
        <button type="button" onclick="document.getElementById('add-member-modal').classList.remove('hidden')" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition-colors shadow-sm flex items-center gap-2 w-full md:w-auto justify-center">
            <i class='bx bx-user-plus'></i> Add Member
        </button>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold flex items-center gap-3">
            <i class='bx bx-check-circle text-xl'></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 font-bold flex items-center gap-3">
            <i class='bx bx-error-circle text-xl'></i> {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <h3 class="font-extrabold text-slate-800">Space Members</h3>
        </div>
        
        @if($space->members->isEmpty())
            <div class="p-8 text-center text-slate-500 font-medium">No members in this space yet.</div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($space->members as $member)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden shrink-0">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($member->first_name . ' ' . $member->last_name) }}&background=e0e7ff&color=4f46e5" alt="">
                            </div>
                            <div>
                                <div class="font-bold text-slate-800">{{ $member->first_name }} {{ $member->last_name }}</div>
                                <div class="text-xs font-bold text-slate-500 mt-0.5">{{ $member->email }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            @if($member->pivot->role === 'space_admin')
                                <span class="px-2.5 py-1 bg-purple-50 text-purple-700 rounded-lg text-xs font-black uppercase tracking-wide border border-purple-100">Space Admin</span>
                            @else
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold border border-slate-200">Member</span>
                            @endif

                            @if($canManage)
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" @click.away="open = false" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                                        <i class='bx bx-dots-vertical-rounded text-lg'></i>
                                    </button>
                                    
                                    <div x-show="open" x-cloak class="absolute right-0 top-full mt-1 w-48 bg-white border border-slate-200 rounded-xl shadow-lg z-10 overflow-hidden py-1">
                                        <form method="POST" action="{{ route('spaces.members.role', [$space, $member]) }}" class="block">
                                            @csrf
                                            <input type="hidden" name="role" value="{{ $member->pivot->role === 'space_admin' ? 'member' : 'space_admin' }}">
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors flex items-center gap-2">
                                                <i class='bx bx-shield-quarter'></i> 
                                                {{ $member->pivot->role === 'space_admin' ? 'Demote to Member' : 'Make Space Admin' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('spaces.members.remove', [$space, $member]) }}" class="block border-t border-slate-100 mt-1 pt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50 transition-colors flex items-center gap-2">
                                                <i class='bx bx-user-minus'></i> Remove from Space
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Add Member Modal -->
    @if($canManage)
    <div id="add-member-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-extrabold text-lg text-slate-800">Add Member to Space</h3>
                <button type="button" onclick="document.getElementById('add-member-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>
            
            <form method="POST" action="{{ route('spaces.members.add', $space) }}" class="p-6 space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Select User</label>
                    <select name="user_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all">
                        <option value="">-- Choose a workspace member --</option>
                        @foreach($availableMembers as $avUser)
                            <option value="{{ $avUser->id }}">{{ $avUser->first_name }} {{ $avUser->last_name }} ({{ $avUser->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Space Role</label>
                    <select name="role" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-medium text-sm outline-none transition-all">
                        <option value="member">Member</option>
                        <option value="space_admin">Space Admin</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('add-member-modal').classList.add('hidden')"
                        class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                        Add Member
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endsection
