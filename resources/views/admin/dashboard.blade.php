@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_header', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Small boxes (Stat box) -->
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
                    <h3>{{ $totalDoctors ?? 0 }}</h3>
                    <p>Total Doctors</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-md"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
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
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>Rs {{ number_format($totalRevenue ?? 0, 0) }}</h3>
                    <p>Total Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-rupee-sign"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Today stats + Lab tests -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $todayPatients ?? 0 }}</h3>
                    <p>Today's Patients</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $todayAppointments ?? 0 }}</h3>
                    <p>Today's Appointments</p>
                </div>
                <div class="icon">
                    <i class="fas fa-notes-medical"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-teal">
                <div class="inner">
                    <h3>Rs {{ number_format($todayRevenue ?? 0, 0) }}</h3>
                    <p>Today's Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-cash-register"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-dark">
                <div class="inner">
                    <h3>{{ $labTestsCount ?? 0 }}</h3>
                    <p>Total Lab Tests</p>
                </div>
                <div class="icon">
                    <i class="fas fa-vials"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bills table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Bills</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Bill No</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Amount (Rs)</th>
                                <th>Billing Date</th>
                                <th>Payment Mode</th>
                                <th>Section</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBills as $bill)
                                <tr>
                                    <td>{{ $bill->bill_no }}</td>
                                    <td>{{ $bill->patient_name }}</td>
                                    <td>{{ $bill->doctor_name }}</td>
                                    <td>{{ number_format($bill->final_amount, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bill->billing_date)->format('d-M-Y') }}</td>
                                    <td>{{ $bill->payment_mode }}</td>
                                    <td>{{ $bill->section }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No bills found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> <!-- /.card-body -->
            </div> <!-- /.card -->
        </div>
    </div>
</div>
@endsection
