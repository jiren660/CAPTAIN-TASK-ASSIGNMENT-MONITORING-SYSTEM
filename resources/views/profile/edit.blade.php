@extends('layouts.app')

@section('title', 'Profile Settings')
@section('header_title', 'Profile Settings')

@section('content')
<!-- Cropper.js CSS & JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-8">
        <h2 class="text-2xl font-black text-slate-800 mb-6">Personal Information</h2>
        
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
            <button type="button" @click="show=false" class="ml-auto pl-4 text-emerald-400 hover:text-emerald-600 transition-colors"><i class='bx bx-x text-xl'></i></button>
        </div>
        @endif
        
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PATCH')

            <!-- Profile Picture -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Profile Picture</label>
                <div class="relative group w-24 h-24 rounded-full overflow-hidden shadow-sm shrink-0 cursor-pointer border border-slate-200" 
                     x-data="{ logoUrl: '{{ auth()->user()->profile_picture ? Storage::url(auth()->user()->profile_picture) : '' }}' }"
                     @profile-picture-updated.window="logoUrl = $event.detail.url">
                    
                    <template x-if="logoUrl">
                        <img :src="logoUrl" class="w-full h-full object-cover" alt="Profile Picture">
                    </template>
                    <template x-if="!logoUrl">
                        <div class="w-full h-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-3xl font-black transition-colors duration-300">
                            <x-avatar :user="auth()->user()" size="w-full h-full" textSize="text-3xl" />
                        </div>
                    </template>

                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-full"
                         @click="$dispatch('open-profile-logo-modal', { action: '{{ route('profile.picture.update') }}' })">
                        <i class='bx bx-camera text-white text-2xl'></i>
                    </div>
                </div>
            </div>



            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @php
                    $canChangeName = !auth()->user()->profile_updated_at || auth()->user()->profile_updated_at->addDays(30)->isPast();
                    $nameLockMsg = $canChangeName ? '' : 'You recently changed your name. You can change it again on ' . auth()->user()->profile_updated_at->addDays(30)->format('M d, Y') . '.';
                @endphp

                <!-- First Name -->
                <div>
                    <label for="first_name" class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                        First Name 
                        @if(!$canChangeName) <i class='bx bx-lock-alt text-slate-400' title="Locked for 30 days"></i> @endif
                    </label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name', auth()->user()->first_name) }}" 
                        class="block w-full rounded-xl border-0 py-2.5 px-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 font-medium transition-shadow {{ !$canChangeName ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : '' }}" 
                        @if(!$canChangeName) readonly @else required @endif>
                    @error('first_name')
                        <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Last Name -->
                <div>
                    <label for="last_name" class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                        Last Name
                        @if(!$canChangeName) <i class='bx bx-lock-alt text-slate-400' title="Locked for 30 days"></i> @endif
                    </label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name', auth()->user()->last_name) }}" 
                        class="block w-full rounded-xl border-0 py-2.5 px-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 font-medium transition-shadow {{ !$canChangeName ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : '' }}" 
                        @if(!$canChangeName) readonly @else required @endif>
                    @error('last_name')
                        <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            @if(!$canChangeName)
                <div class="mt-2 text-sm font-bold text-amber-600 flex items-center gap-1">
                    <i class='bx bx-info-circle'></i> {{ $nameLockMsg }}
                </div>
            @endif
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                    Email Address <i class='bx bx-lock-alt text-slate-400' title="Email cannot be changed"></i>
                </label>
                <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" 
                    class="block w-full rounded-xl border-0 py-2.5 px-4 bg-slate-100 text-slate-500 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm sm:leading-6 font-medium cursor-not-allowed" 
                    readonly>
                <p class="mt-1.5 text-xs text-slate-500 font-bold">Your email address is managed by the system and cannot be changed.</p>
            </div>

            <hr class="border-slate-100 my-8">

            <h3 class="text-lg font-black text-slate-800 mb-4">Change Password</h3>
            <p class="text-sm text-slate-500 font-medium mb-6">Leave blank if you don't want to change your password.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- New Password -->
                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-2">New Password</label>
                    <input type="password" name="password" id="password" class="block w-full rounded-xl border-0 py-2.5 px-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 font-medium transition-shadow">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="block w-full rounded-xl border-0 py-2.5 px-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 font-medium transition-shadow">
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
    <!-- Joined Workspaces Section -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 flex flex-col h-fit">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-black text-slate-800">Joined Workspaces</h2>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 text-xl shrink-0">
                    <i class='bx bx-buildings'></i>
                </div>
            </div>
            
            <div class="flex flex-col gap-4">
                @forelse(auth()->user()->workspaces as $workspace)
                    <div class="p-4 rounded-2xl border border-slate-200 hover:border-indigo-300 hover:shadow-md transition-all group flex items-center gap-4 bg-slate-50/50">
                        @if($workspace->logo)
                            <img src="{{ asset('storage/' . $workspace->logo) }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg font-black border border-indigo-200 shrink-0">
                                {{ strtoupper(substr($workspace->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-slate-900 truncate group-hover:text-indigo-700 transition-colors">{{ $workspace->name }}</h4>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs font-bold text-slate-500 capitalize">{{ $workspace->pivot->workspace_role }}</span>
                                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                <span class="text-xs font-bold text-slate-400 truncate">Since {{ $workspace->pivot->joined_at ? \Carbon\Carbon::parse($workspace->pivot->joined_at)->format('M Y') : 'Recently' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-500">
                        <i class='bx bx-ghost text-4xl text-slate-300 mb-2'></i>
                        <p class="font-bold text-sm">You haven't joined any workspaces yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div x-data="{
    open: false,
    actionUrl: '',
    cropper: null,
    isUploading: false,
    
    initModal(action) {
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

            setTimeout(() => {
                this.cropper = new Cropper(img, {
                    aspectRatio: 1, // Logo should be square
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
            }, 100);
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
            fillColor: '#fff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        }).toBlob((blob) => {
            if (!blob) {
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: 'Could not crop image.', type: 'error' }
                }));
                this.isUploading = false;
                return;
            }

            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('profile_picture', blob, 'profile.jpg');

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
                    
                    window.dispatchEvent(new CustomEvent('profile-picture-updated', { detail: { url: data.url } }));
                    
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: { message: 'Profile picture successfully updated!', type: 'success' }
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
    <input type="file" id="profileLogoInput" x-ref="logoInput" class="hidden" accept="image/jpeg,image/png,image/webp,image/gif" @change="fileSelected">
    
    <!-- Upload Profile Picture Modal -->
    <div x-show="open"
         @open-profile-logo-modal.window="initModal($event.detail.action)"
         @keydown.escape.window="closeModal()"
         class="relative z-[200]" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
        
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
                        <h3 class="font-extrabold text-lg text-slate-800" id="modal-title">Update Profile Picture</h3>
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
@endsection
