@extends('layouts.app')

@section('title', 'My Activity')

@section('content')

<div class="container py-5">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold text-primary">⚡ My Activity Feed</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
            ← Back to Dashboard
        </a>
    </div>

    {{-- User Info --}}
    <div class="d-flex flex-column flex-md-row align-items-center bg-light rounded-4 p-4 mb-5 shadow-sm">
        <img src="{{ $user->avatar ?? 'https://i.pravatar.cc/100?img=' . $user->id }}" 
             class="rounded-circle me-md-4 mb-3 mb-md-0" width="100" height="100">
        <div class="text-center text-md-start">
            <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
            <p class="text-muted mb-0">Joined {{ $user->created_at->diffForHumans() }}</p>
            <p class="text-muted mb-0">Posts: {{ $posts->count() }} | Comments: {{ $comments->count() }} | Likes: {{ $likes->count() }}</p>
        </div>
    </div>

    {{-- Activity Cards --}}
    <div class="row g-4">

        {{-- Posts --}}
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm rounded-4 h-100 border-0 activity-card">
                <div class="card-body">
                    <h5 class="fw-bold mb-4 text-primary">📝 My Posts</h5>
                    @forelse($posts as $post)
                        <div class="mb-3">
                            <a href="{{ route('posts.show', $post->id) }}" class="text-dark fw-semibold d-block mb-1">
                                {{ $post->title }}
                            </a>
                            <small class="text-muted">Published {{ $post->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p class="text-muted">No posts yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Comments --}}
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm rounded-4 h-100 border-0 activity-card">
                <div class="card-body">
                    <h5 class="fw-bold mb-4 text-success">💬 My Comments</h5>
                    @forelse($comments as $comment)
                        <div class="mb-3">
                            <p class="mb-1">“{{ Str::limit($comment->body, 60) }}”</p>
                            <a href="{{ route('posts.show', $comment->post_id) }}" class="small text-muted">
                                on {{ $comment->post->title ?? 'Deleted Post' }}
                            </a>
                            <small class="text-muted d-block">{{ $comment->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p class="text-muted">No comments yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Likes --}}
        <div class="col-lg-4 col-md-12">
            <div class="card shadow-sm rounded-4 h-100 border-0 activity-card">
                <div class="card-body">
                    <h5 class="fw-bold mb-4 text-danger">❤️ My Likes</h5>
                    @forelse($likes as $like)
                        <div class="mb-3">
                            <a href="{{ route('posts.show', $like->post->id) }}" class="text-dark fw-semibold d-block mb-1">
                                {{ $like->post->title ?? 'Deleted Post' }}
                            </a>
                            <small class="text-muted">Liked {{ $like->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p class="text-muted">No likes yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Custom Styles --}}
@push('styles')
<style>
    /* Card hover effect */
    .activity-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
    }
    .activity-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 30px rgba(0,0,0,0.15);
    }

    /* Links */
    .activity-card a {
        text-decoration: none;
    }
    .activity-card a:hover {
        color: #667eea;
    }

    /* Responsive adjustments */
    @media (max-width: 767px) {
        .activity-card {
            margin-bottom: 1rem;
        }
    }
</style>
@endpush
@endsection
