@component('mail::message')
# ↩️ New Reply to Your Comment

**{{ $reply->user->name }}** replied to your comment:

> {{ $reply->body }}

On the post: **{{ $comment->post->title }}**

@component('mail::button', ['url' => route('posts.show', $comment->post)])
View Discussion
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
