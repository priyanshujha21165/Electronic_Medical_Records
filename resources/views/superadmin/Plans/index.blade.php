@extends('layouts.adminlte')
@section('title','Plans')
@section('content')
<div class="container-fluid">
  <div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title">Plans</h3>
      <a class="btn btn-sm btn-primary" href="{{ route('superadmin.plans.create') }}">New Plan</a>
    </div>
    <div class="card-body table-responsive p-0">
      <table class="table table-striped mb-0">
        <thead><tr><th>Name</th><th>Price (mo)</th><th>Max Users</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
          @foreach($plans as $p)
            <tr>
              <td>{{ $p->name }}</td>
              <td>{{ $p->price_monthly }}</td>
              <td>{{ $p->max_users }}</td>
              <td><span class="badge badge-{{ $p->is_active?'success':'secondary' }}">{{ $p->is_active?'Yes':'No' }}</span></td>
              <td>
                <a href="{{ route('superadmin.plans.edit',$p) }}" class="btn btn-xs btn-outline-secondary">Edit</a>
                <form action="{{ route('superadmin.plans.destroy',$p) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                  <button class="btn btn-xs btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
