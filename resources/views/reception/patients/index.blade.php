@extends('layouts.receptionlte')


@section('title', 'All Patients')

@section('content')
<div class="container mx-auto mt-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-blue-700">👥 Registered Patients</h2>

            {{-- ✅ Add "Register New Patient" button --}}
            <a href="{{ route('reception.patients.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-blue-700 transition">
                ➕ Register New Patient
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($patients->isEmpty())
            <p class="text-center text-gray-500">No patients registered yet.</p>
        @else
        <table class="min-w-full text-sm border border-gray-300">
            <thead class="bg-blue-100">
                <tr>
                    <th class="px-4 py-2 border">Patient ID</th>
                    <th class="px-4 py-2 border">Full Name</th>
                    <th class="px-4 py-2 border">Gender</th>
                    <th class="px-4 py-2 border">Contact</th>
                    <th class="px-4 py-2 border">Registered On</th>
                    <th class="px-4 py-2 border text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border font-semibold text-blue-700">{{ $patient->patient_id }}</td>
                    <td class="px-4 py-2 border">{{ $patient->first_name }} {{ $patient->last_name }}</td>
                    <td class="px-4 py-2 border">{{ $patient->gender ?? '-' }}</td>
                    <td class="px-4 py-2 border">{{ $patient->contact ?? '-' }}</td>
                    <td class="px-4 py-2 border">{{ $patient->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-2 border text-center">
                        <a href="{{ route('reception.patients.show', $patient->patient_id) }}"
                           class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
