@extends('layouts.admin')

@section('title', 'Edit Lab Test')
@section('page_header', 'Edit Lab Test')

@section('content')
<div class="container-fluid">
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Edit Lab Test</h3>
        </div>

        <form action="{{ route('admin.lab-tests.update', $labTest->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group">
                    <label for="test_name">Test Name <span class="text-danger">*</span></label>
                    <input type="text" name="test_name" id="test_name"
                           class="form-control @error('test_name') is-invalid @enderror"
                           value="{{ old('test_name', $labTest->test_name) }}" required>
                    @error('test_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="test_code">Test Code</label>
                    <input type="text" name="test_code" id="test_code"
                           class="form-control @error('test_code') is-invalid @enderror"
                           value="{{ old('test_code', $labTest->test_code) }}">
                    @error('test_code')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                    <small class="form-text text-muted">Optional internal code (e.g., CBC, LFT).</small>
                </div>

                <div class="form-group">
                    <label for="price">Price (Rs) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0" name="price" id="price"
                           class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price', $labTest->price) }}" required>
                    @error('price')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-check">
                    <input type="checkbox" name="is_active" id="is_active"
                           class="form-check-input"
                           {{ old('is_active', $labTest->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('admin.lab-tests.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Test
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
