@extends('layouts.receptionlte')


@section('title', 'Book Appointment')

@section('content')
<div class="max-w-3xl mx-auto bg-white border rounded-lg shadow p-6">
    <h2 class="text-xl font-bold text-blue-700 mb-4 text-center">🩺 Book Appointment</h2>

    <form method="POST" action="{{ route('reception.appointments.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700">Select Patient</label>
            <select name="patient_id" class="w-full border rounded p-2 text-sm mt-1">
                <option value="">-- Select --</option>
                @foreach($patients as $p)
                    <option value="{{ $p->patient_id }}">{{ $p->patient_id }} — {{ $p->first_name }} {{ $p->last_name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700">Select Doctor</label>
            <select name="doctor_id" class="w-full border rounded p-2 text-sm mt-1">
                <option value="">-- Select --</option>
                @foreach($doctors as $d)
                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700">Select Date & Time</label>
            <input type="datetime-local" name="scheduled_at"
                   class="w-full border rounded p-2 text-sm mt-1">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700">Reason / Notes</label>
            <textarea name="notes" rows="3"
                      class="w-full border rounded p-2 text-sm mt-1"
                      placeholder="Add any notes here..."></textarea>
        </div>

        <div class="text-center">
            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                Book Appointment
            </button>
            <a href="{{ route('reception.appointments.index') }}"
               class="ml-2 text-gray-600 hover:underline text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection
