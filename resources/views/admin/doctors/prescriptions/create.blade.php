@extends('layouts.admin')
@section('title', 'Prescription for ' . ($patient->first_name . ' ' . $patient->last_name))
@section('page_header', 'Prescription for ' . ($patient->first_name . ' ' . $patient->last_name))
@section('content')
<div class="p-4">
<form method="POST" action="{{ route('doctor.prescriptions.store',$appointment) }}">
@csrf
<div id="items">
    <div class="grid grid-cols-5 gap-2 mb-2">
        <input name="items[0][medicine_name]" placeholder="Medicine or brand" class="input">
        <select name="items[0][medicine_id]" class="input">
            <option value="">(link to catalog)</option>
            @foreach($medicines as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach
        </select>
        <input name="items[0][dosage]" placeholder="Dosage" class="input">
        <input name="items[0][frequency]" placeholder="1-0-1" class="input">
        <input name="items[0][duration]" placeholder="5 days" class="input">
    </div>
</div>
<textarea name="remarks" class="input w-full" placeholder="Remarks"></textarea>
<button class="btn btn-primary mt-3">Save Prescription</button>
</form>
    </div>
@endsection
