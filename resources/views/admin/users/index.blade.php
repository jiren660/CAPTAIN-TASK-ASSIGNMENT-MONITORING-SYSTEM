@extends('layouts.admin')
@section('title', 'User Management')
@section('header_title', 'User Management')

@section('content')
<div x-data="userManager()" x-init="init()">

{{-- Flash Success --}}
@if(session('success'))
<div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,4000)"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
     x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
     class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold rounded-2xl text-sm shadow-xl shadow-emerald-900/10 max-w-md w-full sm:w-auto">
    <i class='bx bx-check-circle text-xl text-emerald-500'></i>
    <span>{{ session('success') }}</span>
    <button @click="show=false" class="ml-auto pl-4 text-emerald-400 hover:text-emerald-600 transition-colors"><i class='bx bx-x text-xl'></i></button>
</div>
@endif

{{-- Flash Errors --}}
@if($errors->any())
<div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,6000)"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
     x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
     class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3.5 bg-red-50 border border-red-200 text-red-700 font-bold rounded-2xl text-sm shadow-xl shadow-red-900/10 max-w-md w-full sm:w-auto">
    <i class='bx bx-error-circle text-xl text-red-500'></i>
    <span>Please correct the errors. {{ $errors->first() }}</span>
    <button @click="show=false" class="ml-auto pl-4 text-red-400 hover:text-red-600 transition-colors"><i class='bx bx-x text-xl'></i></button>
</div>
@endif

