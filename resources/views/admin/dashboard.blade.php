@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- ✅ Dashboard Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-speedometer2 me-2"></i> Admin Dashboard
        </h2>
        <span class="badge bg-gradient px-3 py-2 fs-6">
            Total Users: {{ $totalUsers }}
        </span>
    </div>

    {{-- ✅ Quick Action Buttons --}}
    <div class="mb-4 d-flex justify-content-end gap-2">
        <a href="{{ route('posts.create') }}" class="btn btn-lg btn-gradient px-4 py-2">
            <i class="bi bi-plus-circle me-1"></i> Create Post
        </a>

        {{-- 🔹 Button to Manage Comments --}}
        <a href="{{ route('admin.comments.index') }}" class="btn btn-lg btn-warning px-4 py-2">
            <i class="bi bi-chat-left-text me-1"></i> Manage Comments
        </a>
    </div>

    {{-- ✅ Users Table Card --}}
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
            <span><i class="bi bi-people-fill me-2"></i> Registered Users</span>
            <span class="badge bg-light text-dark">{{ $users->count() }} Users</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th><i class="bi bi-person me-1"></i> User</th>
                            <th><i class="bi bi-envelope me-1"></i> Email</th>
                            <th><i class="bi bi-calendar-check me-1"></i> Registered At</th>
                            <th><i class="bi bi-journal-text me-1"></i> Total Posts</th>
                            <th class="text-center"><i class="bi bi-gear me-1"></i> Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-info text-dark px-3 py-2">
                                    {{ $user->posts_count }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.viewUser', $user->id) }}" 
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @if($users->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-exclamation-circle me-2"></i> No users found.
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
