@extends('layouts.auth')

@section('title', 'Sign up')

@section('content')
    <h2 class="text-2xl font-bold text-slate-900 mb-2 text-center">Create an account</h2>
    <p class="text-sm text-slate-500 mb-8 text-center font-medium">Create your account to start managing tasks.</p>

    @if(session('verification_sent'))
        <!-- Verification Modal -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm transition-opacity">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center transform transition-all scale-100 animate-bounce-in">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-emerald-100 mb-4">
                    <i class='bx bx-mail-send text-emerald-600 text-3xl'></i>
                </div>
                <h3 class="text-lg leading-6 font-bold text-slate-900 mb-2">Check your email</h3>
                <div class="mt-2">
                    <p class="text-sm text-slate-500 font-medium leading-relaxed">
                        An email verification has been sent to <br><span class="font-bold text-slate-800">{{ session('email') }}</span>.<br>Please check your spam folders and such.
                    </p>
                </div>
                <div class="mt-6">
                    <a href="/login" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2.5 bg-indigo-600 text-base font-bold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm transition-colors">
                        Go to login
                    </a>
                </div>
            </div>
        </div>
        <style>
            @keyframes bounce-in {
                0% { transform: scale(0.9); opacity: 0; }
                50% { transform: scale(1.05); opacity: 1; }
                100% { transform: scale(1); opacity: 1; }
            }
            .animate-bounce-in {
                animation: bounce-in 0.4s ease-out forwards;
            }
        </style>
    @endif

    <form method="POST" action="/register" class="space-y-4" id="register-form">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="first_name" class="block text-sm font-bold text-slate-700 mb-1.5">First name</label>
                <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium" placeholder="Jane">
                @error('first_name') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="last_name" class="block text-sm font-bold text-slate-700 mb-1.5">Last name</label>
                <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium" placeholder="Doe">
                @error('last_name') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium" placeholder="name@company.com">
            @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Password</label>
            <input id="password" name="password" type="password" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium" placeholder="Create a password">
            @error('password') 
                <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> 
            @else
                <p class="text-xs font-medium text-slate-500 mt-2">At least 8 chars, 1 uppercase, 1 lowercase, 1 number.</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-1.5">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm font-medium" placeholder="Confirm your password">
        </div>

        <button type="submit" id="submit-btn" class="w-full flex items-center justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors mt-6">
            <span id="btn-text">Get started</span>
            <span id="btn-spinner" class="hidden ml-2 flex items-center justify-center"><i class='bx bx-loader-alt animate-spin text-lg'></i></span>
        </button>
    </form>

    <script>
        document.getElementById('register-form').addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                return;
            }
            
            const btn = document.getElementById('submit-btn');
            const text = document.getElementById('btn-text');
            const spinner = document.getElementById('btn-spinner');
            
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            text.innerText = 'Setting up...';
            spinner.classList.remove('hidden');
        });
    </script>

    <p class="mt-8 text-center text-sm text-slate-600 font-medium">
        Already have an account? 
        <a href="/login" class="font-bold text-indigo-600 hover:text-indigo-500">Log in</a>
    </p>
@endsection
