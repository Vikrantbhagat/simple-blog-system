<?php

namespace App\Mail;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LikeDislikeNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $post;
    public $user;
    public $type; // 'like' or 'dislike'

    public function __construct(Post $post, $user, $type)
    {
        $this->post = $post;
        $this->user = $user;
        $this->type = $type;
    }

    public function build()
    {
        return $this->subject('📢 Your Post got a ' . ucfirst($this->type))
                    ->view('emails.like_dislike');
    }
}
