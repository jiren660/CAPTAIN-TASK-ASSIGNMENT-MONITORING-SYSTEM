<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:10240'],
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $nameChanged = $user->first_name !== $validated['first_name'] || $user->last_name !== $validated['last_name'];

        if ($nameChanged) {
            if ($user->profile_updated_at && $user->profile_updated_at->addDays(30)->isFuture()) {
                return back()->withErrors(['first_name' => 'You can only change your name once every 30 days.'])->withInput();
            }
            
            $user->fill([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'profile_updated_at' => now(),
            ]);
        }

        if ($request->hasFile('profile_picture')) {
            // Delete old picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }

    /**
     * Update the user's profile picture via AJAX.
     */
    public function updatePicture(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'profile_picture' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:10240'],
        ]);

        // Delete old picture if exists
        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        $user->profile_picture = $path;
        $user->save();

        return response()->json([
            'success' => true,
            'url' => Storage::url($path)
        ]);
    }

    /**
     * Display the user's preferences form.
     */
    public function preferences(Request $request)
    {
        return view('profile.preferences', [
            'user' => $request->user(),
        ]);
    }
    /**
     * Update the user's preferences.
     */
    public function updatePreferences(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'theme'      => ['required', 'in:light,dark,system'],
            'week_start' => ['required', 'in:sunday,monday'],
        ]);

        $validated['notify_assignment'] = $request->has('notify_assignment');
        $validated['notify_task_status'] = $request->has('notify_task_status');
        $validated['notify_projects'] = $request->has('notify_projects');

        $user->update($validated);

        return redirect()->route('profile.preferences')->with('success', 'Preferences saved successfully.');
    }
}
