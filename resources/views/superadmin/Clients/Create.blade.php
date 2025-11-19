@extends('layouts.superadminlte')

@section('title', 'Create Client | MedicalHmr')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="row mb-3">
        <div class="col-sm-6">
            <h1>Create Client (Hospital)</h1>
        </div>
        <div class="col-sm-6 text-right">
            <a href="{{ route('superadmin.clients.index') }}" class="btn btn-secondary btn-sm">
                Back to Clients
            </a>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('superadmin.clients.store') }}" method="POST">
        @csrf

        <div class="row">
            {{-- Hospital / Client Details --}}
            <div class="col-lg-6">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Hospital / Client Details</h3>
                    </div>
                    <div class="card-body">

                        <div class="form-group">
                            <label for="name">Hospital / Client Name</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="contact_person">Contact Person</label>
                            <input type="text"
                                   name="contact_person"
                                   id="contact_person"
                                   value="{{ old('contact_person') }}"
                                   class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="email">Contact Email</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email') }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Contact Phone</label>
                            <input type="text"
                                   name="phone"
                                   id="phone"
                                   value="{{ old('phone') }}"
                                   class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea name="address"
                                      id="address"
                                      rows="3"
                                      class="form-control">{{ old('address') }}</textarea>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Subscription + Hospital Admin User --}}
            <div class="col-lg-6">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Subscription & Hospital Admin Login</h3>
                    </div>
                    <div class="card-body">

                        {{-- Subscription --}}
                        <div class="form-group">
                            <label for="plan_id">Subscription Plan</label>
                            <select name="plan_id"
                                    id="plan_id"
                                    class="form-control"
                                    required>
                                <option value="">-- Select Plan --</option>
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}"
                                        {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }}
                                        @if(!empty($plan->price))
                                            – {{ $plan->price }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="start_date">Subscription Start Date</label>
                            <input type="date"
                                   name="start_date"
                                   id="start_date"
                                   value="{{ old('start_date', now()->toDateString()) }}"
                                   class="form-control">
                        </div>

                        <hr>

                        {{-- Hospital Admin User --}}
                        <div class="form-group">
                            <label for="admin_name">Hospital Admin Name</label>
                            <input type="text"
                                   name="admin_name"
                                   id="admin_name"
                                   value="{{ old('admin_name') }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="admin_email">Hospital Admin Email (login)</label>
                            <input type="email"
                                   name="admin_email"
                                   id="admin_email"
                                   value="{{ old('admin_email') }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="admin_password">Temporary Password</label>
                            <input type="password"
                                   name="admin_password"
                                   id="admin_password"
                                   class="form-control"
                                   required>
                            <small class="form-text text-muted">
                                Share this with the hospital admin – they can change it later after login.
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="admin_password_confirmation">Confirm Password</label>
                            <input type="password"
                                   name="admin_password_confirmation"
                                   id="admin_password_confirmation"
                                   class="form-control"
                                   required>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="row">
            <div class="col-12 text-right">
                <button type="submit" class="btn btn-primary">
                    Create Client & Admin User
                </button>
            </div>
        </div>

    </form>
</div>
@endsection
