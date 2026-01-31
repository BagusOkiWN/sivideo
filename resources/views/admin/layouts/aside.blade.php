<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand -->
    <a href="#" class="brand-link text-center">
        <i class="fas fa-video mr-2"></i>
        <span class="brand-text font-weight-bold">Admin Sivideo</span>
    </a>

    <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>
            <div class="info">
                <a href="#" class="d-block">Admin</a>
            </div>
        </div>

        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('admin-dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MASTER DATA</li>

                <li class="nav-item">
                    <a href="{{ route('index-user') }}" class="nav-link">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>User Management</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('index-video') }}" class="nav-link">
                        <i class="nav-icon fas fa-video"></i>
                        <p>Video Management</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('index-video-request') }}" class="nav-link">
                        <i class="nav-icon fas fa-inbox"></i>
                        <p>Video Request</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>

<aside class="control-sidebar control-sidebar-dark"></aside>
