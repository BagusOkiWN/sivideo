<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="#" class="brand-link text-center">
        <i class="fas fa-video mr-2"></i>
        <span class="brand-text font-weight-bold">Sivideo</span>
    </a>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>
            <div class="info">
                <a href="#" class="d-block">Customer</a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('customer-dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MASTER DATA</li>

                <li class="nav-item">
                    <a href="{{ route('customer-video-list') }}" class="nav-link">
                        <i class="nav-icon fas fa-film"></i>
                        <p>Available Videos</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('customer-request-list') }}" class="nav-link">
                        <i class="nav-icon fas fa-paper-plane"></i>
                        <p>My Request</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('customer-accessible-videos') }}" class="nav-link">
                        <i class="nav-icon fas fa-unlock-alt"></i>
                        <p>My Accessible Videos</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>