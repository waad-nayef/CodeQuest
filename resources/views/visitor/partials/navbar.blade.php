  <nav id="header" class="header d-flex align-items-center sticky-top">
      <div class="container-fluid container-xl position-relative d-flex align-items-center">

          <a href="{{ route('visitor.home') }}" class="logo d-flex align-items-center me-auto">

              <img src="{{ asset('general/img/logo_2.png') }}" alt="">
          </a>

          <nav id="navmenu" class="navmenu">
              <ul>
                  <li><a href="{{ route('courses-visitor') }}" class="{{ request()->routeIs('courses-visitor') ? 'active' : '' }}">Browse Courses</a></li>
                  <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
                  <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a></li>
              </ul>
              <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
          </nav>
          <a class="btn-getstarted" href="{{ route('register') }}"><b>Sign Up</b></a>
      </div>
  </nav>
