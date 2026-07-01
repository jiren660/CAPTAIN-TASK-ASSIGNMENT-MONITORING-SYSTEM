@extends('layouts.app')

@section('title', $space->name . ' - Space')
@section('header_title', 'Space Details')

@section('content')
    @php
        $isOwner = $workspace->pivot->workspace_role === 'owner';
        $isSpaceAdmin = $space->admins->where('id', auth()->id())->isNotEmpty();
        $canManage = $isOwner || ($isSpaceAdmin && $workspace->allow_space_admin_add_members);
    @endphp

    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-3 sm:gap-4 mb-2">
                <a href="{{ route('spaces.index') }}" data-nav-link class="w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 hover:border-indigo-200 transition-colors shadow-sm shrink-0">
                    <i class='bx bx-arrow-back text-lg sm:text-xl'></i>
                </a>
                
                <div class="relative group w-10 h-10 sm:w-12 sm:h-12 rounded-full overflow-hidden shadow-sm shrink-0" 
                     x-data="{ logoUrl: '{{ $space->logo ? Storage::url($space->logo) : '' }}' }" 
                     @space-logo-updated-{{ $space->id }}.window="logoUrl = $event.detail.url">
                    
                    <template x-if="logoUrl">
                        <img :src="logoUrl" class="w-full h-full object-cover border border-slate-200" alt="Space Logo">
                    </template>
                    
                    <template x-if="!logoUrl">
                        <div class="w-full h-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg sm:text-xl font-black transition-colors duration-300 border border-indigo-100">
                            {{ strtoupper(substr($space->name, 0, 1)) }}
                        </div>
                    </template>

                    @if($isOwner || $isSpaceAdmin)
                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer"
                         @click="$dispatch('open-space-logo-modal', { id: '{{ $space->id }}', name: '{{ addslashes($space->name) }}', action: '{{ route('spaces.logo', $space) }}' })">
                        <i class='bx bx-camera text-white text-lg'></i>
                    </div>
                    @endif
                </div>

                <h2 class="text-xl sm:text-2xl font-black text-slate-800 truncate">{{ $space->name }}</h2>
                <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-bold whitespace-nowrap">{{ $space->members->count() }} Members</span>
            </div>
            <p class="text-sm text-slate-500 font-medium ml-11 sm:ml-[116px] break-words">{{ $space->description ?: 'No description provided.' }}</p>
        </div>
        
        @if($canManage)
        <button type="button" @click="$dispatch('open-add-member-modal')" class="px-4 py-2.5 sm:py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition-colors shadow-sm flex items-center gap-2 w-full md:w-auto justify-center shrink-0">
            <i class='bx bx-user-plus'></i> Add Member
        </button>
        @endif
    </div>


    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center rounded-t-[23px]">
            <h3 class="font-extrabold text-slate-800">Space Members</h3>
        </div>
        
        @if($space->members->isEmpty())
            <div class="p-8 text-center text-slate-500 font-medium rounded-b-[23px]">No members in this space yet.</div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($space->members as $member)
                    <div class="px-4 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50 transition-colors last:rounded-b-[23px]">
                        <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                            <x-avatar :user="$member" size="w-10 h-10" />
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 truncate">{{ $member->first_name }} {{ $member->last_name }}</div>
                                <div class="text-xs font-bold text-slate-500 mt-0.5 truncate">{{ $member->email }}</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-3 w-full sm:w-auto mt-2 sm:mt-0 pl-14 sm:pl-0">
                            @if($member->pivot->role === 'space_admin')
                                <span class="px-2.5 py-1 bg-purple-50 text-purple-700 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-wide border border-purple-100 whitespace-nowrap">Space Admin</span>
                            @else
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] sm:text-xs font-bold border border-slate-200 whitespace-nowrap">Member</span>
                            @endif

                            @if($canManage && $member->id !== auth()->id())
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" @click.away="open = false" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors shrink-0">
                                        <i class='bx bx-dots-vertical-rounded text-lg'></i>
                                    </button>
                                    
                                    <div x-show="open" x-cloak class="absolute right-0 top-full mt-1 w-48 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden py-1">
                                        <form method="POST" action="{{ route('spaces.members.role', [$space, $member]) }}" class="block">
                                            @csrf
                                            <input type="hidden" name="role" value="{{ $member->pivot->role === 'space_admin' ? 'member' : 'space_admin' }}">
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors flex items-center gap-2">
                                                <i class='bx bx-shield-quarter'></i> 
                                                {{ $member->pivot->role === 'space_admin' ? 'Demote to Member' : 'Make Space Admin' }}
                                            </button>
                                        </form>
                                        <button type="button" @click="$dispatch('open-remove-member-modal', { url: '{{ route('spaces.members.remove', [$space, $member]) }}', name: '{{ addslashes($member->first_name . ' ' . $member->last_name) }}' })" class="w-full text-left px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50 transition-colors flex items-center gap-2 border-t border-slate-100 mt-1 pt-1">
                                            <i class='bx bx-user-minus'></i> Remove from Space
                                        </button>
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
    <div x-data="{ open: false }"
         x-on:open-add-member-modal.window="open = true"
         @keydown.escape.window="open = false"
         class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div x-show="open" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/50 transition-opacity pointer-events-auto"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
            <div class="flex min-h-full items-end justify-center p-0 sm:p-4 text-center sm:items-center" x-show="open" x-cloak>
                <div x-show="open" x-cloak @click.away="open = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-0 sm:scale-95"
                     class="relative transform rounded-t-3xl sm:rounded-2xl bg-white text-left shadow-2xl transition-all w-full sm:my-8 sm:max-w-lg pointer-events-auto flex flex-col overflow-visible mt-12 sm:mt-0">
                    
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 rounded-t-3xl sm:rounded-t-2xl">
                        <h3 class="font-extrabold text-lg text-slate-800">Add Member to Space</h3>
                        <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                    
                    <form method="POST" action="{{ route('spaces.members.add', $space) }}" class="p-6 pb-8 sm:pb-6 space-y-5 rounded-b-none sm:rounded-b-2xl"
                          x-data="{
                                dropdownOpen: false,
                                search: '',
                                selected: '',
                                selectedName: '',
                                selectedEmail: '',
                                selectedAvatarHtml: '',
                                members: [
                                    @foreach($availableMembers as $avUser)
                                    {
                                        id: '{{ $avUser->id }}',
                                        name: '{!! addslashes($avUser->first_name . ' ' . $avUser->last_name) !!}',
                                        email: '{!! addslashes($avUser->email) !!}',
                                        avatar_html: `{!! addslashes(view('components.avatar', ['user' => $avUser, 'size' => 'w-8 h-8', 'textSize' => 'text-[10px]'])->render()) !!}`,
                                        avatar_html_sm: `{!! addslashes(view('components.avatar', ['user' => $avUser, 'size' => 'w-6 h-6', 'textSize' => 'text-[9px]'])->render()) !!}`
                                    },
                                    @endforeach
                                ],
                                get filteredMembers() {
                                    if (this.search === '') return this.members;
                                    return this.members.filter(m => m.name.toLowerCase().includes(this.search.toLowerCase()) || m.email.toLowerCase().includes(this.search.toLowerCase()));
                                },
                                selectUser(member) {
                                    this.selected = member.id;
                                    this.selectedName = member.name;
                                    this.selectedEmail = member.email;
                                    this.selectedAvatarHtml = member.avatar_html_sm;
                                    this.dropdownOpen = false;
                                    this.search = '';
                                }
                             }">
                        @csrf
                        <input type="hidden" name="role" value="member">
                        
                        <div class="relative" @click.away="dropdownOpen = false">
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Select Guest</label>
                            <input type="hidden" name="user_id" :value="selected" required>
                            
                            <div @click="dropdownOpen = !dropdownOpen"
                                 class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer flex items-center justify-between">
                                 
                                 <div x-show="!selected" class="text-slate-400 font-medium text-sm">-- Search and choose a guest --</div>
                                 <div x-show="selected" class="flex items-center gap-3">
                                     <div x-html="selectedAvatarHtml"></div>
                                     <div>
                                         <div class="font-bold text-slate-800 text-sm" x-text="selectedName"></div>
                                     </div>
                                 </div>
                                 <i class='bx bx-chevron-up text-slate-400 text-xl' x-show="dropdownOpen"></i>
                                 <i class='bx bx-chevron-down text-slate-400 text-xl' x-show="!dropdownOpen"></i>
                            </div>

                            <div x-show="dropdownOpen" x-cloak
                                 class="absolute z-50 w-full mb-2 bottom-full bg-white border border-slate-200 rounded-xl shadow-[0_-10px_40px_-15px_rgba(0,0,0,0.15)] overflow-hidden flex flex-col max-h-60 origin-bottom"
                                 x-transition:enter="ease-out duration-150" x-transition:enter-start="opacity-0 scale-95 translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="ease-in duration-100" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-2">
                                <div class="p-2 border-b border-slate-100 bg-slate-50 sticky top-0">
                                    <input type="text" x-model="search" placeholder="Search by name or email..." 
                                           class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                                </div>
                                <div class="overflow-y-auto p-1">
                                    <template x-for="member in filteredMembers" :key="member.id">
                                        <div @click="selectUser(member)" 
                                             class="flex items-center gap-3 p-2 hover:bg-indigo-50 rounded-lg cursor-pointer transition-colors"
                                             :class="selected === member.id ? 'bg-indigo-50 ring-1 ring-indigo-200' : ''">
                                            <div x-html="member.avatar_html"></div>
                                            <div class="min-w-0 flex-1">
                                                <div class="font-bold text-slate-800 text-sm truncate" x-text="member.name"></div>
                                                <div class="text-xs text-slate-500 font-medium truncate" x-text="member.email"></div>
                                            </div>
                                            <i class='bx bx-check text-indigo-600 text-xl' x-show="selected === member.id"></i>
                                        </div>
                                    </template>
                                    <div x-show="filteredMembers.length === 0" class="p-4 text-center text-sm font-medium text-slate-500">
                                        No guests found.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" @click="open = false"
                                class="px-5 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</button>
                            <button type="submit"
                                :disabled="!selected"
                                class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                                <i class='bx bx-check'></i> Add Member
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Remove Member Modal -->
    <div x-data="{ open: false, url: '', name: '' }"
         x-on:open-remove-member-modal.window="open = true; url = $event.detail.url; name = $event.detail.name"
         @keydown.escape.window="open = false"
         class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div x-show="open" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/50 transition-opacity pointer-events-auto"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0" x-show="open" x-cloak>
                <div x-show="open" x-cloak @click.away="open = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm pointer-events-auto">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-user-minus text-xl text-red-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-extrabold leading-6 text-slate-800" id="modal-title">Remove from Space</h3>
                                <div class="mt-2">
                                    <p class="text-sm font-medium text-slate-500">Are you sure you want to remove <span class="font-bold text-slate-700" x-text="name"></span> from this space?</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <form method="POST" :action="url" class="w-full sm:w-auto sm:ml-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:w-auto transition-colors">Remove</button>
                        </form>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

