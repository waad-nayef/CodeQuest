<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-flex align-items-center ms-2">
                <span class="fw-bold">Code Quest</span>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center">
            

            <li class="nav-item me-2">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display:none"></i>
                </a>
            </li>

            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="{{ asset('admin/assets/img/waad.png') }}" class="user-image rounded-circle"
                        alt="User Image">
                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-dark">
                        <img src="{{ asset('admin/assets/img/waad.png') }}" class="rounded-circle" alt="User Image">
                        <p>
                            {{ auth()->user()->name }} - Admin
                            <small>Code Quest Dashboard</small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="{{ route('logout') }}" class="btn btn-outline-danger float-end"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Sign out
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
