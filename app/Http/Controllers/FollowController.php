<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function toggle(User $user)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'unauthenticated'], 401);
        }

        $authUser = Auth::user();

        if ($authUser->id === $user->id) {
            return response()->json(['error' => 'cannot follow yourself'], 400);
        }

        if ($authUser->isFollowing($user)) {
            $authUser->following()->detach($user->id);
            $following = false;
        } else {
            $authUser->following()->attach($user->id);
            $following = true;
        }

        return response()->json([
            'following'       => $following,
            'followers_count' => $user->followers()->count(),
        ]);
    }
}
