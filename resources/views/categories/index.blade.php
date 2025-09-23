@extends('layouts.app')

@section('title', 'Categories')

@section('content')



{{-- 🔥 Hero Banner --}}
<div class="hero-banner text-center text-white d-flex align-items-center justify-content-center"
     style="background: url('https://picsum.photos/id/1040/1600/400') center/cover; height: 300px;">
    <h1 class="fw-bold display-5">CATEGORIES</h1>
</div>

<div class="container py-5">
    <div class="row">
        {{-- 📂 Categories Sidebar --}}
        <div class="col-md-4 mb-4">
            <h4 class="fw-bold mb-4">Choose Categories</h4>
            <ul class="list-group list-group-flush modern-category-list">
                {{-- "All Posts" option --}}
                <li class="list-group-item d-flex justify-content-between align-items-center hover-effect-list 
                    {{ request('category') ? '' : 'active-category' }}">
                    <a href="{{ route('categories.index') }}" 
                       class="fw-semibold text-dark text-decoration-none">
                        All Posts
                    </a>
                </li>

                {{-- Fixed Categories --}}
                @foreach($categories as $category)
                    <li class="list-group-item d-flex justify-content-between align-items-center hover-effect-list 
                        {{ request('category') == $category ? 'active-category' : '' }}">
                        <a href="{{ route('categories.index', ['category' => $category]) }}" 
                           class="fw-semibold text-dark text-decoration-none">
                            {{ $category }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        

        {{-- 📝 Posts Section --}}
        <div class="col-md-8">
            <h4 class="fw-bold mb-4">
                @if($selectedCategory)
                    Posts in <span class="text-primary">{{ $selectedCategory }}</span>
                @else
                    All Posts
                @endif
            </h4>

            <div class="row g-4">
                @forelse($posts as $post)
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100 hover-effect">
                            <img src="https://picsum.photos/400/250?random={{ $post->id }}" 
                                 class="card-img-top" alt="{{ $post->title }}">
                            <div class="card-body">
                                <h5 class="fw-bold">{{ $post->title }}</h5>
                                <p class="text-muted small">
                                    {{ Str::limit($post->content, 80) }}
                                </p>
                                <a href="{{ route('posts.show', $post->id) }}" 
                                   class="btn btn-gradient-modern btn-sm">
                                    Read More →
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">No posts found for this category.</p>
                @endforelse
            </div>

            {{-- ✅ Pagination --}}
            <div class="mt-4">
                {{ $posts->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
{{-- 🔙 Back to Dashboard Button --}}
<div class="container mt-4">
    <a href="{{ url('/dashboard') }}" class="btn btn-dashboard-back">
        <i class="bi bi-arrow-left-circle me-1"></i> Back to Dashboard
    </a>
</div>

{{-- Extra Styling --}}
<style>
    .hover-effect { transition: transform 0.3s ease-in-out; }
    .hover-effect:hover { transform: translateY(-5px); }

    .btn-gradient-modern {
        background: linear-gradient(45deg, #4e73df, #1cc88a);
        color: #fff;
        border: none;
    }
    .btn-gradient-modern:hover { opacity: 0.9; }

    .modern-category-list .list-group-item {
        font-size: 1.05rem;
        border: none;
        border-bottom: 1px solid #eee;
        transition: background 0.3s;
    }
    .modern-category-list .list-group-item:hover { background: #f8f9fa; }
    .modern-category-list a:hover { color: #4e73df; }
    .active-category { background: #f0f4ff; font-weight: bold; }

    /* 🔙 Back Button Styling */
    .btn-dashboard-back {
        background: linear-gradient(45deg, #6a11cb, #2575fc);
        color: #fff;
        font-weight: 500;
        border-radius: 8px;
        padding: 8px 16px;
        text-decoration: none;
        transition: all 0.3s ease-in-out;
    }
    .btn-dashboard-back:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        color: #fff;
    }
</style>
@endsection
