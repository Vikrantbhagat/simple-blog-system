<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewCommentNotification;
use App\Mail\ReplyNotification;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
{
    $request->validate([
        'body' => 'required|string',
    ]);

    $comment = $post->comments()->create([
        'body' => $request->body,
        'user_id' => auth()->id(),
        'parent_comment_id' => $request->parent_comment_id,
        'status' => 'pending',
    ]);

    // Notify post author if new comment
    if (!$request->parent_comment_id && $post->user_id != auth()->id()) {
        Mail::to($post->user->email)->send(new NewCommentNotification($post, $comment));
    }

    // Notify parent comment author if reply
    if ($request->parent_comment_id) {
        $parentComment = Comment::find($request->parent_comment_id);
        if ($parentComment && $parentComment->user_id != auth()->id()) {
            Mail::to($parentComment->user->email)->send(new ReplyNotification($comment, $parentComment));
        }
    }

    return back()->with('success', 'Comment added successfully!');
}

    // Report inappropriate comment
    public function report(Comment $comment)
    {
        $comment->update(['reported' => true, 'status' => 'pending']);
        return back()->with('success', 'Comment reported for admin review.');
    }

    // Show pending/reported comments for admin
    public function index()
    {
        $comments = Comment::where('status', 'pending')
            ->orWhere('reported', true)
            ->latest()
            ->paginate(10);

        return view('admin.comments.index', compact('comments'));
    }

    // Approve comment
    public function approve(Comment $comment)
    {
        $comment->update(['status' => 'approved', 'reported' => false]);
        return redirect()->back()->with('success', '✅ Comment approved successfully.');
    }

    // Reject comment
    public function reject(Comment $comment)
    {
        $comment->delete();
        return redirect()->back()->with('success', '❌ Comment rejected and removed.');
    }

    // Edit comment
    public function edit(Comment $comment)
    {
        if ($comment->user_id !== auth()->id() && !auth()->user()->is_admin) {
            return redirect()->back()->with('error', '❌ You are not authorized to edit this comment.');
        }
        return view('comments.edit', compact('comment'));
    }

    // Update comment
    public function update(Request $request, Comment $comment)
    {
        if ($comment->user_id !== auth()->id() && !auth()->user()->is_admin) {
            return redirect()->back()->with('error', '❌ You are not authorized to update this comment.');
        }

        $comment->update($request->only('body'));
        return redirect()->back()->with('success', '✅ Comment updated successfully.');
    }

    // Delete comment
    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== auth()->id() && !auth()->user()->is_admin) {
            return redirect()->back()->with('error', '❌ You are not authorized to delete this comment.');
        }

        $comment->delete();
        return redirect()->back()->with('success', '✅ Comment deleted successfully.');
    }

    // API: Store comment
    public function apiStore(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'content' => $validated['content'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully!',
            'data' => $comment->load('user')
        ], 201);
    }
}
