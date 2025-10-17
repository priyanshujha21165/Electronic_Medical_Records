@extends('layouts.adminlte')

@section('title', 'Admin Dashboard | MedicalHmr')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="mb-3">
        <h2 class="text-primary font-weight-bold">
            <i class="fas fa-tachometer-alt"></i> Admin Dashboard
        </h2>
        <p class="text-muted mb-0">Welcome back, {{ Auth::user()->name }} 👋</p>
    </div>

    <!-- Stat Summary -->
    <div class="row">
        <div class="col-lg-3 col-sm-6">
            <div class="info-box bg-gradient-info shadow-sm">
                <span class="info-box-icon"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Patients</span>
                    <span class="info-box-number">{{ $totalPatients }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="info-box bg-gradient-success shadow-sm">
                <span class="info-box-icon"><i class="fas fa-user-md"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Doctors</span>
                    <span class="info-box-number">{{ $totalDoctors }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="info-box bg-gradient-warning shadow-sm">
                <span class="info-box-icon"><i class="fas fa-calendar-check"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Appointments</span>
                    <span class="info-box-number">{{ $totalAppointments }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="info-box bg-gradient-danger shadow-sm">
                <span class="info-box-icon"><i class="fas fa-rupee-sign"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Revenue</span>
                    <span class="info-box-number">₹{{ number_format($totalRevenue, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Highlights -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-bolt"></i> Today’s Highlights</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped text-center m-0">
                        <thead class="bg-light">
                            <tr>
                                <th>New Patients</th>
                                <th>Appointments</th>
                                <th>Revenue Collected</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-info">{{ $todayPatients }}</span></td>
                                <td><span class="badge bg-success">{{ $todayAppointments }}</span></td>
                                <td><span class="badge bg-danger">₹{{ number_format($todayRevenue, 2) }}</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Billing History Table -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card card-outline card-success shadow">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title"><i class="fas fa-file-invoice-dollar"></i> Recent Bills History</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    @if($recentBills->isEmpty())
                        <p class="text-center text-muted py-3 mb-0">No bills generated yet.</p>
                    @else
                    <table class="table table-hover table-striped text-center align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Bill No</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Section</th>
                                <th>Payment Mode</th>
                                <th>Final Amount (₹)</th>
                                <th>Billed On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBills as $bill)
                                <tr>
                                    <td><span class="badge bg-secondary">{{ $bill->bill_no }}</span></td>
                                    <td>{{ $bill->patient_name }}</td>
                                    <td>{{ $bill->doctor_name }}</td>
                                    <td>{{ $bill->section }}</td>
                                    <td><span class="badge {{ $bill->payment_mode == 'Cash' ? 'bg-warning' : 'bg-info' }}">{{ $bill->payment_mode }}</span></td>
                                    <td class="text-success font-weight-bold">₹{{ number_format($bill->final_amount, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bill->billing_date)->format('d M Y, h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
