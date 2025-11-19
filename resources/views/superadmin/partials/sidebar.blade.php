<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('superadmin.dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light">MedicalHmr Super Admin</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    {{ auth()->user()->name ?? 'Super Admin' }}
                </a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview"
                role="menu" data-accordion="false">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('superadmin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- Clients --}}
                <li class="nav-item">
                    <a href="{{ route('superadmin.clients.index') }}"
                       class="nav-link {{ request()->routeIs('superadmin.clients.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-hospital"></i>
                        <p>Clients (Hospitals)</p>
                    </a>
                </li>

                {{-- Plans --}}
                <li class="nav-item">
                    <a href="{{ route('superadmin.plans.index') }}"
                       class="nav-link {{ request()->routeIs('superadmin.plans.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Plans</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
