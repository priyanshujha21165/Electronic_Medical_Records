{{-- resources/views/layouts/receptionlte.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Reception Panel') - MedicalHmr</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- AdminLTE CSS --}}
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- 🌐 Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        {{-- Left navbar links --}}
        <ul class="navbar-nav">
            <li class="nav-item">
                {{-- Sidebar toggle button --}}
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('reception.dashboard') }}" class="nav-link">
                    Home
                </a>
            </li>
        </ul>

        {{-- Right navbar links --}}
        <ul class="navbar-nav ml-auto">
            {{-- User dropdown --}}
            @auth
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                        <span class="ml-1">{{ Auth::user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <span class="dropdown-item-text">
                            {{ optional(Auth::user()->client)->name ?? 'Hospital User' }}
                        </span>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i class="fas fa-id-badge mr-2"></i> Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </li>
            @endauth
        </ul>
    </nav>

    {{-- 📚 Sidebar (Reception-only menu) --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        {{-- Brand Logo --}}
        <a href="{{ route('reception.dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-light">
                {{ optional(Auth::user()->client)->name ?? 'Emr Reception' }}
            </span>
        </a>

        {{-- Sidebar --}}
        <div class="sidebar">
            {{-- Sidebar Menu --}}
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('reception.dashboard') }}"
                           class="nav-link {{ request()->routeIs('reception.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('reception.patients.index') }}"
                           class="nav-link {{ request()->routeIs('reception.patients.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-injured"></i>
                            <p>Patients</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('reception.appointments.index') }}"
                           class="nav-link {{ request()->routeIs('reception.appointments.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-check"></i>
                            <p>Appointments</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('reception.bills.index') }}"
                           class="nav-link {{ request()->routeIs('reception.bills.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice-dollar"></i>
                            <p>Bills</p>
                        </a>
                    </li>

                    @if (Route::has('reception.lab-bills.index'))
                        <li class="nav-item">
                            <a href="{{ route('reception.lab-bills.index') }}"
                               class="nav-link {{ request()->routeIs('reception.lab-bills.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-vials"></i>
                                <p>Lab Bills</p>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    {{-- 📄 Content Wrapper --}}
    <div class="content-wrapper">
        {{-- Content Header (optional) --}}
        @hasSection('page_header')
            <section class="content-header">
                <div class="container-fluid">
                    @yield('page_header')
                </div>
            </section>
        @endif

        {{-- Main content --}}
        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

    {{-- Footer (optional) --}}
    <footer class="main-footer text-sm">
        <strong>MedicalHmr</strong> &mdash; Reception Panel
    </footer>
</div>

{{-- AdminLTE JS --}}
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

@stack('scripts')
</body>
</html>
