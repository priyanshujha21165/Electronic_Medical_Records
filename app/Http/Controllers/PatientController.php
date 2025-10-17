<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function __construct()
    {
        // Only authenticated Receptionist, Admin, and Super Admin can access
        $this->middleware(['auth', 'role:Receptionist|Admin|Super Admin']);
    }

    /**
     * Display a listing of patients.
     */
    public function index()
    {
        // Show latest registered patients first
        $patients = Patient::latest()->get();
        return view('reception.patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new patient.
     */
    public function create()
    {
        return view('reception.patients.create');
    }

    /**
     * Store a newly registered patient.
     */
    public function store(Request $request)
    {
        // ✅ Validate incoming form fields
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'dob'        => 'nullable|date',
            'gender'     => 'nullable|string',
            'contact'    => 'nullable|string|max:20',
            'email'      => 'nullable|email',
            'address'    => 'nullable|string|max:255',
        ]);

        // ✅ Auto-generate next patient_id (PT-0001, PT-0002, etc.)
        $latestId = Patient::max('patient_id');
        if ($latestId && preg_match('/PT-(\d+)/', $latestId, $matches)) {
            $nextNumber = (int)$matches[1] + 1;
        } else {
            $nextNumber = 1;
        }

        $newId = 'PT-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        $validated['patient_id'] = $newId;

        // ✅ Create patient record
        Patient::create($validated);

        return redirect()
            ->route('reception.patients.index')
            ->with('success', 'Patient registered successfully with ID: ' . $newId);
    }

    /**
     * Display the specified patient details.
     */
    public function show(Patient $patient)
    {
        return view('reception.patients.show', compact('patient'));
    }

    /**
     * Show the form for editing a patient (optional).
     */
    public function edit(Patient $patient)
    {
        return view('reception.patients.edit', compact('patient'));
    }

    /**
     * Update patient info (optional).
     */
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'dob'        => 'nullable|date',
            'gender'     => 'nullable|string',
            'contact'    => 'nullable|string|max:20',
            'email'      => 'nullable|email',
            'address'    => 'nullable|string|max:255',
        ]);

        $patient->update($validated);

        return redirect()
            ->route('reception.patients.index')
            ->with('success', 'Patient details updated successfully.');
    }

    /**
     * Remove a patient (optional).
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()
            ->route('reception.patients.index')
            ->with('success', 'Patient record deleted successfully.');
    }
}
