@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="container text-center my-5">
    <div class="display-1 fw-bold text-danger">404</div>
    <h2 class="mb-3">Oops! Page Not Found</h2>
    <p class="mb-4">The page you are looking for does not exist. It might have been removed or the URL is incorrect.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary px-4 py-2 rounded-3">
        <i class="bi bi-house-door me-1"></i> Go to Dashboard
    </a>
</div>
@endsection
<style>
    .display-1 {
        font-size: 6rem;
    }
    .container {
        max-width: 700px;
    }
</style>
