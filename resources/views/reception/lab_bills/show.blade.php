@extends('layouts.receptionlte')


@section('title', 'Lab Bill Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-9 col-md-10">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Lab Bill #{{ $bill->bill_no }}</h5>

                    <a href="{{ route('reception.lab-bills.index') }}" class="btn btn-sm btn-outline-secondary">
                        Back to Lab Bills
                    </a>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-primary">Patient Details</h6>
                            <p class="mb-1"><strong>Name:</strong> {{ $bill->patient_name ?? '-' }}</p>
                            {{-- If you want to show the patient code, you can later join with patients table --}}
                            <p class="mb-1">
                                <strong>Bill Date:</strong>
                                {{ optional($bill->created_at)->format('d M Y, h:i A') }}
                            </p>
                            <p class="mb-1">
                                <strong>Status:</strong>
                                <span class="badge badge-{{ $bill->status === 'Generated' ? 'success' : 'secondary' }}">
                                    {{ $bill->status }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6 text-md-right">
                            <h6 class="font-weight-bold text-primary">Payment Details</h6>
                            <p class="mb-1"><strong>Payment Mode:</strong> {{ $bill->payment_mode ?? '-' }}</p>
                            <p class="mb-1">
                                <strong>Generated At:</strong>
                                {{ optional($bill->created_at)->format('d-m-Y H:i') }}
                            </p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-primary mb-2">Tests</h6>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 50px;" class="text-center">#</th>
                                    <th>Test Name</th>
                                    <th style="width: 140px;">Test Code</th>
                                    <th style="width: 120px;" class="text-right">Price (Rs)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tests as $index => $test)
                                    <tr>
                                        <td class="text-center align-middle">{{ $index + 1 }}</td>
                                        <td class="align-middle">{{ $test['name'] ?? '-' }}</td>
                                        <td class="align-middle">{{ $test['code'] ?? '-' }}</td>
                                        <td class="align-middle text-right">
                                            {{ isset($test['price']) ? number_format($test['price'], 2) : '0.00' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            No tests found for this bill.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end mt-3">
                        <div class="col-md-5">
                            <table class="table table-sm">
                                <tr>
                                    <th>Total Amount</th>
                                    <td class="text-right">
                                        {{ number_format($bill->total_amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    <td class="text-right">
                                        {{ number_format($bill->discount_amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Final Amount</th>
                                    <td class="text-right font-weight-bold">
                                        {{ number_format($bill->final_amount, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($bill->notes)
                        <div class="mt-3">
                            <h6 class="font-weight-bold text-primary mb-1">Remarks</h6>
                            <p class="mb-0">{{ $bill->notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="card-footer text-right">
                    {{-- Placeholder for future: Print / PDF etc. --}}
                    <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                        Print
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
