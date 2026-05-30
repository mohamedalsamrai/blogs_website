<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $user      = Auth::user();
        $blogs     = $user->blogs()->latest()->get();
        $followers = $user->followers()->get();
        $following = $user->following()->get();

        return view('profile', compact('user', 'blogs', 'followers', 'following'));
    }

    public function show(User $user)
    {
        $blogs       = $user->blogs()->latest()->get();
        $followers   = $user->followers()->get();
        $following   = $user->following()->get();
        $isFollowing = Auth::check() && Auth::user()->isFollowing($user);
        $isOwn       = Auth::check() && Auth::id() === $user->id;

        return view('users.show', compact('user', 'blogs', 'followers', 'following', 'isFollowing', 'isOwn'));
    }
    public function updateImage(Request $request)
{
    $request->validate([
        'image' => 'required|image',
    ]);
    $user = User::find(Auth::id());
    $imagePath = $request->file('image')->store('profile', 'public');
    
    $user->image = url('storage/' . $imagePath);
    $user->save();
    
    return redirect()->back();
}
}
