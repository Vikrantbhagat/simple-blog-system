@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
<div class="container text-center my-5">
    <div class="display-1 fw-bold text-warning">500</div>
    <h2 class="mb-3">Oops! Something Went Wrong</h2>
    <p class="mb-4">There is a server error. Please try again later or contact support if the problem persists.</p>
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
