<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">

        <div class="sidebar-brand">
            <a href="#">BBWS Cimanuk</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="#">BBWS</a>
        </div>

        <ul class="sidebar-menu">


            {{-- ================= Admin ================= --}}
            @hasrole('admin')
                <li class="menu-header">Dashboard</li>

                <li class="nav-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="fas fa-home"></i><span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-header">Menu</li>

                <li class="nav-item ">
                    <a href="#" class="nav-link">
                        <i class="fas fa-calendar"></i><span>Menu</span>
                    </a>
                </li>

            @endhasrole


            {{-- ================= User ================= --}}
            @hasrole('user')
                <li class="menu-header">Dashboard</li>

                <li class="nav-item {{ Request::is('user/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('user.dashboard') }}" class="nav-link">
                        <i class="fas fa-home"></i><span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-header">Menu</li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-comments"></i><span>Menu</span>
                    </a>
                </li>
            @endhasrole


        </ul>
    </aside>
</div>
