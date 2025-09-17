<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
        }
        .navbar-custom {
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand {
            color: white !important;
            font-weight: 500;
        }
        .navbar-custom .nav-link:hover {
            opacity: 0.85;
        }
        .page-wrapper {
            padding: 2rem 0;
        }
        .card-custom {
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s ease-in-out;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.15);
        }
        .footer {
            background: #fff;
            padding: 15px;
            text-align: center;
            font-size: 14px;
            color: #6c757d;
            border-top: 1px solid #e9ecef;
        }

        /* Dark mode */
        body.dark-mode {
            background: #1a1a1a;
            color: #f1f1f1;
        }
        body.dark-mode .navbar-custom {
            background: linear-gradient(90deg, #111, #333);
        }
        body.dark-mode .card-custom {
            background: #2a2a2a;
            color: #f1f1f1;
        }

        /* Profile icon */
        .navbar-profile {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid white;
            object-fit: cover;
            transition: 0.3s;
        }
        .navbar-profile:hover {
            transform: scale(1.1);
            box-shadow: 0 0 10px rgba(0,0,0,0.4);
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen d-flex flex-column">

        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg navbar-custom shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                    <i class="bi bi-bootstrap-fill me-2"></i>{{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-3">

                        {{-- Dashboard link --}}
                        @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>

                        {{-- Admin Panel link --}}
                        @if(Auth::user()->is_admin)
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm fw-bold">
                                <i class="bi bi-gear-fill me-1"></i> Admin Panel
                            </a>
                        </li>
                        @endif

                        {{-- Profile icon (always visible) --}}
                        <li class="nav-item">
                            <a href="{{ route('users.show', Auth::user()) }}" class="d-flex align-items-center">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Auth::user()->avatar }}" alt="Profile" class="navbar-profile">
                                @else
                                    <i class="bi bi-person-circle text-white fs-3"></i>
                                @endif
                            </a>
                        </li>

                        {{-- Logout button --}}
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-light text-danger fw-bold d-flex align-items-center">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                        @endauth

                        {{-- Login/Register if guest --}}
                        @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-light btn-sm">Login</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Page Heading --}}
        @isset($header)
            <header class="bg-white shadow-sm py-4">
                <div class="container">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Main Content --}}
        <main class="flex-grow-1 page-wrapper">
            <div class="container">
                @yield('content')
            </div>
        </main>

        {{-- Footer --}}
        <footer class="footer">
            <p>© {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
        </footer>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
        }
    </script>
</body>
</html>
