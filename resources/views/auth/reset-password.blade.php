@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 text-2xl mb-4">
            <i class='bx bx-key'></i>
        </div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Set a new password</h2>
        <p class="text-sm text-slate-500 font-medium">Must be at least 8 characters with uppercase, lowercase, and a number.</p>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 flex items-start gap-3">
            <i class='bx bx-error-circle text-xl text-red-600 mt-0.5'></i>
            <p class="text-sm font-medium text-red-700">{{ session('error') }}</p>
        </div>
    @endif

    <form method="POST" action="/reset-password" class="space-y-5" x-data="{ showPass: false, showConfirm: false }">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div>
            <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">New Password</label>
            <div class="relative">
                <input id="password" name="password" :type="showPass ? 'text' : 'password'" required
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium pr-10"
                       placeholder="••••••••">
                <button type="button" @click="showPass = !showPass"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                    <i class='bx text-lg' :class="showPass ? 'bx-hide' : 'bx-show'"></i>
                </button>
            </div>
            @error('password') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-1.5">Confirm New Password</label>
            <div class="relative">
                <input id="password_confirmation" name="password_confirmation" :type="showConfirm ? 'text' : 'password'" required
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium pr-10"
                       placeholder="••••••••">
                <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                    <i class='bx text-lg' :class="showConfirm ? 'bx-hide' : 'bx-show'"></i>
                </button>
            </div>
        </div>

        {{-- Password strength hints --}}
        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5" x-data="{
            password: '',
            get hasLength() { return this.password.length >= 8; },
            get hasUpper()  { return /[A-Z]/.test(this.password); },
            get hasLower()  { return /[a-z]/.test(this.password); },
            get hasNumber() { return /[0-9]/.test(this.password); },
        }" x-init="$watch('password', v => {})">
            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 mb-2">Password must have:</p>
            <template x-for="[check, label] in [
                [hasLength, 'At least 8 characters'],
                [hasUpper,  'One uppercase letter'],
                [hasLower,  'One lowercase letter'],
                [hasNumber, 'One number'],
            ]" :key="label">
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-full flex items-center justify-center shrink-0"
                         :class="check ? 'bg-emerald-500' : 'bg-slate-200'">
                        <i class='bx bx-check text-[10px] text-white' x-show="check"></i>
                    </div>
                    <span class="text-xs font-medium" :class="check ? 'text-emerald-700' : 'text-slate-400'" x-text="label"></span>
                </div>
            </template>
            {{-- Bind the actual input --}}
            <input type="text" class="sr-only" @input="password = $event.target.value"
                   x-init="$nextTick(() => { const p = document.getElementById('password'); p.addEventListener('input', e => password = e.target.value); })">
        </div>

        <button type="submit"
                class="w-full flex justify-center items-center gap-2 py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
            <i class='bx bx-check-shield'></i> Reset Password
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-600 font-medium">
        <a href="/login" class="font-bold text-indigo-600 hover:text-indigo-500">← Back to Sign in</a>
    </p>
@endsection
