@extends('layouts.receptionlte')


@section('title', 'Lab Bills')

@section('content')
    <div class="container mx-auto px-4 py-6">
        {{-- Flash messages --}}
        @if (session('success'))
            <div class="mb-4 alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header + Create button --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Lab Bills</h2>
            <a href="{{ route('reception.lab-bills.create') }}" class="btn btn-primary btn-sm">
                + Create Lab Bill
            </a>
        </div>

        {{-- (Optional) Filters --}}
        <form method="GET" action="{{ route('reception.lab-bills.index') }}" class="card mb-3 p-3">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <label class="form-label">Bill No</label>
                    <input type="text"
                           name="bill_no"
                           class="form-control"
                           value="{{ request('bill_no') }}"
                           placeholder="Search by Bill No">
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label">Patient Name</label>
                    <input type="text"
                           name="patient_name"
                           class="form-control"
                           value="{{ request('patient_name') }}"
                           placeholder="Search by Patient Name">
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label">From Date</label>
                    <input type="date"
                           name="date_from"
                           class="form-control"
                           value="{{ request('date_from') }}">
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label">To Date</label>
                    <input type="date"
                           name="date_to"
                           class="form-control"
                           value="{{ request('date_to') }}">
                </div>
            </div>

            <div class="mt-2 d-flex justify-content-end">
                <button type="submit" class="btn btn-sm btn-secondary me-2">
                    Filter
                </button>
                <a href="{{ route('reception.lab-bills.index') }}" class="btn btn-sm btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>

        {{-- Table --}}
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Bill No</th>
                            <th>Patient Name</th>
                            <th>Billing Date</th>
                            <th>Final Amount</th>
                            <th>Payment Mode</th>
                            <th style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($labBills as $index => $bill)
                            <tr>
                                <td>{{ $labBills->firstItem() + $index }}</td>
                                <td>{{ $bill->bill_no }}</td>
                                <td>{{ $bill->patient_name }}</td>
                                <td>{{ \Carbon\Carbon::parse($bill->billing_date)->format('d M Y') }}</td>
                                <td>{{ number_format($bill->final_amount, 2) }}</td>
                                <td>{{ $bill->payment_mode }}</td>
                                <td>
                                    <a href="{{ route('reception.lab-bills.show', $bill->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    No lab bills found. Click "Create Lab Bill" to add one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($labBills->hasPages())
                <div class="card-footer">
                    {{ $labBills->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
