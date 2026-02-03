<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | NephroSalivaX</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: #f4f8fb;
            font-family: 'Segoe UI', sans-serif;
            margin:0;
        }

        .navbar{
            background: linear-gradient(90deg,#0d6efd,#0a58ca);
        }

        .navbar-brand{
            font-weight:700;
            font-size:22px;
        }

        .nav-link{
            color:white !important;
            font-weight:500;
            transition: 0.2s;
        }

        .nav-link:hover{
            text-decoration: underline;
        }

        .nav-link.active {
            color: #ffffff !important;
            background-color: rgba(255,255,255,0.2);
            border-radius: 5px;
        }

        .content-wrapper{
            min-height: calc(100vh - 70px);
            padding:20px;
        }

        .btn-logout {
            border: 1px solid white;
            color: white;
            background: transparent;
            transition: 0.2s;
        }
        .btn-logout:hover {
            background-color: white;
            color: #0d6efd;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand text-white" href="{{ url('/') }}">
            <i class="fa-solid fa-droplet"></i> NephroSalivaX
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            @auth
                <ul class="navbar-nav {{ app()->getLocale() == 'ar' ? 'ms-auto' : 'me-auto' }} mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') || request()->routeIs('home') ? 'active' : '' }}" href="{{ url('/') }}">
                            {{ __('auth.home') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('how-it-works') ? 'active' : '' }}" href="{{ url('/how-it-works') }}">
                            {{ __('auth.how_it_works') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('tests') ? 'active' : '' }}" href="{{ url('/tests') }}">
                            {{ __('auth.previous_tests') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">
                            {{ __('auth.contact_us') }}
                        </a>
                    </li>
                </ul>
            @endauth

            <div class="d-flex align-items-center gap-2 {{ app()->getLocale() == 'ar' ? 'me-auto' : 'ms-auto' }}">

                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-globe"></i>
                        {{ app()->getLocale() == 'ar' ? 'العربية' : 'English' }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ url('lang/ar') }}">🇸🇦 العربية</a></li>
                        <li><a class="dropdown-item" href="{{ url('lang/en') }}">🇺🇸 English</a></li>
                    </ul>
                </div>

                @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> {{ __('auth.logout') }}
                    </button>
                </form>
                @endauth

            </div>

        </div>
    </div>
</nav>

<div class="content-wrapper">
    @yield('content')
</div>

@auth
    @include('partials.footer')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
