<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'OpenSeat - Adventure Together')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animation.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .app-alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.5;
        }
        .app-alert.success {
            background: #E6F0DC;
            border: 1px solid #A8C98B;
            color: #244B35;
        }
        .app-alert.error {
            background: #FCECEC;
            border: 1px solid #EBCACA;
            color: #A33B3B;
        }
        .app-alert ul {
            margin: 6px 0 0 18px;
        }
        .nav-logout-btn {
            background: #FFF0E8;
            color: #B45335;
            border: 1px solid #F0D0C1;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .nav-logout-btn:hover {
            background: #FDE2D5;
        }
    </style>
    @stack('styles')
</head>

<body class="@yield('body_class', 'profile-page')">

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">
            <span class="logo-icon">O</span>
            <span>OPEN SEAT</span>
        </a>

        <nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Explore</a>
            <a href="{{ route('activities.index') }}" class="{{ request()->routeIs('activities.*') ? 'active' : '' }}">Activities</a>
            @auth
                <a href="{{ route('activities.create') }}" class="{{ request()->routeIs('activities.create') ? 'active' : '' }}">Create Activity</a>
                <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
            @endauth
        </nav>

        @auth
            <div class="user-info">
                <div class="point-badge">
                    ✦ <span id="navPoints">{{ auth()->user()->total_xp ?? 0 }}</span> XP
                </div>

                <a href="{{ route('profile') }}" class="profile-avatar" title="My Profile">
                    @if (auth()->user()->pfp)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url(auth()->user()->pfp) }}" alt="Profile Picture" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
                        </svg>
                    @endif
                </a>

                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="nav-logout-btn">Log Out</button>
                </form>
            </div>
        @else
            <div class="auth-nav">
                <a href="{{ route('login') }}" class="nav-login">Sign In</a>
                <a href="{{ route('register') }}" class="nav-signup">Sign Up</a>
            </div>
        @endauth
    </header>

    <main class="container">
        @if (session('success'))
            <div class="app-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="app-alert error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="app-alert error">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

        <footer class="profile-footer">
            <h2>OPEN SEAT</h2>
            <p>Find your people. Fill your moments.</p>
            <small>© {{ date('Y') }} Open Seat</small>
        </footer>
    </main>

    @stack('scripts')
</body>
</html>
