<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ConnectHub - Share, Engage & Grow</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>
    <div class="hero-section">
        <nav class="navbar">
            <div class="container">
                <div class="logo">ConnectHub</div>
                <div class="nav-links">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/posts') }}" class="btn btn-primary">Go to Feed</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <div class="hero-content">
            <h1>Welcome to <span>ConnectHub</span></h1>
            <p>Your space to share posts, engage with others, and grow together in a friendly community.</p>
            <div class="hero-buttons">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Sign In</a>
                @else
                    <a href="{{ url('/posts') }}" class="btn btn-primary">Go to Feed</a>
                @endguest
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>© {{ date('Y') }} ConnectHub. Built with ❤️ using Laravel.</p>
    </footer>
</body>
</html>
