<nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom-0">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
       
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                @if (Auth::guard('super_admin')->user()->image)
                    <img src="{{ asset(Auth::guard('super_admin')->user()->image) }}"
                        class="user-image img-circle elevation-2" alt="User Image">
                @else
                    <img src="{{ asset('backend/avatar.png') }}" class="user-image img-circle elevation-2"
                        alt="User Image">
                @endif
                <span class="d-none d-md-inline">{{ Auth::guard('super_admin')->user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <!-- User image -->
                <li class="user-header bg-dark">
                    @if (Auth::guard('super_admin')->user()->image)
                        <img src="{{ asset(Auth::guard('super_admin')->user()->image) }}" class="img-circle elevation-2"
                            alt="User Image">
                    @else
                        <img src="{{ asset('backend/avatar.png') }}" class="img-circle elevation-2" alt="User Image">
                    @endif
                    <p>
                        {{ Auth::guard('super_admin')->user()->name }}
                    </p>
                </li>
                <li class="user-footer">
                    <a href="{{ url('/super_admin/profile/' . Auth::guard('super_admin')->user()->id) }}"
                        class="btn btn-default btn-flat">Profile</a>
                    <a href="{{ url('logout') }}"
                        onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();"
                        class="btn btn-default btn-flat float-right">
                        Log out
                        <form id="logout-form" action="{{ url('logout') }}" method="GET" class="d-none">
                            @csrf
                        </form>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
