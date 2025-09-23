@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

{{-- 🔥 Hero Section (Banner) --}}
<div class="hero-banner text-center text-white d-flex align-items-center justify-content-center"
     style="background: url('https://picsum.photos/id/1039/1600/400') center/cover; height: 300px;">
    <h1 class="fw-bold display-5">CONTACT</h1>
</div>

<div class="container py-5">

    {{-- 🔥 Contact Info Section --}}
    <div class="row mb-5 text-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <i class="bi bi-geo-alt fs-1 text-primary mb-3"></i>
                <h5 class="fw-bold">Office</h5>
                <p class="text-muted small mb-1">256, 1st AVE, Manchester 125</p>
                <p class="text-muted small">England</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <i class="bi bi-telephone fs-1 text-primary mb-3"></i>
                <h5 class="fw-bold">Call Me</h5>
                <p class="text-muted small mb-1">+12 (012) 356 958 45</p>
                <p class="text-muted small">+12 (012) 254 658 98</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <i class="bi bi-envelope fs-1 text-primary mb-3"></i>
                <h5 class="fw-bold">Mail Me & Web</h5>
                <p class="text-muted small mb-1">demo@example.com</p>
                <p class="text-muted small">www.yoursite.com</p>
            </div>
        </div>
    </div>

    {{-- 🔥 Author Profile --}}
    <div class="text-center mb-5">
        <img src="https://i.pravatar.cc/150?img=47" class="rounded-circle mb-3" width="100" height="100" alt="Author">
        <h5 class="fw-bold">Hello! I am Lira Smith</h5>
        <p class="text-muted small mx-auto" style="max-width: 600px;">
            Life Style Sed ut perspiciatis unde omnis iste natus error sit accusantium doloremque.
            Doloremque rem aperiam eaque ipsa quae ab illo inventore veritatis.
        </p>
    </div>

    {{-- 🔥 Contact Form --}}
    <div class="card border-0 shadow-lg p-4 mx-auto" style="max-width: 700px;">
        <h4 class="fw-bold text-center mb-4">📩 Send Us a Message</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.send') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Your Name</label>
                <input type="text" name="name" class="form-control rounded-pill" required value="{{ old('name') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Your Email</label>
                <input type="email" name="email" class="form-control rounded-pill" required value="{{ old('email') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Message</label>
                <textarea name="message" rows="5" class="form-control rounded-4" required>{{ old('message') }}</textarea>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-gradient-modern px-5 py-2 rounded-pill">
                    Send Message →
                </button>
            </div>
        </form>
    </div>
        {{-- 🔙 Back to Dashboard --}}
    <div class="mb-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill">
            ← Back to Dashboard
        </a>
    </div>
</div>

{{-- 🔥 Extra Styling --}}
<style>
    .btn-gradient-modern {
        background: linear-gradient(45deg, #4e73df, #1cc88a);
        color: #fff;
        border: none;
        transition: all 0.3s ease-in-out;
    }
    .btn-gradient-modern:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
</style>
@endsection
