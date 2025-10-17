@extends('layouts.app')

@section('title', 'Reception Dashboard')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-semibold mb-4">Reception Dashboard</h2>
    <p class="text-gray-700 mb-6">Welcome, {{ Auth::user()->name }}!</p>

    {{-- 🔹 Main Navigation --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('reception.patients.index') }}" class="block p-6 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600">🩺 Manage Patients</a>
        <a href="{{ route('reception.appointments.index') }}" class="block p-6 bg-green-500 text-white rounded-lg shadow hover:bg-green-600">📅 Manage Appointments</a>
        <a href="{{ route('reception.bills.create') }}" class="block p-6 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600">💰 Generate Bills</a>
    </div>

    {{-- 🔹 Summary Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="p-4 bg-indigo-100 border-l-4 border-indigo-500 rounded"><h4 class="font-semibold text-indigo-800">Today's Patients</h4><p class="text-xl font-bold mt-1">{{ $todayPatients }}</p></div>
        <div class="p-4 bg-green-100 border-l-4 border-green-500 rounded"><h4 class="font-semibold text-green-800">Today's Appointments</h4><p class="text-xl font-bold mt-1">{{ $todayAppointments }}</p></div>
        <div class="p-4 bg-yellow-100 border-l-4 border-yellow-500 rounded"><h4 class="font-semibold text-yellow-800">Today's Revenue (Rs)</h4><p class="text-xl font-bold mt-1">Rs {{ number_format($todayRevenue,2) }}</p></div>
    </div>

    {{-- 🔹 Total Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="p-4 bg-blue-100 border-l-4 border-blue-500 rounded"><h4 class="font-semibold text-blue-800">Total Patients</h4><p class="text-xl font-bold mt-1">{{ $totalPatients }}</p></div>
        <div class="p-4 bg-green-100 border-l-4 border-green-500 rounded"><h4 class="font-semibold text-green-800">Total Appointments</h4><p class="text-xl font-bold mt-1">{{ $totalAppointments }}</p></div>
        <div class="p-4 bg-yellow-100 border-l-4 border-yellow-500 rounded"><h4 class="font-semibold text-yellow-800">Total Bills</h4><p class="text-xl font-bold mt-1">{{ $totalBills }}</p></div>
    </div>

    {{-- 🔹 Smaller Charts --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white border rounded-lg shadow p-3">
            <h3 class="text-sm font-semibold mb-2 text-gray-700">Patients (7 Days)</h3>
            <div class="relative" style="height:180px; width:100%;">
                <canvas id="patientsChart"></canvas>
            </div>
        </div>

        <div class="bg-white border rounded-lg shadow p-3">
            <h3 class="text-sm font-semibold mb-2 text-gray-700">Revenue (7 Days)</h3>
            <div class="relative" style="height:180px; width:100%;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="bg-white border rounded-lg shadow p-3">
            <h3 class="text-sm font-semibold mb-2 text-gray-700">OPD vs Emergency</h3>
            <div class="relative" style="height:180px; width:100%;">
                <canvas id="opdPieChart"></canvas>
            </div>
        </div>
    </div>

    {{-- 🔹 Revenue Analytics --}}
    <div class="bg-gray-50 border rounded-lg p-6 shadow mb-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-800">Revenue Analytics</h3>
        <form method="GET" class="flex flex-wrap items-center gap-3 mb-4">
            <label for="filter" class="text-gray-700">View by:</label>
            <select name="filter" id="filter" class="border-gray-300 rounded p-2" onchange="this.form.submit()">
                <option value="daily" {{ $filter==='daily'?'selected':'' }}>Daily</option>
                <option value="monthly" {{ $filter==='monthly'?'selected':'' }}>Monthly</option>
                <option value="yearly" {{ $filter==='yearly'?'selected':'' }}>Yearly</option>
            </select>
        </form>
        <div class="bg-white p-4 rounded shadow">
            <div class="relative" style="height:250px; width:100%;">
                <canvas id="filterRevenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const patientCtx = document.getElementById('patientsChart');
new Chart(patientCtx, {
    type: 'line',
    data: {
        labels: @json($patientsChart['labels']),
        datasets: [{
            label: 'Patients',
            data: @json($patientsChart['data']),
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.1)',
            borderWidth: 2,
            tension: 0.3,
            fill: true
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, layout: { padding: 5 } }
});

const revenueCtx = document.getElementById('revenueChart');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: @json($revenueChart['labels']),
        datasets: [{
            label: 'Revenue (Rs)',
            data: @json($revenueChart['data']),
            backgroundColor: 'rgba(234,179,8,0.6)',
            borderColor: '#eab308',
            borderWidth: 1
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, layout: { padding: 5 } }
});

// Pie Chart (OPD vs Emergency)
const pieCtx = document.getElementById('opdPieChart');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['OPD', 'Emergency'],
        datasets: [{
            data: [{{ $opdCount }}, {{ $emergencyCount }}],
            backgroundColor: ['#3b82f6', '#ef4444']
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, layout: { padding: 5 } }
});

// Filter-based Revenue
const filterCtx = document.getElementById('filterRevenueChart');
new Chart(filterCtx, {
    type: 'line',
    data: {
        labels: @json($revenues->keys()->map(fn($p) => $p)),
        datasets: [{
            label: 'Revenue',
            data: @json($revenues->values()),
            borderColor: '#10b981',
            backgroundColor: 'rgba(16,185,129,0.1)',
            borderWidth: 2,
            fill: true
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, layout: { padding: 5 } }
});
</script>
@endsection
