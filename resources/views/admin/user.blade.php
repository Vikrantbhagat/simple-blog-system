@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- ✅ Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-person-circle me-2"></i> {{ $user->name }}'s Posts & Comments
        </h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    {{-- ✅ Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ✅ Posts Section --}}
    @forelse($user->posts as $post)
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-body">
                <h4 class="fw-bold text-dark">
                    <i class="bi bi-journal-text me-2 text-primary"></i> {{ $post->title }}
                </h4>
                <p class="text-muted">{{ $post->content ?? $post->body ?? '' }}</p>

                <hr>

                {{-- ✅ Comments Section --}}
                <h5 class="fw-semibold text-secondary">
                    <i class="bi bi-chat-dots me-2"></i> Comments
                </h5>

                @if($post->comments->count())
                    <ul class="list-group list-group-flush">
                        @foreach($post->comments as $comment)
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <strong><i class="bi bi-person-circle me-1 text-primary"></i>
                                        {{ $comment->user->name ?? 'Guest' }}
                                    </strong>
                                    <p class="mb-1">{{ $comment->content ?? $comment->body ?? '' }}</p>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i> {{ $comment->created_at->diffForHumans() }}
                                    </small>
                                </div>

                                {{-- ✅ Admin Controls --}}
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.editComment', $comment->id) }}" 
                                       class="btn btn-outline-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.deleteComment', $comment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger" 
                                                onclick="return confirm('Are you sure you want to delete this comment?')">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted"><i class="bi bi-info-circle me-1"></i> No comments yet.</p>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            <i class="bi bi-exclamation-circle me-2"></i> This user has not created any posts yet.
        </div>
    @endforelse
</div>
@endsection
