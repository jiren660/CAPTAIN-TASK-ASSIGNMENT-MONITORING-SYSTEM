<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // ── Step 1: Show "Forgot Password" form ──────────────────────────────────
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // ── Step 2: Send reset link email ─────────────────────────────────────────
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        // Always return success message to prevent email enumeration
        if (!$user) {
            return back()->with('success', 'If that email exists in our system, you will receive a password reset link shortly.');
        }

        // Delete any existing tokens for this email
        DB::table('password_reset_tokens_custom')->where('email', $request->email)->delete();

        $token = Str::random(64);

        DB::table('password_reset_tokens_custom')->insert([
            'email'      => $request->email,
            'token'      => $token,
            'expires_at' => now()->addMinutes(60),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($request->email));

        Mail::send('emails.password-reset', ['user' => $user, 'resetUrl' => $resetUrl], function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('Reset your Captain password');
        });

        return back()->with('success', 'If that email exists in our system, you will receive a password reset link shortly.');
    }

    // ── Step 3: Show reset password form ─────────────────────────────────────
    public function showResetForm(Request $request, $token)
    {
        $email = $request->query('email');

        $record = DB::table('password_reset_tokens_custom')
            ->where('token', $token)
            ->where('email', $email)
            ->first();

        if (!$record || now()->gt($record->expires_at)) {
            return redirect('/forgot-password')->with('error', 'This password reset link has expired or is invalid. Please request a new one.');
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    // ── Step 4: Update the password ───────────────────────────────────────────
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'                 => 'required',
            'email'                 => 'required|email',
            'password'              => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
        ]);

        $record = DB::table('password_reset_tokens_custom')
            ->where('token', $request->token)
            ->where('email', $request->email)
            ->first();

        if (!$record || now()->gt($record->expires_at)) {
            return back()->with('error', 'This reset link has expired. Please request a new one.');
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'No account found with that email address.');
        }

        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens_custom')->where('email', $request->email)->delete();

        return redirect('/login')->with('success', 'Your password has been reset! You can now sign in with your new password.');
    }
}
