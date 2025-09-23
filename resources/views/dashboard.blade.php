@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')




    <!-- Header Menu -->
    <div class="header-menu" id="sticky-header">
        <div class="container-fluid plr-80">
            <div class="row align-items-center">
                <div class="col-md-2 col-5">
                    <!-- Logo -->
                    <div class="logo-area">
                        <a href="{{ route('dashboard') }}">
                            <img src="{{ asset('assets/images/icon/logo.webp') }}" alt="Lira Logo" />
                        </a>
                    </div>
                </div>
                <div class="col-md-10 col-7">
                    <!-- Main Menu -->
                    <div class="main-menu d-none d-lg-block">
                        <nav>
                            <ul id="nav">
                                <li><a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ route('dashboard') }}">Home</a></li>
                                <li><a class="{{ request()->is('categories') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categories</a></li>
                                <li><a class="{{ request()->is('contact') ? 'active' : '' }}" href="{{ route('contact.show') }}">Contact Us</a></li>
                            </ul>
                        </nav>
                    </div>
                    <!-- Mobile Toggle -->
                    <div class="mobile-menu-toggle text-end d-lg-none">
                        <button class="toggle" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMobilemenu">
                            <span></span><span></span><span></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header Menu End -->
</header>

<!-- 🔥 Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-start" id="offcanvasMobilemenu">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Welcome to my Blog</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="mobile-menu">
            <nav>
                <ul>
                    <li><a href="{{ route('dashboard') }}">Home</a></li>
                    <li><a href="{{ route('categories.index') }}">Categories</a></li>
                    <li><a href="{{ route('contact.show') }}">Contact Us</a></li>
                </ul>
            </nav>
        </div>

        <div class="offcanvas-social">
            <ul>
                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                <li><a href="#"><i class="fa fa-instagram"></i></a></li>
            </ul>
        </div>
    </div>
</div>


			<!-- Main Slide Top Area Start -->
			<section class="main-slide-area fix">
				<div class="">
					<!-- Slide Left Area Start -->
					<div class="single-left f-left">
						<div class="slide-single">
							<a href="#"><img src="assets/images/slide/home-1/small/1.webp" alt="" /></a>
						</div>
						<div class="slide-single">
							<a href="#"><img src="assets/images/slide/home-1/small/2.webp" alt="" /></a>
						</div>
					</div>
					<!-- Slide Left Area Start -->
					<!-- Slide Middle Area Start -->
					<div class="single-middle active-home1 f-left owl-carousel owl-theme">
						<!-- Single Middle -->
						<div class="slidemdl-single item">
							<img src="assets/images/slide/home-1/large/1.webp" alt="" />
							<div class="slide-content text-white text-center bg-opacity-1 animate-one">
								<h1>LIFE IS SO BEAUTIFUL WITH NATURE</h1>
								<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incidunt ut labore et dolore magna aliqua. Ut enim ad minim veniam min</p>
								<a href="#">READ MORE <i class="icofont icofont-long-arrow-right"></i></a>
							</div>
						</div>
						<!-- Single Middle -->
						<!-- Single Middle -->
						<div class="slidemdl-single item">
							<a href="#"><img src="assets/images/slide/home-1/large/2.webp" alt="" /></a>
							<div class="slide-content text-white text-center bg-opacity-1 animate-two">
								<h1>NATURE IS SO BEAUTIFUL MORE</h1>
								<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incidunt ut labore et dolore magna aliqua. Ut enim ad minim veniam min</p>
								<a href="#">READ MORE <i class="icofont icofont-long-arrow-right"></i></a>
							</div>
						</div>
						<!-- Single Middle -->
						<!-- Single Middle -->
						<div class="slidemdl-single item">
							<a href="#"><img src="assets/images/slide/home-1/large/3.webp" alt="" /></a>
							<div class="slide-content text-white text-center bg-opacity-1 animate-three">
								<h1>BEAUTY IN NATURE IN LIFE</h1>
								<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incidunt ut labore et dolore magna aliqua. Ut enim ad minim veniam min</p>
								<a href="#">READ MORE <i class="icofont icofont-long-arrow-right"></i></a>
							</div>
						</div>
						<!-- Single Middle -->
					</div>
					<!-- Slide Middle Area End -->
					<!-- Slide Right Area Start -->
					<div class="single-right f-left">
						<div class="slide-single">
							<a href="#"><img src="assets/images/slide/home-1/small/3.webp" alt="" /></a>
						</div>
						<div class="slide-single">
							<a href="#"><img src="assets/images/slide/home-1/small/4.webp" alt="" /></a>
						</div>
					</div>
					<!-- Slide Right Area Start -->
				</div>
			</section>
			<!-- Main Slide Top Area Start -->


   {{-- 🔥 Buttons Section --}}
   @auth
    @if(Auth::user()->is_admin == 0)
        <div class="text-center mt-4 mb-5 d-flex flex-wrap justify-content-center gap-3 px-0">
            <a href="{{ route('posts.create') }}" class="btn btn-gradient-modern d-flex align-items-center justify-content-center px-5 py-3">
                <i class="bi bi-plus-lg me-2"></i> Create Post
            </a>
            <a href="{{ route('user.activity') }}" class="btn btn-gradient-modern-outline d-flex align-items-center justify-content-center px-5 py-3">
                <i class="bi bi-lightning-charge me-2"></i> View My Activity
            </a>
        </div>
    @endif
   @endauth

