@extends('layouts.superadminlte')

@section('title', 'Super Admin Dashboard')

@section('content')
<section class="content">
  <div class="container-fluid">

    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $totalUsers ?? 0 }}</h3>
            <p>Total Users</p>
          </div>
          <div class="icon">
            <i class="fas fa-users"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $totalAdmins ?? 0 }}</h3>
            <p>Admins</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-shield"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ $totalReceptionists ?? 0 }}</h3>
            <p>Receptionists</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-tie"></i>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
@endsection
