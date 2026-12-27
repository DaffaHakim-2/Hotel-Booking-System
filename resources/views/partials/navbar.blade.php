<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold text-primary" href="/">
            <i class="bi bi-building me-2"></i>
            Hotel Booking System
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                <li class="nav-item">
                    <a class="nav-link active" href="/">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/#hotels">Hotels</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/#benefits">Benefits</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/#footer">Help</a>
                </li>

                @guest
                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary px-3">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-primary px-3">
                            Register
                        </a>
                    </li>
                @endguest

            @auth
                <li class="nav-item ms-lg-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary px-3">
                        <i class="bi bi-speedometer2 me-1"></i>
                        Dashboard
                    </a>
                </li>

                {{-- Menu khusus Super Admin --}}
                @if (auth()->user()->role->role_name === 'Super Admin')
                    <li class="nav-item">
                        <a href="{{ route('hotel-applications.index') }}" class="nav-link">
                            <i class="bi bi-file-earmark-text me-1"></i>
                            Pengajuan Hotel
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('hotels.index') }}" class="nav-link">
                            <i class="bi bi-building me-1"></i>
                            Data Hotel
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <span class="nav-link fw-semibold">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->first_name }}
                    </span>
                </li>

                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Logout
                        </button>
                    </form>
                </li>
            @endauth
```

            </ul>

        </div>
    </div>
</nav>
