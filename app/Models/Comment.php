<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
     protected $fillable = [
        'user_id', 'post_id', 'body', 'parent_comment_id', 'status', 'reported'
    ];

//  public function user()
//     {
//         return $this->belongsTo(User::class);
//     }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // public function parent()
    // {
    //     return $this->belongsTo(Comment::class, 'parent_comment_id');
    // }

    // public function replies()
    // {
    //     return $this->hasMany(Comment::class, 'parent_comment_id');
    // }


        public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_comment_id')->with('replies');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_comment_id');
    }


    // Replies
    // public function replies()
    // {
    //     return $this->hasMany(Comment::class, 'parent_comment_id')->orderBy('created_at', 'asc');
    // }

    //   public function replies()
    // {
    //     return $this->hasMany(Comment::class, 'parent_comment_id');
    // }


    // app/Models/Comment.php
public function likes()
{
    return $this->belongsToMany(User::class, 'comment_likes')->withTimestamps();
}


public function likesCount() {
    return $this->likes()->where('is_like', true)->count();
}

public function dislikesCount() {
    return $this->likes()->where('is_like', false)->count();
}

}
