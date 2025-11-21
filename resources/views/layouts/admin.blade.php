<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | MedicalHmr</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    {{-- Tailwind / App styles via Vite (includes Alpine.js via resources/js/app.js) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            @auth
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                        <span class="ml-1">{{ Auth::user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="{{ route('logout') }}"
                           class="dropdown-item"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </li>
            @endauth
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-light">MedicalHmr Admin</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar Menu -->
            <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
            </a>
        </li>

        <!-- ========================= -->
        <!--      PATIENTS MENU       -->
        <!-- ========================= -->
        @if(Route::has('reception.patients.index'))
            <li class="nav-item">
                <a href="{{ route('reception.patients.index') }}"
                   class="nav-link {{ request()->routeIs('reception.patients.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user-injured"></i>
                    <p>Patients</p>
                </a>
            </li>
        @endif

        <!-- ========================= -->
        <!--    APPOINTMENTS MENU     -->
        <!-- ========================= -->
        @if(Route::has('reception.appointments.index'))
            <li class="nav-item">
                <a href="{{ route('reception.appointments.index') }}"
                   class="nav-link {{ request()->routeIs('reception.appointments.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-calendar-check"></i>
                    <p>Appointments</p>
                </a>
            </li>
        @endif

        <!-- ========================= -->
        <!--        BILLS MENU         -->
        <!-- ========================= -->
        @if(Route::has('reception.bills.index'))
            <li class="nav-item">
                <a href="{{ route('reception.bills.index') }}"
                   class="nav-link {{ request()->routeIs('reception.bills.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-file-invoice-dollar"></i>
                    <p>Bills</p>
                </a>
            </li>
        @endif

        <!-- ========================= -->
        <!--     DOCTORS MENU          -->
        <!-- ========================= -->
        @php
            $doctorRoute = null;

            if (Route::has('admin.doctors.index')) {
                $doctorRoute = 'admin.doctors.index';
            } elseif (Route::has('doctors.index')) {
                $doctorRoute = 'doctors.index';
            }
        @endphp

        @if ($doctorRoute)
            <li class="nav-item">
                <a href="{{ route($doctorRoute) }}"
                   class="nav-link
                        {{ request()->routeIs('admin.doctors.*') ||
                           request()->routeIs('doctors.*')
                           ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user-md"></i>
                    <p>Doctors</p>
                </a>
            </li>
        @endif

        <!-- ========================= -->
        <!--      LAB TESTS MENU       -->
        <!-- ========================= -->
        <li class="nav-item">
            <a href="{{ route('admin.lab-tests.index') }}"
               class="nav-link {{ request()->routeIs('admin.lab-tests.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-vials"></i>
                <p>Lab Tests</p>
            </a>
        </li>

    </ul>
</nav>

    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>@yield('page_header', 'Dashboard')</h1>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            @yield('content')
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer text-sm">
        <strong>&copy; {{ date('Y') }} MedicalHmr.</strong> All rights reserved.
    </footer>

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

@stack('scripts')
</body>
</html>
