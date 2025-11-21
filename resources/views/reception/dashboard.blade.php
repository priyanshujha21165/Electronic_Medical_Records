@extends('layouts.admin')

@section('title', 'Reception Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4">

    {{-- Header + Quick actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">
                Reception Dashboard
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Quick overview of patients, appointments and billing.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('reception.patients.create') }}"
               class="inline-flex items-center px-3 py-2 rounded-md bg-blue-600 text-white text-xs font-medium shadow hover:bg-blue-700">
                + New Patient
            </a>
            <a href="{{ route('reception.appointments.create') }}"
               class="inline-flex items-center px-3 py-2 rounded-md bg-emerald-600 text-white text-xs font-medium shadow hover:bg-emerald-700">
                + New Appointment
            </a>
            <a href="{{ route('reception.bills.create') }}"
               class="inline-flex items-center px-3 py-2 rounded-md bg-indigo-600 text-white text-xs font-medium shadow hover:bg-indigo-700">
                + New Bill
            </a>
            @if(Route::has('reception.lab-bills.create'))
                <a href="{{ route('reception.lab-bills.create') }}"
                   class="inline-flex items-center px-3 py-2 rounded-md bg-teal-600 text-white text-xs font-medium shadow hover:bg-teal-700">
                    + New Lab Bill
                </a>
            @endif
        </div>
    </div>

    {{-- Top stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                Total Patients
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-800">
                {{ $totalPatients ?? 0 }}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                Total Appointments
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-800">
                {{ $totalAppointments ?? 0 }}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                Total Revenue
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-800">
                Rs {{ number_format($totalRevenue ?? 0, 0) }}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                Today (Patients / Appts / Revenue)
            </div>
            <div class="mt-2 text-sm text-gray-800 space-y-1">
                <div>Patients: <span class="font-semibold">{{ $todayPatients ?? 0 }}</span></div>
                <div>Appointments: <span class="font-semibold">{{ $todayAppointments ?? 0 }}</span></div>
                <div>Revenue: <span class="font-semibold">Rs {{ number_format($todayRevenue ?? 0, 0) }}</span></div>
            </div>
        </div>
    </div>

    {{-- Middle section: Today's appointments + Recent bills --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        {{-- Today's Appointments --}}
        <div class="bg-white rounded-lg shadow">
            <div class="px-4 py-3 border-b flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-800">
                    Today's Appointments
                </h2>
                <a href="{{ route('reception.appointments.index') }}"
                   class="text-xs text-blue-600 hover:underline">
                    View all
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Patient</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Doctor</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Time</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($todayAppointmentsList ?? [] as $appointment)
                            <tr>
                                <td class="px-3 py-2 text-gray-800">
                                    {{ $appointment->patient->full_name ?? $appointment->patient_name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 text-gray-800">
                                    {{ $appointment->doctor->name ?? $appointment->doctor_name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 text-gray-700">
                                    {{ optional($appointment->scheduled_at)->format('h:i A') }}
                                </td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold
                                        @if(($appointment->status ?? '') === 'CONFIRMED') bg-green-100 text-green-700
                                        @elseif(($appointment->status ?? '') === 'CANCELLED') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ ucfirst(strtolower($appointment->status ?? 'PENDING')) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-gray-500 text-xs">
                                    No appointments scheduled for today.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Bills --}}
        <div class="bg-white rounded-lg shadow">
            <div class="px-4 py-3 border-b flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-800">
                    Recent Bills
                </h2>
                <a href="{{ route('reception.bills.index') }}"
                   class="text-xs text-blue-600 hover:underline">
                    View all
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Bill No</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Patient</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Amount</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentBills ?? [] as $bill)
                            <tr>
                                <td class="px-3 py-2 text-gray-800">
                                    {{ $bill->bill_no ?? '-' }}
                                </td>
                                <td class="px-3 py-2 text-gray-800">
                                    {{ $bill->patient_name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 text-gray-800">
                                    Rs {{ number_format($bill->final_amount ?? 0, 2) }}
                                </td>
                                <td class="px-3 py-2 text-gray-700">
                                    {{ \Carbon\Carbon::parse($bill->billing_date ?? $bill->created_at)->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-gray-500 text-xs">
                                    No recent bills found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Patients --}}
    <div class="bg-white rounded-lg shadow">
        <div class="px-4 py-3 border-b flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-800">
                Recently Registered Patients
            </h2>
            <a href="{{ route('reception.patients.index') }}"
               class="text-xs text-blue-600 hover:underline">
                View all
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Patient ID</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Contact</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Registered On</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentPatients ?? [] as $patient)
                        <tr>
                            <td class="px-3 py-2 text-gray-800">
                                {{ $patient->patient_id ?? $patient->id }}
                            </td>
                            <td class="px-3 py-2 text-gray-800">
                                {{ $patient->full_name ?? ($patient->first_name . ' ' . $patient->last_name) }}
                            </td>
                            <td class="px-3 py-2 text-gray-700">
                                {{ $patient->contact_number ?? '-' }}
                            </td>
                            <td class="px-3 py-2 text-gray-700">
                                {{ optional($patient->created_at)->format('d M Y, h:i A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3 py-4 text-center text-gray-500 text-xs">
                                No recent patients found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
