<h2>👍 Your post was liked!</h2>
<p>Hello {{ $post->user->name }},</p>
<p><strong>{{ $user->name }}</strong> liked your post: <strong>{{ $post->title }}</strong></p>
<p><a href="{{ url('/posts/' . $post->id) }}">View Post</a></p>
