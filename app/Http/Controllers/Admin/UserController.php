<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of all users with search, sort, and status filter.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'active');
        $search = $request->input('search', '');
        $sort   = $request->input('sort', 'created_at_desc');

        $query = User::where('is_system_admin', false);

        // Status filter
        if (in_array($status, ['active', 'pending', 'suspended'])) {
            $query->where('status', $status);
        }

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name',  'like', "%{$search}%")
                  ->orWhere('email',      'like', "%{$search}%");
            });
        }

        // Sort
        [$col, $dir] = match ($sort) {
            'name_asc'        => ['first_name', 'asc'],
            'name_desc'       => ['first_name', 'desc'],
            'email_asc'       => ['email', 'asc'],
            'email_desc'      => ['email', 'desc'],
            'created_at_asc'  => ['created_at', 'asc'],
            default           => ['created_at', 'desc'],
        };
        $query->orderBy($col, $dir);

        $users = $query->withCount('workspaces')->paginate(15)->withQueryString();

        // Counts for tab badges
        $counts = [
            'active'    => User::where('is_system_admin', false)->where('status', 'active')->count(),
            'pending'   => User::where('is_system_admin', false)->where('status', 'pending')->count(),
            'suspended' => User::where('is_system_admin', false)->where('status', 'suspended')->count(),
        ];

        return view('admin.users.index', compact('users', 'counts', 'status', 'search', 'sort'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name'      => ['required', 'string', 'max:100'],
            'last_name'       => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'        => ['required', Password::min(8)],
            'status'          => ['required', Rule::in(['active', 'pending', 'suspended'])],
            'profile_picture' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $data['password']          = Hash::make($data['password']);
        $data['email_verified_at'] = $data['status'] === 'active' ? now() : null;
        $data['is_system_admin']   = false;

        User::create($data);

        return back()->with('success', 'User created successfully.');
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'first_name'             => ['required', 'string', 'max:100'],
            'last_name'              => ['required', 'string', 'max:100'],
            'email'                  => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'status'                 => ['required', Rule::in(['active', 'pending', 'suspended'])],
            'password'               => ['nullable', Password::min(8)],
            'profile_picture'        => ['nullable', 'image', 'max:2048'],
            'remove_profile_picture' => ['nullable', 'boolean'],
        ]);

        if (!empty($data['remove_profile_picture']) && $user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $data['profile_picture'] = null;
        } elseif ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        } else {
            unset($data['profile_picture']);
        }
        unset($data['remove_profile_picture']);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        if ($data['status'] === 'active' && !$user->email_verified_at) {
            $data['email_verified_at'] = now();
        }

        $user->update($data);

        return back()->with('success', 'User updated successfully.');
    }

    /**
     * Change only the status of a user (suspend / activate / set pending).
     */
    public function updateStatus(Request $request, User $user)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['active', 'pending', 'suspended'])],
        ]);

        $user->update($data);

        $label = ucfirst($data['status']);
        return back()->with('success', "User status changed to {$label}.");
    }

    /**
     * Delete a user permanently.
     */
    public function destroy(User $user)
    {
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }
        $user->delete();
        return back()->with('success', 'User deleted permanently.');
    }

    /**
     * JSON search endpoint for owner autocomplete.
     */
    public function search(Request $request)
    {
        $q = $request->input('q', '');

        $users = User::where('is_system_admin', false)
                     ->where('status', 'active')
                     ->where(function ($query) use ($q) {
                         $query->where('first_name', 'like', "%{$q}%")
                               ->orWhere('last_name',  'like', "%{$q}%")
                               ->orWhere('email',      'like', "%{$q}%");
                     })
                     ->limit(10)
                     ->get(['id', 'first_name', 'last_name', 'email']);

        return response()->json($users);
    }
}
