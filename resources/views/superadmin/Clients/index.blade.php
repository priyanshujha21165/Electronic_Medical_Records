@extends('layouts.superadminlte')

@section('title', 'Clients | MedicalHmr')

@section('content')
<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-sm-6">
            <h1>Clients (Hospitals)</h1>
        </div>
        <div class="col-sm-6 text-right">
            <a href="{{ route('superadmin.clients.create') }}" class="btn btn-primary btn-sm">
                + New Client
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Hospital</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($clients as $client)
                    <tr>
                        <td>{{ $client->id }}</td>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone }}</td>
                        <td>
                            <span class="badge badge-{{ $client->status === 'ACTIVE' ? 'success' : 'secondary' }}">
                                {{ $client->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('superadmin.clients.edit', $client) }}"
                               class="btn btn-sm btn-info">Edit</a>

                            @if($client->status === 'ACTIVE')
                                <form action="{{ route('superadmin.clients.deactivate', $client) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-warning">Deactivate</button>
                                </form>
                            @else
                                <form action="{{ route('superadmin.clients.reactivate', $client) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Reactivate</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-3">No clients yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $clients->links() }}
        </div>
    </div>
</div>
@endsection
