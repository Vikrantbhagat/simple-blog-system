<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // << add this

class User extends Authenticatable
{
    use HasApiTokens, Notifiable,Notifiable;

     protected $fillable = [
        'name', 'email', 'password', 'role','bio', 'avatar','is_subscribed',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];


public function posts()
{
    return $this->hasMany(Post::class);
}



public function comments()
{
    return $this->hasMany(Comment::class);
}

public function likes()
{
    return $this->belongsToMany(Post::class, 'likes');
}

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function likedComments()
{
    return $this->belongsToMany(Comment::class, 'comment_likes')->withTimestamps();
}

}