{{-- Header row --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-black text-slate-900 tracking-tight">All Users</h2>
        <p class="text-sm text-slate-500 font-medium mt-0.5">Manage platform users, statuses and credentials.</p>
    </div>
    <button @click="openCreate()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow-sm shadow-indigo-600/20 transition-colors">
        <i class='bx bx-user-plus text-base'></i> Add New User
    </button>
</div>

{{-- Stats cards --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <a href="{{ route('admin.users.index', array_merge(request()->query(), ['status'=>'active'])) }}"
       @click.prevent="window.pjaxNavigate($el.href)"
       class="group rounded-2xl border p-4 flex items-center gap-4 transition-all shadow-sm hover:shadow-md {{ $status==='active' ? 'bg-emerald-50 border-emerald-200' : 'bg-white border-slate-200' }}">
        <div class="w-11 h-11 rounded-xl {{ $status==='active' ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xl flex-shrink-0">
            <i class='bx bx-user-check'></i></div>
        <div>
            <div class="text-2xl font-black {{ $status==='active' ? 'text-emerald-700' : 'text-slate-800' }}">{{ $counts['active'] }}</div>
            <div class="text-xs font-bold {{ $status==='active' ? 'text-emerald-600' : 'text-slate-500' }} uppercase tracking-wide">Active</div>
        </div>
    </a>
    <a href="{{ route('admin.users.index', array_merge(request()->query(), ['status'=>'pending'])) }}"
       @click.prevent="window.pjaxNavigate($el.href)"
       class="group rounded-2xl border p-4 flex items-center gap-4 transition-all shadow-sm hover:shadow-md {{ $status==='pending' ? 'bg-amber-50 border-amber-200' : 'bg-white border-slate-200' }}">
        <div class="w-11 h-11 rounded-xl {{ $status==='pending' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xl flex-shrink-0">
            <i class='bx bx-time-five'></i></div>
        <div>
            <div class="text-2xl font-black {{ $status==='pending' ? 'text-amber-700' : 'text-slate-800' }}">{{ $counts['pending'] }}</div>
            <div class="text-xs font-bold {{ $status==='pending' ? 'text-amber-600' : 'text-slate-500' }} uppercase tracking-wide">Pending</div>
        </div>
    </a>
    <a href="{{ route('admin.users.index', array_merge(request()->query(), ['status'=>'suspended'])) }}"
       @click.prevent="window.pjaxNavigate($el.href)"
       class="group rounded-2xl border p-4 flex items-center gap-4 transition-all shadow-sm hover:shadow-md {{ $status==='suspended' ? 'bg-red-50 border-red-200' : 'bg-white border-slate-200' }}">
        <div class="w-11 h-11 rounded-xl {{ $status==='suspended' ? 'bg-red-100 text-red-600' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xl flex-shrink-0">
            <i class='bx bx-block'></i></div>
        <div>
            <div class="text-2xl font-black {{ $status==='suspended' ? 'text-red-700' : 'text-slate-800' }}">{{ $counts['suspended'] }}</div>
            <div class="text-xs font-bold {{ $status==='suspended' ? 'text-red-600' : 'text-slate-500' }} uppercase tracking-wide">Suspended</div>
        </div>
    </a>
</div>

{{-- Search + Sort bar --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm mb-0">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row gap-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 gap-3" id="filterForm"
              @submit.prevent="const url = new URL($el.action); url.search = new URLSearchParams(new FormData($el)).toString(); window.pjaxNavigate(url.toString())">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1">
                <i class='bx bx-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg'></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or email…"
                       class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-slate-50">
            </div>
            <select name="sort" @change="$el.form.dispatchEvent(new Event('submit', { cancelable: true }))"
                    class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer">
                <option value="created_at_desc" {{ $sort==='created_at_desc'?'selected':'' }}>Newest First</option>
                <option value="created_at_asc"  {{ $sort==='created_at_asc' ?'selected':'' }}>Oldest First</option>
                <option value="name_asc"         {{ $sort==='name_asc'       ?'selected':'' }}>Name A–Z</option>
                <option value="name_desc"        {{ $sort==='name_desc'      ?'selected':'' }}>Name Z–A</option>
                <option value="email_asc"        {{ $sort==='email_asc'      ?'selected':'' }}>Email A–Z</option>
            </select>
            <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-colors">Search</button>
            @if($search)
            <a href="{{ route('admin.users.index', ['status'=>$status,'sort'=>$sort]) }}"
               @click.prevent="window.pjaxNavigate($el.href)"
               class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors flex items-center gap-1">
                <i class='bx bx-x'></i> Clear
            </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        @if($users->count())
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-100">
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider">User</th>
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider hidden md:table-cell">Email</th>
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider hidden lg:table-cell">Workspaces</th>
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider hidden lg:table-cell">Joined</th>
                    <th class="text-left px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50/60 transition-colors group">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            @if($user->profile_picture)
                                <img src="{{ asset('storage/'.$user->profile_picture) }}" class="w-9 h-9 rounded-full object-cover ring-2 ring-slate-100" alt="">
                            @else
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white text-xs font-black ring-2 ring-slate-100">
                                    {{ $user->initials }}
                                </div>
                            @endif
                            <div>
                                <div class="font-bold text-slate-900 leading-tight">{{ $user->full_name }}</div>
                                <div class="text-xs text-slate-400 font-medium md:hidden">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 hidden md:table-cell">
                        <span class="text-slate-600 font-medium">{{ $user->email }}</span>
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">
                            <i class='bx bx-buildings'></i> {{ $user->workspaces_count }}
                        </span>
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        <span class="text-slate-500 font-medium text-xs">{{ $user->created_at->format('M d, Y') }}</span>
                    </td>
                    <td class="px-5 py-4">
                        @php
                            $badge = match($user->status) {
                                'active'    => 'bg-emerald-100 text-emerald-700',
                                'pending'   => 'bg-amber-100 text-amber-700',
                                'suspended' => 'bg-red-100 text-red-700',
                                default     => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold {{ $badge }}">
                            <span class="w-1.5 h-1.5 rounded-full
                                {{ $user->status==='active' ? 'bg-emerald-500' : ($user->status==='pending' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                            {{ ucfirst($user->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            {{-- Edit --}}
                            <button @click="openEdit('{{ $user->getRouteKey() }}', '{{ addslashes($user->first_name) }}', '{{ addslashes($user->last_name) }}', '{{ addslashes($user->email) }}', '{{ $user->status }}', '{{ $user->profile_picture }}')"
                                    class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
                                <i class='bx bx-edit-alt text-base'></i>
                            </button>
                            {{-- Activate --}}
                            @if($user->status !== 'active')
                            <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="active">
                                <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="Activate">
                                    <i class='bx bx-check-circle text-base'></i>
                                </button>
                            </form>
                            @endif
                            {{-- Suspend --}}
                            @if($user->status !== 'suspended')
                            <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="suspended">
                                <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Suspend">
                                    <i class='bx bx-pause-circle text-base'></i>
                                </button>
                            </form>
                            @endif
                            {{-- Delete --}}
                            <button @click="openDelete('{{ $user->getRouteKey() }}', '{{ addslashes($user->full_name) }}')"
                                    class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete">
                                <i class='bx bx-trash text-base'></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="py-20 flex flex-col items-center text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center text-3xl text-slate-300 mb-4">
                <i class='bx bx-user-x'></i>
            </div>
            <div class="font-bold text-slate-500">No {{ $status }} users found</div>
            @if($search)
            <div class="text-sm text-slate-400 mt-1">Try a different search term.</div>
            @endif
        </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-slate-100 flex items-center justify-between"
         @click="if($event.target.tagName === 'A' || $event.target.closest('a')) { $event.preventDefault(); window.pjaxNavigate($event.target.closest('a').href); }">
        <div class="text-sm text-slate-500 font-medium w-full">
            {{ $users->links() }}
        </div>
    </div>
    @endif
</div>

{{-- ─── CREATE MODAL ───────────────────────────────────── --}}
<div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4"
     @keydown.escape.window="showCreate=false">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showCreate=false"
         x-show="showCreate" x-transition.opacity></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 z-10"
         x-show="showCreate"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-4">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-black text-slate-900">Add New User</h3>
                <p class="text-sm text-slate-500 mt-0.5">Create a new platform account.</p>
            </div>
            <button type="button" @click="showCreate=false" class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors"><i class='bx bx-x text-xl'></i></button>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div x-data="{ photoName: null, photoPreview: null }" @clear-create-photo.window="photoName = null; photoPreview = null; $refs.createProfilePic.value = '';">
                <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-2">Profile Picture <span class="text-slate-400 font-medium normal-case">(optional)</span></label>
                <div class="flex items-center gap-4">
                    <input type="file" name="profile_picture" id="createProfilePic" class="hidden" accept="image/*"
                           @change="
                               photoName = $refs.createProfilePic.files[0].name;
                               const reader = new FileReader();
                               reader.onload = (e) => { photoPreview = e.target.result; };
                               reader.readAsDataURL($refs.createProfilePic.files[0]);
                           "
                           x-ref="createProfilePic">
                    
                    <div class="relative group w-16 h-16 shrink-0 rounded-full overflow-hidden shadow-sm border border-slate-200 bg-slate-50 cursor-pointer"
                         @click="$refs.createProfilePic.click()">
                        
                        <template x-if="!photoPreview">
                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                <i class='bx bx-user text-2xl'></i>
                            </div>
                        </template>
                        
                        <template x-if="photoPreview">
                            <img :src="photoPreview" class="w-full h-full object-cover" alt="Preview">
                        </template>

                        <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-sm">
                            <i class='bx bx-camera text-white text-xl'></i>
                        </div>
                    </div>

                    <div class="flex flex-col">
                        <button type="button" @click="$refs.createProfilePic.click()" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 text-left w-fit">
                            Upload Photo
                        </button>
                        <span class="text-xs text-slate-500 mt-0.5" x-text="photoName ? photoName : 'No file chosen'"></span>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">First Name</label>
                    <input type="text" name="first_name" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="John">
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">Last Name</label>
                    <input type="text" name="last_name" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Doe">
                </div>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">Email Address</label>
                <input type="email" name="email" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="john@example.com">
            </div>
            <div>
                <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">Password</label>
                <input type="password" name="password" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Min 8 characters">
            </div>
            <div>
                <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">Account Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="active">Active</option>
                    <option value="pending" selected>Pending</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showCreate=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-colors shadow-sm">Create User</button>
            </div>
        </form>
    </div>
</div>

{{-- ─── EDIT MODAL ────────────────────────────────────── --}}
<div x-show="showEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4"
     @keydown.escape.window="showEdit=false">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showEdit=false"
         x-show="showEdit" x-transition.opacity></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 z-10"
         x-show="showEdit"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-4">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-black text-slate-900">Edit User</h3>
                <p class="text-sm text-slate-500 mt-0.5">Update account details.</p>
            </div>
            <button type="button" @click="showEdit=false" class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors"><i class='bx bx-x text-xl'></i></button>
        </div>
        <form method="POST" :action="editAction" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PATCH')
            <div x-data="{ photoName: null, photoPreview: null }" @clear-edit-photo.window="photoName = null; photoPreview = null; $refs.editProfilePic.value = '';">
                <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-2">Profile Picture</label>
                <div class="flex items-start gap-4">
                    <input type="file" name="profile_picture" id="editProfilePic" class="hidden" accept="image/*"
                           @change="
                               photoName = $refs.editProfilePic.files[0].name;
                               const reader = new FileReader();
                               reader.onload = (e) => { photoPreview = e.target.result; };
                               reader.readAsDataURL($refs.editProfilePic.files[0]);
                           "
                           x-ref="editProfilePic">

                    <div class="relative group w-16 h-16 shrink-0 rounded-full overflow-hidden shadow-sm border border-slate-200 bg-slate-50 cursor-pointer"
                         @click="$refs.editProfilePic.click()">
                        
                        <template x-if="!photoPreview && !editPicture">
                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                <i class='bx bx-user text-2xl'></i>
                            </div>
                        </template>
                        
                        <template x-if="!photoPreview && editPicture">
                            <img :src="'/storage/' + editPicture" class="w-full h-full object-cover" alt="Current Photo">
                        </template>

                        <template x-if="photoPreview">
                            <img :src="photoPreview" class="w-full h-full object-cover" alt="Preview">
                        </template>

                        <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-sm">
                            <i class='bx bx-camera text-white text-xl'></i>
                        </div>
                    </div>

                    <div class="flex flex-col pt-1">
                        <button type="button" @click="$refs.editProfilePic.click()" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 text-left w-fit">
                            Change Photo
                        </button>
                        <span class="text-xs text-slate-500 mt-0.5" x-text="photoName ? photoName : (editPicture ? 'Keep existing photo' : 'No photo uploaded')"></span>
                        
                        <template x-if="editPicture">
                            <label class="flex items-center gap-2 mt-2 cursor-pointer group w-fit">
                                <input type="checkbox" name="remove_profile_picture" value="1" class="rounded text-red-600 focus:ring-red-500 border-slate-300">
                                <span class="text-xs font-bold text-slate-500 group-hover:text-red-600 transition-colors">Remove existing picture</span>
                            </label>
                        </template>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">First Name</label>
                    <input type="text" name="first_name" x-model="editFirst" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">Last Name</label>
                    <input type="text" name="last_name" x-model="editLast" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">Email Address</label>
                <input type="email" name="email" x-model="editEmail" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">New Password <span class="text-slate-400 font-medium normal-case">(leave blank to keep)</span></label>
                <input type="password" name="password" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="••••••••">
            </div>
            <div>
                <label class="block text-xs font-black text-slate-600 uppercase tracking-wider mb-1.5">Account Status</label>
                <select name="status" x-model="editStatus" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showEdit=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-colors shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- ─── DELETE MODAL ──────────────────────────────────── --}}
<div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4"
     @keydown.escape.window="showDelete=false">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showDelete=false"
         x-show="showDelete" x-transition.opacity></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 z-10 text-center"
         x-show="showDelete"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-4">
        <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-red-500 text-3xl mx-auto mb-4">
            <i class='bx bx-trash'></i>
        </div>
        <h3 class="text-lg font-black text-slate-900 mb-1">Delete User?</h3>
        <p class="text-sm text-slate-500 mb-6">
            You are about to permanently delete <strong x-text="deleteName" class="text-slate-800"></strong>. This cannot be undone.
        </p>
        <form method="POST" :action="deleteAction">
            @csrf @method('DELETE')
            <div class="flex gap-3">
                <button type="button" @click="showDelete=false" class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition-colors">Delete Permanently</button>
            </div>
        </form>
    </div>
</div>

</div>{{-- end x-data --}}

@push('scripts')
<script>
function userManager() {
    return {
        showCreate: false,
        showEdit:   false,
        showDelete: false,
        editAction: '',
        editFirst: '', editLast: '', editEmail: '', editStatus: '', editPicture: '',
        deleteAction: '', deleteName: '',

        init() {
            @if($errors->any()) this.showCreate = true; @endif
        },

        openCreate() { 
            this.showCreate = true; 
            this.$dispatch('clear-create-photo');
        },

        openEdit(id, first, last, email, status, picture) {
            this.editAction = `/admin/users/${id}`;
            this.editFirst  = first;
            this.editLast   = last;
            this.editEmail  = email;
            this.editStatus = status;
            this.editPicture = picture;
            this.showEdit   = true;
            this.$dispatch('clear-edit-photo');
        },

        openDelete(id, name) {
            this.deleteAction = `/admin/users/${id}`;
            this.deleteName   = name;
            this.showDelete   = true;
        },
    };
}
</script>
@endpush

@endsection
