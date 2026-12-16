<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Scholarship Application Tracker')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('scholarships.index') }}" class="brand">
                Scholarship Application Tracker
            </a>
            <nav class="nav-links" aria-label="Main navigation">
                @auth
                    <a href="{{ route('scholarships.index') }}" class="nav-link">All Applications</a>
                    <a href="{{ route('scholarships.create') }}" class="btn btn-accent">+ Add Application</a>
                    <span class="nav-user">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-accent">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            Scholarship Application Tracker &middot; Built with Laravel &amp; MySQL
        </div>
    </footer>
</body>
</html>
