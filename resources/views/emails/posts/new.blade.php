@component('mail::message')
# New Post Published 🚀

Hi {{ $user->name }},

A new post has been published:  
**"{{ $post->title }}"**

@component('mail::button', ['url' => route('posts.show', $post->id)])
Read Now
@endcomponent

Thanks for subscribing!  
{{ config('app.name') }}
@endcomponent
