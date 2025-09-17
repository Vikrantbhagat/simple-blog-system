<?php

// app/Http/Controllers/LikeController.php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\PostLike;
use App\Models\CommentLike;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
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
