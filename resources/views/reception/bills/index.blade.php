@extends('layouts.receptionlte')


@section('title', 'Bills History')

@section('content')
<div class="mx-auto max-w-7xl">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800">🧾 Bills History</h1>
        <div class="space-x-2">
            <a href="{{ route('reception.bills.create') }}"
               class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                + Generate Bill
            </a>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-800 px-3 py-2 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filters --}}
    <form method="GET" class="mb-4 bg-white border rounded-lg p-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-600">Bill No</label>
                <input type="text" name="bill_no" value="{{ request('bill_no') }}"
                       class="w-full mt-1 border rounded px-2 py-1.5 text-sm" placeholder="BILL-...">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600">Patient</label>
                <select name="patient_id" class="w-full mt-1 border rounded px-2 py-1.5 text-sm">
                    <option value="">All</option>
                    @foreach($patients as $p)
                        <option value="{{ $p->patient_id }}" {{ request('patient_id') == $p->patient_id ? 'selected' : '' }}>
                            {{ $p->patient_id }} — {{ $p->first_name }} {{ $p->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600">Patient Name</label>
                <input type="text" name="patient_name" value="{{ request('patient_name') }}"
                       class="w-full mt-1 border rounded px-2 py-1.5 text-sm" placeholder="Search name">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600">Doctor</label>
                <select name="doctor_id" class="w-full mt-1 border rounded px-2 py-1.5 text-sm">
                    <option value="">All</option>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ request('doctor_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600">Section</label>
                <select name="section" class="w-full mt-1 border rounded px-2 py-1.5 text-sm">
                    <option value="">All</option>
                    <option value="OPD" {{ request('section')=='OPD' ? 'selected' : '' }}>OPD</option>
                    <option value="Emergency" {{ request('section')=='Emergency' ? 'selected' : '' }}>Emergency</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600">Payment</label>
                <select name="payment_mode" class="w-full mt-1 border rounded px-2 py-1.5 text-sm">
                    <option value="">All</option>
                    <option value="Cash" {{ request('payment_mode')=='Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="Online" {{ request('payment_mode')=='Online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mt-3">
            <div>
                <label class="block text-xs font-semibold text-gray-600">From</label>
                <input type="date" name="from" value="{{ request('from') }}"
                       class="w-full mt-1 border rounded px-2 py-1.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600">To</label>
                <input type="date" name="to" value="{{ request('to') }}"
                       class="w-full mt-1 border rounded px-2 py-1.5 text-sm">
            </div>

            <div class="flex items-end gap-2">
                <button class="px-3 py-2 bg-gray-800 text-white text-sm rounded hover:bg-black">Filter</button>
                <a href="{{ route('reception.bills.index') }}"
                   class="px-3 py-2 bg-gray-200 text-gray-800 text-sm rounded hover:bg-gray-300">Reset</a>
            </div>
        </div>
    </form>

    {{-- Totals --}}
    <div class="mb-3 flex flex-wrap items-center gap-3">
        <span class="inline-flex items-center rounded bg-blue-50 text-blue-700 px-3 py-1 text-sm font-medium">
            Total Rows: {{ number_format($totalRows) }}
        </span>
        <span class="inline-flex items-center rounded bg-green-50 text-green-700 px-3 py-1 text-sm font-medium">
            Sum (Final): ₹{{ number_format($totalFinal, 2) }}
        </span>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto bg-white border rounded-lg">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-3 py-2 text-left">Bill No</th>
                    <th class="px-3 py-2 text-left">Billed At</th>
                    <th class="px-3 py-2 text-left">Patient</th>
                    <th class="px-3 py-2 text-left">Doctor</th>
                    <th class="px-3 py-2 text-left">Section</th>
                    <th class="px-3 py-2 text-left">Payment</th>
                    <th class="px-3 py-2 text-right">Total</th>
                    <th class="px-3 py-2 text-right">Disc %</th>
                    <th class="px-3 py-2 text-right">Final</th>
                    <th class="px-3 py-2 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($bills as $bill)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 font-medium text-gray-800">{{ $bill->bill_no }}</td>
                        <td class="px-3 py-2 text-gray-700">
                            @php
                                $dt = $bill->billing_date ? \Carbon\Carbon::parse($bill->billing_date) : null;
                            @endphp
                            {{ $dt ? $dt->format('Y-m-d H:i') : '-' }}
                        </td>
                        <td class="px-3 py-2">
                            <div class="text-gray-900">{{ $bill->patient_name }}</div>
                            <div class="text-xs text-gray-500">{{ $bill->patient_id }}</div>
                        </td>
                        <td class="px-3 py-2 text-gray-700">{{ $bill->doctor_name ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $bill->section }}</td>
                        <td class="px-3 py-2">{{ $bill->payment_mode }}</td>
                        <td class="px-3 py-2 text-right">₹{{ number_format($bill->total_amount, 2) }}</td>
                        <td class="px-3 py-2 text-right">{{ rtrim(rtrim(number_format($bill->discount,2), '0'), '.') }}</td>
                        <td class="px-3 py-2 text-right font-semibold text-gray-900">₹{{ number_format($bill->final_amount, 2) }}</td>
                        <td class="px-3 py-2 text-center">
                            <a href="{{ route('reception.bills.show', $bill) }}"
                               class="px-2 py-1 rounded bg-blue-600 text-white text-xs hover:bg-blue-700">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-3 py-6 text-center text-gray-500">No bills found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $bills->links() }}
    </div>
</div>
@endsection
