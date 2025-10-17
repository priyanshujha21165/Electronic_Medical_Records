@extends('layouts.app')

@section('title', 'Add Doctor')

@section('content')
<div class="container">
    <h2 class="mb-4">Add New Doctor</h2>

    <form action="{{ route('admin.doctors.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Specialization</label>
            <input type="text" name="specialization" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save Doctor</button>
        <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
