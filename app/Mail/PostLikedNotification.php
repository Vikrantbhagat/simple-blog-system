<?php

namespace App\Mail;

use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PostLikedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $post;
    public $user;

    public function __construct(Post $post, User $user)
    {
        $this->post = $post;
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('👍 Your Post Got a New Like!')
                    ->view('emails.post_liked');
    }
}
