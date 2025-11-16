<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Patient;
use App\Models\LabTest;   // Admin Lab Tests model
use App\Models\LabBill;   // Lab Bills model

class LabBillController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:Receptionist|Admin|Super Admin']);
    }

    /**
     * List Lab Bills
     */
    public function index(Request $request)
    {
        $query = LabBill::query()->orderByDesc('created_at');

        if ($request->filled('bill_no')) {
            $query->where('bill_no', 'like', '%' . $request->bill_no . '%');
        }

        if ($request->filled('patient_id')) {
            // numeric FK in lab_bills
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('patient_name')) {
            $query->where('patient_name', 'like', '%' . $request->patient_name . '%');
        }

        $labBills = $query->paginate(15);

        return view('reception.lab_bills.index', compact('labBills'));
    }

    /**
     * Show Generate Lab Bill form
     */
    public function create()
    {
        // Tests created in Admin panel
        $tests = LabTest::orderBy('test_name', 'asc')->get();

        return view('reception.lab_bills.create', compact('tests'));
    }

    /**
     * Store new Lab Bill
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'      => ['required', 'string', 'max:50'], // input code like PT-0007
            'patient_name'    => ['required', 'string', 'max:255'],
            'billing_date'    => ['nullable', 'date'], // UI only (not stored in current table)
            'payment_mode'    => ['required', 'string', 'max:50'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'total_amount'    => ['required', 'numeric', 'min:0'],
            'final_amount'    => ['required', 'numeric', 'min:0'],
            'tests_json'      => ['required', 'string'],
            'notes'           => ['nullable', 'string'],
        ]);

        // ---- Resolve Patient by code like PT-0007 ----
        $code = trim($validated['patient_id']);

        $patient = Patient::query()
            ->where('patient_id', $code)
            ->orWhere('patient_id', strtoupper($code))
            ->orWhere('patient_id', strtolower($code))
            ->orWhere('patient_id', ltrim($code, '0'))
            ->orWhere('patient_id', 'PT' . ltrim($code, '0'))
            ->orWhere('patient_id', 'PT-' . ltrim($code, '0'))
            ->first();

        if (!$patient) {
            return back()
                ->withInput()
                ->withErrors(['patient_id' => 'Patient not found for Patient ID: ' . $code]);
        }

        // ---- Generate next Bill No like LB00001 ----
        $lastBill = LabBill::orderByDesc('id')->first();
        $nextNumber = $lastBill
            ? ((int) preg_replace('/\D/', '', $lastBill->bill_no) + 1)
            : 1;

        $billNo = 'LB' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        $discount = $validated['discount_amount'] ?? 0;

        $labBill = new LabBill();
        $labBill->bill_no         = $billNo;

        // ✅ store numeric patient PK, not "PT-0007" code
        $labBill->patient_id      = $patient->id;

        // Human readable name
        $labBill->patient_name    = $patient->name ?? $validated['patient_name'];

        $labBill->total_amount    = $validated['total_amount'];
        $labBill->discount_amount = $discount;
        $labBill->final_amount    = $validated['final_amount'];
        $labBill->tests_json      = $validated['tests_json'];
        $labBill->payment_mode    = $validated['payment_mode'] ?? null;
        $labBill->notes           = $validated['notes'] ?? null;

        // Existing columns
        $labBill->status       = 'Generated';
        $labBill->generated_by = Auth::id();

        $labBill->save();

        return redirect()
            ->route('reception.lab-bills.show', $labBill->id)
            ->with('success', 'Lab bill generated successfully with Bill No: ' . $billNo);
    }

    /**
     * Show single Lab Bill
     */
    public function show(LabBill $lab_bill)
    {
        $bill = $lab_bill;

        // ✅ Decode tests_json so view has $tests
        $tests = json_decode($bill->tests_json ?? '[]', true) ?? [];

        return view('reception.lab_bills.show', compact('bill', 'tests'));
    }

    /**
     * AJAX: find patient by patient_id code
     */
    public function findPatient(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $code = trim($request->get('code', ''));

        if ($code === '') {
            return response()->json([
                'success' => false,
                'message' => 'Patient ID is required.',
            ]);
        }

        $normalized = strtoupper($code);
        $numberOnly = ltrim($code, '0');

        $patient = Patient::query()
            ->where('patient_id', $code)
            ->orWhere('patient_id', $normalized)
            ->orWhere('patient_id', strtolower($code))
            ->orWhere('patient_id', $numberOnly)
            ->orWhere('patient_id', 'PT' . $numberOnly)
            ->orWhere('patient_id', 'PT-' . $numberOnly)
            ->first();

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'No patient found for ID: ' . $code,
            ]);
        }

        $name = $patient->name
            ?? ($patient->full_name ?? null)
            ?? trim(($patient->first_name ?? '') . ' ' . ($patient->last_name ?? ''));

        $age    = $patient->age ?? null;
        $gender = $patient->gender ?? null;
        $phone  = $patient->phone ?? ($patient->contact_number ?? null);

        return response()->json([
            'success' => true,
            'data' => [
                'id'     => $patient->patient_id, // code for UI
                'name'   => $name,
                'age'    => $age,
                'gender' => $gender,
                'phone'  => $phone,
            ],
        ]);
    }
}
