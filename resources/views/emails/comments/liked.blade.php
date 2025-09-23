@component('mail::message')
# 👍 Your Comment Got Liked!

Hello **{{ $comment->user->name }}**,

Your comment:
> "{{ $comment->content }}"

was just liked by **{{ $likedBy->name }}** 🎉.

@component('mail::button', ['url' => route('posts.show', $comment->post_id)])
View Post
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
