@extends('layouts.receptionlte')

@section('title', 'Generate Bill')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-bold text-blue-700 mb-4 text-center">🧾 Generate Bill</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
            <ul class="text-sm">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('reception.bills.store') }}" class="space-y-4">
        @csrf

        {{-- Select Patient --}}
        <div>
            <label class="font-semibold text-sm">Select Patient</label>
            <select name="patient_id" class="w-full border-gray-300 rounded-md p-2">
                <option value="">-- Choose Patient --</option>
                @foreach($patients as $p)
                    <option value="{{ $p->patient_id }}">{{ $p->patient_id }} — {{ $p->first_name }} {{ $p->last_name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Select Doctor --}}
        <div>
            <label class="font-semibold text-sm">Consulted Doctor</label>
            <select name="doctor_id" class="w-full border-gray-300 rounded-md p-2">
                <option value="">-- Choose Doctor --</option>
                @foreach($doctors as $d)
                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="font-semibold text-sm">Section</label>
                <select name="section" class="w-full border-gray-300 rounded-md p-2">
                    <option value="OPD">OPD</option>
                    <option value="Emergency">Emergency</option>
                </select>
            </div>
            <div>
                <label class="font-semibold text-sm">Payment Mode</label>
                <select name="payment_mode" class="w-full border-gray-300 rounded-md p-2">
                    <option value="Cash">Cash</option>
                    <option value="Online">Online</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="font-semibold text-sm">Total Amount (Rs)</label>
                <input type="number" step="0.01" id="total_amount" name="total_amount" class="w-full border-gray-300 rounded-md p-2">
            </div>
            <div>
                <label class="font-semibold text-sm">Discount (%)</label>
                <input type="number" step="0.01" id="discount" name="discount" value="0" class="w-full border-gray-300 rounded-md p-2">
            </div>
        </div>

        <div>
            <label class="font-semibold text-sm">Final Amount (Rs)</label>
            <input type="text" id="final_amount" readonly class="w-full border-gray-300 bg-gray-100 rounded-md p-2">
        </div>

        <div class="text-center">
            <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700">💾 Generate Bill</button>
        </div>
    </form>
</div>

{{-- Auto Calculation Script --}}
<script>
    const total = document.getElementById('total_amount');
    const discount = document.getElementById('discount');
    const final = document.getElementById('final_amount');

    function calc() {
        const t = parseFloat(total.value) || 0;
        const d = parseFloat(discount.value) || 0;
        final.value = (t - (t * d / 100)).toFixed(2);
    }

    total.addEventListener('input', calc);
    discount.addEventListener('input', calc);
</script>
@endsection
