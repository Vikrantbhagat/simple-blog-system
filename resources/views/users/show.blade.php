@extends('layouts.app')

@section('title', $user->name . "'s Profile")

@section('content')

		<!-- Icon Font CSS -->
		<link rel="stylesheet" href="assets/css/font-awesome.min.css">
		<link rel="stylesheet" href="assets/css/icofont.css">
		<link rel="stylesheet" href="assets/css/material-design-iconic-font.min.css">

		<!-- Plugins CSS -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css">
		<link rel="stylesheet" href="assets/css/animate.css">
		<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
		<link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
		<link rel="stylesheet" href="assets/css/magnific-popup.css">
		<link rel="stylesheet" href="assets/css/shortcode/shortcodes.css">

		<!-- Main Style CSS -->
		<link rel="stylesheet" href="assets/css/style.css">
		<link rel="stylesheet" href="assets/css/responsive.css">


<div class="container py-5">

    {{-- ✅ Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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
                                    {{-- Thumbnail --}}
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

                                            {{-- Edit/Delete only if owner --}}
                                            @auth
                                                @if(Auth::id() === $user->id)
                                                    <div class="d-flex gap-2 mt-2">
                                                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-warning rounded-pill px-3">Edit</a>

                                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3"
                                                                onclick="return confirm('Are you sure you want to delete this post?')">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            @endauth

                                            <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-primary mt-3 rounded-pill px-3">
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
@endsection
