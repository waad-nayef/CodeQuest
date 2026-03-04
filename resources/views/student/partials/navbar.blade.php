<nav id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{ route('student.home') }}" class="logo d-flex align-items-center me-auto">
            <img src="{{ asset('general/img/logo_2.png') }}" alt="CodeQuest">
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ route('student.home') }}" class="{{ request()->routeIs('student.home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('student.my-courses') }}" class="{{ request()->routeIs('student.my-courses') ? 'active' : '' }}">My Courses</a></li>
                <li><a href="{{ route('courses') }}" class="{{ request()->routeIs('courses') ? 'active' : '' }}">Browse Courses</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <div class="d-flex align-items-center gap-3 ms-4">

            <a href="{{ route('student.checkout') }}" class="position-relative" aria-expanded="false"
                style="text-decoration: none; color: inherit;">
                <i class="bi bi-cart3" style="font-size: 1.5rem;"></i>
                
            </a>

            <div class="dropdown">
                <a href="#" class="d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false"
                    style="text-decoration: none; color: inherit;">

                    @if (Auth::user()->profile_picture)
                        <img src="{{ asset('general/img/person/students/' . Auth::user()->profile_picture) }}"
                            alt="Profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                            style="width: 40px; height: 40px; font-weight: 600;">
                            {{ substr(Auth::user()->name, 0, 2) }}
                        </div>
                    @endif
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="dropdown-header">
                        <div class="fw-semibold">{{ Auth::user()->name }}</div>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item" href="{{ route('student.profile') }}">
                            <i class="bi bi-person me-2"></i> Profile
                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>
