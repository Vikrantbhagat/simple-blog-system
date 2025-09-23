<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Like;


class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'body',
        'category',
        'status',
        'user_id',
        'views', // ✅ Added views here
    ];

public function user()
{
    return $this->belongsTo(User::class);
}


    // public function comments()
    // {
    //     return $this->hasMany(\App\Models\Comment::class);
    // }

    // ✅ Post Like/Dislike Relations
public function likes()
{
    return $this->hasMany(Like::class);
}

public function likesCount()
{
    return $this->likes()->where('is_like', 1)->count();
}

public function dislikesCount()
{
    return $this->likes()->where('is_like', 0)->count();
}

public function comments()
{
    return $this->hasMany(Comment::class);
}

public function category()
{
    return $this->belongsTo(Category::class);
}


}
