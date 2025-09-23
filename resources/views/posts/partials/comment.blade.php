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

{{-- ✅ Like/Dislike --}}
<div class="d-flex align-items-center mt-2">
    {{-- ✅ Like Button --}}
<form action="{{ route('comments.like', $comment->id) }}" method="POST" class="d-inline">
    @csrf
    <button class="btn btn-sm btn-outline-success">
        👍 Like ({{ $comment->likes()->count() }})
    </button>
</form>

    <form action="{{ route('comments.dislike', $comment->id) }}" method="POST">
        @csrf
        <button class="btn btn-sm btn-outline-danger">👎 ({{ $comment->dislikesCount() }})</button>
    </form>
</div>

{{-- ✅ Replies --}}
@foreach($comment->replies()->when($sort === 'oldest', fn($q) => $q->oldest())->when($sort === 'newest', fn($q) => $q->latest())->get() as $reply)
    <div class="ms-4 border-start ps-3 mt-2">
        @include('posts.partials.comment', ['comment' => $reply, 'sort' => $sort])
    </div>
@endforeach

{{-- ✅ Reply Form --}}
@auth
    <form action="{{ route('comments.store', $comment->post_id) }}" method="POST" class="mt-2 ms-4">
        @csrf
        <input type="hidden" name="parent_comment_id" value="{{ $comment->id }}">
        <textarea name="body" class="form-control mb-2" rows="2" placeholder="Reply..." required></textarea>
        <button class="btn btn-sm btn-primary">Reply</button>
    </form>
@endauth
