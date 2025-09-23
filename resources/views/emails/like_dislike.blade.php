<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Post {{ ucfirst($type) }} Notification</title>
</head>
<body>
    <h2>Hi {{ $post->user->name }},</h2>
    <p>Your post titled "<strong>{{ $post->title }}</strong>" just received a new {{ $type }} from {{ $user->name }}.</p>

    <p>Thanks,<br>Blog System</p>
</body>
</html>
