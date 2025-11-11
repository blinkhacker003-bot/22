<aside class="main-sidebar elevation-4 mmk_bg_color">
    <!-- Brand Logo -->
    <a href="" class="brand-link border-bottom-0 d-flex justify-content-center align-items-center">
        <img src="{{ asset('backend/logo.png') }}" alt="Logo" width="100">
    </a>

    <!-- Sidebar -->
    <div style="height: calc(100% - 7rem) !important;" class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column text-sm" data-widget="treeview" role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a href="{{ url('/agent/dashboard') }}" class="nav-link @yield('dashboard-active')">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/agent/refrealuser') }}" class="nav-link @yield('agentuser-active')">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            User
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/agent/referhistory') }}" class="nav-link @yield('referhistory-active')">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <p>
                            Referal History
                        </p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ url('/agent/agentwidthdraw') }}" class="nav-link @yield('agentwidthdraw-active')">
                        <i class="nav-icon fas fa-wallet"></i>
                        <p>
                           Agent Widthdraw
                        </p>
                    </a>
                </li>
                
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
