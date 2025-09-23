<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewCommentNotification;
use App\Mail\ReplyNotification;
use Illuminate\Support\Facades\Log; 
use App\Mail\CommentLikedNotification;

// use App\Mail\NewCommentNotification;/
// use App\Mail\ReplyNotification;
// use Illuminate\Support\Facades\Mail;


class CommentController extends Controller
{
//     public function store(Request $request, Post $post)
// {
//     $request->validate([
//         'body' => 'required|string',
//     ]);

//     $comment = $post->comments()->create([
//         'body' => $request->body,
//         'user_id' => auth()->id(),
//         'parent_comment_id' => $request->parent_comment_id,
//         'status' => 'pending',
//     ]);

//     // Notify post author if new comment
//     if (!$request->parent_comment_id && $post->user_id != auth()->id()) {
//         Mail::to($post->user->email)->send(new NewCommentNotification($post, $comment));
//     }

//     // Notify parent comment author if reply
//     if ($request->parent_comment_id) {
//         $parentComment = Comment::find($request->parent_comment_id);
//         if ($parentComment && $parentComment->user_id != auth()->id()) {
//             Mail::to($parentComment->user->email)->send(new ReplyNotification($comment, $parentComment));
//         }
//     }

//     return back()->with('success', 'Comment added successfully!');
// }


// use Illuminate\Support\Facades\Log;



public function like($id)
{
    $comment = Comment::findOrFail($id);
    $user = auth()->user();

    // Toggle like/unlike
    if ($comment->likes()->where('user_id', $user->id)->exists()) {
        $comment->likes()->detach($user->id);
        return back()->with('success', '👎 You unliked the comment');
    } else {
        $comment->likes()->attach($user->id);

        // ✅ Send email notification to comment author
        if ($comment->user_id !== $user->id && $comment->user && $comment->user->email) {
            Mail::to($comment->user->email)
                ->send(new CommentLikedNotification($comment, $user));
        }

        return back()->with('success', '👍 You liked the comment');
    }
}


public function store(Request $request, Post $post)
{
    // Validate input, including optional parent_comment_id for replies
    $request->validate([
        'body' => 'required|string|max:1000',
        'parent_comment_id' => 'nullable|exists:comments,id',
    ]);

    // Create new comment (or reply)
    $comment = new Comment();
    $comment->body = $request->body;
    $comment->user_id = Auth::id();
    $comment->post_id = $post->id;
    $comment->parent_comment_id = $request->parent_comment_id; // Key: stores parent comment ID for replies
    $comment->save();

    // Debug logs
    Log::info('New comment created', [
        'comment_id' => $comment->id,
        'post_id' => $post->id,
        'parent_comment_id' => $comment->parent_comment_id,
    ]);

    // Send email notification to post author
    try {
        if ($post->user && $post->user->email) {
            Mail::to($post->user->email)->send(new NewCommentNotification($post, $comment));
            Log::info('Email sent to post author', [
                'to' => $post->user->email
            ]);
        } else {
            Log::warning('Post has no user, skipping email');
        }
    } catch (\Exception $e) {
        Log::error('Mail sending failed', [
            'error' => $e->getMessage()
        ]);
    }

    return redirect()->back()->with('success', 'Comment added successfully!');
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
