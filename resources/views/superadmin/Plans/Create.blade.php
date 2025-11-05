{{-- create.blade.php --}}
@extends('layouts.adminlte')
@section('title','Create Plan')
@section('content')
<div class="container-fluid">
  <div class="card card-primary">
    <div class="card-header"><h3 class="card-title">New Plan</h3></div>
    <form method="POST" action="{{ route('superadmin.plans.store') }}">@csrf
      @include('superadmin.plans.form', ['plan'=>null])
    </form>
  </div>
</div>
@endsection
