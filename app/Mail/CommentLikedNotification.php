<?php

namespace App\Mail;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CommentLikedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $comment;
    public $likedBy;

    /**
     * Create a new message instance.
     */
    public function __construct(Comment $comment, User $likedBy)
    {
        $this->comment = $comment;
        $this->likedBy = $likedBy;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('💬 Your comment got a new like!')
                    ->markdown('emails.comments.liked');
    }
}
