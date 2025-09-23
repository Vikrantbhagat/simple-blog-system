<?php

// app/Http/Controllers/LikeController.php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\PostLike;
use App\Models\CommentLike;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\PostLikedNotification;
    use App\Mail\LikeDislikeNotification;
// use Illuminate\Support\Facades\Mail;
// use App\Models\Post;

class LikeController extends Controller
{





public function like(Post $post)
{
    $user = auth()->user();

    // Save like
    $like = $post->likes()->updateOrCreate(
        ['user_id' => $user->id],
        ['is_like' => 1]
    );

    // Send notification to post owner
    try {
        Mail::to($post->user->email)->send(new LikeDislikeNotification($post, $user, 'like'));
    } catch (\Exception $e) {
        \Log::error('Failed to send like notification: ' . $e->getMessage());
    }

    return back()->with('success', 'You liked this post!');
}

public function dislike(Post $post)
{
    $user = auth()->user();

    // Save dislike
    $dislike = $post->likes()->updateOrCreate(
        ['user_id' => $user->id],
        ['is_like' => 0]
    );

    // Send notification to post owner
    try {
        Mail::to($post->user->email)->send(new LikeDislikeNotification($post, $user, 'dislike'));
    } catch (\Exception $e) {
        \Log::error('Failed to send dislike notification: ' . $e->getMessage());
    }

    return back()->with('success', 'You disliked this post!');
}

    public function likePost(Post $post) {
        $existing = PostLike::where('post_id', $post->id)
            ->where('user_id', Auth::id())->first();

        if ($existing) {
            // toggle if same, update if different
            if ($existing->is_like) {
                $existing->delete(); // remove like
            } else {
                $existing->update(['is_like' => true]);
            }
        } else {
            PostLike::create([
                'post_id' => $post->id,
                'user_id' => Auth::id(),
                'is_like' => true
            ]);
        }

        return back();
    }




    public function store(Request $request, Post $post)
{
    // attach like logic (pivot table or increment count)
    $post->likes()->attach(auth()->id()); // Example if many-to-many

    try {
        if ($post->user && $post->user->email) {
            Mail::to($post->user->email)->send(new PostLikedNotification($post, auth()->user()));
            Log::info("Like notification sent", ['post_id' => $post->id, 'to' => $post->user->email]);
        }
    } catch (\Exception $e) {
        Log::error("Failed to send like notification", ['error' => $e->getMessage()]);
    }

    return back()->with('success', 'You liked the post!');
}
    public function dislikePost(Post $post) {
        $existing = PostLike::where('post_id', $post->id)
            ->where('user_id', Auth::id())->first();

        if ($existing) {
            if (!$existing->is_like) {
                $existing->delete();
            } else {
                $existing->update(['is_like' => false]);
            }
        } else {
            PostLike::create([
                'post_id' => $post->id,
                'user_id' => Auth::id(),
                'is_like' => false
            ]);
        }

        return back();
    }

    public function likeComment(Comment $comment) {
        $existing = CommentLike::where('comment_id', $comment->id)
            ->where('user_id', Auth::id())->first();

        if ($existing) {
            if ($existing->is_like) {
                $existing->delete();
            } else {
                $existing->update(['is_like' => true]);
            }
        } else {
            CommentLike::create([
                'comment_id' => $comment->id,
                'user_id' => Auth::id(),
                'is_like' => true
            ]);
        }

        return back();
    }

    public function dislikeComment(Comment $comment) {
        $existing = CommentLike::where('comment_id', $comment->id)
            ->where('user_id', Auth::id())->first();

        if ($existing) {
            if (!$existing->is_like) {
                $existing->delete();
            } else {
                $existing->update(['is_like' => false]);
            }
        } else {
            CommentLike::create([
                'comment_id' => $comment->id,
                'user_id' => Auth::id(),
                'is_like' => false
            ]);
        }

        return back();
    }
}
