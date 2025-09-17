@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container my-5">

    {{-- ✅ SweetAlert2 Popup for Success --}}
    @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: '🎉 Success!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#28a745'
                });
            });
        </script>
    @endif

    <div class="row g-4">
        {{-- ✅ Main Content --}}
        <div class="col-lg-8">
            {{-- Post Card --}}
            <div class="card shadow-lg border-0 rounded-4 mb-4 overflow-hidden">
                <div class="card-header text-white py-4"
                     style="background: linear-gradient(135deg, #4e73df, #1cc88a);">
                    <h2 class="mb-0 fw-bold">{{ $post->title }}</h2>
                </div>
                <div class="card-body p-4">
                    {{-- ✅ Updated Meta Section with Views --}}
                    <p class="text-muted mb-3">
                        By <strong class="text-dark">{{ strtoupper($post->user->name) }}</strong>
                        <span class="ms-2 text-secondary">• {{ $post->created_at->diffForHumans() }}</span>
                        <span class="ms-3 text-primary"><i class="bi bi-eye"></i> {{ $post->views }} views</span>
                    </p>

                    {{-- ✅ Render CKEditor Content --}}
                    <div class="post-content ck-content fs-6">
                        {!! $post->body !!}
                    </div>

                    {{-- ✅ Like/Dislike Buttons --}}
                    <div class="d-flex align-items-center mt-3">
                        <form action="{{ route('posts.like', $post->id) }}" method="POST" class="me-2">
                            @csrf
                            <button class="btn btn-sm btn-outline-success">
                                👍 Like ({{ $post->likesCount() }})
                            </button>
                        </form>
                        <form action="{{ route('posts.dislike', $post->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">
                                👎 Dislike ({{ $post->dislikesCount() }})
                            </button>
                        </form>
                    </div>

                    {{-- ✅ Social Media Share Buttons --}}
                    <div class="d-flex align-items-center mt-3 gap-2">
                        @php
                            $postUrl = urlencode(route('posts.show', $post));
                            $postTitle = urlencode($post->title);
                        @endphp
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $postUrl }}" 
                           target="_blank" class="btn btn-sm btn-facebook">
                            <i class="bi bi-facebook me-1"></i> Share
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ $postUrl }}&text={{ $postTitle }}" 
                           target="_blank" class="btn btn-sm btn-twitter">
                            <i class="bi bi-twitter me-1"></i> Tweet
                        </a>
                    </div>
                </div>
            </div>

            {{-- ✅ Comments Section --}}
            <div class="card shadow-lg border-0 rounded-4 mb-4">
                <div class="card-header bg-gradient text-white py-3"
                     style="background: linear-gradient(135deg, #2c3e50, #34495e);">
                    <h4 class="mb-0"><i class="bi bi-chat-dots me-2"></i> Comments ({{ $post->comments()->count() }})</h4>
                </div>
                <div class="card-body p-4">

                    {{-- ✅ Sorting Dropdown --}}
                    <div class="d-flex justify-content-end mb-3">
                        <form action="{{ route('posts.show', $post) }}" method="GET" class="d-flex align-items-center">
                            <label for="sort" class="me-2">Sort by:</label>
                            <select name="sort" id="sort" class="form-select me-2" onchange="this.form.submit()">
                                <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            </select>
                            <noscript><button type="submit" class="btn btn-primary btn-sm">Sort</button></noscript>
                        </form>
                    </div>

                    {{-- ✅ Paginated Comments --}}
                    @forelse($comments as $comment)
                        <div class="border p-3 rounded mb-3">
                            <p><strong>{{ $comment->user->name }}</strong> • {{ $comment->created_at->diffForHumans() }}</p>
                            <p>{{ $comment->body }}</p>

                            {{-- ✅ Status badge for author --}}
                            @if($comment->user_id == Auth::id())
                                @if($comment->status == 'pending')
                                    <span class="badge bg-warning">⏳ Awaiting Approval</span>
                                @elseif($comment->status == 'approved')
                                    <span class="badge bg-success">✅ Approved</span>
                                @elseif($comment->status == 'rejected')
                                    <span class="badge bg-danger">❌ Rejected</span>
                                @endif
                            @endif

                            {{-- ✅ Like/Dislike Buttons --}}
                            <div class="d-flex align-items-center mt-2">
                                <form action="{{ route('comments.like', $comment->id) }}" method="POST" class="me-2">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success">👍 ({{ $comment->likesCount() }})</button>
                                </form>
                                <form action="{{ route('comments.dislike', $comment->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">👎 ({{ $comment->dislikesCount() }})</button>
                                </form>
                            </div>

                            {{-- ✅ Nested Replies --}}
                            @foreach($comment->replies()->when($sort === 'oldest', fn($q) => $q->oldest())->when($sort === 'newest', fn($q) => $q->latest())->get() as $reply)
                                <div class="ms-5 border-start ps-3 mt-2">
                                    <p><strong>{{ $reply->user->name }}</strong> • {{ $reply->created_at->diffForHumans() }}</p>
                                    <p>{{ $reply->body }}</p>
                                    @if($reply->user_id == Auth::id())
                                        @if($reply->status == 'pending')
                                            <span class="badge bg-warning">⏳ Awaiting Approval</span>
                                        @elseif($reply->status == 'approved')
                                            <span class="badge bg-success">✅ Approved</span>
                                        @elseif($reply->status == 'rejected')
                                            <span class="badge bg-danger">❌ Rejected</span>
                                        @endif
                                    @endif
                                </div>
                            @endforeach

                            {{-- ✅ Reply Form --}}
                            @auth
                                <form action="{{ route('comments.store', $post->id) }}" method="POST" class="mt-2">
                                    @csrf
                                    <input type="hidden" name="parent_comment_id" value="{{ $comment->id }}">
                                    <textarea name="body" class="form-control mb-2" rows="2" placeholder="Reply..." required></textarea>
                                    <button class="btn btn-sm btn-primary">Reply</button>
                                </form>
                            @endauth
                        </div>
                    @empty
                        <p class="text-muted">No comments yet. Be the first to comment! 🎉</p>
                    @endforelse

                    {{-- ✅ Pagination Links --}}
                    <div class="mt-3">
                        {{ $comments->links('pagination::bootstrap-5') }}
                    </div>

                    {{-- ✅ Add Comment Form --}}
                    @auth
                        <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-4">
                            @csrf
                            <div class="form-group mb-3">
                                <textarea name="body" class="form-control rounded-3 shadow-sm" rows="3"
                                          placeholder="💬 Write your comment here..." required></textarea>
                                @error('body')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3">
                                    <i class="bi bi-arrow-left-circle me-1"></i> Back
                                </a>
                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
                                    <i class="bi bi-send me-1"></i> Post Comment
                                </button>
                            </div>
                        </form>
                    @else
                        <p class="mt-3">
                            <a href="{{ route('login') }}" class="fw-semibold">Login</a> to comment
                        </p>
                    @endauth

                </div>
            </div>
        </div>

        {{-- ✅ Sidebar --}}
        <div class="col-lg-4">
            {{-- Author Info Card --}}
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-primary text-white mx-auto d-flex align-items-center justify-content-center shadow-sm mb-3"
                         style="width:70px; height:70px; font-size:1.5rem; font-weight:bold;">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold">{{ $post->user->name }}</h5>
                    <p class="text-muted small">Author of this post</p>
                </div>
            </div>

            {{-- Related Posts Card --}}
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light fw-bold">
                    <i class="bi bi-journal-text me-2"></i> Related Posts
                </div>
                <div class="list-group list-group-flush">
                    @foreach(App\Models\Post::latest()->take(3)->get() as $related)
                        <a href="{{ route('posts.show', $related) }}" class="list-group-item list-group-item-action">
                            {{ $related->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ Extra Styling --}}
<style>
    .ck-content img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 15px 0;
        box-shadow: 0px 2px 6px rgba(0,0,0,0.15);
    }
    .bg-gradient {
        background: linear-gradient(135deg, #2c3e50, #34495e) !important;
    }
    .card-body p {
        margin-bottom: 0.5rem;
    }
    select.form-select {
        max-width: 150px;
    }

    /* ✅ Social Media Button Styling */
    .btn-facebook {
        background: #3b5998;
        color: white;
    }
    .btn-twitter {
        background: #1da1f2;
        color: white;
    }
</style>
@endsection
