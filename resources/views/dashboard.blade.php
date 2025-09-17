@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-0">

    {{-- Hero Section --}}
    <div class="hero-section text-white d-flex align-items-center justify-content-center"
         style="background: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)), url('https://picsum.photos/1600/500?blur') center/cover no-repeat; height: 320px;">
        <div class="text-center">
            @auth
                <h1 class="fw-bold display-5">
                    Welcome, {{ strtoupper(Auth::user()->name) }} 👋
                </h1>
                <p class="lead">Discover stories, share your thoughts, and explore the latest posts.</p>
            @else
                <h1 class="fw-bold display-5">Welcome to the Blog 👋</h1>
                <p class="lead">Login or Register to share your thoughts and explore the latest posts.</p>
            @endauth
        </div>
    </div>

{{-- Buttons Section --}}
@auth
    @if(Auth::user()->is_admin == 0)
        <div class="text-center mt-4 mb-5 d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('posts.create') }}" class="btn btn-gradient-modern d-flex align-items-center justify-content-center px-5 py-3">
                <i class="bi bi-plus-lg me-2"></i> Create Post
            </a>
            <a href="{{ route('user.activity') }}" class="btn btn-gradient-modern-outline d-flex align-items-center justify-content-center px-5 py-3">
                <i class="bi bi-lightning-charge me-2"></i> View My Activity
            </a>
        </div>
    @endif
@endauth

    <div class="container py-5">
        {{-- SweetAlert Success/Error --}}
        @if(session('success'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: "{{ session('success') }}",
                        confirmButtonColor: '#667eea'
                    });
                });
            </script>
        @endif

        @if(session('error'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Access Denied',
                        text: "{{ session('error') }}",
                        confirmButtonColor: '#e3342f'
                    });
                });
            </script>
        @endif

        {{-- Search Form --}}
        <form action="{{ route('posts.search') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Search posts..." value="{{ request('query') }}">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>

        {{-- Archive Section --}}
        <div class="card mb-4 shadow-sm border-0 rounded-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">🗂 Browse Archives</h5>
                <ul class="list-unstyled">
                    @foreach(\App\Models\Post::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month')
                        ->groupBy('year','month')
                        ->orderBy('year','desc')
                        ->orderBy('month','desc')
                        ->get() as $archive)

                        <li class="mb-2">
                            <a href="{{ route('posts.archive', ['year' => $archive->year, 'month' => $archive->month]) }}"
                               class="text-decoration-none">
                                {{ date("F", mktime(0, 0, 0, $archive->month, 1)) }} {{ $archive->year }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Blog Posts --}}
        <div class="row g-4">
            @forelse($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <div class="card post-card border-0 shadow-lg rounded-4 overflow-hidden h-100">
                        {{-- Thumbnail --}}
                        <div class="post-img-wrapper position-relative">
                            <img src="https://picsum.photos/seed/{{ $post->id }}/600/400"
                                 class="post-img"
                                 alt="Post image">
                            <span class="badge bg-gradient position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                                {{ $post->created_at->format('M d, Y') }}
                            </span>
                        </div>

                        {{-- Content --}}
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold mb-2">
                                <a href="{{ route('posts.show', $post) }}"
                                   class="text-decoration-none text-dark hover-primary">
                                    {{ $post->title }}
                                </a>
                            </h5>

                            <p class="text-muted small mb-2">
                                <i class="bi bi-person-circle me-1"></i>
                                <strong>{{ $post->user->name }}</strong> • {{ $post->created_at->diffForHumans() }}
                            </p>

                            <p class="mb-1">
                                <span class="badge bg-info text-dark me-1">{{ $post->category }}</span>
                                <span class="badge bg-success text-white me-1">{{ ucfirst($post->status) }}</span>
                                @if($post->tags)
                                    @foreach(explode(',', $post->tags) as $tag)
                                        <span class="badge bg-secondary me-1">{{ $tag }}</span>
                                    @endforeach
                                @endif
                            </p>

                            <p class="card-text text-secondary flex-grow-1 mt-2">
                                {!! Str::limit(strip_tags($post->body), 120) !!}
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <a href="{{ route('posts.show', $post) }}"
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                   Read More →
                                </a>

                                @auth
                                    <div>
                                        <a href="{{ route('posts.edit', $post) }}"
                                           class="btn btn-sm btn-warning rounded-pill px-3">Edit</a>

                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3"
                                                onclick="return confirm('Are you sure you want to delete this post?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted fs-5">🚀 No posts yet. Start by creating one!</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-5 d-flex justify-content-center">
            {{ $posts->appends(['query' => request('query')])->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- Custom CSS --}}
@push('styles')
<style>
    /* Modern Gradient Buttons */
    .btn-gradient-modern {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        font-weight: 600;
        font-size: 1.1rem;
        border-radius: 50px;
        box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
        transition: all 0.4s ease;
    }
    .btn-gradient-modern:hover {
        background: linear-gradient(90deg, #764ba2 0%, #667eea 100%);
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.5);
    }

    .btn-gradient-modern-outline {
        background: transparent;
        color: #667eea;
        border: 2px solid #667eea;
        font-weight: 600;
        font-size: 1.1rem;
        border-radius: 50px;
        box-shadow: 0 6px 15px rgba(102, 126, 234, 0.2);
        transition: all 0.4s ease;
    }
    .btn-gradient-modern-outline:hover {
        background: #667eea;
        color: #fff;
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.5);
    }

    /* Icon Animation on Hover */
    .btn i {
        transition: transform 0.3s ease;
    }
    .btn:hover i {
        transform: translateX(3px) rotate(10deg);
    }

    /* Responsive Buttons Stack */
    @media (max-width: 576px) {
        .btn-gradient-modern,
        .btn-gradient-modern-outline {
            width: 100%;
            justify-content: center;
            font-size: 1rem;
            padding: 0.8rem 0;
        }
        .btn i {
            margin-right: 0.5rem;
        }
    }
</style>
@endpush
@endsection
