@extends('layouts.adminlte')
@section('title','Edit Client')
@section('content')
<div class="container-fluid">
  <div class="card card-warning">
    <div class="card-header"><h3 class="card-title">Edit Client</h3></div>
    <form method="POST" action="{{ route('superadmin.clients.update',$client) }}">@csrf @method('PUT')
      <div class="card-body">
        <div class="form-row">
          <div class="form-group col-md-3"><label>Client Code</label><input name="client_code" class="form-control" value="{{ $client->client_code }}" required></div>
          <div class="form-group col-md-5"><label>Name</label><input name="name" class="form-control" value="{{ $client->name }}" required></div>
          <div class="form-group col-md-4">
            <label>Type</label>
            <select name="vertical" class="form-control">
              @foreach(['Hospital','Pharmacy','Clinic','Both'] as $t)
                <option {{ $client->vertical===$t?'selected':'' }}>{{ $t }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-4"><label>Contact Person</label><input name="contact_person" class="form-control" value="{{ $client->contact_person }}"></div>
          <div class="form-group col-md-4"><label>Email</label><input type="email" name="contact_email" class="form-control" value="{{ $client->contact_email }}"></div>
          <div class="form-group col-md-4"><label>Phone</label><input name="contact_phone" class="form-control" value="{{ $client->contact_phone }}"></div>
        </div>
      </div>
      <div class="card-footer">
        <button class="btn btn-warning">Save Changes</button>
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary">Back</a>
      </div>
    </form>
  </div>
</div>
@endsection
