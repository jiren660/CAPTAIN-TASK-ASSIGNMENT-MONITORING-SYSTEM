@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <h2 class="text-2xl font-bold text-slate-900 mb-2 text-center">Welcome back</h2>
    <p class="text-sm text-slate-500 mb-8 text-center font-medium">Please enter your details to sign in.</p>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl mb-6 text-sm font-bold border border-emerald-100">
            <i class='bx bx-check-circle mr-1'></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm font-bold border border-red-100">
            <i class='bx bx-error-circle mr-1'></i> {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium" placeholder="name@company.com">
            @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                <a href="#" class="text-sm font-bold text-indigo-600 hover:text-indigo-500">Forgot password?</a>
            </div>
            <input id="password" name="password" type="password" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium" placeholder="••••••••">
            @error('password') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center">
            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 bg-slate-50">
            <label for="remember" class="ml-2 block text-sm font-medium text-slate-600">Remember for 30 days</label>
        </div>

        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors mt-6">
            Sign in
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-600 font-medium">
        Don't have an account? 
        <a href="/register" class="font-bold text-indigo-600 hover:text-indigo-500">Sign up</a>
    </p>
@endsection
