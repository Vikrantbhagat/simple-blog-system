<?php

namespace App\Mail;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewCommentNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $post;
    public $comment;

    public function __construct(Post $post, Comment $comment)
    {
        $this->post = $post;
        $this->comment = $comment;
    }

    public function build()
    {
        return $this->subject('💬 New Comment on Your Post')
                    ->markdown('emails.comments.new')
                    ->with([
                        'post' => $this->post,
                        'comment' => $this->comment,
                    ]);
    }
}
