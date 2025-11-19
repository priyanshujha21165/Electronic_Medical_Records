@extends('layouts.superadminlte')

@section('title', 'Edit Client | MedicalHmr')

@section('content')
<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-sm-6">
            <h1>Edit Client (Hospital)</h1>
        </div>
        <div class="col-sm-6 text-right">
            <a href="{{ route('superadmin.clients.index') }}" class="btn btn-secondary btn-sm">
                Back
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('superadmin.clients.update', $client) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                <div class="form-group">
                    <label for="name">Hospital / Client Name</label>
                    <input type="text" name="name" id="name"
                           class="form-control" value="{{ old('name', $client->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="contact_person">Contact Person</label>
                    <input type="text" name="contact_person" id="contact_person"
                           class="form-control" value="{{ old('contact_person', $client->contact_person) }}">
                </div>

                <div class="form-group">
                    <label for="email">Contact Email</label>
                    <input type="email" name="email" id="email"
                           class="form-control" value="{{ old('email', $client->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="phone">Contact Phone</label>
                    <input type="text" name="phone" id="phone"
                           class="form-control" value="{{ old('phone', $client->phone) }}">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea name="address" id="address" rows="3"
                              class="form-control">{{ old('address', $client->address) }}</textarea>
                </div>

            </div>

            <div class="card-footer text-right">
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
