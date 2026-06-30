@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 text-2xl mb-4">
            <i class='bx bx-lock-alt'></i>
        </div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Forgot your password?</h2>
        <p class="text-sm text-slate-500 font-medium">No worries. Enter your email and we'll send you a reset link.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-3">
            <i class='bx bx-check-circle text-xl text-emerald-600 mt-0.5'></i>
            <div>
                <h3 class="text-sm font-bold text-emerald-800">Check your inbox</h3>
                <p class="text-xs font-medium text-emerald-700 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 flex items-start gap-3">
            <i class='bx bx-error-circle text-xl text-red-600 mt-0.5'></i>
            <p class="text-sm font-medium text-red-700">{{ session('error') }}</p>
        </div>
    @endif

    <form method="POST" action="/forgot-password" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium"
                   placeholder="name@company.com">
            @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
                class="w-full flex justify-center items-center gap-2 py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors mt-2">
            <i class='bx bx-send'></i> Send Reset Link
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-600 font-medium">
        Remembered your password?
        <a href="/login" class="font-bold text-indigo-600 hover:text-indigo-500">Back to Sign in</a>
    </p>
@endsection
