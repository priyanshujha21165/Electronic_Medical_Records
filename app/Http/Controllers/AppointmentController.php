<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:Receptionist|Admin|Super Admin']);
    }

    // 📅 Show list of appointments
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor'])
            ->orderByDesc('scheduled_at');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->whereHas('patient', function($q) use ($term) {
                $q->where('first_name', 'like', "%$term%")
                  ->orWhere('last_name', 'like', "%$term%")
                  ->orWhere('patient_id', 'like', "%$term%");
            });
        }

        $appointments = $query->paginate(10)->withQueryString();

        return view('reception.appointments.index', compact('appointments'));
    }

    // 🆕 Create form
    public function create()
    {
        $patients = Patient::orderBy('first_name')->get(['patient_id','first_name','last_name']);
        $doctors  = Doctor::orderBy('name')->get(['id','name']);
        return view('reception.appointments.create', compact('patients', 'doctors'));
    }

    // 💾 Store appointment
   public function store(Request $request)
{
    $validated = $request->validate([
        'patient_id'   => 'required|exists:patients,patient_id',
        'doctor_id'    => 'required|exists:doctors,id',
        'scheduled_at' => 'required|date',
        'status'       => 'nullable|string|in:Scheduled,Completed,Canceled',
        'notes'        => 'nullable|string|max:500',
    ]);

    // Fetch using patient_id (string key)
    $patient = \App\Models\Patient::where('patient_id', $validated['patient_id'])->first();
    $doctor  = \App\Models\Doctor::find($validated['doctor_id']);

    // ✅ If your appointments table uses string patient_id column (not numeric)
    Appointment::create([
        'patient_id'   => $patient->patient_id,  // <-- use patient_id not id
        'doctor_id'    => $doctor->id,
        'scheduled_at' => \Carbon\Carbon::parse($validated['scheduled_at']),
        'status'       => $validated['status'] ?? 'Scheduled',
        'notes'        => $validated['notes'] ?? null,
    ]);

    return redirect()->route('reception.appointments.index')
                     ->with('success', 'Appointment booked successfully!');
}


    // ✏️ Edit existing appointment
    public function edit(Appointment $appointment)
    {
        $patients = Patient::all(['patient_id','first_name','last_name']);
        $doctors  = Doctor::all(['id','name']);
        return view('reception.appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'scheduled_at' => 'required|date',
            'status' => 'required|in:Scheduled,Completed,Canceled',
            'notes' => 'nullable|string|max:500',
        ]);

        $appointment->update($validated);

        return redirect()->route('reception.appointments.index')
                         ->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('reception.appointments.index')
                         ->with('success', 'Appointment canceled successfully.');
    }
}
