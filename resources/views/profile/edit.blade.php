@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Edit Profile ⚙️</h2>

    {{-- ✅ Success / Error messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Example: Name --}}
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" type="text" name="name" class="form-control"
                   value="{{ old('name', auth()->user()->name) }}" required>
        </div>

        {{-- Example: Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" class="form-control"
                   value="{{ old('email', auth()->user()->email) }}" required>
        </div>

        {{-- ✅ Subscription toggle --}}
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" 
                   name="is_subscribed" value="1" 
                   id="is_subscribed"
                   {{ auth()->user()->is_subscribed ? 'checked' : '' }}>
            <label class="form-check-label" for="is_subscribed">
                Subscribe to new post notifications
            </label>
        </div>

        <button type="submit" class="btn btn-primary">💾 Save Changes</button>
    </form>
</div>
@endsection
