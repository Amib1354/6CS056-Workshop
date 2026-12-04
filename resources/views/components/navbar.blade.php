<header>
    <div class="nav">
        <a class="brand" href="{{ url('/') }}">Training Institute</a>
        <nav aria-label="Main navigation">
            @guest
                <a class="{{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                <a class="{{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
            @endguest
            @auth
                <a class="{{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
                <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="secondary" type="submit">Log Out</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
