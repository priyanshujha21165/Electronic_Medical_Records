@extends('layouts.admin')

@section('title', 'Lab Tests')
@section('page_header', 'Lab Tests')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Lab Tests</h3>
            <a href="{{ route('admin.lab-tests.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add New Test
            </a>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Test Name</th>
                        <th>Test Code</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tests as $index => $test)
                        <tr>
                            <td>{{ $tests->firstItem() + $index }}</td>
                            <td>{{ $test->test_name }}</td>
                            <td>{{ $test->test_code ?? '-' }}</td>
                            <td>{{ number_format($test->price, 2) }}</td>
                            <td>
                                @if($test->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.lab-tests.edit', $test->id) }}"
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.lab-tests.destroy', $test->id) }}"
                                      method="POST"
                                      style="display:inline-block;"
                                      onsubmit="return confirm('Are you sure you want to delete this test?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                No lab tests found. Click "Add New Test" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tests->hasPages())
            <div class="card-footer clearfix">
                {{ $tests->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
