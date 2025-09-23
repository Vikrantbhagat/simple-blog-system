@extends('layouts.app')

@section('title', $category->name)

@section('content')
{{-- 🔥 Hero Banner --}}
<div class="hero-banner text-center text-white d-flex align-items-center justify-content-center"
     style="background: url('https://picsum.photos/id/1050/1600/400') center/cover; height: 300px;">
    <h1 class="fw-bold display-5">{{ strtoupper($category->name) }}</h1>
</div>

<div class="container py-5">
    <div class="row g-4">
        {{-- Left Column: Posts --}}
        <div class="col-md-8">
            <div class="row g-4">
                @forelse($category->posts as $post)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 hover-effect">
                            <img src="{{ $post->image ?? 'https://picsum.photos/400/250' }}" 
                                 class="card-img-top" alt="{{ $post->title }}">
                            <div class="card-body">
                                <h5 class="fw-bold">{{ $post->title }}</h5>
                                <p class="text-muted small">
                                    {{ Str::limit($post->content, 100) }}
                                </p>
                                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                    Read More →
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">No posts available in this category.</p>
                @endforelse
            </div>
        </div>

        {{-- Right Column: Author / Sidebar --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center">
                <img src="https://i.pravatar.cc/120?img=47" class="rounded-circle mb-3" width="100" height="100" alt="Author">
                <h5 class="fw-bold">Hello! I am Lira Smith</h5>
                <p class="text-muted small">
                    Life Style Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Styling --}}
<style>
    .hover-effect {
        transition: transform 0.3s ease-in-out;
    }
    .hover-effect:hover {
        transform: translateY(-5px);
    }
</style>
@endsection
