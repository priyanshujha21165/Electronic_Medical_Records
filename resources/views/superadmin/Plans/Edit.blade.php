{{-- edit.blade.php --}}
@extends('layouts.adminlte')
@section('title','Edit Plan')
@section('content')
<div class="container-fluid">
  <div class="card card-warning">
    <div class="card-header"><h3 class="card-title">Edit Plan</h3></div>
    <form method="POST" action="{{ route('superadmin.plans.update',$plan) }}">@csrf @method('PUT')
      @include('superadmin.plans.form', ['plan'=>$plan])
    </form>
  </div>
</div>
@endsection
