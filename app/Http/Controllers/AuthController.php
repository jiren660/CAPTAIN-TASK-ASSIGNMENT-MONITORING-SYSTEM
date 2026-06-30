<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            
            if (Auth::user()->status !== 'active') {
                $unverifiedEmail = Auth::user()->email;
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->with([
                    'error' => 'Please verify your email address before logging in.',
                    'unverified_email' => $unverifiedEmail
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            $request->session()->put('just_logged_in', true);
            
            if (Auth::user()->is_system_admin) {
                return redirect()->route('admin.dashboard');
            }
            
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[a-z]/',      // must contain at least one lowercase letter
                'regex:/[A-Z]/',      // must contain at least one uppercase letter
                'regex:/[0-9]/',      // must contain at least one digit
            ],
        ], [
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, and one number.'
        ]);

        $token = Str::random(60);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'verification_token' => $token,
            'status' => 'pending',
        ]);

        // Send Email Verification
        Mail::send('emails.verify', ['token' => $token, 'user' => $user], function($message) use ($request) {
            $message->to($request->email);
            $message->subject('Verify your Captain account');
        });

        return back()->with([
            'verification_sent' => true,
            'email' => $request->email
        ]);
    }
    
    public function verify($token)
    {
        $user = User::where('verification_token', $token)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'Invalid or expired verification link.');
        }

        $user->update([
            'status' => 'active',
            'email_verified_at' => now(),
            'verification_token' => null,
        ]);

        return redirect('/login')->with('success', 'Email verified successfully! You can now log in.');
    }

    public function logout(\Illuminate\Http\Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function resendVerification(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if ($user && $user->status !== 'active') {
            $token = Str::random(60);
            $user->update(['verification_token' => $token]);
            
            Mail::send('emails.verify', ['token' => $token, 'user' => $user], function($message) use ($user) {
                $message->to($user->email);
                $message->subject('Verify your Captain account');
            });
            
            return back()->with('success', 'Verification link resent to ' . $user->email);
        }
        
        return back()->with('error', 'Unable to send verification link. Account may already be verified or does not exist.');
    }
}
