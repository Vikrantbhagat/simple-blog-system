@extends('layouts.app')

@section('title', $user->name . "'s Profile")

@section('content')
<div class="container py-5">

    {{-- Back Button --}}
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill mb-4 d-inline-flex align-items-center">
        <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
    </a>

    <div class="row g-4">
        {{-- User Info --}}
        <div class="col-lg-4 col-md-5 text-center">
            <div class="card shadow-sm border-0 rounded-4 card-custom p-4">
                <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" 
                     class="rounded-circle mb-3 profile-avatar" 
                     width="150" height="150" alt="Avatar">

                <h3 class="fw-bold">{{ $user->name }}</h3>
                <p class="text-muted mb-3">{{ $user->bio ?? 'This user has no bio yet.' }}</p>

                @auth
    @if(Auth::id() === $user->id)
        <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-primary rounded-pill mt-3">
            <i class="bi bi-pencil-square me-2"></i> Edit Profile
        </a>
    @endif
@endauth


                <div class="d-flex justify-content-center gap-3 mt-3">
                    <span class="badge bg-primary">Posts: {{ $user->posts()->count() }}</span>
                    <span class="badge bg-secondary">Comments: {{ $commentsCount }}</span>
                </div>
            </div>
        </div>

        {{-- User Posts --}}
        <div class="col-lg-8 col-md-7">
            <h4 class="mb-4 fw-bold">📄 Posts by {{ $user->name }}</h4>

            @if($posts->count())
                <div class="row g-4">
                    @foreach($posts as $post)
                        <div class="col-md-12">
                            <div class="card shadow-sm border-0 rounded-4 card-custom overflow-hidden h-100">
                                <div class="row g-0">
                                    {{-- Optional Thumbnail --}}
                                    <div class="col-md-4">
                                        <img src="https://picsum.photos/seed/{{ $post->id }}/400/250" 
                                             class="img-fluid post-img" alt="Post image">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="fw-bold mb-2">
                                                <a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-dark hover-primary">
                                                    {{ $post->title }}
                                                </a>
                                            </h5>

                                            <p class="text-muted flex-grow-1">
                                                {!! Str::limit(strip_tags($post->body), 120) !!}
                                            </p>

                                            <div class="mb-2">
                                                <span class="badge bg-info text-dark me-1">{{ $post->category ?? 'Uncategorized' }}</span>
                                                <span class="badge {{ $post->status == 'published' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($post->status) }}
                                                </span>
                                            </div>

                                            <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-primary mt-auto rounded-pill px-3">
                                                Read More →
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-4 d-flex justify-content-center">
                    {{ $posts->links('pagination::bootstrap-5') }}
                </div>
            @else
                <p class="text-muted fs-5">No posts by this user yet.</p>
            @endif
        </div>
    </div>
</div>

{{-- Custom CSS --}}
@push('styles')
<style>
    .profile-avatar {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 4px solid #667eea;
        transition: 0.3s;
    }
    .profile-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }

    .card-custom {
        transition: 0.3s;
    }
    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .post-img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        transition: 0.3s;
    }
    .post-img:hover {
        transform: scale(1.05);
    }

    .hover-primary:hover {
        color: #667eea !important;
    }

    .btn-outline-primary:hover {
        background: #667eea;
        color: #fff;
        border-color: #667eea;
    }

    @media(max-width:768px) {
        .post-img {
            height: 200px;
        }
    }
</style>
@endpush

@endsection
