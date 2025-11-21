@extends('layouts.admin')

@section('title', 'New Sale | Pharmacy')
@section('page_header', 'New Sale')
@section('content')
<div class="p-4">
@if($prescription)
<p class="mb-3">Loaded prescription #{{ $prescription->id }} for patient ID {{ $prescription->patient_id }}</p>
@endif
<form method="POST" action="{{ route('pharmacy.sales.store') }}">
@csrf
<input type="number" name="patient_id" placeholder="Patient ID (optional)" class="input mb-2">
<div class="space-y-2">
    <div class="grid grid-cols-4 gap-2">
        <select name="items[0][medicine_id]" required class="input">
            <option value="">-- Select Medicine --</option>
            @foreach($medicines as $m) <option value="{{ $m->id }}">{{ $m->name }}</option> @endforeach
        </select>
        <input name="items[0][qty]" type="number" min="1" value="1" class="input" required>
        <input name="items[0][unit_price]" type="number" step="0.01" class="input" required placeholder="Unit Price">
        <input name="discount" type="number" step="0.01" placeholder="Discount overall" class="input">
    </div>
</div>
<button class="btn btn-primary mt-3">Checkout</button>
</form>
    </div>
@endsection
