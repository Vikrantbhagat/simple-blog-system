<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::withCount('posts')->get();
        $totalUsers = $users->count();

        return view('admin.dashboard', compact('users', 'totalUsers'));
    }

    // show particular user + posts + comments
    public function viewUser($id)
    {
        // eager load posts -> comments -> commenter user
        $user = User::with(['posts.comments.user'])->findOrFail($id);

        return view('admin.user', compact('user'));
    }

    // show edit form for a comment
    public function editComment($id)
    {
        $comment = Comment::with('post')->findOrFail($id);

        return view('admin.edit-comment', compact('comment'));
    }

    // update comment content (handles both `content` and `body` column names)
    public function updateComment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:2000'
        ]);

        $comment = Comment::with('post')->findOrFail($id);

        // Decide which column exists and update it
        if (Schema::hasColumn($comment->getTable(), 'content')) {
            $comment->content = $request->input('content');
        } elseif (Schema::hasColumn($comment->getTable(), 'body')) {
            $comment->body = $request->input('content');
        } else {
            // If neither column exists, fail gracefully
            return back()->withErrors(['content' => 'No editable column found for comments.']);
        }

        $comment->save();

        // redirect back to the user's page (owner of the post)
        $userId = $comment->post->user_id ?? auth()->id();
        return redirect()->route('admin.viewUser', $userId)
                         ->with('success', 'Comment updated successfully.');
    }

    // delete comment
    public function deleteComment($id)
    {
        $comment = Comment::with('post')->findOrFail($id);
        $userId = $comment->post->user_id ?? null;
        $comment->delete();

        if ($userId) {
            return redirect()->route('admin.viewUser', $userId)->with('success', 'Comment deleted successfully.');
        }

        return back()->with('success', 'Comment deleted successfully.');
    }
public function comments()
{
    $comments = Comment::latest()->get();
    return view('admin.comments', compact('comments'));
}


    
}