@if($isOwner || $isSpaceAdmin)
<!-- Cropper.js -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<div x-data="{
    open: false,
    spaceId: null,
    spaceName: '',
    actionUrl: '',
    cropper: null,
    isUploading: false,
    
    initModal(id, name, action) {
        this.spaceId = id;
        this.spaceName = name;
        this.actionUrl = action;
        
        // Open file input immediately
        this.$refs.logoInput.click();
    },
    
    fileSelected(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: 'Please select a valid image file (JPEG, PNG, WEBP, GIF).', type: 'error' }
            }));
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: 'Image size must be less than 10MB.', type: 'error' }
            }));
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const img = this.$refs.cropperImage;
            img.src = e.target.result;
            img.classList.remove('hidden');

            if (this.cropper) {
                this.cropper.destroy();
            }

            this.open = true;

            this.cropper = new Cropper(img, {
                aspectRatio: 1, // Space Profile should be square
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
            });
        };
        reader.readAsDataURL(file);
        
        // Reset input
        event.target.value = '';
    },

    closeModal() {
        this.open = false;
        if (this.cropper) {
            this.cropper.destroy();
            this.cropper = null;
        }
        this.$refs.cropperImage.src = '';
        this.$refs.cropperImage.classList.add('hidden');
    },

    uploadCroppedImage() {
        if (!this.cropper) return;
        
        this.isUploading = true;

        this.cropper.getCroppedCanvas({
            width: 512,
            height: 512,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        }).toBlob((blob) => {
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('logo', blob, 'logo.jpg');

            fetch(this.actionUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                this.isUploading = false;
                if (data.success) {
                    this.closeModal();
                    
                    // Dispatch event to update the specific space's logo
                    window.dispatchEvent(new CustomEvent('space-logo-updated-' + this.spaceId, { detail: { url: data.url } }));
                    
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: { message: 'Space profile successfully updated!', type: 'success' }
                    }));
                } else {
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: { message: data.message || 'Failed to upload profile.', type: 'error' }
                    }));
                }
            })
            .catch(error => {
                this.isUploading = false;
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: 'An error occurred during upload.', type: 'error' }
                }));
            });
        }, 'image/jpeg', 0.9);
    }
}">
    <input type="file" id="spaceLogoInput" x-ref="logoInput" class="hidden" accept="image/jpeg,image/png,image/webp,image/gif" @change="fileSelected">
    
    <!-- Upload Space Logo Modal -->
    <div x-show="open"
         @open-space-logo-modal.window="initModal($event.detail.id, $event.detail.name, $event.detail.action)"
         @keydown.escape.window="closeModal()"
         class="relative z-[150]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
        
        <div x-show="open" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-cloak @click.away="closeModal()"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg flex flex-col">
                    
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-extrabold text-lg text-slate-800" id="modal-title" x-text="'Update ' + spaceName + ' Profile'"></h3>
                        <button type="button" @click="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                    
                    <div class="p-6">
                        <div class="w-full max-h-[60vh] bg-slate-100 flex items-center justify-center rounded-xl overflow-hidden relative">
                            <img x-ref="cropperImage" src="" class="max-w-full hidden" alt="Picture to crop">
                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-4 flex justify-between items-center border-t border-slate-100">
                        <button type="button" @click="$refs.logoInput.click()" class="text-indigo-600 hover:text-indigo-700 font-bold text-sm flex items-center gap-1">
                            <i class='bx bx-image-add'></i> Choose Different Image
                        </button>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="closeModal()"
                                class="px-5 py-2.5 rounded-xl font-bold text-slate-700 bg-white border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors">Cancel</button>
                            <button type="button" @click="uploadCroppedImage()"
                                :disabled="isUploading"
                                class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors flex items-center gap-2">
                                <i class='bx bx-check'></i> <span x-text="isUploading ? 'Saving...' : 'Save Profile'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
