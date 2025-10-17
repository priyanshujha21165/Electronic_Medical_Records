<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Support\Str;

class BillController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:Receptionist|Admin|Super Admin']);
    }

    // ✅ NEW: Bills List + Filters
    public function index(Request $request)
    {
        $query = Bill::query();

        // Filters (all optional)
        $query->when($request->filled('bill_no'), fn($q) =>
            $q->where('bill_no', 'like', '%'.$request->bill_no.'%')
        );

        $query->when($request->filled('patient_id'), fn($q) =>
            $q->where('patient_id', $request->patient_id)
        );

        $query->when($request->filled('patient_name'), fn($q) =>
            $q->where('patient_name', 'like', '%'.$request->patient_name.'%')
        );

        $query->when($request->filled('doctor_id'), fn($q) =>
            $q->where('doctor_id', $request->doctor_id)
        );

        $query->when($request->filled('section'), fn($q) =>
            $q->where('section', $request->section)
        );

        $query->when($request->filled('payment_mode'), fn($q) =>
            $q->where('payment_mode', $request->payment_mode)
        );

        // Date Range (works if billing_date is date or datetime)
        if ($request->filled('from') || $request->filled('to')) {
            $from = $request->date('from')?->startOfDay();
            $to   = $request->date('to')?->endOfDay();
            if ($from && $to) {
                $query->whereBetween('billing_date', [$from, $to]);
            } elseif ($from) {
                $query->where('billing_date', '>=', $from);
            } elseif ($to) {
                $query->where('billing_date', '<=', $to);
            }
        }

        // Sort newest first
        $query->orderByDesc('billing_date')->orderByDesc('created_at');

        // Totals on filtered set
        $totalFinal = (clone $query)->sum('final_amount');
        $totalRows  = (clone $query)->count();

        // Paginate (keeps filters in query string)
        $bills = $query->paginate(15)->withQueryString();

        // For filter dropdowns
        $patients = Patient::orderBy('first_name')
            ->get(['patient_id', 'first_name', 'last_name']);
        $doctors = Doctor::orderBy('name')->get(['id', 'name']);

        return view('reception.bills.index', compact(
            'bills', 'patients', 'doctors', 'totalFinal', 'totalRows'
        ));
    }

    // (your existing methods)
    public function create()
    {
        $patients = Patient::orderBy('first_name')->get(['patient_id', 'first_name', 'last_name']);
        $doctors = Doctor::orderBy('name')->get(['id', 'name']);
        return view('reception.bills.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'    => 'required|exists:patients,patient_id',
            'doctor_id'     => 'required|exists:doctors,id',
            'total_amount'  => 'required|numeric|min:0',
            'discount'      => 'nullable|numeric|min:0|max:100',
            'payment_mode'  => 'required|in:Cash,Online',
            'section'       => 'required|in:OPD,Emergency',
        ]);

        $patient = \App\Models\Patient::where('patient_id', $validated['patient_id'])->first();
        $doctor  = \App\Models\Doctor::find($validated['doctor_id']);

        $discount = $validated['discount'] ?? 0;
        $finalAmount = $validated['total_amount'] - ($validated['total_amount'] * $discount / 100);

        $billNo = 'BILL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        Bill::create([
            'bill_no'       => $billNo,
            'patient_id'    => $patient->patient_id,
            'patient_name'  => trim($patient->first_name.' '.$patient->last_name),
            'doctor_id'     => $doctor->id,
            'doctor_name'   => $doctor->name,
            'total_amount'  => $validated['total_amount'],
            'discount'      => $discount,
            'final_amount'  => $finalAmount,
            'payment_mode'  => $validated['payment_mode'],
            'section'       => $validated['section'],
            'billing_date'  => now(),
        ]);

        return redirect()->route('reception.bills.index')
            ->with('success', 'Bill generated successfully!');
    }

    public function show(Bill $bill)
    {
        return view('reception.bills.show', compact('bill'));
    }
}
