<?php

namespace App\Mail;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReplyNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $comment;
    public $reply;

    public function __construct(Comment $reply, Comment $comment)
    {
        $this->reply = $reply;
        $this->comment = $comment;
    }

    public function build()
    {
        return $this->markdown('emails.comments.reply')
                    ->with([
                        'reply' => $this->reply,
                        'comment' => $this->comment,
                    ]);
    }
}
