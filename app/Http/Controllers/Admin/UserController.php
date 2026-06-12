<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /** JSON search endpoint for owner autocomplete */
    public function search(Request $request)
    {
        $q = $request->input('q', '');

        $users = User::where('is_system_admin', false)
                     ->where('status', 'active')
                     ->where(function ($query) use ($q) {
                         $query->where('first_name', 'like', "%{$q}%")
                               ->orWhere('last_name', 'like', "%{$q}%")
                               ->orWhere('email', 'like', "%{$q}%");
                     })
                     ->limit(10)
                     ->get(['id', 'first_name', 'last_name', 'email']);

        return response()->json($users);
    }
}
