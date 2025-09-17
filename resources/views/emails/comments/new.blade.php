@component('mail::message')
# New Comment on Your Post 🎉

Hi {{ $post->user->name }},

{{ $comment->user->name }} commented on your post: **"{{ $post->title }}"**.

**Comment:**  
"{{ $comment->body }}"

@component('mail::button', ['url' => route('posts.show', $post->id)])
View Post
@endcomponent

Thanks,  
{{ config('app.name') }}
@endcomponent
