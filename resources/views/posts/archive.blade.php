@extends('layouts.app')

@section('title', 'Archive - ' . $year . ($month ? '/' . $month : ''))

@section('content')
<div class="container-fluid px-0">

    {{-- 🌟 Hero Archive Header --}}
    <div class="archive-hero d-flex align-items-center justify-content-center text-center">
        <div>
            <h1 class="fw-bold display-5 archive-title">
                🗂 Archive 
                {{ $month ? date("F", mktime(0, 0, 0, $month, 1)) . ' ' : '' }}{{ $year }}
            </h1>
            <p class="lead archive-subtitle">Browse posts from this period</p>
            <a href="{{ route('dashboard') }}" class="btn btn-back rounded-pill px-4 mt-3">
                ← Back to Dashboard
            </a>
        </div>
    </div>

    <div class="container py-5">

        @if($posts->count())
            <div class="row g-4">
                @foreach($posts as $post)
                    <div class="col-md-6 col-lg-4">
                        <div class="card archive-card border-0 rounded-4 shadow-lg h-100 overflow-hidden">

                            {{-- Thumbnail --}}
                            <div class="archive-img-wrapper">
                                <img src="https://picsum.photos/seed/{{ $post->id }}/600/400"
                                     class="archive-img"
                                     alt="Post image">
                            </div>

                            {{-- Content --}}
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="fw-bold mb-3">
                                    <a href="{{ route('posts.show', $post->id) }}" 
                                       class="text-decoration-none text-dark hover-link">
                                        {{ $post->title }}
                                    </a>
                                </h5>

                                <p class="text-muted flex-grow-1">{{ Str::limit(strip_tags($post->body), 120) }}</p>

                                {{-- Meta --}}
                                <div class="mb-3">
                                    <span class="badge bg-gradient-info me-2 px-3 py-2">
                                        {{ $post->category ?? 'Uncategorized' }}
                                    </span>
                                    <span class="badge {{ $post->status == 'published' ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                </div>

                                {{-- Button --}}
                                <a href="{{ route('posts.show', $post->id) }}" 
                                   class="btn btn-modern rounded-pill px-4 mt-auto">
                                    Read More →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-5 d-flex justify-content-center">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5">
                <h5 class="text-muted">📭 No posts found in this archive.</h5>
            </div>
        @endif
    </div>
</div>

{{-- 🎨 Custom Styles --}}
@push('styles')
<style>
    /* Hero Section */
    .archive-hero {
        background: #f8f9fa; /* ✅ Light background instead of dark */
        height: 280px;
    }

    /* Archive Title & Subtitle in Black */
    .archive-title {
        color: #000; /* ✅ Black */
    }
    .archive-subtitle {
        color: #333; /* ✅ Dark Gray */
    }

    /* Back Button */
    .btn-back {
        background: #fff;
        color: #2575fc;
        border: 1px solid #2575fc;
        transition: 0.3s;
    }
    .btn-back:hover {
        background: #2575fc;
        color: #fff;
    }

    /* Archive Card */
    .archive-card {
        background: #fff;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .archive-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    /* Archive Image */
    .archive-img-wrapper {
        height: 200px;
        overflow: hidden;
    }
    .archive-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .archive-card:hover .archive-img {
        transform: scale(1.08);
    }

    /* Modern Button */
    .btn-modern {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: #fff;
        font-weight: 500;
        border: none;
        transition: 0.3s;
    }
    .btn-modern:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }

    /* Gradient Badge */
    .bg-gradient-info {
        background: linear-gradient(45deg, #4facfe, #00f2fe);
        color: #fff;
        font-weight: 500;
    }

    /* Hover link */
    .hover-link:hover {
        color: #667eea !important;
    }
</style>
@endpush

@endsection