{{-- 🔥 Blog Posts Section --}}
<div class="container-fluid px-0 py-5"> {{-- removed px-4 --}}
    <div class="row mx-0">
        {{-- Left Side: Posts --}}
        <div class="col-lg-8">

            {{-- Search Form --}}
            <form action="{{ route('posts.search') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="query" class="form-control" placeholder="Search posts..." value="{{ request('query') }}">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>

            {{-- Filters Section --}}
            <form action="{{ route('dashboard') }}" method="GET" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-3">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="tag" class="form-select" onchange="this.form.submit()">
                            <option value="">All Tags</option>
                            @foreach($tags as $tag)
                                <option value="{{ $tag }}" {{ request('tag') == $tag ? 'selected' : '' }}>
                                    {{ $tag }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary w-100">Reset Filters</a>
                    </div>
                </div>
            </form>

            {{-- Blog Posts --}}
            <div class="row g-4">
                @forelse($posts as $post)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="position-relative">
                                <img src="https://picsum.photos/seed/{{ $post->id }}/800/500"
                                     class="card-img-top"
                                     alt="Post Image">

                                {{-- Category Label --}}
                                <span class="position-absolute bottom-0 start-50 translate-middle-x
                                             bg-white text-uppercase fw-bold small px-3 py-1 rounded shadow-sm">
                                    {{ $post->category ?? 'General' }}
                                </span>
                            </div>

                            <div class="card-body">
                                {{-- Title --}}
                                <h5 class="fw-bold mb-2">
                                    <a href="{{ route('posts.show', $post) }}"
                                       class="text-decoration-none text-dark">
                                        {{ $post->title }}
                                    </a>
                                </h5>

                                {{-- Meta Info --}}
                                <p class="text-muted small mb-2">
                                    {{ $post->created_at->format('d F Y, h:i a') }}
                                    / <span class="fw-semibold">By: {{ $post->user->name }}</span>
                                </p>

                                {{-- Excerpt --}}
                                <p class="text-secondary small mb-3">
                                    {!! Str::limit(strip_tags($post->body), 120) !!}
                                </p>

                                {{-- Continue Reading --}}
                                <a href="{{ route('posts.show', $post) }}"
                                   class="fw-semibold text-decoration-none text-primary small">
                                    CONTINUE READING →
                                </a>
                            </div>

                            {{-- Footer (Likes, Comments, Shares) --}}
                            <div class="card-footer bg-white border-0 d-flex justify-content-between small text-muted">
                                <span><i class="bi bi-hand-thumbs-up"></i> {{ $post->likes_count ?? 0 }} Likes</span>
                                <span><i class="bi bi-chat"></i> {{ $post->comments_count ?? 0 }} Comments</span>
                                <span><i class="bi bi-share"></i> {{ $post->shares_count ?? 0 }} Shares</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted fs-5">🚀 No posts found.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-5 d-flex justify-content-center">
                {{ $posts->appends(request()->all())->links('pagination::bootstrap-5') }}
            </div>
        </div>

        {{-- Right Side: Sidebar --}}
        <div class="col-lg-4 mt-4 mt-lg-0">
            {{-- Author Widget --}}
            <div class="card border-0 shadow-sm text-center mb-4 p-4">
                <img src="https://i.pravatar.cc/120"
                     class="rounded-circle mx-auto mb-3"
                     width="100"
                     height="100"
                     alt="Author Image">
                <h6 class="fw-bold">Hello! I am {{ Auth::user()->name ?? 'Guest' }}</h6>
                <p class="text-muted small">
                    Life Style Sed ut perspiciatis unde omnis iste natus error sit accusantium doloremque.
                </p>
                <div class="d-flex justify-content-center gap-3 mt-2">
                    <a href="#" class="text-dark"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-dark"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-dark"><i class="bi bi-google"></i></a>
                    <a href="#" class="text-dark"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            {{-- Categories Widget --}}
            <div class="card border-0 shadow-sm p-4">
                <h6 class="fw-bold mb-3">Choose Categories</h6>
                <ul class="list-unstyled mb-0">
                    @foreach($categories as $category)
                        <li class="d-flex justify-content-between py-1 border-bottom">
                            <span>{{ $category }}</span>
                            <span class="text-muted">{{ \App\Models\Post::where('category', $category)->count() }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Extra Styling --}}
<style>
    .post-card.border-warning { border: 2px solid #aea998ff !important; }
    .hover-primary:hover { color: #4e73df !important; }

    .carousel-caption {
        background: rgba(0, 0, 0, 0.5);
        padding: 15px;
        border-radius: 6px;
    }

    .carousel-control-prev,
    .carousel-control-next {
        bottom: -40px;
        top: auto;
    }
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: black;
        border-radius: 50%;
        padding: 10px;
    }

    /* Navbar Styling */
    .navbar-nav .nav-link {
        color: #333;
        font-size: 15px;
        text-transform: uppercase;
        transition: all 0.3s ease-in-out;
    }
    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: #000;
        border-bottom: 2px solid #000;
        padding-bottom: 3px;
    }

    /* Responsive Fix */
    @media (max-width: 768px) {
        .carousel-caption { font-size: 14px; padding: 10px; }
        .navbar-brand { font-size: 24px; }
    }
</style>

@endsection
