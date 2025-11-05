@extends('layouts.adminlte')
@section('title','Create Client')
@section('content')
<div class="container-fluid">
  <div class="card card-primary">
    <div class="card-header"><h3 class="card-title">New Client</h3></div>
    <form method="POST" action="{{ route('superadmin.clients.store') }}">@csrf
      <div class="card-body">
        <div class="form-row">
          <div class="form-group col-md-3"><label>Client Code</label><input name="client_code" class="form-control" required></div>
          <div class="form-group col-md-5"><label>Name</label><input name="name" class="form-control" required></div>
          <div class="form-group col-md-4">
            <label>Type</label>
            <select name="vertical" class="form-control">
              <option>Hospital</option><option>Pharmacy</option><option>Clinic</option><option>Both</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-4"><label>Contact Person</label><input name="contact_person" class="form-control"></div>
          <div class="form-group col-md-4"><label>Email</label><input type="email" name="contact_email" class="form-control"></div>
          <div class="form-group col-md-4"><label>Phone</label><input name="contact_phone" class="form-control"></div>
        </div>
        <hr>
        <div class="form-row">
          <div class="form-group col-md-4">
            <label>Plan</label>
            <select name="plan_id" class="form-control" required>
              @foreach($plans as $p)<option value="{{ $p->id }}">{{ $p->name }} (Rs {{ $p->price_monthly }}/mo)</option>@endforeach
            </select>
          </div>
          <div class="form-group col-md-4"><label>Start Date</label><input type="date" name="start_date" class="form-control" required></div>
          <div class="form-group col-md-4"><label>Renewal Date</label><input type="date" name="renewal_date" class="form-control" required></div>
        </div>
      </div>
      <div class="card-footer">
        <button class="btn btn-primary">Create Client</button>
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
