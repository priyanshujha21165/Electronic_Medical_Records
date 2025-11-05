<!-- <aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="{{ route('superadmin.dashboard') }}" class="brand-link text-center">
    <span class="brand-text font-weight-light">MedicalHmr SuperAdmin</span>
  </a>

  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
        <li class="nav-item">
          <a href="{{ route('superadmin.dashboard') }}" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('superadmin.users.index') }}" class="nav-link">
            <i class="nav-icon fas fa-users-cog"></i>
            <p>Manage Users</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside> -->
@role('Super Admin')
<li class="nav-item">
  <a href="{{ route('superadmin.dashboard') }}" class="nav-link {{ request()->routeIs('superadmin.*') ? 'active' : '' }}">
    <i class="nav-icon fas fa-crown"></i>
    <p>Superadmin</p>
  </a>
</li>
@endrole
