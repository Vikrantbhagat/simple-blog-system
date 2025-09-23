<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap 5 (only once, from CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Lira Template CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icofont.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/material-design-iconic-font.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/shortcode/shortcodes.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

    {{-- Page-specific CSS (if needed) --}}
    @stack('styles')

    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
        }
        .navbar-custom { background: linear-gradient(90deg, #667eea, #764ba2); }
        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand { color: white !important; font-weight: 500; }
        .navbar-custom .nav-link:hover { opacity: 0.85; }
        .page-wrapper { padding: 2rem 0; }
        .card-custom { border-radius: 20px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); transition: 0.3s; }
        .card-custom:hover { transform: translateY(-5px); box-shadow: 0 14px 35px rgba(0, 0, 0, 0.15); }
        .footer { background: #fff; padding: 15px; text-align: center; font-size: 14px; color: #6c757d; border-top: 1px solid #e9ecef; }
        body.dark-mode { background: #1a1a1a; color: #f1f1f1; }
        body.dark-mode .navbar-custom { background: linear-gradient(90deg, #111, #333); }
        body.dark-mode .card-custom { background: #2a2a2a; color: #f1f1f1; }
        .navbar-profile { width: 40px; height: 40px; border-radius: 50%; border: 2px solid white; object-fit: cover; transition: 0.3s; }
        .navbar-profile:hover { transform: scale(1.1); box-shadow: 0 0 10px rgba(0,0,0,0.4); }
    </style>
</head>
<body class="font-sans antialiased">
<div class="min-h-screen d-flex flex-column">

    {{-- 🔥 Global Header Top --}}
    <div class="header-top light-black-bg">
        <div class="container-fluid plr-80 sm-p-0">
            <div class="row align-items-center">
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="header-top-left">
                        <p>Welcome to my Blog</p>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="header-top-middle text-center">
                        <ul>
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                            <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="header-top-right text-right">
                        <ul>
                            @auth
                                <li class="nav-item d-inline-block">
                                    <a class="nav-link" href="{{ url('/dashboard') }}">
                                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                                    </a>
                                </li>
                                @if(Auth::user()->is_admin)
                                    <li class="nav-item d-inline-block">
                                        <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm fw-bold">
                                            <i class="bi bi-gear-fill me-1"></i> Admin Panel
                                        </a>
                                    </li>
                                @endif
                                <li class="nav-item d-inline-block">
                                    <a href="{{ route('users.show', Auth::user()) }}" class="d-flex align-items-center">
                                        @if(Auth::user()->avatar)
                                            <img src="{{ Auth::user()->avatar }}" alt="Profile" class="navbar-profile">
                                        @else
                                            <i class="bi bi-person-circle text-white fs-3"></i>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item d-inline-block">
                                    <a href="#" onclick="event.preventDefault(); document.getElementById('header-logout-form').submit();">Logout</a>
                                    <form id="header-logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                                        @csrf
                                    </form>
                                </li>
                            @endauth
                            @guest
                                <li><a href="{{ route('login') }}">Log In</a></li>
                                <li><a href="{{ route('register') }}">Register</a></li>
                            @endguest
                            <li class="menu-search-box">
                                <form action="{{ route('posts.search') }}" method="GET">
                                    <input placeholder="Search..." type="text" name="query" value="{{ request('query') }}">
                                    <button type="submit"><i class="fa fa-search"></i></button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- 🔥 Header End --}}

    {{-- Page Heading --}}
    @isset($header)
        <header class="bg-white shadow-sm py-4">
            <div class="container-fluid px-0">
                {{ $header }}
            </div>
        </header>
    @endisset

    {{-- Page Content --}}
    <main class="flex-grow-1 page-wrapper">
        <div class="container-fluid px-0">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="footer w-100">
        <p>© {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
    </footer>
</div>

{{-- Bootstrap Bundle (JS + Popper) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Lira Template JS --}}
<script src="{{ asset('assets/js/vendor/modernizr-2.8.3.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.ajaxchimp.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

{{-- Page-specific JS --}}
@stack('scripts')

<script>
    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
    }
</script>
</body>
</html>
