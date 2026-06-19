<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function follow(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return response()->json(['message' => 'You cannot follow yourself.'], 400);
        }

        $follow = Follow::firstOrCreate([
            'follower_id' => $request->user()->id,
            'following_id' => $user->id,
        ]);

        if (!$follow->wasRecentlyCreated) {
            return response()->json(['message' => 'Already following'], 409);
        }

        return response()->json(['message' => 'User followed successfully'], 201);
    }

    public function unfollow(Request $request, User $user)
    {
        $deleted = Follow::where('follower_id', $request->user()->id)
            ->where('following_id', $user->id)
            ->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Follow not found'], 404);
        }

        return response()->json(['message' => 'User unfollowed successfully']);
    }

    public function followers(User $user)
    {
        return response()->json([
            'followers' => $user->followers()->select('users.id', 'users.username', 'users.email')->get(),
        ]);
    }

    public function following(User $user)
    {
        return response()->json([
            'following' => $user->following()->select('users.id', 'users.username', 'users.email')->get(),
        ]);
    }
}
