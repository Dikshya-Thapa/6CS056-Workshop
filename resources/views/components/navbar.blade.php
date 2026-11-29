<nav class="main-navbar">
    <div class="nav-container">

        <a href="{{ url('/') }}" class="nav-brand">
            <span class="brand-icon">TI</span>
            Training Institute
        </a>

        <div class="nav-links">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    Students
                </a>
            @endauth
        </div>

        <div class="nav-account">
            @auth
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="user-info">
                    <span class="user-name">
                        {{ auth()->user()->name }}
                    </span>

                    <span class="user-role {{ auth()->user()->role === 'admin' ? 'admin-role' : '' }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="nav-link">
                    Login
                </a>

                <a href="{{ route('register') }}" class="register-btn">
                    Register
                </a>
            @endguest
        </div>

    </div>
</nav>

<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">