@component('mail::message')
# Someone Replied to Your Comment 💬

Hi {{ $comment->user->name }},

{{ $reply->user->name }} replied to your comment:

**Reply:**  
"{{ $reply->body }}"

@component('mail::button', ['url' => route('posts.show', $comment->post->id)])
View Discussion
@endcomponent

Thanks,  
{{ config('app.name') }}
@endcomponent
