@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Comment</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.updateComment', $comment->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="content" class="form-label">Comment Content</label>
            <textarea name="content" id="content" class="form-control" rows="4" required>{{ old('content', $comment->content ?? $comment->body ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update Comment</button>
        <a href="{{ route('admin.viewUser', $comment->post->user_id ?? auth()->id()) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
