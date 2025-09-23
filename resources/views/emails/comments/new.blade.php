@component('mail::message')
# New Comment on Your Post

Hello {{ $post->user->name }},

{{ $comment->user->name }} just commented on your post:  
"{{ $comment->body }}"

@component('mail::button', ['url' => route('posts.show', $post->id)])
View Post
@endcomponent

Thanks,  
{{ config('app.name') }}
@endcomponent
