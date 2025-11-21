@extends('layouts.receptionlte')


@section('title', 'Appointment Schedule')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800">📅 Appointment Schedule</h1>
        <a href="{{ route('reception.appointments.create') }}"
           class="bg-blue-600 text-white px-3 py-2 rounded-md text-sm hover:bg-blue-700">
           + New Appointment
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-2 rounded bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" class="mb-4">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search by Name, Contact, or Patient ID"
               class="w-full border border-gray-300 rounded-md p-2 text-sm focus:ring-2 focus:ring-blue-400">
    </form>

    <div class="overflow-x-auto bg-white rounded-lg border">
        <table class="min-w-full text-sm">
            <thead class="bg-blue-50 text-gray-800 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-3 py-2 text-left">Patient ID</th>
                    <th class="px-3 py-2 text-left">Patient Name</th>
                    <th class="px-3 py-2 text-left">Doctor</th>
                    <th class="px-3 py-2 text-left">Date & Time</th>
                    <th class="px-3 py-2 text-left">Status</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($appointments as $appointment)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-gray-800">
                        {{ $appointment->patient->patient_id ?? '-' }}
                    </td>
                    <td class="px-3 py-2">{{ $appointment->patient->first_name ?? '' }} {{ $appointment->patient->last_name ?? '' }}</td>
                    <td class="px-3 py-2">{{ $appointment->doctor->name ?? '-' }}</td>
                    <td class="px-3 py-2">
                        {{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('d M Y, h:i A') }}
                    </td>
                    <td class="px-3 py-2">
                        <span class="@if($appointment->status == 'Completed') text-green-600 @elseif($appointment->status == 'Canceled') text-red-600 @else text-blue-600 @endif font-medium">
                            {{ $appointment->status }}
                        </span>
                    </td>
                    <td class="px-3 py-2 text-center">
                        <a href="{{ route('reception.appointments.edit', $appointment) }}"
                           class="text-blue-600 hover:underline text-xs">Edit</a> |
                        <form action="{{ route('reception.appointments.destroy', $appointment) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs"
                                    onclick="return confirm('Cancel this appointment?')">Cancel</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">No appointments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $appointments->links() }}
    </div>
</div>
@endsection
