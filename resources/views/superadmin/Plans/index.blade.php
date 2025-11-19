@extends('layouts.superadminlte')

@section('title', 'Plans | MedicalHmr')

@section('content')
<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-sm-6">
            <h1>Subscription Plans</h1>
        </div>
        <div class="col-sm-6 text-right">
            {{-- If you later add create form --}}
            {{-- <a href="{{ route('superadmin.plans.create') }}" class="btn btn-primary btn-sm">+ New Plan</a> --}}
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Plan Name</th>
                    {{-- Optional: only show if you have such columns --}}
                    {{-- <th>Price (Monthly)</th> --}}
                    {{-- <th>Duration</th> --}}
                </tr>
                </thead>
                <tbody>
                @forelse ($plans as $plan)
                    <tr>
                        <td>{{ $plan->id }}</td>
                        <td>{{ $plan->name }}</td>

                        {{-- If you later add price/duration columns, uncomment & adjust --}}
                        {{-- <td>{{ $plan->price_monthly ?? '-' }}</td> --}}
                        {{-- <td>{{ $plan->duration_months ?? '-' }} months</td> --}}
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center p-3">
                            No plans found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
