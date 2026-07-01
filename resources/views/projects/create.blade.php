@extends('layouts.app')
@section('title', 'Create Project')
@section('header_title', 'Create Project')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<style>
    /* Quill overrides */
    .ql-toolbar.ql-snow {
        border: 1px solid #e2e8f0;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        background-color: #f8fafc;
        padding: 0.75rem 1rem;
    }
    .ql-container.ql-snow {
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 1rem;
        font-family: inherit;
        font-size: 0.875rem;
    }
    .ql-editor {
        min-height: 120px;
        padding: 1rem;
    }
</style>
<div class="max-w-2xl mx-auto pb-12">
    
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-400 hover:text-indigo-600 transition-colors mb-4">
            <i class='bx bx-left-arrow-alt text-lg'></i> Back to Projects
        </a>
        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Create New Project</h1>
        <p class="text-slate-500 font-medium mt-1">Set up a new project container to start organizing related tasks.</p>

        @if($workspace->getUserRole(auth()->user()) !== 'owner')
        @php
            $isSpaceAdmin = auth()->user()->spaces()->where('workspace_id', $workspace->id)->wherePivot('role', 'space_admin')->exists();
            $roleName = $isSpaceAdmin ? 'Space Admin' : 'Member';
        @endphp
        <div class="mt-3 flex items-start gap-2 bg-amber-50 border border-amber-200 rounded-2xl px-4 py-3">
            <i class='bx bx-info-circle text-amber-500 text-lg mt-0.5 shrink-0'></i>
            <p class="text-sm font-semibold text-amber-700">
                As a <strong>{{ $roleName }}</strong>, your project will require <strong>workspace owner approval</strong> before becoming active.
            </p>
        </div>
        @endif
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden relative">
        {{-- Decorative Top Border --}}
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-500"></div>

        <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            
            {{-- Project Thumbnail --}}
            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Project Image <span class="text-slate-400 font-medium ml-1">(Optional)</span></label>
                <div x-data="{ 
                        imageUrl: null,
                        open: false,
                        cropper: null,
                        
                        fileChosen(e) {
                            const file = e.target.files[0];
                            if(!file) return;
                            
                            if (!['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
                                alert('Please select a valid image file (JPEG, PNG, WEBP, GIF).');
                                e.target.value = '';
                                return;
                            }
                            
                            let reader = new FileReader(); 
                            reader.onload = e => {
                                const img = this.$refs.cropperImage;
                                img.src = e.target.result;
                                img.classList.remove('hidden');
                                
                                if(this.cropper) {
                                    this.cropper.destroy();
                                }
                                
                                this.open = true;
                                
                                setTimeout(() => {
                                    this.cropper = new Cropper(img, {
                                        aspectRatio: 1, 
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
                            
                            // Reset the actual input so we can trigger change again if same file selected
                            e.target.value = '';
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
                        
                        applyCrop() {
                            if (!this.cropper) return;
                            this.cropper.getCroppedCanvas({
                                width: 512,
                                height: 512,
                                fillColor: '#fff',
                                imageSmoothingEnabled: true,
                                imageSmoothingQuality: 'high',
                            }).toBlob((blob) => {
                                if (blob) {
                                    const file = new File([blob], 'thumbnail.jpg', { type: 'image/jpeg', lastModified: new Date().getTime() });
                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(file);
                                    
                                    this.$refs.fileInput.files = dataTransfer.files;
                                    this.imageUrl = URL.createObjectURL(blob);
                                }
                                this.closeModal();
                            }, 'image/jpeg', 0.9);
                        }
                    }" class="flex items-center gap-5">
                    
                    <div class="h-20 w-20 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center overflow-hidden shrink-0 relative">
                        <template x-if="imageUrl">
                            <img :src="imageUrl" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!imageUrl">
                            <i class='bx bx-image-alt text-3xl text-indigo-300'></i>
                        </template>
                    </div>
                    <div>
                        <label for="thumbnail_trigger" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition-colors">
                            <i class='bx bx-upload text-lg'></i>
                            Upload Image
                        </label>
                        <input type="file" id="thumbnail_trigger" accept="image/*" class="hidden" @change="fileChosen">
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="hidden" x-ref="fileInput">
                        <p class="text-xs font-semibold text-slate-400 mt-2">JPG, PNG or GIF (Max. 10MB)</p>
                    </div>

                    <!-- Cropper Modal -->
                    <div x-show="open"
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
                                        <h3 class="font-extrabold text-lg text-slate-800" id="modal-title">Crop Project Image</h3>
                                        <button type="button" @click="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                                            <i class='bx bx-x text-2xl'></i>
                                        </button>
                                    </div>
                                    
                                    <div class="p-6">
                                        <div class="w-full max-h-[60vh] bg-slate-100 flex items-center justify-center rounded-xl overflow-hidden relative">
                                            <img x-ref="cropperImage" src="" class="max-w-full hidden" alt="Picture to crop">
                                        </div>
                                    </div>
                
                                    <div class="bg-slate-50 px-6 py-4 flex justify-end items-center border-t border-slate-100">
                                        <div class="flex items-center gap-3">
                                            <button type="button" @click="closeModal()"
                                                class="px-5 py-2.5 rounded-xl font-bold text-slate-700 bg-white border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors">Cancel</button>
                                            <button type="button" @click="applyCrop()"
                                                class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors flex items-center gap-2">
                                                <i class='bx bx-check'></i> Crop & Apply
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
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

            {{-- Assign Space --}}
            <div>
                <label class="block text-sm font-black text-slate-700 mb-2" for="space_id">
                    Assign to Space 
                    @if($workspace->getUserRole(auth()->user()) === 'owner')
                        <span class="text-slate-400 font-medium ml-1">(Optional)</span>
                    @else
                        <span class="text-red-500">*</span>
                    @endif
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class='bx bx-layer'></i>
                    </div>
                    <select id="space_id" name="space_id" {{ $workspace->getUserRole(auth()->user()) !== 'owner' ? 'required' : '' }}
                            class="w-full pl-11 pr-10 py-3 rounded-2xl border border-slate-200 text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 bg-white appearance-none cursor-pointer transition-all shadow-sm">
                        @if($workspace->getUserRole(auth()->user()) === 'owner')
                            <option value="">— No Space (Standalone Project) —</option>
                        @elseif($spaces->isEmpty())
                            <option value="">— No spaces available —</option>
                        @endif
                        
                        @foreach($spaces as $space)
                            <option value="{{ $space->id }}" {{ (old('space_id') == $space->id || (isset($spaces) && $spaces->count() == 1)) ? 'selected' : '' }}>{{ $space->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                        <i class='bx bx-chevron-down text-lg'></i>
                    </div>
                </div>
                @if($workspace->getUserRole(auth()->user()) === 'owner')
                    <p class="text-[11px] font-bold text-slate-400 mt-2">Leave blank to create a standalone project not tied to any space.</p>
                @else
                    <p class="text-[11px] font-bold text-slate-400 mt-2">Your project must be assigned to one of your spaces.</p>
                @endif
            </div>

            {{-- Visibility Toggle --}}
            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Project Visibility</label>
                <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl shadow-sm">
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input type="checkbox" name="is_public" value="1" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                    <div>
                        <p class="text-sm font-bold text-slate-800">Public Project</p>
                        <p class="text-[11px] font-medium text-slate-500 mt-0.5">When enabled, anyone in the workspace can view this project. When disabled, only the workspace owner, project creator, and task assignees can access it.</p>
                    </div>
                </div>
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
                <label class="block text-sm font-black text-slate-700 mb-2">Project Description <span class="text-slate-400 font-medium ml-1">(Optional)</span></label>
                <div x-data="{
                         content: {{ json_encode(old('description', '')) }},
                         init() {
                             const quill = new Quill(this.$refs.editor, {
                                 theme: 'snow',
                                 placeholder: 'Briefly describe the goals or purpose of this project...',
                                 modules: {
                                     toolbar: [
                                         ['bold', 'italic', 'underline', 'strike'],
                                         [{ 'color': [] }, { 'background': [] }],
                                         [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                                         ['link'],
                                         ['clean']
                                     ]
                                 }
                             });
                             quill.root.innerHTML = this.content;
                             quill.on('text-change', () => {
                                 this.content = quill.getSemanticHTML();
                             });
                         }
                     }">
                    <div x-ref="editor" class="bg-white"></div>
                    <input type="hidden" name="description" :value="content">
                </div>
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
