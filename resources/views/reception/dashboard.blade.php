
@extends('layouts.receptionlte')

@section('title', 'Reception Dashboard')

@section('content')

    {{-- Header + quick actions --}}
    <div class="row mb-3">
        <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div>
                <h1 class="h3 mb-1">Reception Dashboard</h1>
                <p class="text-muted mb-0">
                    Quick overview of patients, appointments and billing.
                </p>
            </div>

            <div class="mt-3 mt-md-0">
                <a href="{{ route('reception.patients.create') }}" class="btn btn-sm btn-primary mr-1 mb-1">
                    <i class="fas fa-user-plus mr-1"></i> New Patient
                </a>
                <a href="{{ route('reception.appointments.create') }}" class="btn btn-sm btn-success mr-1 mb-1">
                    <i class="fas fa-calendar-plus mr-1"></i> New Appointment
                </a>
                <a href="{{ route('reception.bills.create') }}" class="btn btn-sm btn-info mr-1 mb-1">
                    <i class="fas fa-file-invoice-dollar mr-1"></i> New Bill
                </a>
                @if(Route::has('reception.lab-bills.create'))
                    <a href="{{ route('reception.lab-bills.create') }}" class="btn btn-sm btn-teal mb-1"
                       style="background-color:#138f8f;border-color:#138f8f;">
                        <i class="fas fa-vials mr-1"></i> New Lab Bill
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Top stats: 4 small boxes --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalPatients ?? 0 }}</h3>
                    <p>Total Patients</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-injured"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalAppointments ?? 0 }}</h3>
                    <p>Total Appointments</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rs {{ number_format($totalRevenue ?? 0, 0) }}</h3>
                    <p>Total Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-rupee-sign"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h5 class="mb-1">Today</h5>
                    <p class="mb-1">Patients: <strong>{{ $todayPatients ?? 0 }}</strong></p>
                    <p class="mb-1">Appointments: <strong>{{ $todayAppointments ?? 0 }}</strong></p>
                    <p class="mb-0">Revenue: <strong>Rs {{ number_format($todayRevenue ?? 0, 0) }}</strong></p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Middle row: Today's Appointments & Recent Bills --}}
    <div class="row">
        {{-- Today's Appointments --}}
        <div class="col-lg-6">
            <div class="card card-outline card-primary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 text-sm">Today's Appointments</h3>
                    <a href="{{ route('reception.appointments.index') }}" class="text-sm">
                        View all
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="thead-light">
                            <tr>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($todayAppointmentsList ?? [] as $appointment)
                                <tr>
                                    <td>{{ $appointment->patient->full_name ?? $appointment->patient_name ?? '-' }}</td>
                                    <td>{{ $appointment->doctor->name ?? $appointment->doctor_name ?? '-' }}</td>
                                    <td>{{ optional($appointment->scheduled_at)->format('h:i A') }}</td>
                                    <td>
                                        @php
                                            $status = strtoupper($appointment->status ?? 'PENDING');
                                        @endphp
                                        <span class="badge
                                            @if($status === 'CONFIRMED') badge-success
                                            @elseif($status === 'CANCELLED') badge-danger
                                            @else badge-secondary @endif">
                                            {{ ucfirst(strtolower($status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No appointments scheduled for today.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Bills --}}
        <div class="col-lg-6">
            <div class="card card-outline card-info">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 text-sm">Recent Bills</h3>
                    <a href="{{ route('reception.bills.index') }}" class="text-sm">
                        View all
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="thead-light">
                            <tr>
                                <th>Bill No</th>
                                <th>Patient</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($recentBills ?? [] as $bill)
                                <tr>
                                    <td>{{ $bill->bill_no ?? '-' }}</td>
                                    <td>{{ $bill->patient_name ?? '-' }}</td>
                                    <td>Rs {{ number_format($bill->final_amount ?? 0, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bill->billing_date ?? $bill->created_at)->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No recent bills found.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recently Registered Patients --}}
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-secondary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 text-sm">Recently Registered Patients</h3>
                    <a href="{{ route('reception.patients.index') }}" class="text-sm">
                        View all
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="thead-light">
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Registered On</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($recentPatients ?? [] as $patient)
                                <tr>
                                    <td>{{ $patient->patient_id ?? $patient->id }}</td>
                                    <td>{{ $patient->full_name ?? ($patient->first_name . ' ' . $patient->last_name) }}</td>
                                    <td>{{ $patient->contact_number ?? '-' }}</td>
                                    <td>{{ optional($patient->created_at)->format('d M Y, h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No recent patients found.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
