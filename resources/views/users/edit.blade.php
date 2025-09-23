@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')

<div class="container py-5">

    <a href="{{ route('users.show', $user) }}" class="btn btn-outline-secondary rounded-pill mb-4 d-inline-flex align-items-center">
        <i class="bi bi-arrow-left me-2"></i> Back to Profile
    </a>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 card-custom p-4">

                <h3 class="fw-bold mb-4 text-center">Edit Profile</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Avatar --}}
                    <div class="mb-3 text-center">
                        <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" 
                             class="rounded-circle mb-3 profile-avatar" width="120" height="120">
                        <input class="form-control" type="file" name="avatar">
                        @error('avatar') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Bio --}}
                    <div class="mb-3">
                        <label for="bio" class="form-label fw-bold">Bio</label>
                        <textarea name="bio" id="bio" class="form-control" rows="4" placeholder="Tell something about yourself...">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button type="submit" class="btn btn-gradient w-100 rounded-pill mt-3">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .profile-avatar {
        object-fit: cover;
        border: 4px solid #667eea;
        transition: 0.3s;
    }
    .profile-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }
</style>
@endpush

@endsection
