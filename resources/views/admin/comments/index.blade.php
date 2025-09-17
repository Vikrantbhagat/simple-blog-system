@extends('layouts.app')

@section('title', 'Manage Comments')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">🛠 Manage Comments</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Post</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Reported</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $comment)
                        <tr>
                            <td>{{ $comment->id }}</td>
                            <td>{{ $comment->user->name ?? 'Unknown User' }}</td>
                            <td>
                                @if($comment->post)
                                    <a href="{{ route('posts.show', $comment->post_id) }}" target="_blank">
                                        {{ $comment->post->title }}
                                    </a>
                                @else
                                    <span class="text-muted">Post Deleted</span>
                                @endif
                            </td>
                            <td>{{ $comment->body }}</td>
                            <td>
                                <span class="badge 
                                    {{ $comment->status == 'pending' ? 'bg-warning' : 'bg-success' }}">
                                    {{ ucfirst($comment->status) }}
                                </span>
                            </td>
                            <td>
                                @if($comment->reported)
                                    <span class="badge bg-danger">⚠ Reported</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.comments.approve', $comment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Approve</button>
                                </form>

                                <form action="{{ route('admin.comments.reject', $comment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">Reject</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No pending or reported comments 🎉</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $comments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
