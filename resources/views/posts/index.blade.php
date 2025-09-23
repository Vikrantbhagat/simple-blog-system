@extends('layouts.app')

@section('title', 'All Posts')

@section('content')

<div class="container py-5">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">📚 All Blog Posts</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill">
            ← Back to Dashboard
        </a>
    </div>

    {{-- ✅ Search Form --}}
    <form action="{{ route('posts.search') }}" method="GET" class="mb-4">
        <div class="input-group shadow-sm">
            <input type="text" name="query" class="form-control rounded-start" placeholder="Search posts..." value="{{ request('query') }}">
            <button type="submit" class="btn btn-primary rounded-end">Search</button>
        </div>
    </form>




    @if($posts->count())
        <div class="row g-4">
            @foreach($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-lg border-0 rounded-4 h-100 post-card overflow-hidden">
                        
                        {{-- Thumbnail --}}
                        <div class="position-relative">
                            <img src="https://picsum.photos/seed/{{ $post->id }}/600/400" class="card-img-top post-img" alt="Post Image">
                            <span class="badge bg-gradient text-white position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                                {{ $post->created_at->format('M d, Y') }}
                            </span>
                        </div>

                        {{-- Card Body --}}
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold mb-2">{{ $post->title }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ Str::limit(strip_tags($post->body), 100) }}</p>

                            {{-- Badges --}}
                            <div class="mb-2">
                                <span class="badge bg-info text-dark me-1">{{ $post->category ?? 'Uncategorized' }}</span>
                                <span class="badge {{ $post->status == 'published' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($post->status) }}
                                </span>
                                @if($post->tags)
                                    @foreach(explode(',', $post->tags) as $tag)
                                        <span class="badge bg-secondary me-1">{{ $tag }}</span>
                                    @endforeach
                                @endif
                            </div>

                            {{-- Read More Button --}}
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-outline-primary mt-auto rounded-pill">
                                Read More →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $posts->appends(['query' => request('query')])->links('pagination::bootstrap-5') }}
        </div>
    @else
        <p class="text-center text-muted fs-5 py-5">No posts found. Start by creating a new post!</p>
    @endif
</div>

{{-- Custom CSS --}}
@push('styles')
<style>
    /* Modern card hover effect */
    .post-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .post-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }
    .post-img {
        height: 220px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .post-card:hover .post-img {
        transform: scale(1.05);
    }
    .btn-outline-primary {
        transition: all 0.3s;
    }
    .btn-outline-primary:hover {
        background: #667eea;
        color: #fff;
        border-color: #667eea;
    }
    .bg-gradient {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }
</style>
@endpush

@endsection
