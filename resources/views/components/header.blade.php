<div class="navbar-bg"></div>
<nav class="navbar navbar-expand-lg main-navbar d-flex justify-content-between align-items-center px-3 py-2">
    <div class="d-flex align-items-center">
        <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg text-white mr-2">
            <i class="fas fa-bars"></i>
        </a>
        <div class="d-none d-sm-block">

        </div>
    </div>
    <ul class="navbar-nav navbar-right">
        <li class="dropdown">
            <a href="#" data-toggle="dropdown"
                class="nav-link dropdown-toggle nav-link-lg nav-link-user d-flex align-items-center">
                <img alt="image" src="{{ asset('img/avatar/avatar-1.png') }}" class="rounded-circle mr-1"
                    style="width: 30px; height: 30px;">
                <span class="d-none d-md-inline text-white">Hi, {{ auth()->user()->name }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-title">Logged in 5 min ago</div>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item has-icon text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>
