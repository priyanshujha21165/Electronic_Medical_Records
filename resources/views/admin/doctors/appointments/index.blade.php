@extends('layouts.admin')
@section('title','My Appointments')
@section('page_header','My Appointments')
@section('content')
<div class="p-4">
<table class="table w-full">
<thead><tr><th>When</th><th>Patient</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@foreach($list as $a)
<tr>
<td>{{ $a->scheduled_at->format('Y-m-d H:i') }}</td>
<td>{{ $a->patient->first_name }} {{ $a->patient->last_name }}</td>
<td>{{ $a->status }}</td>
<td class="space-x-2">
    <a class="underline" href="{{ route('doctor.prescriptions.create',$a) }}">Write Rx</a>
    @if($a->status!=='Completed')
    <form method="POST" action="{{ route('doctor.appointments.complete',$a) }}" class="inline">
        @csrf <button class="underline">Mark Completed</button>
    </form>
    @endif
</td>
</tr>
@endforeach
</tbody>
</table>
{{ $list->links() }}
    </div>
@endsection
