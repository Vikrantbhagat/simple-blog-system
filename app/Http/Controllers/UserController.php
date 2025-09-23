<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // Show User Profile
 public function profile(User $user)
{
    $posts = $user->posts()->latest()->paginate(6);
    $commentsCount = $user->comments()->count();

    return view('users.profile', compact('user', 'posts', 'commentsCount'));
}


    // Edit Profile Form
    public function edit(User $user)
    {
        // Only allow the logged-in user to edit their profile
        if (Auth::id() !== $user->id) {
            return redirect()->route('dashboard')->with('error', 'Access denied.');
        }

        return view('users.edit', compact('user'));
    }

    // Update Profile
    public function update(Request $request, User $user)
    {
        if (Auth::id() !== $user->id) {
            return redirect()->route('dashboard')->with('error', 'Access denied.');
        }

        $request->validate([
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::delete(str_replace('/storage/', 'public/', $user->avatar));
            }

            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = '/storage/' . $avatarPath;
        }

        $user->bio = $request->bio;
        $user->save();

        return redirect()->route('users.show', $user)->with('success', 'Profile updated successfully!');
    }

    public function activity()
{
    $user = Auth::user();

    // Fetch user’s posts, comments, likes (latest first)
    $posts = $user->posts()->latest()->take(5)->get();
    $comments = $user->comments()->latest()->take(5)->get();
    $likes = $user->likes()->with('post')->latest()->take(5)->get();

    return view('users.activity', compact('user', 'posts', 'comments', 'likes'));
}


// app/Http/Controllers/UserController.php

public function show(User $user)
{
    $posts = $user->posts()->latest()->paginate(6);
    $commentsCount = $user->comments()->count();

    return view('users.profile', compact('user', 'posts', 'commentsCount'));
}

}
