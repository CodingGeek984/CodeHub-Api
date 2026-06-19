<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json([
            'users' => User::latest()->paginate(20),
        ]);
    }

    public function show(User $user)
    {
        return response()->json([
            'user' => $user->loadCount(['repositories', 'followers', 'following']),
        ]);
    }

    public function update(Request $request, User $user)
    {
        abort_if(!$request->user()->is($user), 403, 'You can update only your own profile.');

        $data = $request->validate([
            'username' => ['sometimes', 'required', 'string', 'max:100', 'unique:users,username,'.$user->id],
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['sometimes', 'required', 'string', 'min:6'],
            'avatar' => ['sometimes', 'nullable', 'string', 'max:255'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ]);

        $user->update($data);

        return response()->json([
            'message' => 'User updated',
            'user' => $user->fresh(),
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->validate([
            'q' => ['required', 'string', 'max:100'],
        ])['q'];

        $users = User::where('username', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->latest()
            ->get();

        return response()->json(['users' => $users]);
    }
}
